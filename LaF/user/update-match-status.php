<?php
// update-match-status.php
require_once '../config/config.php';
require_once '../config/database.php';
require_once '../includes/session.php';

header('Content-Type: application/json');
requireLogin();

if (!isset($_POST['match_id']) || !isset($_POST['status'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'msg' => 'Invalid request.']);
    exit;
}

$matchId = (int)$_POST['match_id'];
$status = $_POST['status'];

$allowed = ['pending', 'approved', 'rejected', 'claimed', 'completed'];
if (!in_array($status, $allowed)) {
    echo json_encode(['success' => false, 'msg' => 'Invalid status.']);
    exit;
}

$database = new Database();
$conn = $database->getConnection();

try {
    $stmt = $conn->prepare('UPDATE matches SET status = :status WHERE match_id = :match_id');
    $stmt->execute([':status' => $status, ':match_id' => $matchId]);
    echo json_encode(['success' => true]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'msg' => 'DB error', 'error' => $e->getMessage()]);
}
