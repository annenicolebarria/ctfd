<?php
session_start();
header('Content-Type: application/json');

$response = ['success' => false, 'message' => ''];


if (!isset($_SESSION['user_id'])) {
    $response['message'] = 'Please login first';
    echo json_encode($response);
    exit;
}


if (!isset($_POST['post_id'], $_POST['content'])) {
    $response['message'] = 'Missing data';
    echo json_encode($response);
    exit;
}

$post_id = intval($_POST['post_id']);
$content = trim($_POST['content']);
$user_id = $_SESSION['user_id'];

if ($content === '') {
    $response['message'] = 'Comment cannot be empty';
    echo json_encode($response);
    exit;
}

// Connect to database
$conn = new mysqli('localhost', 'root', '', 'ihanda_db');
if ($conn->connect_error) {
    $response['message'] = 'Database connection failed: ' . $conn->connect_error;
    echo json_encode($response);
    exit;
}

// Insert comment
$stmt = $conn->prepare("INSERT INTO comments (post_id, user_id, content) VALUES (?, ?, ?)");
$stmt->bind_param("iis", $post_id, $user_id, $content);

if ($stmt->execute()) {
    $response['success'] = true;
    $response['message'] = 'Comment added!';
} else {
    $response['message'] = 'Failed to add comment: ' . $stmt->error;
}

$stmt->close();
$conn->close();

echo json_encode($response);
?>