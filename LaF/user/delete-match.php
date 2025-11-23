<?php
// delete-match.php
require_once '../config/config.php';
require_once '../config/database.php';
require_once '../includes/session.php';

header('Content-Type: application/json');
requireLogin();

if (!isset($_POST['match_id'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'msg' => 'Invalid request.']);
    exit;
}

$matchId = (int)$_POST['match_id'];

$database = new Database();
$conn = $database->getConnection();

try {
    // Only allow delete if status is completed
    $stmt = $conn->prepare('SELECT status FROM matches WHERE match_id = :match_id');
    $stmt->execute([':match_id' => $matchId]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$row || $row['status'] !== 'completed') {
        echo json_encode(['success' => false, 'msg' => 'Only completed matches can be deleted.']);
        exit;
    }
    $stmt = $conn->prepare('DELETE FROM matches WHERE match_id = :match_id');
    $stmt->execute([':match_id' => $matchId]);
    echo json_encode(['success' => true]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'msg' => 'DB error', 'error' => $e->getMessage()]);
}
