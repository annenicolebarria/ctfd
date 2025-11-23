<?php
header('Content-Type: application/json');
require_once(__DIR__ . '/../db.php');

$order_number = $_GET['order_number'] ?? '';

if (!$order_number) {
    echo json_encode(['status' => 'error', 'message' => 'Missing order number']);
    exit;
}

try {
    $stmt = $pdo->prepare("SELECT * FROM orders WHERE order_number = ?");
    $stmt->execute([$order_number]);
    $order = $stmt->fetch();

    if (!$order) {
        echo json_encode(['status' => 'error', 'message' => 'Not found']);
        exit;
    }

    $order['items'] = json_decode($order['items_json'], true);
    echo json_encode($order);
} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
