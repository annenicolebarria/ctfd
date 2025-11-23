<?php
session_start();
require_once "db_connect.php";

header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(["status" => "error", "message" => "Authentication required. Please log in."]);
    exit;
}

$userId = $_SESSION['user_id'];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    try {
        // ✅ Validate required fields
        $requiredFields = ['reservationId', 'lotId', 'deceasedName', 'dateOfDeath', 'burialDate'];
        foreach ($requiredFields as $field) {
            if (!isset($_POST[$field]) || empty(trim($_POST[$field]))) {
                throw new Exception("Missing required field: $field");
            }
        }

        // ✅ Validate required files
        $requiredFiles = ['deceasedValidId', 'deathCertificate', 'burialPermit'];
        foreach ($requiredFiles as $file) {
            if (!isset($_FILES[$file]) || $_FILES[$file]['error'] !== UPLOAD_ERR_OK) {
                throw new Exception("Missing or invalid file: $file");
            }
        }

        $reservationId = intval($_POST['reservationId']);
        $lotId = intval($_POST['lotId']);
        $deceasedName = trim($_POST['deceasedName']);
        $dateOfDeath = trim($_POST['dateOfDeath'] ?? '');
        $placeOfDeath = trim($_POST['placeOfDeath'] ?? 'Mangatarem, Pangasinan');
        $burialDate = $_POST['burialDate'];
        $notes = trim($_POST['notes'] ?? '');

        // ✅ Prevent duplicate active burials
        $checkStmt = $conn->prepare("
            SELECT status 
            FROM burials 
            WHERE lotId = ? 
            AND status NOT IN ('Exhumed', 'Archived', 'Deleted')
            LIMIT 1
        ");
        $checkStmt->bind_param("i", $lotId);
        $checkStmt->execute();
        $checkResult = $checkStmt->get_result();

        if ($checkResult->num_rows > 0) {
            throw new Exception("This lot already has an active burial. Please wait until it's exhumed or archived.");
        }
        $checkStmt->close();

        // ✅ Verify reservation ownership
        $verifyStmt = $conn->prepare("SELECT * FROM reservations WHERE reservationId = ? AND userId = ?");
        $verifyStmt->bind_param("ii", $reservationId, $userId);
        $verifyStmt->execute();
        $reservation = $verifyStmt->get_result()->fetch_assoc();
        $verifyStmt->close();

        if (!$reservation) {
            throw new Exception("Reservation not found or does not belong to you.");
        }

        // ✅ Upload directory (auto-create if missing)
        $uploadDir = __DIR__ . "/uploads/burials/";
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        // ✅ Handle file uploads
        $uploadedFiles = [];
        $fileFields = [
            'deceasedValidId' => 'valid_id',
            'deathCertificate' => 'death_cert',
            'burialPermit' => 'burial_permit'
        ];

        foreach ($fileFields as $inputName => $prefix) {
            $file = $_FILES[$inputName];
            $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            $allowed = ['pdf', 'jpg', 'jpeg', 'png'];

            if (!in_array($ext, $allowed)) {
                throw new Exception("Invalid file type for $inputName. Only PDF, JPG, JPEG, and PNG allowed.");
            }

            $fileName = "{$prefix}_{$reservationId}_" . time() . ".$ext";
            $targetPath = $uploadDir . $fileName;

            if (!move_uploaded_file($file['tmp_name'], $targetPath)) {
                throw new Exception("Failed to upload $inputName.");
            }

            // ✅ Save relative path for database
            $uploadedFiles[$inputName] = "burials/" . $fileName;
        }

        // ✅ Start transaction
        $conn->begin_transaction();

        // Check if dateOfDeath and placeOfDeath columns exist
        $checkColumns = $conn->query("SHOW COLUMNS FROM reservations LIKE 'dateOfDeath'");
        $hasDateOfDeath = $checkColumns && $checkColumns->num_rows > 0;
        
        $checkColumns = $conn->query("SHOW COLUMNS FROM reservations LIKE 'placeOfDeath'");
        $hasPlaceOfDeath = $checkColumns && $checkColumns->num_rows > 0;

        // Update reservation record with burial information
        if ($hasDateOfDeath && $hasPlaceOfDeath) {
            $updateReservationStmt = $conn->prepare("
                UPDATE reservations 
                SET deceasedName = ?, dateOfDeath = ?, placeOfDeath = ?, burialDate = ?, 
                    deceasedValidId = ?, deathCertificate = ?, burialPermit = ?, 
                    notes = ?, updatedAt = NOW()
                WHERE reservationId = ?
            ");
            $updateReservationStmt->bind_param(
                "ssssssssi",
                $deceasedName,
                $dateOfDeath,
                $placeOfDeath,
                $burialDate,
                $uploadedFiles['deceasedValidId'],
                $uploadedFiles['deathCertificate'],
                $uploadedFiles['burialPermit'],
                $notes,
                $reservationId
            );
        } else {
            // Fallback: Update without dateOfDeath and placeOfDeath if columns don't exist
            $updateReservationStmt = $conn->prepare("
                UPDATE reservations 
                SET deceasedName = ?, burialDate = ?, 
                    deceasedValidId = ?, deathCertificate = ?, burialPermit = ?, 
                    notes = ?, updatedAt = NOW()
                WHERE reservationId = ?
            ");
            $updateReservationStmt->bind_param(
                "ssssssi",
                $deceasedName,
                $burialDate,
                $uploadedFiles['deceasedValidId'],
                $uploadedFiles['deathCertificate'],
                $uploadedFiles['burialPermit'],
                $notes,
                $reservationId
            );
        }
        $updateReservationStmt->execute();
        $updateReservationStmt->close();

        // Check if burials table has dateOfDeath and placeOfDeath columns
        $checkBurialColumns = $conn->query("SHOW COLUMNS FROM burials LIKE 'dateOfDeath'");
        $hasBurialDateOfDeath = $checkBurialColumns && $checkBurialColumns->num_rows > 0;
        
        $checkBurialColumns = $conn->query("SHOW COLUMNS FROM burials LIKE 'placeOfDeath'");
        $hasBurialPlaceOfDeath = $checkBurialColumns && $checkBurialColumns->num_rows > 0;

        // ✅ Insert new burial record with status "Pending" (awaiting admin confirmation)
        if ($hasBurialDateOfDeath && $hasBurialPlaceOfDeath) {
            $insertBurialStmt = $conn->prepare("
                INSERT INTO burials (
                    userId, lotId, reservationId, deceasedName, dateOfDeath, placeOfDeath, burialDate, 
                    area, block, rowNumber, lotNumber,
                    deceasedValidId, deathCertificate, burialPermit, status, createdAt
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Pending', NOW())
            ");
            $insertBurialStmt->bind_param(
                "iiisssssssssss",
                $userId,
                $lotId,
                $reservationId,
                $deceasedName,
                $dateOfDeath,
                $placeOfDeath,
                $burialDate,
                $reservation['area'],
                $reservation['block'],
                $reservation['rowNumber'],
                $reservation['lotNumber'],
                $uploadedFiles['deceasedValidId'],
                $uploadedFiles['deathCertificate'],
                $uploadedFiles['burialPermit']
            );
        } else {
            // Fallback: Insert without dateOfDeath and placeOfDeath if columns don't exist
            $insertBurialStmt = $conn->prepare("
                INSERT INTO burials (
                    userId, lotId, reservationId, deceasedName, burialDate, 
                    area, block, rowNumber, lotNumber,
                    deceasedValidId, deathCertificate, burialPermit, status, createdAt
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Pending', NOW())
            ");
            $insertBurialStmt->bind_param(
                "iiisssssssss",
                $userId,
                $lotId,
                $reservationId,
                $deceasedName,
                $burialDate,
                $reservation['area'],
                $reservation['block'],
                $reservation['rowNumber'],
                $reservation['lotNumber'],
                $uploadedFiles['deceasedValidId'],
                $uploadedFiles['deathCertificate'],
                $uploadedFiles['burialPermit']
            );
        }
        $insertBurialStmt->execute();
        $insertBurialStmt->close();

        // ✅ DO NOT change lot status to "Occupied" when client submits
        // Lot status stays as "Reserved" (Yellow) until admin confirms the burial request
        // Only admin can change lot status to "Occupied" when confirming/approving burial

        $conn->commit();

        echo json_encode([
            "status" => "success",
            "message" => "Burial request submitted successfully. Your request is pending admin confirmation. The lot will remain as Reserved (Yellow) until approved."
        ]);
    } catch (Exception $e) {
        $conn->rollback();
        http_response_code(400);
        echo json_encode(["status" => "error", "message" => $e->getMessage()]);
    }
} else {
    http_response_code(405);
    echo json_encode(["status" => "error", "message" => "Method not allowed"]);
}
?>