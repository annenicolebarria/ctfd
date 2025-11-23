<?php
require_once 'db.php';
header('Content-Type: application/json');

$orderNumber = $_POST['order_number'] ?? '';

if (!$orderNumber) {
    echo json_encode(['status' => 'error', 'message' => 'Missing order number']);
    exit;
}

try {
    $stmt = $pdo->prepare("
        UPDATE orders 
        SET status = 'Cancelled', updated_at = NOW()
        WHERE order_number = ?
    ");
    $stmt->execute([$orderNumber]);

    echo json_encode(['status' => 'success', 'message' => 'Order cancelled successfully']);

    // 🔥 Trigger realtime update for SSE
    file_put_contents(__DIR__ . '/order_update_flag.txt', time());
} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
?>