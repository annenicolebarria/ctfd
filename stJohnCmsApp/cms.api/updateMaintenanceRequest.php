<?php
session_start();
require_once "db_connect.php";

header('Content-Type: application/json');
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

function sendResponse($success, $message = "", $data = [])
{
    echo json_encode([
        "success" => $success,
        "message" => $message,
        "data" => $data
    ]);
    exit;
}

// ✅ Allow Admin, Secretary, or System Admin (more flexible)
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['Admin', 'Secretary', 'System Admin'])) {
    sendResponse(false, "Unauthorized access. Admin or Secretary login required.");
}

// ✅ Decode JSON body
$input = json_decode(file_get_contents('php://input'), true);
if (!$input) {
    sendResponse(false, "Invalid JSON data received.");
}

$requestId = $input['requestId'] ?? null;
$status = $input['status'] ?? null;
$adminNotes = $input['adminNotes'] ?? '';

// ✅ Validate input
if (!$requestId || !$status) {
    sendResponse(false, "Request ID and status are required.");
}

$validStatuses = ['Pending', 'In Progress', 'Completed', 'Cancelled'];
if (!in_array($status, $validStatuses)) {
    sendResponse(false, "Invalid status value. Allowed: " . implode(', ', $validStatuses));
}

// ✅ Update with admin notes included
try {
    $sql = "UPDATE maintenancerequest 
            SET status = ?, 
                admin_notes = ?, 
                updatedAt = CURRENT_TIMESTAMP 
            WHERE requestId = ?";

    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        sendResponse(false, "Database error: " . $conn->error);
    }

    $stmt->bind_param("ssi", $status, $adminNotes, $requestId);

    if ($stmt->execute() && $stmt->affected_rows > 0) {
        sendResponse(true, "Maintenance request status updated successfully.", [
            "requestId" => $requestId,
            "status" => $status,
            "updatedAt" => date("Y-m-d H:i:s")
        ]);
    } else {
        sendResponse(false, "No maintenance request found with the given ID or no change made.");
    }

    $stmt->close();
    $conn->close();

} catch (Exception $e) {
    sendResponse(false, "Error: " . $e->getMessage());
}
?>