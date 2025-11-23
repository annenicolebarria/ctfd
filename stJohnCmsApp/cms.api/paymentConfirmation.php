<?php
// paymentConfirmation.php - Admin/Secretary Payment Confirmation API
session_start();
require_once "db_connect.php";

// Enable CORS for cross-origin requests
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

// Check if user is admin or secretary
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['Admin', 'Secretary'])) {
    http_response_code(401);
    echo json_encode(["status" => "error", "message" => "Unauthorized access"]);
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "GET") {
    // Get pending payments for confirmation
    try {
        $stmt = $conn->prepare("
            SELECT 
                p.paymentId,
                p.reservationId,
                p.userId,
                p.paymentMethodId,
                p.amount,
                p.reference,
                p.document,
                p.status,
                p.datePaid,
                r.clientName,
                r.area,
                r.block,
                r.lotNumber,
                lt.typeName as lotType,
                u.firstName,
                u.lastName
            FROM payments p
            LEFT JOIN reservations r ON p.reservationId = r.reservationId
            LEFT JOIN lot_types lt ON r.lotTypeId = lt.lotTypeId
            LEFT JOIN users u ON p.userId = u.userId
            WHERE p.status = 'Pending'
            ORDER BY p.datePaid ASC
        ");

        $stmt->execute();
        $result = $stmt->get_result();
        $payments = $result->fetch_all(MYSQLI_ASSOC);

        echo json_encode([
            "status" => "success",
            "data" => $payments
        ]);

    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(["status" => "error", "message" => "Database error: " . $e->getMessage()]);
    }
} elseif ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Confirm or reject payment
    $input = json_decode(file_get_contents("php://input"), true);

    $paymentId = intval($input['paymentId'] ?? 0);
    $action = $input['action'] ?? ''; // 'confirm' or 'reject'

    if (!$paymentId || !in_array($action, ['confirm', 'reject'])) {
        http_response_code(400);
        echo json_encode(["status" => "error", "message" => "Invalid parameters"]);
        exit;
    }

    try {
        $conn->begin_transaction();

        if ($action === 'confirm') {
            // ✅ Update payment status
            $stmt = $conn->prepare("UPDATE payments SET status = 'Paid', datePaid = NOW() WHERE paymentId = ?");
            $stmt->bind_param("i", $paymentId);
            $stmt->execute();
            $stmt->close();

            // ✅ Get reservation + lot
            $resStmt = $conn->prepare("
                SELECT r.reservationId, r.lotId 
                FROM payments p
                INNER JOIN reservations r ON p.reservationId = r.reservationId
                WHERE p.paymentId = ?
            ");
            $resStmt->bind_param("i", $paymentId);
            $resStmt->execute();
            $resData = $resStmt->get_result()->fetch_assoc();
            $resStmt->close();

            if ($resData) {
                $reservationId = intval($resData['reservationId']);
                $lotId = intval($resData['lotId']);

                // ✅ Update reservation + lot to 'Reserved'
                $updateRes = $conn->prepare("UPDATE reservations SET status = 'Reserved', updatedAt = NOW() WHERE reservationId = ?");
                $updateRes->bind_param("i", $reservationId);
                $updateRes->execute();
                $updateRes->close();

                $updateLot = $conn->prepare("UPDATE lots SET status = 'Reserved', updatedAt = NOW() WHERE lotId = ?");
                $updateLot->bind_param("i", $lotId);
                $updateLot->execute();
                $updateLot->close();
            }

            $conn->commit();

            echo json_encode([
                "status" => "success",
                "message" => "Payment confirmed — lot marked as Reserved (🟨 Yellow).",
                "lotId" => $lotId,
                "finalStatus" => "Reserved"
            ]);
            exit;
        }

        // ❌ Rejection branch
        if ($action === 'reject') {
            $stmt = $conn->prepare("UPDATE payments SET status = 'Rejected' WHERE paymentId = ?");
            $stmt->bind_param("i", $paymentId);
            $stmt->execute();
            $stmt->close();

            $conn->commit();
            echo json_encode(["status" => "success", "message" => "Payment rejected successfully."]);
            exit;
        }

    } catch (Exception $e) {
        $conn->rollback();
        http_response_code(500);
        echo json_encode(["status" => "error", "message" => "Error confirming payment: " . $e->getMessage()]);
    }
} else {
    http_response_code(405);
    echo json_encode(["status" => "error", "message" => "Method not allowed"]);
}

$conn->close();
?>