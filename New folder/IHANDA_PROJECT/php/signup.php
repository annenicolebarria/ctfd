<?php
include 'db.php';
header('Content-Type: application/json');
session_start();

$username = $_POST['newUsername'] ?? '';
$email = $_POST['email'] ?? '';
$password = $_POST['newPassword'] ?? '';

if (!$username || !$email || !$password) {
    echo json_encode(['status' => 'error', 'message' => 'All fields are required']);
    exit;
}

$hashed = password_hash($password, PASSWORD_DEFAULT);

$stmt = $conn->prepare("INSERT INTO users (username,email,password) VALUES (?,?,?)");
$stmt->bind_param("sss", $username, $email, $hashed);

if ($stmt->execute()) {
    echo json_encode(['status' => 'success']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Username or email already exists']);
}
?>