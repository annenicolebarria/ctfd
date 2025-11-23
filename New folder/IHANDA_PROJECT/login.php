<?php
session_start();
header('Content-Type: application/json');
require 'config.php';

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

if (!$username || !$password) {
    echo json_encode(["success" => false, "message" => "Please fill in all fields"]);
    exit;
}

// Find user by username or email
$stmt = $conn->prepare("SELECT id, username, email, password FROM users WHERE username = ? OR email = ? LIMIT 1");
$stmt->bind_param("ss", $username, $username);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if ($user && password_verify($password, $user['password'])) {
    // Set session variables
    $_SESSION['user'] = [
        "id" => $user['id'],
        "username" => $user['username'],
        "email" => $user['email']
    ];

    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['email'] = $user['email'];

    echo json_encode(["success" => true, "message" => "Login successful", "user" => $_SESSION['user']]);
} else {
    echo json_encode(["success" => false, "message" => "Invalid username or password"]);
}
$stmt->close();
?>