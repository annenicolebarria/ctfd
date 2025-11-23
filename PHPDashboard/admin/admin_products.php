<?php
require_once '../config.php';
if (!isset($_SESSION['admin_id'])) {
    header('Location: admin_login.php');
    exit();
}
// Fetch products (default)
$products = $conn->query('SELECT * FROM products ORDER BY category, name');

// If search is set and not empty, filter products
if (isset($_GET['search'])) {
    $search = trim($_GET['search']);
    if ($search !== '') {
        $searchSql = $conn->real_escape_string($search);
        $products = $conn->query("SELECT * FROM products WHERE name LIKE '%$searchSql%' OR category LIKE '%$searchSql%' OR description LIKE '%$searchSql%' ORDER BY id DESC");
    } else {
        // If search is empty string, show all products (reset to default)
        $products = $conn->query('SELECT * FROM products ORDER BY category, name');
    }
}
$categories = [];
$catres = $conn->query("SELECT name FROM categories ORDER BY name");
while ($row = $catres->fetch_assoc()) {
    $categories[] = $row['name'];
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Manage Products</title>
    <link rel="stylesheet" href="../styles.css">
    <style>
        .admin-table {
            width: 100%;
            max-width: 1300px;
            min-width: 900px;
            border-collapse: collapse;
            margin-bottom: 2rem;
            background: #fff;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
            border-radius: 10px;
            overflow: visible;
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

        .admin-actions {
            display: flex;
            gap: 0.5rem;
            justify-content: center;
        }

        .admin-actions .btn {
            min-width: 70px;
            padding: 0.4rem 1rem;
            font-size: 0.95rem;
        }

        .add-btn {
            background: var(--secondary-color);
            color: #fff;
            padding: 0.5rem 1.2rem;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 600;
            margin-bottom: 1.2rem;
            display: inline-block;
            transition: background 0.2s;
        }

        .add-btn:hover {
            background: var(--secondary-dark);
        }

        .wide-container {
            width: 100%;
            max-width: 1300px;
            margin: 40px auto;
            background: #fff;
            padding: 2rem 2.5rem;
            border-radius: 14px;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
            overflow-x: unset;
        }
    </style>
</head>

<body style="background: #fff;">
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
    <div class="wide-container">
        <h2 style="margin-bottom:1.5rem;">Manage Products</h2>
        <form method="get" action="admin_products.php"
            style="display:flex;gap:10px;align-items:center;margin-bottom:1rem;">
            <div style="position:relative;display:flex;align-items:center;">
                <input type="text" id="searchInput" name="search" placeholder="Search products..."
                    value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>"
                    style="padding:6px 32px 6px 10px;border-radius:5px;border:1px solid #ccc;min-width:220px;">
                <button type="button" id="clearSearchBtn" title="Clear"
                    style="position:absolute; right:4px; background:none; border:none; cursor:pointer; font-size:1.2rem; color:#888; display:<?php echo (isset($_GET['search']) && $_GET['search'] !== '') ? 'block' : 'none'; ?>;">&times;</button>
            </div>
            <button type="submit" class="btn btn-primary">Search</button>
        </form>
        <script>
            // Show/hide clear button
            var searchInput = document.getElementById('searchInput');
            var clearBtn = document.getElementById(clearSearchBtn');
            if (searchInput && clearBtn) {
                searchInput.addEventListener('input', function () {
                    clearBtn.style.display = this.value ? 'block' : 'none';
                });
                clearBtn.addEventListener('click', function () {
                    searchInput.value = '';
                    clearBtn.style.display = 'none';
                    searchInput.form.submit();
                });
            }
        </script>
        <a href="admin_add_product.php" class="add-btn">+ Add Product</a>
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Description</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Image</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Search logic handled above
                ?>
                <?php while ($row = $products->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo htmlspecialchars($row['name']); ?></td>
                        <td><?php echo htmlspecialchars($row['category']); ?></td>
                        <td><?php echo htmlspecialchars($row['description']); ?></td>
                        <td>₱<?php echo number_format($row['price'], 2); ?></td>
                        <td>
                            <?php
                            if ($row['stock'] == 0) {
                                echo '<span style="color:red;font-weight:bold;">Out of Stock</span>';
                            } else {
                                echo $row['stock'];
                            }
                            ?>
                        </td>
                        <td>
                            <?php
                            $imgName = trim($row['image']);
                            $imgWebPath = '../img/' . $imgName;
                            if ($imgName && file_exists(__DIR__ . '/../img/' . $imgName)) {
                                echo '<img src="' . $imgWebPath . '" style="max-width:60px;max-height:60px;" title="' . htmlspecialchars($imgName) . '">';
                            } else {
                                echo '<img src="../img/placeholder.png" style="max-width:60px;max-height:60px;opacity:0.5;" title="' . htmlspecialchars($imgName) . '">';
                            }
                            ?>
                        </td>
                        <td>
                            <div class="admin-actions">
                                <a href="admin_edit_product.php?id=<?php echo $row['id']; ?>"
                                    class="btn btn-primary">Edit</a>
                                <a href="admin_delete_product.php?id=<?php echo $row['id']; ?>" class="btn btn-danger"
                                    onclick="return confirm('Delete this product?');">Delete</a>
                            </div>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>

</html>