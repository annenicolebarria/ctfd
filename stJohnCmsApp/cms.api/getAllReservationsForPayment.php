<?php
session_start();
header('Content-Type: application/json');
require_once __DIR__ . '/db_connect.php';
require_once __DIR__ . '/auth_helper.php';

// Only admin and secretary can access
if (!isAdminOrSecretary()) {
    http_response_code(403);
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit;
}

$search = isset($_GET['search']) ? trim($_GET['search']) : '';

try {
    $sql = "
        SELECT 
            r.reservationId,
            r.clientName,
            r.area,
            r.block,
            r.rowNumber,
            r.lotNumber,
            r.status,
            lt.typeName AS lotType,
            lt.price AS lotPrice,
            CONCAT(r.area, ', Block ', r.block, ', Row ', r.rowNumber, ', Lot ', r.lotNumber) AS lotDisplay
        FROM reservations r
        LEFT JOIN lot_types lt ON r.lotTypeId = lt.lotTypeId
        WHERE r.status IN ('Reserved', 'On Process', 'Reserved Slot', 'Paid')
    ";
    
    $params = [];
    $types = '';
    
    if (!empty($search)) {
        $sql .= " AND (r.clientName LIKE ? OR r.area LIKE ? OR r.block LIKE ? OR r.lotNumber LIKE ? OR r.reservationId LIKE ?)";
        $searchTerm = "%{$search}%";
        $params = [$searchTerm, $searchTerm, $searchTerm, $searchTerm, $searchTerm];
        $types = 'sssss';
    }
    
    $sql .= " ORDER BY r.createdAt DESC LIMIT 100";
    
    $stmt = $conn->prepare($sql);
    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $result = $stmt->get_result();
    
    $reservations = [];
    while ($row = $result->fetch_assoc()) {
        $reservations[] = [
            'reservationId' => $row['reservationId'],
            'display' => "Reservation #{$row['reservationId']} - {$row['clientName']} ({$row['lotDisplay']})",
            'clientName' => $row['clientName'],
            'lotDisplay' => $row['lotDisplay'],
            'status' => $row['status']
        ];
    }
    $stmt->close();
    
    echo json_encode(['status' => 'success', 'data' => $reservations]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}

$conn->close();
?>

