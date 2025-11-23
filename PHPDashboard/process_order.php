<?php
require_once 'config.php';
requireLogin();

// Check if cart is empty
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header("Location: checkout.php");
    exit();
}

$user = getCurrentUser();

// Start transaction
$conn->begin_transaction();

try {
    // Calculate total
    $total_amount = 0;
    foreach ($_SESSION['cart'] as $item) {
        $total_amount += $item['price'] * $item['quantity'];
    }

    // Create order
    $stmt = $conn->prepare("INSERT INTO orders (user_id, total_amount) VALUES (?, ?)");
    $stmt->bind_param("id", $user['id'], $total_amount);
    $stmt->execute();
    $order_id = $conn->insert_id;

    // Insert order items and update stock
    $stmt_item = $conn->prepare("INSERT INTO order_items (order_id, product_id, product_name, quantity, price, subtotal) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt_stock = $conn->prepare("UPDATE products SET stock = stock - ? WHERE id = ? AND stock >= ?");

    foreach ($_SESSION['cart'] as $item) {
        $subtotal = $item['price'] * $item['quantity'];

        // Insert order item
        $stmt_item->bind_param(
            "iisidd",
            $order_id,
            $item['id'],
            $item['name'],
            $item['quantity'],
            $item['price'],
            $subtotal
        );
        $stmt_item->execute();

        // Update stock
        $stmt_stock->bind_param("iii", $item['quantity'], $item['id'], $item['quantity']);
        $stmt_stock->execute();

        // Check if stock update was successful
        if ($stmt_stock->affected_rows === 0) {
            throw new Exception("Insufficient stock for product: " . $item['name']);
        }
    }

    // Commit transaction
    $conn->commit();

    // Clear cart
    $_SESSION['cart'] = [];

    // Redirect to receipt
    header("Location: receipt.php?order_id=" . $order_id);
    exit();

} catch (Exception $e) {
    // Rollback transaction on error
    $conn->rollback();

    $_SESSION['error_message'] = "Order processing failed: " . $e->getMessage();
    header("Location: checkout.php?error=1");
    exit();
}
?>