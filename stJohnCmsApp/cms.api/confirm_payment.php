<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Content-Type: application/json");
require_once "db_connect.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode([
        "status" => "error",
        "message" => "Invalid request method. Use POST."
    ]);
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

    // ✅ Step 1: Confirm payment
    $stmt = $conn->prepare("UPDATE payments SET status = 'Confirmed', updatedAt = NOW() WHERE paymentId = ?");
    $stmt->bind_param("i", $paymentId);
    $stmt->execute();
    $stmt->close();

    // ✅ Step 2: Get linked reservation & lot
    $stmt = $conn->prepare("
        SELECT r.reservationId, r.lotId
        FROM payments p
        JOIN reservations r ON p.reservationId = r.reservationId
        WHERE p.paymentId = ?
    ");
    $stmt->bind_param("i", $paymentId);
    $stmt->execute();
    $res = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$res)
        throw new Exception("Reservation or lot not found.");
    $reservationId = (int) $res['reservationId'];
    $lotId = (int) $res['lotId'];

    // ✅ Step 3: Count confirmed payments for that reservation
    $stmt = $conn->prepare("SELECT COUNT(*) AS paidCount FROM payments WHERE reservationId = ? AND status = 'Confirmed'");
    $stmt->bind_param("i", $reservationId);
    $stmt->execute();
    $countRes = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    $isFirstPayment = ($countRes['paidCount'] == 1);

    // ✅ Step 4: If first payment → mark as Reserved Slot
    if ($isFirstPayment) {
        $stmt = $conn->prepare("
            UPDATE reservations r
            JOIN lots l ON r.lotId = l.lotId
            SET 
                r.status = 'Reserved Slot',
                l.status = 'Reserved Slot',
                l.updatedAt = NOW()
            WHERE r.reservationId = ?
        ");
        $stmt->bind_param("i", $reservationId);
        $stmt->execute();
        $stmt->close();
    }

    $conn->commit();

    echo json_encode([
        "status" => "success",
        "message" => $isFirstPayment
            ? "First payment confirmed — Lot marked as Reserved Slot (🟨 Yellow)."
            : "Payment confirmed successfully.",
        "lotId" => $lotId,
        "firstPayment" => $isFirstPayment,
        "finalStatus" => "Reserved Slot"
    ]);

} catch (Exception $e) {
    $conn->rollback();
    echo json_encode(["status" => "error", "message" => "Error confirming payment: " . $e->getMessage()]);
}
?>