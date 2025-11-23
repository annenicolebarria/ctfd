<?php
require_once 'config.php';
requireLogin();

// Initialize cart if not exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$message = '';
$message_type = '';

// Handle cart actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add' && isset($_POST['product_id'])) {
        $product_id = intval($_POST['product_id']);
        $quantity = intval($_POST['quantity'] ?? 1);

        // Get product details
        $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->bind_param("i", $product_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $product = $result->fetch_assoc();

            // Check if product has enough stock
            if ($product['stock'] >= $quantity) {
                // Check if product already in cart
                $found = false;
                foreach ($_SESSION['cart'] as &$item) {
                    if ($item['id'] == $product_id) {
                        $item['quantity'] += $quantity;
                        $found = true;
                        break;
                    }
                }

                if (!$found) {
                    $_SESSION['cart'][] = [
                        'id' => $product['id'],
                        'name' => $product['name'],
                        'price' => $product['price'],
                        'quantity' => $quantity,
                        'image' => $product['image']
                    ];
                }

                $message = "Product added to cart successfully!";
                $message_type = 'success';
            } else {
                $message = "Not enough stock available.";
                $message_type = 'error';
            }
        }
    } elseif ($action === 'update' && isset($_POST['product_id'])) {
        $product_id = intval($_POST['product_id']);
        $quantity = intval($_POST['quantity'] ?? 1);

        foreach ($_SESSION['cart'] as &$item) {
            if ($item['id'] == $product_id) {
                $item['quantity'] = max(1, $quantity);
                break;
            }
        }

        $message = "Cart updated successfully!";
        $message_type = 'success';
    } elseif ($action === 'remove' && isset($_POST['product_id'])) {
        $product_id = intval($_POST['product_id']);

        $_SESSION['cart'] = array_filter($_SESSION['cart'], function ($item) use ($product_id) {
            return $item['id'] != $product_id;
        });

        $_SESSION['cart'] = array_values($_SESSION['cart']); // Reindex array

        $message = "Product removed from cart.";
        $message_type = 'success';
    }

    // Redirect to avoid form resubmission
    header("Location: checkout.php" . ($message ? "?msg=" . urlencode($message) . "&type=" . $message_type : ""));
    exit();
}

// If accessed directly without POST, redirect to checkout
header("Location: checkout.php");
exit();
?>