<?php
require_once __DIR__ . '/db.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["status" => "error", "message" => "Invalid request."]);
    exit;
}

$id = intval($_POST['id'] ?? 0);
$fullname = trim($_POST['fullname'] ?? '');
$email = trim($_POST['email'] ?? '');
$username = trim($_POST['username'] ?? '');
$password = trim($_POST['password'] ?? '');
$lrn = trim($_POST['lrn'] ?? '');
$grade_level = trim($_POST['grade_level'] ?? '');
$section = trim($_POST['section'] ?? '');

if (!$id) {
    echo json_encode(["status" => "error", "message" => "Missing user ID."]);
    exit;
}

try {
    if (!empty($password)) {
        $hashed = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $pdo->prepare("
            UPDATE users 
            SET fullname=?, email=?, username=?, password=?, lrn=?, grade_level=?, section=?
            WHERE id=?
        ");
        $stmt->execute([$fullname, $email, $username, $hashed, $lrn, $grade_level, $section, $id]);
    } else {
        $stmt = $pdo->prepare("
            UPDATE users 
            SET fullname=?, email=?, username=?, lrn=?, grade_level=?, section=?
            WHERE id=?
        ");
        $stmt->execute([$fullname, $email, $username, $lrn, $grade_level, $section, $id]);
    }

    echo json_encode(["status" => "success", "message" => "✅ User updated successfully!"]);
} catch (PDOException $e) {
    echo json_encode(["status" => "error", "message" => "Database error: " . $e->getMessage()]);
}
?>