<?php
require_once "db_connect.php";
session_start();

/**
 * Write an audit log
 */
function logActivity($action, $details)
{
    global $conn;

    $userId = $_SESSION['user_id'] ?? null;

    // Encode array/object details to JSON
    if (is_array($details) || is_object($details)) {
        $details = json_encode($details, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    }

    $stmt = $conn->prepare("INSERT INTO audit_logs (user_id, action, details, created_at) VALUES (?, ?, ?, NOW())");
    $stmt->bind_param("iss", $userId, $action, $details);
    $stmt->execute();
    $stmt->close();
}
?>