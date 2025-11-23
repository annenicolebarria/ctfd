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

$userId = isset($_GET['userId']) ? intval($_GET['userId']) : 0;

if ($userId <= 0) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Invalid user ID']);
    exit;
}

try {
    // Check if burial parameter is set to filter out Occupied lots
    $forBurial = isset($_GET['forBurial']) && $_GET['forBurial'] === 'true';
    // Check if exhumation parameter is set to filter for only Occupied lots
    $forExhumation = isset($_GET['forExhumation']) && $_GET['forExhumation'] === 'true';
    
    $sql = "
        SELECT 
            r.reservationId,
            r.lotId,
            r.clientName,
            r.area,
            r.block,
            r.rowNumber,
            r.lotNumber,
            r.status,
            l.status AS lotStatus,
            lt.typeName AS lotType,
            lt.price AS totalPrice,
            COALESCE(r.monthlyPayment, lt.monthlyPayment, 0) AS monthlyPayment,
            CONCAT(r.area, ', Block ', r.block, 
                CASE WHEN r.rowNumber IS NOT NULL AND r.rowNumber != '' THEN CONCAT(', Row ', r.rowNumber) ELSE '' END,
                CASE WHEN r.lotNumber IS NOT NULL AND r.lotNumber != '' THEN CONCAT(', Lot ', r.lotNumber) ELSE '' END
            ) AS lotDisplay
        FROM reservations r
        LEFT JOIN lot_types lt ON r.lotTypeId = lt.lotTypeId
        LEFT JOIN lots l ON r.lotId = l.lotId
        WHERE r.userId = ? 
        AND r.status IN ('Reserved', 'On Process', 'Reserved Slot', 'Paid', 'Occupied')
    ";
    
    // For burial, exclude Occupied lots (show only Reserved)
    if ($forBurial) {
        $sql .= " AND (l.status IS NULL OR l.status != 'Occupied')";
    }
    
    // For exhumation, show only Occupied lots
    if ($forExhumation) {
        $sql .= " AND l.status = 'Occupied'";
    }
    
    $sql .= " ORDER BY r.createdAt DESC";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $reservations = [];
    while ($row = $result->fetch_assoc()) {
        $reservations[] = [
            'reservationId' => $row['reservationId'],
            'lotId' => $row['lotId'],
            'clientName' => $row['clientName'],
            'lotDisplay' => $row['lotDisplay'],
            'area' => $row['area'],
            'block' => $row['block'],
            'rowNumber' => $row['rowNumber'],
            'lotNumber' => $row['lotNumber'],
            'status' => $row['status'],
            'lotStatus' => $row['lotStatus'], // Include lot status for filtering
            'lotType' => $row['lotType'],
            'totalPrice' => $row['totalPrice'],
            'monthlyPayment' => $row['monthlyPayment'],
            'display' => "Reservation #{$row['reservationId']} - {$row['lotDisplay']} ({$row['lotType']})"
        ];
    }
    $stmt->close();
    
    echo json_encode([
        'status' => 'success', 
        'data' => $reservations
    ]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}

$conn->close();
?>

