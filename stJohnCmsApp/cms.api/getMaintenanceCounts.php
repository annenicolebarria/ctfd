<?php
require_once "db_connect.php";
header("Content-Type: application/json");

try {
    $sql = "
        SELECT 
            SUM(status = 'Pending') AS pending,
            SUM(status = 'In Progress') AS in_progress,
            SUM(status = 'Completed') AS completed,
            SUM(status = 'Cancelled') AS cancelled
        FROM maintenancerequest
    ";
    $result = $conn->query($sql);
    $counts = $result->fetch_assoc();

    echo json_encode([
        "success" => true,
        "data" => [
            "pending" => (int) $counts['pending'],
            "in_progress" => (int) $counts['in_progress'],
            "completed" => (int) $counts['completed'],
            "cancelled" => (int) $counts['cancelled']
        ]
    ]);
} catch (Exception $e) {
    echo json_encode(["success" => false, "message" => $e->getMessage()]);
}
