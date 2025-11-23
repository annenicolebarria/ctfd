<?php
include 'db.php';
header('Content-Type: application/json');
session_start();

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

$stmt = $conn->prepare("SELECT id, username, password FROM users WHERE username=?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    if (password_verify($password, $row['password'])) {
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['username'] = $row['username'];
        echo json_encode(['status' => 'success', 'username' => $row['username']]);
        exit;
    }
}
echo json_encode(['status' => 'error', 'message' => 'Invalid credentials']);
?>