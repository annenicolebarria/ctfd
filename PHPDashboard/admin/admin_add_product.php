<?php
require_once '../config.php';
if (!isset($_SESSION['admin_id'])) {
    header('Location: admin_login.php');
    exit();
}
$categories = [];
$catres = $conn->query("SELECT name FROM categories ORDER BY name");
while ($row = $catres->fetch_assoc()) {
    $categories[] = $row['name'];
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $category = $_POST['category'];
    $description = $_POST['description'];
    $price = floatval($_POST['price']);
    $stock = intval($_POST['stock']);
    $image = '';
    if (isset($_FILES['image_upload']) && $_FILES['image_upload']['error'] === UPLOAD_ERR_OK) {
        $tmp_name = $_FILES['image_upload']['tmp_name'];
        $filename = basename($_FILES['image_upload']['name']);
        $target = __DIR__ . '/../img/' . $filename;
        if (move_uploaded_file($tmp_name, $target)) {
            $image = $filename;
        }
    }
    $stmt = $conn->prepare('INSERT INTO products (name, category, description, price, stock, image) VALUES (?, ?, ?, ?, ?, ?)');
    $stmt->bind_param('sssdis', $name, $category, $description, $price, $stock, $image);
    $stmt->execute();
    header('Location: admin_products.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Add Product</title>
    <link rel="stylesheet" href="../styles.css">
    <link href="https://fonts.googleapis.com/css?family=Roboto:400,500,700&display=swap" rel="stylesheet">
    <style>
        body {
            background: #f0f4fa;
            min-height: 100vh;
            margin: 0;
            font-family: 'Roboto', Arial, Helvetica, sans-serif;
        }

        .form-box {
            width: 700px;
            font-family: 'Roboto', Arial, Helvetica, sans-serif;
            margin: 2.5rem auto;
            background: #fff;
            padding: 2.5rem 3.5rem 2rem 3.5rem;
            border-radius: 12px;
            box-shadow: 0 2px 16px rgba(0, 0, 0, 0.10);
            overflow: visible;
            box-sizing: border-box;
        }

        .form-box h2 {
            text-align: center;
            margin-bottom: 2rem;
            color: var(--primary-color, #2563eb);
            font-size: 2rem;
            font-weight: 700;
            font-family: 'Roboto', Arial, Helvetica, sans-serif;
        }

        .form-box label {
            font-weight: 500;
            color: #333;
            margin-bottom: 0.3rem;
            display: block;
            font-family: 'Roboto', Arial, Helvetica, sans-serif;
        }

        .form-box input[type="text"],
        .form-box input[type="number"],
        .form-box input[type="file"],
        .form-box select,
        .form-box textarea {
            width: 100%;
            padding: 0.55rem 0.7rem;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            font-size: 1rem;
            margin-top: 0.2rem;
            margin-bottom: 0.7rem;
            background: #f9fafb;
            transition: border 0.2s;
        }

        .form-box input[type="text"]:focus,
        .form-box input[type="number"]:focus,
        .form-box input[type="file"]:focus,
        .form-box select:focus,
        .form-box textarea:focus {
            border: 1.5px solid var(--primary-color, #2563eb);
            outline: none;
            background: #fff;
        }

        .form-box .add-btn {
            width: 100%;
            margin-bottom: 0.7rem;
            font-size: 1.08rem;
            padding: 0.7rem 0;
            border: none;
            border-radius: 6px;
            background: var(--primary-color, #2563eb);
            color: #fff;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s, box-shadow 0.2s;
            box-shadow: 0 1px 4px rgba(37, 99, 235, 0.08);
        }

        .form-box .add-btn:hover {
            background: #1746a2;
        }

        .form-box .add-btn[style*="background:#6c757d"] {
            background: #6c757d !important;
        }

        .form-box .add-btn[style*="background:#6c757d"]:hover {
            background: #495057 !important;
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
    <div class="form-box">
        <form method="POST" enctype="multipart/form-data" style="position:relative;">
            <a href="admin_products.php" title="Close"
                style="position:absolute;top:-10px;right:-10px;font-size:1.7rem;color:#888;text-decoration:none;font-weight:bold;z-index:2;transition:color 0.2s;"
                onmouseover="this.style.color='#e74c3c'" onmouseout="this.style.color='#888'">&times;</a>
            <h2 style="text-align:center;">Add Product</h2>
            <div>
                <label>Name</label>
                <input type="text" name="name" required>
            </div>
            <div>
                <label>Category</label>
                <select name="category" required>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo $cat; ?>"><?php echo $cat; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label>Description</label>
                <textarea name="description" required></textarea>
            </div>
            <div>
                <label>Price</label>
                <input type="number" name="price" step="0.01" min="0" required>
            </div>
            <div>
                <label>Stock</label>
                <input type="number" name="stock" min="0" required>
            </div>
            <div>
                <label>Upload Image</label>
                <input type="file" name="image_upload" accept="image/*">
            </div>
            <button type="submit" class="add-btn">Add Product</button>
        </form>
    </div>
</body>

</html>