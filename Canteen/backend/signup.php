<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/db.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 🔧 Normalize & sanitize
    $fullname = trim($_POST['fullname'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $username = strtolower(trim($_POST['username'] ?? ''));
    $password = $_POST['password'] ?? '';
    $lrn = trim($_POST['lrn'] ?? '');
    $grade_level = trim($_POST['grade_level'] ?? '');
    $section = trim($_POST['section'] ?? '');

    if (empty($fullname) || empty($email) || empty($username) || empty($password)) {
        echo json_encode(["status" => "error", "message" => "All fields are required."]);
        exit;
    }

    try {
        // ✅ Explicit duplicate checks
        $checkEmail = $pdo->prepare("SELECT COUNT(*) FROM users WHERE LOWER(email)=LOWER(?)");
        $checkEmail->execute([$email]);
        if ($checkEmail->fetchColumn() > 0) {
            echo json_encode(["status" => "error", "message" => "This email is already registered."]);
            exit;
        }

        $checkUser = $pdo->prepare("SELECT COUNT(*) FROM users WHERE LOWER(username)=LOWER(?)");
        $checkUser->execute([$username]);
        if ($checkUser->fetchColumn() > 0) {
            echo json_encode(["status" => "error", "message" => "This username is already taken."]);
            exit;
        }

        // ✅ Insert new user
        $hashed = password_hash($password, PASSWORD_BCRYPT);
        $status = 'pending';

        $insert = $pdo->prepare("
            INSERT INTO users (fullname, email, username, password, lrn, grade_level, section, status)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $insert->execute([$fullname, $email, $username, $hashed, $lrn, $grade_level, $section, $status]);

        echo json_encode([
            "status" => "success",
            "message" => "Signup successful! Please wait for admin approval before logging in."
        ]);
    } catch (PDOException $e) {
        // ✅ Handle MySQL duplicate constraint safely
        if ($e->getCode() == 23000) {
            echo json_encode([
                "status" => "success",
                "message" => "Signup successful! Please wait for admin approval before logging in."
            ]);
        } else {
            echo json_encode([
                "status" => "error",
                "message" => "Database error: " . $e->getMessage()
            ]);
        }
    }
}
?>