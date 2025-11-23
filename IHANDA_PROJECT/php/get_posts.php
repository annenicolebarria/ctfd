<?php
include 'db.php';
header('Content-Type: application/json');

// Fetch posts with user info
$sql = "SELECT posts.*, users.username, users.email 
        FROM posts 
        JOIN users ON posts.user_id = users.id 
        ORDER BY posts.created_at DESC";

$result = $conn->query($sql);

$posts = [];

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $posts[] = $row;
    }
} else {
    // Optional: return an error message if query fails
    echo json_encode(['status' => 'error', 'message' => $conn->error]);
    exit;
}

echo json_encode($posts);
