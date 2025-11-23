<?php
require_once __DIR__ . '/includes/session.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';

// Log the logout if user is logged in
if (isset($_SESSION['user_id'])) {
    $database = new Database();
    $conn = $database->getConnection();
    logAudit($conn, $_SESSION['user_id'], 'logout', 'users', $_SESSION['user_id'], 'User logged out');
}

// Clear session
session_destroy();

// Redirect to login page
header('Location: login.php?logout=1');
exit();
?>