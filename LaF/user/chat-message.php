<?php
// user/chat-message.php
// Handles sending and retrieving chat messages for a match
session_start();
require_once '../config/database.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Not logged in']);
    exit;
}


// Use correct DB connection
$database = new Database();
$pdo = $database->getConnection();

$action = $_POST['action'] ?? '';
$match_id = intval($_POST['match_id'] ?? 0);

if (!$match_id) {
    echo json_encode(['error' => 'Invalid match ID']);
    exit;
}

// Ensure user is part of the match (check via lost_items/found_items)
$stmt = $pdo->prepare('
    SELECT m.* FROM matches m
    JOIN lost_items l ON m.lost_item_id = l.item_id
    JOIN found_items f ON m.found_item_id = f.item_id
    WHERE m.match_id = ? AND (l.user_id = ? OR f.user_id = ?)
');
$stmt->execute([$match_id, $_SESSION['user_id'], $_SESSION['user_id']]);
$match = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$match) {
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

// Create chat_messages table if not exists (for demo, production should use migrations)
$pdo->exec("CREATE TABLE IF NOT EXISTS chat_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    match_id INT NOT NULL,
    user_id INT NOT NULL,
    message TEXT NOT NULL,
    sent_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (match_id) REFERENCES matches(match_id),
    FOREIGN KEY (user_id) REFERENCES users(user_id)
)");


if ($action === 'send') {
    $msg = trim($_POST['message'] ?? '');
    if ($msg === '') {
        echo json_encode(['error' => 'Empty message']);
        exit;
    }
    try {
        $stmt = $pdo->prepare('INSERT INTO chat_messages (match_id, user_id, message) VALUES (?, ?, ?)');
        $stmt->execute([$match_id, $_SESSION['user_id'], $msg]);
        echo json_encode(['success' => true]);
    } catch (Exception $e) {
        echo json_encode(['error' => 'DB error', 'details' => $e->getMessage()]);
    }
    exit;
} elseif ($action === 'fetch') {
    try {
        $stmt = $pdo->prepare('SELECT m.*, u.first_name, u.last_name FROM chat_messages m JOIN users u ON m.user_id = u.user_id WHERE m.match_id = ? ORDER BY m.sent_at ASC, m.id ASC');
        $stmt->execute([$match_id]);
        $messages = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode(['messages' => $messages]);
    } catch (Exception $e) {
        echo json_encode(['error' => 'DB error', 'details' => $e->getMessage()]);
    }
    exit;
}

echo json_encode(['error' => 'Invalid action']);
