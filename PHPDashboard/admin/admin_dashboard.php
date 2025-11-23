<?php
require_once '../config.php';
if (!isset($_SESSION['admin_id'])) {
    header('Location: admin_login.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../styles.css">
    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #4a90e2 0%, #357abd 100%);
            margin: 0;
        }

        .admin-dashboard-wrapper {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: calc(100vh - 80px);
            width: 100%;
        }

        .admin-dashboard-box {
            background: #fff;
            padding: 2.5rem 2.5rem;
            border-radius: 16px;
            box-shadow: 0 4px 24px rgba(0, 0, 0, 0.10);
            max-width: 500px;
            width: 100%;
            margin: 0 auto;
            text-align: center;
        }

        .admin-nav {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            justify-content: center;
            margin-bottom: 1.5rem;
        }

        .admin-nav .btn {
            min-width: 150px;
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
    <div class="admin-dashboard-wrapper">
        <div class="admin-dashboard-box">
            <p>Welcome, Admin! Use the navigation above to manage products, categories, and orders.</p>
        </div>
    </div>
</body>

</html>