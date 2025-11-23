<?php
require 'db.php';
header("Content-Type: application/json");

$id = $_POST['id'] ?? null;
$sold_out = $_POST['sold_out'] ?? null;

if (!$id) {
    echo json_encode(['status' => 'error', 'message' => 'Missing ID']);
    exit;
}

try {
    // 🔥 Update both sold_out and updated_at for realtime trigger
    $stmt = $pdo->prepare("UPDATE menu_items SET sold_out = ?, updated_at = NOW() WHERE id = ?");
    $stmt->execute([$sold_out, $id]);

    echo json_encode(['status' => 'success', 'message' => 'Item updated']);
} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
