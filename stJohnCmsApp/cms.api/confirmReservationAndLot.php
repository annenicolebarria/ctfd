<?php
session_start();
header('Content-Type: application/json');
require 'db_connect.php';

// ✅ Auth check
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit;
}

// ✅ Must be POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method']);
    exit;
}

// ✅ Get reservation ID
$data = json_decode(file_get_contents('php://input'), true);
$reservationID = intval($data['reservationID'] ?? 0);

if (!$reservationID) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Missing reservation ID']);
    exit;
}

try {
    $conn->begin_transaction();

    // Step 1️⃣: Fetch linked lot + client info
    $stmt = $conn->prepare("SELECT lotId, userId FROM reservations WHERE reservationId = ?");
    $stmt->bind_param("i", $reservationID);
    $stmt->execute();
    $res = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$res) {
        throw new Exception("Reservation not found.");
    }

    $lotId = intval($res['lotId']);
    $userId = intval($res['userId']);

    // Step 2️⃣: Force update reservation → On Process
    $stmt = $conn->prepare("
        UPDATE reservations 
        SET status = 'On Process', updatedAt = NOW()
        WHERE reservationId = ?
    ");
    $stmt->bind_param("i", $reservationID);
    $stmt->execute();
    $stmt->close();

    // Step 3️⃣: Force update lot → On Process
    $stmt = $conn->prepare("
        UPDATE lots 
        SET status = 'On Process', userId = ?, updatedAt = NOW()
        WHERE lotId = ?
    ");
    $stmt->bind_param("ii", $userId, $lotId);
    $stmt->execute();
    $stmt->close();

    $conn->commit();

    // ✅ Return success
    echo json_encode([
        "status" => "success",
        "message" => "Reservation confirmed successfully. Lot is now On Process (🟦 Blue).",
        "finalStatus" => "On Process",
        "lotId" => $lotId
    ]);

} catch (Exception $e) {
    $conn->rollback();
    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "message" => "Error: " . $e->getMessage()
    ]);
} finally {
    $conn->close();
}
?>