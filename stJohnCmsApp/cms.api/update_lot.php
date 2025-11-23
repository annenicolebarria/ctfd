<?php
// update_lot.php - Updated with all valid statuses
session_start();
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
require "db_connect.php";

// Check login
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(["success" => false, "message" => "Unauthorized: User not logged in."]);
    exit;
}
$sessionUserId = (int) $_SESSION['user_id'];

// Decode JSON input
$data = json_decode(file_get_contents("php://input"), true);
if (!$data || !isset($data['lotId'])) {
    http_response_code(400);
    echo json_encode(["success" => false, "message" => "lotId is required"]);
    exit;
}

// Sanitize inputs
$lotId = (int) ($data['lotId']);
$block = trim($data['block'] ?? '');
$area = trim($data['area'] ?? '');
$rowNumber = trim($data['rowNumber'] ?? '');
$lotNumber = trim($data['lotNumber'] ?? '');
$lotTypeId = isset($data['lotTypeId']) ? (int) $data['lotTypeId'] : null;
$buryDepth = trim($data['buryDepth'] ?? '');
$status = trim($data['status'] ?? 'Available');

// Enforce authenticated user's ID
$userId = $sessionUserId;

// ✅ Only 3 valid statuses: Available, Reserved, Occupied
$allowedStatuses = [
    'Available',
    'Reserved',
    'Occupied'
];

if (!in_array($status, $allowedStatuses)) {
    http_response_code(400);
    echo json_encode(["success" => false, "message" => "Invalid status. Only Available, Reserved, or Occupied are allowed."]);
    exit;
}

try {
    $sql = "UPDATE lots SET 
        userId = ?, block = ?, area = ?, rowNumber = ?, lotNumber = ?, 
        lotTypeId = ?, buryDepth = ?, status = ?, updatedAt = NOW()
        WHERE lotId = ?";

    $stmt = $conn->prepare($sql);
    if (!$stmt)
        throw new Exception($conn->error);

    $stmt->bind_param(
        "issssissi",
        $userId,
        $block,
        $area,
        $rowNumber,
        $lotNumber,
        $lotTypeId,
        $buryDepth,
        $status,
        $lotId
    );

    if ($stmt->execute()) {
        echo json_encode(["success" => true, "message" => "Lot updated successfully", "lotId" => $lotId]);
    } else {
        echo json_encode(["success" => false, "message" => $stmt->error]);
    }

    $stmt->close();
} catch (Exception $e) {
    echo json_encode(["success" => false, "message" => "Exception: " . $e->getMessage()]);
} finally {
    $conn->close();
}
