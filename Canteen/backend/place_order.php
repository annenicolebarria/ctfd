<?php
require_once 'db.php';
session_start();

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request']);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);

if (!$data || empty($data['items'])) {
    echo json_encode(['status' => 'error', 'message' => 'Missing order data']);
    exit;
}

$user = $data['user'] ?? null;
$items = $data['items'] ?? [];
$total = $data['total'] ?? 0;
$pickup = $data['pickup'] ?? '';
$orderNumber = 'SMSHS-' . time();

if (!$user || empty($user['id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Missing user ID']);
    exit;
}

$items_json = json_encode($items, JSON_UNESCAPED_UNICODE);

try {
    // ✅ Insert with user_id to satisfy foreign key
    $stmt = $pdo->prepare("
        INSERT INTO orders 
        (order_number, user_id, username, fullname, items_json, total, pickup, status, grade_level, section)
        VALUES (?, ?, ?, ?, ?, ?, ?, 'Placed', ?, ?)
    ");

    $stmt->execute([
        $orderNumber,
        $user['id'],            // ✅ real FK reference
        $user['username'],
        $user['fullname'],
        $items_json,
        $total,
        $pickup,
        $user['grade_level'] ?? null,
        $user['section'] ?? null
    ]);

    echo json_encode([
        'status' => 'success',
        'message' => 'Order placed successfully',
        'orderNumber' => $orderNumber
    ]);
} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
?>