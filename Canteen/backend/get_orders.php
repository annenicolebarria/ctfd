<?php
// ✅ Always return fresh JSON (no caching)
header('Content-Type: application/json');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Expires: 0');
header('Connection: close');

require_once __DIR__ . '/db.php';

try {
    // 🧹 Force PDO to always fetch latest data
    $stmt = $pdo->prepare("SELECT * FROM orders ORDER BY id DESC");
    $stmt->execute();
    $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // 🚀 OPTIMIZATION: Collect all unique item IDs first to avoid N+1 queries
    $allItemIds = [];
    foreach ($orders as $order) {
        $items = json_decode($order['items_json'], true);
        if (is_array($items)) {
            foreach ($items as $item) {
                if (isset($item['id'])) {
                    $allItemIds[] = (int)$item['id'];
                }
            }
        }
    }

    // 🎯 Fetch all menu items in ONE query instead of hundreds
    $menuMap = [];
    if (!empty($allItemIds)) {
        $uniqueIds = array_unique($allItemIds);
        $placeholders = implode(',', array_fill(0, count($uniqueIds), '?'));
        $menuStmt = $pdo->prepare("SELECT id, name, price FROM menu_items WHERE id IN ($placeholders)");
        $menuStmt->execute($uniqueIds);
        $menuItems = $menuStmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Create lookup map for O(1) access
        foreach ($menuItems as $menu) {
            $menuMap[(int)$menu['id']] = $menu;
        }
    }

    // ✅ Now populate orders using the map (no more queries in loop!)
    foreach ($orders as &$order) {
        $items = json_decode($order['items_json'], true);
        $detailedItems = [];

        if (is_array($items)) {
            foreach ($items as $item) {
                $itemId = (int)$item['id'];
                $qty = $item['qty'];

                // 🎯 Use pre-fetched menu data from map
                if (isset($menuMap[$itemId])) {
                    $menu = $menuMap[$itemId];
                    $menu['qty'] = $qty;
                    $menu['subtotal'] = $qty * $menu['price'];
                    $detailedItems[] = $menu;
                }
            }
        }

        $order['items'] = $detailedItems;
        unset($order['items_json']);
    }

    // ✅ Always send clean fresh JSON
    echo json_encode($orders, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
} catch (Exception $e) {
    http_response_code(500);

    // Log or display the error, but return [] to the frontend
    error_log("get_orders.php error: " . $e->getMessage());

    // ✅ Always return a valid array to prevent JS filter crash
    echo json_encode([]);
}

