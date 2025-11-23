<?php
require_once '../config.php';
if (!isset($_SESSION['admin_id'])) {
    header('Location: admin_login.php');
    exit();
}
if (!isset($_GET['id'])) {
    header('Location: admin_products.php');
    exit();
}
$id = intval($_GET['id']);
// First, delete all order_items referencing this product
$stmt = $conn->prepare('DELETE FROM order_items WHERE product_id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();

// Then, delete the product itself
$stmt = $conn->prepare('DELETE FROM products WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();

header('Location: admin_products.php');
exit();
