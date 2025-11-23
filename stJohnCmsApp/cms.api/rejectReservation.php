<?php
session_start();
header('Content-Type: application/json');
require 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$reservationID = intval($data['reservationID'] ?? 0);

if (!$reservationID) {
    echo json_encode(['status' => 'error', 'message' => 'Missing reservation ID']);
    exit;
}

try {
    $conn->begin_transaction();

    // Find the lot ID
    $stmt = $conn->prepare("SELECT lotId FROM reservations WHERE reservationId = ?");
    $stmt->bind_param("i", $reservationID);
    $stmt->execute();
    $res = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$res)
        throw new Exception("Reservation not found.");

    $lotId = intval($res['lotId']);

    // Revert reservation
    $conn->query("UPDATE reservations SET status = 'Rejected', updatedAt = NOW() WHERE reservationId = $reservationID");

    // Revert lot
    $conn->query("UPDATE lots SET status = 'Available', userId = NULL, updatedAt = NOW() WHERE lotId = $lotId");

    $conn->commit();

    echo json_encode([
        'status' => 'success',
        'message' => 'Reservation rejected. Lot returned to Available (Green).',
        'lotId' => $lotId
    ]);

} catch (Exception $e) {
    $conn->rollback();
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
?>