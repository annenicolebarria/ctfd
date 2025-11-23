<?php
require_once 'db.php';
header('Content-Type: application/json');

$orderNumber = $_POST['order_number'] ?? '';
$status = $_POST['status'] ?? '';

if (!$orderNumber || !$status) {
    echo json_encode(['status' => 'error', 'message' => 'Missing fields']);
    exit;
}

try {
    // ✅ Update the order and trigger realtime via DB timestamp
    $stmt = $pdo->prepare("
        UPDATE orders 
        SET status = ?, updated_at = NOW()
        WHERE order_number = ?
    ");
    $stmt->execute([$status, $orderNumber]);

    echo json_encode(['status' => 'success', 'message' => 'Order updated']);

    // 🟢 Log confirmation (optional)
    error_log("🟢 Order #{$orderNumber} status updated to {$status} at " . date('H:i:s'));

} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
?>