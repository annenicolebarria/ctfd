<?php
// AJAX handler for pinging a match
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/session.php';

requireLogin();

if (!isset($_POST['match_id']) || !isset($_POST['role'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'msg' => 'Invalid request.']);
    exit;
}

$matchId = (int)$_POST['match_id'];
$role = $_POST['role']; // 'lost' or 'found'


$database = new Database();
$conn = $database->getConnection();

// Ensure columns exist (fallback for legacy DBs)
try {
    $conn->exec("ALTER TABLE matches ADD COLUMN IF NOT EXISTS pinged_by_lost TINYINT(1) DEFAULT 0");
    $conn->exec("ALTER TABLE matches ADD COLUMN IF NOT EXISTS pinged_by_found TINYINT(1) DEFAULT 0");
} catch (Exception $e) {
    // Ignore if columns already exist or MySQL version doesn't support IF NOT EXISTS
}

try {
    if ($role === 'lost') {
        $sql = "UPDATE matches SET pinged_by_lost = 1 WHERE match_id = :match_id";
    } else {
        $sql = "UPDATE matches SET pinged_by_found = 1 WHERE match_id = :match_id";
    }
    $stmt = $conn->prepare($sql);
    $stmt->execute([':match_id' => $matchId]);
    echo json_encode(['success' => true]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'msg' => 'DB error',
        'error' => $e->getMessage(),
        'post' => $_POST
    ]);
}
?>
