<?php
session_start();
header('Content-Type: application/json');
require_once __DIR__ . '/db_connect.php';
require_once __DIR__ . '/auth_helper.php';

// Only admin and secretary can void payments
if (!isAdminOrSecretary()) {
    http_response_code(403);
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$paymentId = intval($data['id'] ?? $data['paymentId'] ?? 0);

if ($paymentId <= 0) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Invalid payment ID']);
    exit;
}

try {
    $conn->begin_transaction();
    
    // Check if payment exists and is not already voided
    $checkStmt = $conn->prepare("SELECT paymentId, status, reservationId FROM payments WHERE paymentId = ?");
    $checkStmt->bind_param("i", $paymentId);
    $checkStmt->execute();
    $payment = $checkStmt->get_result()->fetch_assoc();
    $checkStmt->close();
    
    if (!$payment) {
        throw new Exception("Payment not found.");
    }
    
    if ($payment['status'] === 'Void') {
        throw new Exception("Payment is already voided.");
    }
    
    // Mark payment as Void (don't delete, preserve for audit trail)
    $stmt = $conn->prepare("UPDATE payments SET status = 'Void', updatedAt = NOW() WHERE paymentId = ?");
    $stmt->bind_param("i", $paymentId);
    $stmt->execute();
    $stmt->close();
    
    // Log audit
    logActivity('PAYMENT', [
        'type' => 'Void Payment',
        'payment_id' => $paymentId,
        'reservation_id' => $payment['reservationId'],
        'status' => 'Void'
    ]);
    
    $conn->commit();
    
    echo json_encode([
        'status' => 'success',
        'message' => 'Payment voided successfully. Record preserved for audit trail.'
    ]);
    
} catch (Exception $e) {
    $conn->rollback();
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}

$conn->close();
?>

