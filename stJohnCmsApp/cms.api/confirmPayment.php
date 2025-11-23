<?php
session_start();
header('Content-Type: application/json');
require_once __DIR__ . '/db_connect.php';
require_once __DIR__ . '/auth_helper.php';

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$paymentId = intval($data['paymentId'] ?? 0);

if (!$paymentId) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Missing payment ID']);
    exit;
}

try {
    $conn->begin_transaction();

    // 1️⃣ Get reservation and lot
    $stmt = $conn->prepare("
        SELECT p.reservationId, r.lotId
        FROM payments p
        LEFT JOIN reservations r ON p.reservationId = r.reservationId
        WHERE p.paymentId = ?
    ");
    $stmt->bind_param("i", $paymentId);
    $stmt->execute();
    $info = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$info)
        throw new Exception("Invalid payment or missing link.");

    $reservationId = intval($info['reservationId']);
    $lotId = intval($info['lotId']);

    // 2️⃣ Update payment record
    $stmt = $conn->prepare("UPDATE payments SET status = 'Confirmed', dateConfirmed = NOW() WHERE paymentId = ?");
    $stmt->bind_param("i", $paymentId);
    $stmt->execute();
    $stmt->close();

    // 2a. Update accounts receivable status if record exists
    $updateAR = $conn->prepare("
        UPDATE accounts_receivable 
        SET status = 'Confirmed', updatedAt = NOW() 
        WHERE paymentId = ? AND status = 'Pending'
    ");
    $updateAR->bind_param("i", $paymentId);
    $updateAR->execute();
    $updateAR->close();

    // 3️⃣ Update reservation and lot → Reserved (🟧)
    $stmt = $conn->prepare("UPDATE reservations SET status = 'Reserved', updatedAt = NOW() WHERE reservationId = ?");
    $stmt->bind_param("i", $reservationId);
    $stmt->execute();
    $stmt->close();

    $stmt = $conn->prepare("UPDATE lots SET status = 'Reserved', updatedAt = NOW() WHERE lotId = ?");
    $stmt->bind_param("i", $lotId);
    $stmt->execute();
    $stmt->close();

    // 4️⃣ Auto-issue contract if not exists (when payment is confirmed)
    $checkContract = $conn->prepare("SELECT contractId FROM contracts WHERE reservationId = ?");
    $checkContract->bind_param("i", $reservationId);
    $checkContract->execute();
    $contractExists = $checkContract->get_result()->fetch_assoc();
    $checkContract->close();
    
    if (!$contractExists) {
        $contractNumber = 'CTR-' . date('Y') . '-' . str_pad($reservationId, 6, '0', STR_PAD_LEFT);
        $issuedBy = $_SESSION['user_id'];
        $issueContract = $conn->prepare("
            INSERT INTO contracts (reservationId, contractNumber, issuedBy, issuedDate, status, createdAt)
            VALUES (?, ?, ?, NOW(), 'Active', NOW())
        ");
        $issueContract->bind_param("isi", $reservationId, $contractNumber, $issuedBy);
        $issueContract->execute();
        $issueContract->close();
    }

    $conn->commit();

    // ✅ Add audit log
    logActivity('PAYMENT', [
        'type' => 'Confirm Payment',
        'payment_id' => $paymentId,
        'reservation_id' => $reservationId,
        'lot_id' => $lotId,
        'status' => 'Confirmed'
    ]);

    echo json_encode([
        "status" => "success",
        "message" => "Payment confirmed successfully. Lot is now marked as Reserved (🟨 Yellow).",
        "finalStatus" => "Reserved",
        "lotId" => $lotId
    ]);

} catch (Exception $e) {
    $conn->rollback();
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
?>