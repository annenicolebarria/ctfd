<?php
session_start();
header('Content-Type: application/json');
require_once __DIR__ . '/db_connect.php';
require_once __DIR__ . '/auth_helper.php';

// Only admin and secretary can create walk-in burials
if (!isAdminOrSecretary()) {
    http_response_code(403);
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized. Only admin and secretary can create walk-in burials.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Method not allowed']);
    exit;
}

try {
    // Validate required fields
    $requiredFields = ['reservationId', 'lotId', 'deceasedName', 'dateOfDeath', 'burialDate'];
    foreach ($requiredFields as $field) {
        if (!isset($_POST[$field]) || empty(trim($_POST[$field]))) {
            throw new Exception("Missing required field: $field");
        }
    }

    // Validate required files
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

    // Verify reservation exists
    $verifyStmt = $conn->prepare("SELECT * FROM reservations WHERE reservationId = ?");
    $verifyStmt->bind_param("i", $reservationId);
    $verifyStmt->execute();
    $reservation = $verifyStmt->get_result()->fetch_assoc();
    $verifyStmt->close();

    if (!$reservation) {
        throw new Exception("Reservation not found.");
    }

    $userId = $reservation['userId'];

    // Prevent duplicate active burials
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

    // Upload directory (auto-create if missing)
    $uploadDir = __DIR__ . "/uploads/burials/";
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    // Handle file uploads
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

        // Save relative path for database
        $uploadedFiles[$inputName] = "burials/" . $fileName;
    }

    // Start transaction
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

    // Insert burial record with "Confirmed" status (admin approved)
    if ($hasBurialDateOfDeath && $hasBurialPlaceOfDeath) {
        $insertBurialStmt = $conn->prepare("
            INSERT INTO burials (
                userId, lotId, reservationId, deceasedName, dateOfDeath, placeOfDeath, burialDate, 
                area, block, rowNumber, lotNumber,
                deceasedValidId, deathCertificate, burialPermit, status, createdAt
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Confirmed', NOW())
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
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Confirmed', NOW())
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

    // ✅ Update lot status to "Occupied" (admin can directly set to Occupied)
    $updateLotStmt = $conn->prepare("UPDATE lots SET status = 'Occupied', updatedAt = NOW() WHERE lotId = ?");
    $updateLotStmt->bind_param("i", $lotId);
    $updateLotStmt->execute();
    $updateLotStmt->close();

    // ✅ Update reservation status to "Occupied" as well
    $updateReservationStatusStmt = $conn->prepare("UPDATE reservations SET status = 'Occupied', updatedAt = NOW() WHERE reservationId = ?");
    $updateReservationStatusStmt->bind_param("i", $reservationId);
    $updateReservationStatusStmt->execute();
    $updateReservationStatusStmt->close();

    $conn->commit();

    // Log activity to history
    logActivity('WALK_IN_BURIAL', [
        'type' => 'Walk-in Burial',
        'reservation_id' => $reservationId,
        'lot_id' => $lotId,
        'deceased_name' => $deceasedName,
        'burial_date' => $burialDate
    ]);

    echo json_encode([
        "status" => "success",
        "message" => "Burial created successfully. Lot status changed to Occupied (Red).",
        "lotId" => $lotId
    ]);

} catch (Exception $e) {
    $conn->rollback();
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}

$conn->close();
?>

