<?php
require_once __DIR__ . '/db.php';
header('Content-Type: application/json');

$username = $_GET['username'] ?? '';

if ($username === '') {
    echo json_encode(['status' => 'error', 'message' => 'Missing username']);
    exit;
}

try {
    // 🟢 Only show orders that were NOT deleted by the user
    $stmt = $pdo->prepare("
        SELECT * 
        FROM orders 
        WHERE username = ? 
        AND (user_deleted = 0 OR user_deleted IS NULL)
        ORDER BY created_at DESC
    ");
    $stmt->execute([$username]);
    $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($orders);
} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
?>