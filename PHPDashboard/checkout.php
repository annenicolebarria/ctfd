<?php
require_once 'config.php';
requireLogin();

$user = getCurrentUser();

// Initialize cart if not exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Handle clear cart
if (isset($_POST['clear_cart'])) {
    $_SESSION['cart'] = [];
    $message = "Cart cleared successfully!";
    $message_type = 'success';
}

// Handle new order (clear cart for new transaction)
if (isset($_POST['new_order'])) {
    $_SESSION['cart'] = [];
    $message = "New order started! Cart has been cleared.";
    $message_type = 'success';
}

// Get message from URL parameters
$message = $_GET['msg'] ?? ($message ?? '');
$message_type = $_GET['type'] ?? ($message_type ?? '');

// Suppress pop-up for new order, clear cart, and product added to cart actions
if (
    $message === 'Cart cleared successfully!'
    || $message === 'New order started! Cart has been cleared.'
    || $message === 'Product added to cart successfully!'
) {
    $message = '';
    $message_type = '';
}

// Calculate totals
$cart_total = 0;
foreach ($_SESSION['cart'] as $item) {
    $cart_total += $item['price'] * $item['quantity'];
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - School Store</title>
    <link rel="stylesheet" href="styles.css">
    <script>
        function confirmReturn() {
            return confirm("Are you sure you want to stop shopping and return to the dashboard?");
        }

        function confirmClearCart() {
            return confirm("Are you sure you want to clear all items from your cart?");
        }

        function confirmNewOrder() {
            return confirm("This will clear your current cart and start a new order. Continue?");
        }
    </script>
</head>

<body>
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-brand">
                <h1>Checkout</h1>
            </div>
            <div class="nav-user">
                <div class="profile-dropdown" style="position: relative;">
                    <button class="profile-btn" onclick="toggleProfileDropdown(event)"
                        style="background: none; border: none; cursor: pointer; padding: 0.5rem 1rem; display: flex; align-items: center;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="white" viewBox="0 0 24 24">
                            <circle cx="12" cy="8" r="4" />
                            <path d="M12 14c-4.418 0-8 1.79-8 4v2h16v-2c0-2.21-3.582-4-8-4z" />
                        </svg>
                    </button>
                    <div class="profile-menu" id="profileMenu"
                        style="display:none; position: absolute; right: 0; top: 120%; background: #fff; color: #333; min-width: 150px; box-shadow: 0 2px 8px rgba(0,0,0,0.12); border-radius: 8px; overflow: hidden; z-index: 1001;">
                        <a href="/PHPdashboard/my_profile.php"
                            style="display:block; padding: 0.8rem 1.2rem; text-decoration:none; color:#333; font-weight:500;">My
                            Profile</a>
                        <a href="logout.php"
                            style="display:block; padding: 0.8rem 1.2rem; text-decoration:none; color:#e74c3c; font-weight:500;">Logout</a>
                    </div>
                </div>
                <style>
                    .profile-btn svg {
                        display: block;
                        pointer-events: none;
                    }

                    .profile-btn:focus {
                        outline: none;
                    }

                    .profile-menu a:hover {
                        background: #f0f4fa;
                    }
                </style>
                <script>
                    function toggleProfileDropdown(e) {
                        e.stopPropagation();
                        var menu = document.getElementById('profileMenu');
                        if (menu.style.display === 'block') {
                            menu.style.display = 'none';
                        } else {
                            menu.style.display = 'block';
                        }
                    }
                    document.addEventListener('click', function (e) {
                        var menu = document.getElementById('profileMenu');
                        if (menu && menu.style.display === 'block') {
                            menu.style.display = 'none';
                        }
                    });
                </script>
            </div>
        </div>
    </nav>

    <div class="container checkout-center-wrapper">
        <div class="checkout-container">
            <style>
                .checkout-center-wrapper {
                    min-height: 80vh;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                }

                .checkout-container {
                    margin: 0 auto;
                }
            </style>
            <?php if ($message): ?>
                <div class="alert alert-<?php echo $message_type; ?>" id="cart-alert-msg">
                    <?php echo htmlspecialchars($message); ?>
                </div>
                <script>
                    setTimeout(function () {
                        var alertMsg = document.getElementById('cart-alert-msg');
                        if (alertMsg) alertMsg.style.display = 'none';
                    }, 2000);
                </script>
            <?php endif; ?>

            <div class="checkout-header">
                <h2>Your Shopping Cart</h2>
                <div class="checkout-actions">
                    <form method="POST" style="display: inline;" onsubmit="return confirmNewOrder()">
                        <button type="submit" name="new_order" class="btn btn-secondary">New Order</button>
                    </form>
                    <form method="POST" style="display: inline;" onsubmit="return confirmClearCart()">
                        <button type="submit" name="clear_cart" class="btn btn-warning">Clear Cart</button>
                    </form>
                </div>
            </div>

            <?php if (empty($_SESSION['cart'])): ?>
                <div class="empty-cart">
                    <p>Your cart is empty.</p>
                    <a href="index.php" class="btn btn-primary">Continue Shopping</a>
                </div>
            <?php else: ?>
                <div class="cart-items">
                    <table class="cart-table">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Subtotal</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($_SESSION['cart'] as $item): ?>
                                <tr>
                                    <td>
                                        <div class="cart-product-info">
                                            <?php if (!empty($item['image'])): ?>
                                                <img src="images/<?php echo htmlspecialchars($item['image']); ?>"
                                                    alt="<?php echo htmlspecialchars($item['name']); ?>" class="cart-product-image"
                                                    onerror="this.style.display='none'">
                                            <?php endif; ?>
                                            <span><?php echo htmlspecialchars($item['name']); ?></span>
                                        </div>
                                    </td>
                                    <td>₱<?php echo number_format($item['price'], 2); ?></td>
                                    <td>
                                        <form method="POST" action="cart.php" class="quantity-form">
                                            <input type="hidden" name="product_id" value="<?php echo $item['id']; ?>">
                                            <input type="hidden" name="action" value="update">
                                            <input type="number" name="quantity" value="<?php echo $item['quantity']; ?>"
                                                min="1" class="quantity-input-small" onchange="this.form.submit()">
                                        </form>
                                    </td>
                                    <td>₱<?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                                    <td>
                                        <form method="POST" action="cart.php">
                                            <input type="hidden" name="product_id" value="<?php echo $item['id']; ?>">
                                            <input type="hidden" name="action" value="remove">
                                            <button type="submit" class="btn btn-danger-small">Remove</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <div class="cart-summary">
                    <div class="summary-row">
                        <span class="summary-label">Total Items:</span>
                        <span class="summary-value">
                            <?php
                            $total_items = 0;
                            foreach ($_SESSION['cart'] as $item) {
                                $total_items += $item['quantity'];
                            }
                            echo $total_items;
                            ?>
                        </span>
                    </div>
                    <div class="summary-row total-row">
                        <span class="summary-label">Total Amount:</span>
                        <span class="summary-value">₱<?php echo number_format($cart_total, 2); ?></span>
                    </div>
                </div>

                <div class="checkout-footer">
                    <a href="index.php" class="btn btn-secondary">Continue Shopping</a>
                    <form method="POST" action="process_order.php" style="display: inline;">
                        <button type="submit" class="btn btn-primary btn-large">Proceed to Checkout</button>
                    </form>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <footer class="footer">
        <p>&copy; 2025 School Store Dashboard. All rights reserved.</p>
    </footer>
</body>

</html>