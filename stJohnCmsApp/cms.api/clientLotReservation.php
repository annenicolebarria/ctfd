<?php
require_once "db_connect.php";
session_start();

// ✅ Set header to JSON for all responses
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

// ✅ Check user session
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(["status" => "error", "message" => "Authentication required. Please log in."]);
    exit;
}

$userId = $_SESSION['user_id'];

// ✅ Create upload folder if not exists
$uploadDir = __DIR__ . "/uploads/";
if (!is_dir($uploadDir)) {
    if (!mkdir($uploadDir, 0777, true)) {
        http_response_code(500);
        echo json_encode(["status" => "error", "message" => "Failed to create upload directory."]);
        exit;
    }
}

// ✅ File upload handler function
function saveFile($fileInputName, $uploadDir)
{
    if (isset($_FILES[$fileInputName]) && $_FILES[$fileInputName]['error'] === UPLOAD_ERR_OK) {
        // Sanitize filename
        $fileName = time() . "_" . preg_replace("/[^a-zA-Z0-9.\-_]/", "_", basename($_FILES[$fileInputName]['name']));
        $targetPath = $uploadDir . $fileName;
        if (move_uploaded_file($_FILES[$fileInputName]['tmp_name'], $targetPath)) {
            // Return relative path for database
            return "uploads/" . $fileName;
        }
    }
    return null;
}

/* ---------------------------------------------------
    GET: Display Reservation History (No Changes Needed)
--------------------------------------------------- */
if ($_SERVER["REQUEST_METHOD"] === "GET") {
    $sql = "SELECT r.reservationId, r.clientName, r.address, r.contactNumber,
                    r.clientValidId, r.reservationDate, r.area, r.block, r.rowNumber,
                    r.lotNumber, lt.typeName AS lotType, lt.price, r.status
            FROM reservations r
            LEFT JOIN lot_types lt ON r.lotTypeId = lt.lotTypeId
            WHERE r.userId = ?
            ORDER BY r.createdAt DESC";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();

    $history = [];
    while ($row = $result->fetch_assoc()) {
        $history[] = $row;
    }

    echo json_encode([
        "status" => "success",
        "data" => $history
    ]);
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // --- 1. Sanitize and Extract Input Data ---
    $lotId = trim($_POST["lotId"] ?? '');
    $clientName = trim($_POST["client_name"] ?? '');
    $address = trim($_POST["client_address"] ?? '');
    $contactNumber = trim($_POST["client_contact"] ?? '');
    $reservationDate = trim($_POST["reservation_date"] ?? date("Y-m-d"));
    $area = trim($_POST["area"] ?? '');
    $block = trim($_POST["block"] ?? '');
    $rowNumber = trim($_POST["rowNumber"] ?? '');
    $lotNumber = trim($_POST["lot_number"] ?? '');
    $burialDepth = trim($_POST["burial_depth"] ?? '');
    $notes = trim($_POST["additional_notes"] ?? '');
    $lotTypeId = isset($_POST['lotTypeId']) && $_POST['lotTypeId'] !== '' ? (int) $_POST['lotTypeId'] : null;

    // --- 2. Validation ---
    if (empty($clientName) || empty($address) || empty($contactNumber) || $lotTypeId === null) {
        http_response_code(400);
        echo json_encode(["status" => "error", "message" => "Missing required fields. Please fill all fields marked with *."]);
        exit;
    }

    // --- 3. Handle File Uploads ---
    $clientValidId = saveFile("client_id_upload", $uploadDir);
    if (empty($clientValidId)) {
        http_response_code(400);
        echo json_encode(["status" => "error", "message" => "Client's Valid ID is a required document."]);
        exit;
    }

    // --- 4. Get lot type monthly payment to store at creation time ---
    $monthlyPayment = 0;
    if ($lotTypeId) {
        $getLotType = $conn->prepare("SELECT monthlyPayment FROM lot_types WHERE lotTypeId = ?");
        $getLotType->bind_param("i", $lotTypeId);
        $getLotType->execute();
        $lotTypeData = $getLotType->get_result()->fetch_assoc();
        $getLotType->close();
        $monthlyPayment = floatval($lotTypeData['monthlyPayment'] ?? 0);
    }

    // --- 5. Define Status ---
    $reservationStatus = "Pending";
    $createdAt = date("Y-m-d H:i:s");

    // --- 6. Check if monthlyPayment column exists ---
    $checkMonthlyPaymentColumn = $conn->query("SHOW COLUMNS FROM reservations LIKE 'monthlyPayment'");
    $hasMonthlyPaymentColumn = $checkMonthlyPaymentColumn && $checkMonthlyPaymentColumn->num_rows > 0;

    // --- 7. Insert Reservation with monthlyPayment to preserve contract terms ---
    if ($hasMonthlyPaymentColumn) {
        $sql = "INSERT INTO reservations (
            userId, lotId, clientName, address, contactNumber, reservationDate,
            area, block, rowNumber, lotNumber, burialDepth, notes,
            clientValidId, status, createdAt, lotTypeId, monthlyPayment
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    } else {
        $sql = "INSERT INTO reservations (
            userId, lotId, clientName, address, contactNumber, reservationDate,
            area, block, rowNumber, lotNumber, burialDepth, notes,
            clientValidId, status, createdAt, lotTypeId
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    }

    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        http_response_code(500);
        echo json_encode(["status" => "error", "message" => "Database prepare error: " . $conn->error]);
        exit;
    }

    if ($hasMonthlyPaymentColumn) {
        $stmt->bind_param(
            "iisssssssssssssid",
            $userId,
            $lotId,
            $clientName,
            $address,
            $contactNumber,
            $reservationDate,
            $area,
            $block,
            $rowNumber,
            $lotNumber,
            $burialDepth,
            $notes,
            $clientValidId,
            $reservationStatus,
            $createdAt,
            $lotTypeId,
            $monthlyPayment
        );
    } else {
        $stmt->bind_param(
            "iisssssssssssssi",
            $userId,
            $lotId,
            $clientName,
            $address,
            $contactNumber,
            $reservationDate,
            $area,
            $block,
            $rowNumber,
            $lotNumber,
            $burialDepth,
            $notes,
            $clientValidId,
            $reservationStatus,
            $createdAt,
            $lotTypeId
        );
    }

    $conn->begin_transaction();
    $success = $stmt->execute();
    $stmt->close();

    // --- 6. Update Lot Status ---
    if ($success && !empty($lotId)) {
        $sqlLots = "UPDATE lots SET status = ? WHERE lotId = ?";
        $stmtLots = $conn->prepare($sqlLots);
        $stmtLots->bind_param("si", $reservationStatus, $lotId);
        $stmtLots->execute();
        $stmtLots->close();
    }

    // --- 7. Commit or Rollback ---
    if ($success) {
        $conn->commit();
        echo json_encode(["status" => "success", "message" => "Reservation submitted successfully."]);
    } else {
        $conn->rollback();
        http_response_code(500);
        echo json_encode(["status" => "error", "message" => "Failed to save reservation."]);
    }

    exit;
}

$conn->close();
?>