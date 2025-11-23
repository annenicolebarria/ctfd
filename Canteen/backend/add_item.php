<?php
require 'db.php';
header("Content-Type: application/json");

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request']);
    exit;
}

$name = trim($_POST['name'] ?? '');
$price = trim($_POST['price'] ?? '');
$category = trim($_POST['category'] ?? '');

if ($name === '' || $price === '' || $category === '') {
    echo json_encode(['status' => 'error', 'message' => 'All fields required']);
    exit;
}

$imagePath = null;
if (!empty($_FILES['image']['name'])) {
    $uploadDir = '../uploads/';
    if (!is_dir($uploadDir))
        mkdir($uploadDir, 0777, true);
    $filename = time() . '_' . basename($_FILES['image']['name']);
    $target = $uploadDir . $filename;

    if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
        $imagePath = $filename;
    }
}

try {
    $stmt = $pdo->prepare("INSERT INTO menu_items (name, price, category, image) VALUES (?, ?, ?, ?)");
    $stmt->execute([$name, $price, $category, $imagePath]);

    echo json_encode(['status' => 'success', 'message' => 'Item added successfully']);
} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
