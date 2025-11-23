<?php
// approvePayment.php - API endpoint to approve a pending payment
require_once "db_connect.php";
require_once "auth_helper.php";

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

// 1️⃣ Authentication
if (!isAuthenticated()) {
    http_response_code(401);
    echo json_encode(["status" => "error", "message" => "Authentication required"]);
    exit;
}
if (!isAdminOrSecretary()) {
    http_response_code(403);
    echo json_encode(["status" => "error", "message" => "Access denied. Admin or Secretary role required."]);
    exit;
}

// 2️⃣ Input Validation
$data = json_decode(file_get_contents("php://input"), true);
if (!isset($data['paymentId']) || !is_numeric($data['paymentId'])) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Invalid or missing Payment ID."]);
    exit;
}
$paymentId = intval($data['paymentId']);

try {
    $conn->begin_transaction();

    // 3️⃣ Mark payment as confirmed
    $sql = "UPDATE payments 
            SET status = 'Confirmed', datePaid = NOW() 
            WHERE paymentId = ? AND status = 'Pending'";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $paymentId);
    $stmt->execute();

    if ($stmt->affected_rows === 0) {
        throw new Exception("Payment not found or already confirmed.");
    }
    $stmt->close();

    // 3a. Update accounts receivable status if record exists
    $updateAR = $conn->prepare("
        UPDATE accounts_receivable 
        SET status = 'Confirmed', updatedAt = NOW() 
        WHERE paymentId = ? AND status = 'Pending'
    ");
    $updateAR->bind_param("i", $paymentId);
    $updateAR->execute();
    $updateAR->close();

    // 4️⃣ Get lot + reservation info
    $lotQuery = "SELECT r.lotId, l.status 
                 FROM payments p
                 JOIN reservations r ON p.reservationId = r.reservationId
                 JOIN lots l ON r.lotId = l.lotId
                 WHERE p.paymentId = ?";
    $lotStmt = $conn->prepare($lotQuery);
    $lotStmt->bind_param("i", $paymentId);
    $lotStmt->execute();
    $lotResult = $lotStmt->get_result();
    $lotData = $lotResult->fetch_assoc();
    $lotStmt->close();

    if (!$lotData) {
        throw new Exception("Associated lot not found.");
    }

    $lotId = intval($lotData['lotId']);
    $currentStatus = $lotData['status'];

    // ✅ Step 1: Update lot and reservation to Paid (🟧 Orange)
    $updateLot = $conn->prepare("UPDATE lots SET status = 'Paid', updatedAt = NOW() WHERE lotId = ?");
    $updateLot->bind_param("i", $slotId);
    $updateLot->execute();
    $updateLot->close();

    $updateRes = $conn->prepare("
 UPDATE reservations r
JOIN lots l ON r.lotId = l.lotId
SET r.status = 'Paid',
    l.status = 'Paid',
    l.updatedAt = NOW()
WHERE r.reservationId = ?

");
    $updateRes->bind_param("i", $paymentId);
    $updateRes->execute();
    $updateRes->close();

    // ✅ Step 2: Audit log
    $userId = getCurrentUserId();
    $desc = "Payment approved — Lot ID {$slotId} set to Paid (Orange).";
    $audit = $conn->prepare("INSERT INTO auditlogs (lotId, userId, module, description, createdAt) VALUES (?, ?, 'Lot', ?, NOW())");
    $audit->bind_param("iis", $slotId, $userId, $desc);
    $audit->execute();
    $audit->close();

    $conn->commit();

    echo json_encode([
        "status" => "success",
        "message" => "Payment approved successfully — Lot set to Paid (Orange).",
        "lotId" => $slotId,
        "finalStatus" => "Paid"
    ]);

} catch (Exception $e) {
    $conn->rollback();
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
?>