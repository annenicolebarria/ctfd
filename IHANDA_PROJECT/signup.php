<?php
session_start();
header('Content-Type: application/json');
require 'config.php';

// Get inputs
$username = trim($_POST['username'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$confirm = $_POST['confirm_password'] ?? '';

// Validation
if (!$username || !$email || !$password || !$confirm) {
    echo json_encode(["success" => false, "message" => "All fields are required"]);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(["success" => false, "message" => "Invalid email format"]);
    exit;
}

if (!preg_match('/^[a-zA-Z0-9_]{3,20}$/', $username)) {
    echo json_encode(["success" => false, "message" => "Username must be 3-20 characters (letters, numbers, underscore only)"]);
    exit;
}

if (strlen($password) < 8) {
    echo json_encode(["success" => false, "message" => "Password must be at least 8 characters"]);
    exit;
}

if ($password !== $confirm) {
    echo json_encode(["success" => false, "message" => "Passwords do not match"]);
    exit;
}

// Check duplicate
$stmt = $conn->prepare("SELECT id FROM users WHERE email = ? OR username = ?");
$stmt->bind_param("ss", $email, $username);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    echo json_encode(["success" => false, "message" => "Username or email already exists"]);
    $stmt->close();
    exit;
}
$stmt->close();

// Hash password
$hash = password_hash($password, PASSWORD_BCRYPT);

// Insert new user
$stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $username, $email, $hash);

if ($stmt->execute()) {
    $user_id = $conn->insert_id;

    $_SESSION['user_id'] = $user_id;
    $_SESSION['username'] = $username;
    $_SESSION['email'] = $email;

    echo json_encode([
        "success" => true,
        "message" => "Signup successful! Welcome to iHANDA!",
        "user" => [
            "id" => $user_id,
            "username" => $username,
            "email" => $email
        ]
    ]);
} else {
    echo json_encode(["success" => false, "message" => "Signup failed. Please try again later."]);
}

$stmt->close();
$conn->close();
?>