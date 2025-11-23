<?php
session_start();
include 'config.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["success" => false, "message" => "Not logged in"]);
    exit;
}

$user_id = $_SESSION['user_id'];
$post_id = intval($_POST['post_id']);

// check if already liked
$check = $conn->query("SELECT id FROM likes WHERE post_id = $post_id AND user_id = $user_id");

if ($check->num_rows > 0) {
    // unlike
    $conn->query("DELETE FROM likes WHERE post_id = $post_id AND user_id = $user_id");
    $liked = false;
} else {
    // like
    $conn->query("INSERT INTO likes (post_id, user_id) VALUES ($post_id, $user_id)");
    $liked = true;
}

// new count
$countRes = $conn->query("SELECT COUNT(*) as cnt FROM likes WHERE post_id = $post_id");
$count = $countRes->fetch_assoc()['cnt'];

echo json_encode([
    "success" => true,
    "liked" => $liked,
    "likes" => (int) $count
]);
