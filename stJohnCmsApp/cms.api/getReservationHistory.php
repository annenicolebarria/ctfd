<?php
require_once "db_connect.php";
session_start();

header('Content-Type: application/json');
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

try {
    // ✅ Fetch only cancelled / archived / deleted / rejected reservations
    $sql = "
        SELECT 
            r.reservationId,
            r.clientName,
            r.area,
            r.block,
            r.lotNumber,
            r.lotTypeId,
            r.status,
            r.updatedAt
        FROM reservations r
        WHERE LOWER(TRIM(r.status)) IN ('cancelled', 'archived', 'deleted', 'rejected')
        ORDER BY r.updatedAt DESC
    ";

    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $result = $stmt->get_result();

    $data = [];
    while ($row = $result->fetch_assoc()) {
        $data[] = [
            'reservationId' => $row['reservationId'],
            'clientName' => $row['clientName'] ?? 'N/A',
            'area' => $row['area'] ?? 'N/A',
            'block' => $row['block'] ?? 'N/A',
            'lotNumber' => $row['lotNumber'] ?? 'N/A',
            'lotTypeId' => $row['lotTypeId'] ?? 'N/A',
            'status' => ucfirst($row['status']),
            'updatedOn' => $row['updatedAt'] ? date('M d, Y', strtotime($row['updatedAt'])) : 'N/A'
        ];
    }

    echo json_encode([
        'status' => 'success',
        'data' => $data
    ]);

    $stmt->close();
    $conn->close();
} catch (Exception $e) {
    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage()
    ]);
}
?>