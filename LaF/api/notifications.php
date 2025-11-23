<?php
/**
 * Notifications API
 * PLMUN Lost and Found Platform
 */

header('Content-Type: application/json');

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';

if (!isLoggedIn()) {
    echo json_encode(['error' => 'Unauthorized']);
    exit();
}

$database = new Database();
$conn = $database->getConnection();
$userId = getCurrentUserId();

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    try {
        $sql = "SELECT * FROM notifications 
                WHERE user_id = :user_id AND is_read = 0 
                ORDER BY created_at DESC LIMIT 5";

        $stmt = $conn->prepare($sql);
        $stmt->execute([':user_id' => $userId]);
        $notifications = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $result = [
            'count' => count($notifications),
            'notifications' => []
        ];

        foreach ($notifications as $notif) {
            $icon = 'bell';
            switch ($notif['type']) {
                case 'match_found':
                    $icon = 'link';
                    break;
                case 'item_claimed':
                    $icon = 'check-circle';
                    break;
                case 'status_update':
                    $icon = 'info-circle';
                    break;
            }

            $result['notifications'][] = [
                'id' => $notif['notification_id'],
                'title' => $notif['title'],
                'message' => $notif['message'],
                'icon' => $icon,
                'time' => timeAgo($notif['created_at'])
            ];
        }

        echo json_encode($result);

    } catch (Exception $e) {
        echo json_encode(['error' => 'Database error', 'count' => 0]);
        error_log("Notifications error: " . $e->getMessage());
    }

} elseif ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['mark_read'])) {
    try {
        $notifId = intval($_POST['notification_id']);

        $sql = "UPDATE notifications SET is_read = 1 
                WHERE notification_id = :notif_id AND user_id = :user_id";

        $stmt = $conn->prepare($sql);
        $stmt->execute([
            ':notif_id' => $notifId,
            ':user_id' => $userId
        ]);

        echo json_encode(['success' => true]);

    } catch (Exception $e) {
        echo json_encode(['error' => 'Update failed']);
        error_log("Mark read error: " . $e->getMessage());
    }
} else {
    echo json_encode(['error' => 'Invalid request']);
}
?>