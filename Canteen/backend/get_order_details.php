<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require_once __DIR__ . '/db.php';
header('Content-Type: application/json');

$order_number = $_GET['order_number'] ?? '';

if (empty($order_number)) {
    echo json_encode(["status" => "error", "message" => "Missing order number."]);
    exit;
}

try {
    $stmt = $pdo->prepare("SELECT * FROM orders WHERE order_number = ?");
    $stmt->execute([$order_number]);
    $order = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$order) {
        echo json_encode(["status" => "error", "message" => "Order not found."]);
        exit;
    }

    // ✅ Decode items
    $items = json_decode($order['items_json'], true);

    // 🚀 OPTIMIZATION: Fetch all menu items in ONE query instead of N queries
    if (is_array($items) && !empty($items)) {
        $itemIds = array_map(function($item) {
            return (int)$item['id'];
        }, $items);
        $uniqueIds = array_unique($itemIds);
        
        // Fetch all menu items at once
        $placeholders = implode(',', array_fill(0, count($uniqueIds), '?'));
        $menuStmt = $pdo->prepare("SELECT id, name, price FROM menu_items WHERE id IN ($placeholders)");
        $menuStmt->execute($uniqueIds);
        $menuItems = $menuStmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Create lookup map
        $menuMap = [];
        foreach ($menuItems as $menu) {
            $menuMap[(int)$menu['id']] = $menu;
        }
        
        // Populate items using the map
        foreach ($items as &$item) {
            $itemId = (int)$item['id'];
            if (isset($menuMap[$itemId])) {
                $item['name'] = $menuMap[$itemId]['name'];
                $item['price'] = $menuMap[$itemId]['price'];
            } else {
                $item['name'] = 'Unknown Item';
                $item['price'] = 0;
            }
        }
    }

    $order['items_json'] = json_encode($items);

    echo json_encode($order);
} catch (PDOException $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
?>