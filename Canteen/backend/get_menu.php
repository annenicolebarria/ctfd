<?php
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");
require 'db.php';
header("Content-Type: application/json");

try {
    $stmt = $pdo->query("SELECT id, name, price, category, image,
        CASE 
            WHEN sold_out = 1 THEN 1 
            ELSE 0 
        END AS sold_out
        FROM menu_items ORDER BY id DESC");
    $menu = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($menu);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
