<?php
require_once '../config.php';
if (!isset($_SESSION['admin_id'])) {
    header('Location: admin_login.php');
    exit();
}
// Ensure categories table exists
$conn->query("CREATE TABLE IF NOT EXISTS categories (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100) UNIQUE NOT NULL)");
// Handle add category
if (isset($_POST['add_category'])) {
    $newCategory = trim($_POST['category']);
    if ($newCategory !== '') {
        // Check if category already exists
        $stmt = $conn->prepare('SELECT COUNT(*) FROM categories WHERE name = ?');
        $stmt->bind_param('s', $newCategory);
        $stmt->execute();
        $stmt->bind_result($count);
        $stmt->fetch();
        $stmt->close();
        if ($count == 0) {
            $ins = $conn->prepare('INSERT INTO categories (name) VALUES (?)');
            $ins->bind_param('s', $newCategory);
            $ins->execute();
            $ins->close();
        }
    }
    header('Location: admin_categories.php');
    exit();
}
// Handle delete category
if (isset($_GET['delete'])) {
    $category = $_GET['delete'];
    // Optional: Delete all products in this category
    $stmt = $conn->prepare('DELETE FROM products WHERE category = ?');
    $stmt->bind_param('s', $category);
    $stmt->execute();
    $stmt->close();
    // Delete the category itself
    $stmt2 = $conn->prepare('DELETE FROM categories WHERE name = ?');
    $stmt2->bind_param('s', $category);
    $stmt2->execute();
    $stmt2->close();
    header('Location: admin_categories.php');
    exit();
}
// Fetch categories
$categories = $conn->query("SELECT name FROM categories ORDER BY name");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Manage Categories</title>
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
        <h2>Manage Categories</h2>
        <div
            style="width:100%;display:flex;flex-direction:row;align-items:flex-start;justify-content:space-between;margin-bottom:1.5rem;gap:1rem;">
            <form method="POST" style="display:flex;gap:1rem;">
                <input type="text" name="category" placeholder="New Category" required style="flex:1;padding:0.5rem;">
                <button type="submit" name="add_category" class="add-btn">Add Category</button>
            </form>
        </div>
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Category</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Search logic
                // ...existing code...
                ?>
                <?php while ($row = $categories->fetch_assoc()): ?>
                    <?php if (trim($row['name']) !== ''): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['name']); ?></td>
                            <td>
                                <a href="admin_categories.php?delete=<?php echo urlencode($row['name']); ?>" class="add-btn"
                                    style="background:#dc3545;" onclick="return confirm('Delete this category?');">Delete</a>
                            </td>
                        </tr>
                    <?php endif; ?>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>

</html>