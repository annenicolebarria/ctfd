<?php
// Helper to log audit actions
require_once 'db_connect.php';

function log_audit($user_id, $action, $details = null)
{
    global $conn;
    $stmt = $conn->prepare("INSERT INTO audit_logs (user_id, action, details) VALUES (?, ?, ?)");
    if (!$stmt) {
        error_log("Audit log prepare failed: " . $conn->error);
        return;
    }
    $stmt->bind_param("iss", $user_id, $action, $details);
    if (!$stmt->execute()) {
        error_log("Audit log execute failed: " . $stmt->error);
    }
    $stmt->close();
}

/**
 * Log user activity to audit_logs
 * @param string $action
 * @param mixed $details
 */
function logActivity($action, $details)
{
    global $conn;
    if (session_status() === PHP_SESSION_NONE)
        session_start();

    $userId = $_SESSION['user_id'] ?? null;

    if (is_array($details) || is_object($details)) {
        $details = json_encode($details, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }

    // Insert log
    if ($conn) {
        $stmt = $conn->prepare("INSERT INTO audit_logs (user_id, action, details) VALUES (?, ?, ?)");
        $stmt->bind_param("iss", $userId, $action, $details);
        $stmt->execute();
        $stmt->close();
    }
}
