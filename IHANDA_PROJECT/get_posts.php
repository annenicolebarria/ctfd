<?php
session_start();
include 'config.php';

header('Content-Type: application/json');

$user_id = $_SESSION['user_id'] ?? null;

$sql = "SELECT p.id, p.user_id, p.content, p.image, p.created_at, u.username, u.email 
        FROM posts p 
        JOIN users u ON p.user_id = u.id 
        ORDER BY p.created_at DESC";

$result = $conn->query($sql);
$posts = [];

while ($row = $result->fetch_assoc()) {
    $post_id = $row['id'];

    // count likes for this post
    $likeCountResult = $conn->query("SELECT COUNT(*) as cnt FROM likes WHERE post_id = $post_id");
    $likeCount = $likeCountResult->fetch_assoc()['cnt'];

    // check if current user liked this post
    $userLiked = false;
    if ($user_id) {
        $checkLikeResult = $conn->query("SELECT 1 FROM likes WHERE post_id = $post_id AND user_id = $user_id LIMIT 1");
        if ($checkLikeResult->num_rows > 0) {
            $userLiked = true;
        }
    }

    $posts[] = [
        'id' => $post_id,
        'user_id' => $row['user_id'],
        'username' => $row['username'],
        'email' => $row['email'],
        'content' => $row['content'],
        'image' => $row['image'],
        'likes' => (int) $likeCount,
        'created_at' => $row['created_at'],
        'is_owner' => $user_id && $user_id == $row['user_id'],
        'user_liked' => $userLiked
    ];
}

echo json_encode(['success' => true, 'posts' => $posts]);
