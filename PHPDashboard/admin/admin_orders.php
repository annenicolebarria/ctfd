<?php
require_once '../config.php';
if (!isset($_SESSION['admin_id'])) {
    header('Location: admin_login.php');
    exit();
}
// Fetch orders and their items
$orders = $conn->query('SELECT o.*, u.username FROM orders o LEFT JOIN users u ON o.user_id = u.id ORDER BY o.order_date DESC');
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Manage Orders</title>
    <link rel="stylesheet" href="../styles.css">
    <style>
        .admin-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 2rem;
            background: #fff;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
            border-radius: 10px;
            overflow: hidden;
        }

        .admin-table th,
        .admin-table td {
            border: 1px solid #eee;
            padding: 1rem 0.7rem;
            text-align: center;
        }

        .admin-table th {
            background: var(--primary-color);
            color: #fff;
            font-size: 1rem;
            font-weight: 600;
        }

        .admin-table tr:hover {
            background: #f5f7fa;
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

<body style="background: #fff; min-height: 100vh;">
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
        style="max-width:1300px;width:100%;background:#fff;padding:2rem 2.5rem;border-radius:10px;box-shadow:0 2px 12px rgba(0,0,0,0.08);margin: 40px auto;">
        <h2>Manage Orders</h2>
        <form method="get" action="admin_orders.php"
            style="display:flex;gap:10px;align-items:center;margin-bottom:1rem;justify-content:flex-start;max-width:400px;">
            <input type="text" name="search" placeholder="Search orders..."
                value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>"
                style="padding:6px 10px;border-radius:5px;border:1px solid #ccc;min-width:220px;">
            <button type="submit" class="btn btn-primary">Search</button>
            <a href="admin_orders.php" class="btn btn-secondary">Reset</a>
        </form>
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>User</th>
                    <th>Date</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Search logic
                $search = isset($_GET['search']) ? trim($_GET['search']) : '';
                if ($search !== '') {
                    $searchSql = $conn->real_escape_string($search);
                    $orders = $conn->query("SELECT o.*, u.username FROM orders o LEFT JOIN users u ON o.user_id = u.id WHERE o.id LIKE '%$searchSql%' OR u.username LIKE '%$searchSql%' ORDER BY o.id DESC");
                }
                ?>
                <?php while ($row = $orders->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo htmlspecialchars($row['username'] ?? 'Guest'); ?></td>
                        <td><?php echo $row['order_date']; ?></td>
                        <td>₱<?php echo number_format($row['total_amount'], 2); ?></td>
                        <td><?php echo htmlspecialchars($row['status'] ?? ''); ?></td>
                        <td>
                            <a href="admin_view_order.php?id=<?php echo $row['id']; ?>" class="add-btn"
                                style="background:#007bff;">View</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>

</html>