<?php
// cms.api/log_action.php
require_once __DIR__ . '/db_connect.php';
if (session_status() === PHP_SESSION_NONE)
    session_start();

/**
 * Audit log helper
 * @param string|int|null $userId
 * @param string $action  One of: LOGIN, CREATE, UPDATE, DELETE, PAYMENT
 * @param array|string $details  Array will be JSON-encoded
 */
function logAction($userId, $action, $details = '-')
{
    try {
        global $conn;

        // normalize
        $uid = $userId ?? ($_SESSION['user_id'] ?? 'guest');
        $act = strtoupper(trim($action));
        $desc = is_array($details) ? json_encode($details, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) : (string) $details;

        $stmt = $conn->prepare("INSERT INTO audit_logs (user_id, action, details, created_at) VALUES (?, ?, ?, NOW())");
        $stmt->bind_param("sss", $uid, $act, $desc);
        $stmt->execute();
        $stmt->close();
    } catch (\Throwable $e) {
        // Never block main flow because of logging
        // You can optionally error_log($e->getMessage());
    }
}
