<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Content-Type: application/json");
require_once __DIR__ . '/db_connect.php';
require_once __DIR__ . '/auth_helper.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["status" => "error", "message" => "Invalid request method"]);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);
$paymentId = intval($data['paymentId'] ?? 0);

if ($paymentId <= 0) {
    echo json_encode(["status" => "error", "message" => "Missing payment ID"]);
    exit;
}

try {
    $conn->begin_transaction();

    // ❌ Step 1: Mark payment as Rejected
    $stmt = $conn->prepare("UPDATE payments SET status = 'Rejected' WHERE paymentId = ?");
    $stmt->bind_param("i", $paymentId);
    $stmt->execute();
    $stmt->close();

    // ❌ Step 2: Revert reservation + lot
    $stmt = $conn->prepare("
        UPDATE reservations r
        JOIN lots l ON r.lotId = l.lotId
        SET r.status = 'Cancelled',
            l.status = 'Available',
            l.updatedAt = NOW()
        WHERE r.reservationId = (SELECT reservationId FROM payments WHERE paymentId = ?)
    ");
    $stmt->bind_param("i", $paymentId);
    $stmt->execute();
    $stmt->close();

    $conn->commit();

    // ✅ Log audit
    logActivity('PAYMENT', [
        'type' => 'Reject Payment',
        'payment_id' => $paymentId,
        'status' => 'Rejected'
    ]);

    echo json_encode(["status" => "success", "message" => "Payment rejected successfully."]);

} catch (Exception $e) {
    $conn->rollback();
    echo json_encode(["status" => "error", "message" => "Error rejecting payment: " . $e->getMessage()]);
}
?>