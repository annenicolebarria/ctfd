<?php
require_once __DIR__ . '/db.php';
header('Content-Type: application/json');

$order_number = $_POST['order_number'] ?? '';

if (empty($order_number)) {
    echo json_encode(['status' => 'error', 'message' => 'Missing order number']);
    exit;
}

try {
    // ✅ Soft delete: hide for user only, don’t remove from DB
    $stmt = $pdo->prepare("UPDATE orders SET user_deleted = 1 WHERE order_number = ?");
    $stmt->execute([$order_number]);

    if ($stmt->rowCount() > 0) {
        echo json_encode(['status' => 'success', 'message' => 'Order hidden from user history']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Order not found']);
    }
} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
?>