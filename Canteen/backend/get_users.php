<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// ✅ Load your PDO connection
require_once __DIR__ . '/db.php';

header('Content-Type: application/json');

try {
    // ✅ Fetch all users
    $stmt = $pdo->query("SELECT id, fullname, username, email, grade_level, section, status FROM users ORDER BY created_at DESC");
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($users);
} catch (PDOException $e) {
    echo json_encode(["error" => $e->getMessage()]);
}
?>