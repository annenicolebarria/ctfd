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

$reservationId = isset($_GET['reservationId']) ? intval($_GET['reservationId']) : 0;

if ($reservationId <= 0) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Invalid reservation ID']);
    exit;
}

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
            lt.price AS totalPrice,
            COALESCE(r.monthlyPayment, lt.monthlyPayment, 0) AS monthlyPayment
        FROM reservations r
        LEFT JOIN lot_types lt ON r.lotTypeId = lt.lotTypeId
        WHERE r.reservationId = ?
    ";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $reservationId);
    $stmt->execute();
    $result = $stmt->get_result();
    $reservation = $result->fetch_assoc();
    $stmt->close();
    
    if ($reservation) {
        echo json_encode([
            'status' => 'success', 
            'data' => $reservation
        ]);
    } else {
        http_response_code(404);
        echo json_encode(['status' => 'error', 'message' => 'Reservation not found']);
    }
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}

$conn->close();
?>

