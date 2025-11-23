<?php
require_once __DIR__ . '/db_connect.php';
header('Content-Type: application/json');

try {
    $sql = "
        (SELECT 
            'reservation' AS type,
            COALESCE(clientName, userId) AS name,
            CONCAT('New reservation request from ', COALESCE(clientName, userId)) AS message,
            createdAt AS date_created
        FROM reservations
        WHERE status = 'Pending')

        UNION ALL

        (SELECT 
            'payment' AS type,
            userId AS name,
            CONCAT('Payment confirmed from user ID ', userId) AS message,
            datePaid AS date_created
        FROM payments
        WHERE status = 'Confirmed')

        UNION ALL

        (SELECT 
            'maintenance' AS type,
            userId AS name,
            CONCAT('New maintenance request from user ID ', userId) AS message,
            created_at AS date_created
        FROM maintenancerequest
        WHERE status = 'Pending')

        ORDER BY date_created DESC
        LIMIT 5
    ";

    $result = $conn->query($sql);
    $alerts = [];

    while ($row = $result->fetch_assoc()) {
        $alerts[] = $row;
    }

    echo json_encode(['status' => 'success', 'data' => $alerts]);
} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}

$conn->close();
?>