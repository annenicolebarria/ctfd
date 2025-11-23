<?php
header('Content-Type: application/json');
require_once __DIR__ . '/db_connect.php';
require_once __DIR__ . '/auth_helper.php';

// ✅ Require admin or secretary access
requireAdminOrSecretary('../frontend/auth/login/login.php');

try {
    // Fetch logs with user info
    $sql = "
    SELECT 
        a.id,
        a.user_id,
        CONCAT(u.firstName, ' ', u.lastName) AS user_name,
        a.action,
        a.details,
        a.created_at
    FROM audit_logs a
    LEFT JOIN user u ON a.user_id = u.userId
    ORDER BY a.created_at DESC
";


    $result = $conn->query($sql);

    $logs = [];
    $now = new DateTime();
    
    while ($row = $result->fetch_assoc()) {
        // Calculate time ago
        $createdAt = new DateTime($row['created_at']);
        $interval = $now->diff($createdAt);
        
        $timeAgo = '';
        if ($interval->days > 0) {
            $timeAgo = $interval->days . ' day' . ($interval->days > 1 ? 's' : '') . ' ago';
        } elseif ($interval->h > 0) {
            $timeAgo = $interval->h . ' hour' . ($interval->h > 1 ? 's' : '') . ' ago';
        } elseif ($interval->i > 0) {
            $timeAgo = $interval->i . ' minute' . ($interval->i > 1 ? 's' : '') . ' ago';
        } else {
            $timeAgo = 'Just now';
        }
        
        // Parse action and details for module/actionType
        $action = $row['action'] ?? '';
        $details = $row['details'] ?? '';
        
        // Try to extract module from action (format: "MODULE:ACTION" or just "ACTION")
        $actionParts = explode(':', $action);
        $actionType = count($actionParts) > 1 ? $actionParts[1] : $action;
        $module = count($actionParts) > 1 ? $actionParts[0] : 'System';
        
        $logs[] = [
            'id' => $row['id'],
            'user_id' => $row['user_id'],
            'user_name' => $row['user_name'] ?: 'Unknown',
            'action' => $action,
            'actionType' => $actionType,
            'module' => $module,
            'details' => $details,
            'description' => $details ?: $action,
            'created_at' => $row['created_at'],
            'timeAgo' => $timeAgo
        ];
    }

    // Return in format expected by dashboard (recentActivities)
    echo json_encode([
        'success' => true,
        'data' => $logs,
        'recentActivities' => array_slice($logs, 0, 10) // Get most recent 10
    ]);
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error fetching audit logs: ' . $e->getMessage()
    ]);
}
?>