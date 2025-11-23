<?php
require_once '../config.php';
if (!isset($_SESSION['admin_id'])) {
    header('Location: admin_login.php');
    exit();
}
if (!isset($_GET['id'])) {
    header('Location: admin_orders.php');
    exit();
}
$order_id = intval($_GET['id']);
$stmt = $conn->prepare('SELECT o.*, u.username FROM orders o LEFT JOIN users u ON o.user_id = u.id WHERE o.id = ?');
$stmt->bind_param('i', $order_id);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();
if (!$order) {
    header('Location: admin_orders.php');
    exit();
}
$items = $conn->query("SELECT oi.*, p.name FROM order_items oi LEFT JOIN products p ON oi.product_id = p.id WHERE oi.order_id = $order_id");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Order #<?php echo $order_id; ?> Details</title>
    <link rel="stylesheet" href="../styles.css">
    <style>
        .admin-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 2rem;
        }

        .admin-table th,
        .admin-table td {
            border: 1px solid #eee;
            padding: 0.7rem;
        }

        .admin-table th {
            background: #222;
            color: #fff;
        }

        .add-btn {
            background: #28a745;
            color: #fff;
            padding: 0.4rem 1rem;
            border-radius: 5px;
            text-decoration: none;
        }

        .add-btn:hover {
            background: #218838;
        }
    </style>
</head>

<body>
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-brand">
                <h1>Admin Dashboard</h1>
            </div>
            <div class="nav-user">
                <span>Welcome, Admin!</span>
            </div>
            <div class="nav-buttons">
                <a href="admin_products.php" class="btn btn-primary">Manage Products</a>
                <a href="admin_orders.php" class="btn btn-primary">View Orders</a>
                <a href="admin_categories.php" class="btn btn-primary">Manage Categories</a>
                <a href="admin_logout.php" class="btn btn-danger">Logout</a>
            </div>
        </div>
    </nav>
    <div
        style="max-width:700px;margin:2rem auto;background:#fff;padding:2rem 2.5rem;border-radius:10px;box-shadow:0 2px 12px rgba(0,0,0,0.08);">
        <h2>Order #<?php echo $order_id; ?> Details</h2>
        <p><strong>User:</strong> <?php echo htmlspecialchars($order['username'] ?? 'Guest'); ?></p>
        <p><strong>Date:</strong> <?php echo $order['order_date']; ?></p>
        <p><strong>Status:</strong> <?php echo htmlspecialchars($order['status'] ?? ''); ?></p>
        <p><strong>Total:</strong> ₱<?php echo number_format($order['total_amount'], 2); ?></p>
        <h3>Items</h3>
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Quantity</th>
                    <th>Price</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($item = $items->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($item['name']); ?></td>
                        <td><?php echo $item['quantity']; ?></td>
                        <td>₱<?php echo number_format($item['price'], 2); ?></td>
                        <td>₱<?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <a href="admin_orders.php" class="add-btn" style="background:#6c757d;">Back to Orders</a>
    </div>
</body>

</html>