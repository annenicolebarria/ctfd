<?php
require_once 'db_connect.php';
require_once 'auth_helper.php';
requireAuth();

if (!canDelete()) {
    http_response_code(403);
    echo json_encode([
        'status' => 'error',
        'message' => 'Access denied: only Admins can delete payment records.'
    ]);
    exit;
}

header('Content-Type: application/json');

try {
    $data = json_decode(file_get_contents("php://input"), true);
    $id = intval($data['id']);

    if (!$id) {
        throw new Exception("Invalid payment ID.");
    }

    $sql = "DELETE FROM payments WHERE paymentId = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo json_encode(['status' => 'success', 'message' => 'Payment record deleted successfully.']);
    } else {
        throw new Exception("Delete query failed: " . $conn->error);
    }

    $stmt->close();
    $conn->close();
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
?>