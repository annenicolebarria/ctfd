<?php
session_start();
header('Content-Type: application/json');
require_once __DIR__ . '/db_connect.php';
require_once __DIR__ . '/auth_helper.php';

// Only admin and secretary can issue contracts
if (!isAdminOrSecretary()) {
    http_response_code(403);
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    
    $reservationId = intval($data['reservationId'] ?? 0);
    $contractNumber = trim($data['contractNumber'] ?? '');
    $issuedBy = $_SESSION['user_id'];
    $issuedDate = date('Y-m-d H:i:s');
    
    if (!$reservationId) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'Reservation ID is required']);
        exit;
    }
    
    // Check if contract already exists
    $checkStmt = $conn->prepare("SELECT contractId FROM contracts WHERE reservationId = ?");
    $checkStmt->bind_param("i", $reservationId);
    $checkStmt->execute();
    $existing = $checkStmt->get_result()->fetch_assoc();
    $checkStmt->close();
    
    if ($existing) {
        http_response_code(409);
        echo json_encode(['status' => 'error', 'message' => 'Contract already issued for this reservation']);
        exit;
    }
    
    // Generate contract number if not provided
    if (empty($contractNumber)) {
        $contractNumber = 'CTR-' . date('Y') . '-' . str_pad($reservationId, 6, '0', STR_PAD_LEFT);
    }
    
    // Insert contract
    $stmt = $conn->prepare("
        INSERT INTO contracts (reservationId, contractNumber, issuedBy, issuedDate, status, createdAt)
        VALUES (?, ?, ?, ?, 'Active', NOW())
    ");
    $stmt->bind_param("isis", $reservationId, $contractNumber, $issuedBy, $issuedDate);
    
    if ($stmt->execute()) {
        $contractId = $conn->insert_id;
        echo json_encode([
            'status' => 'success',
            'message' => 'Contract issued successfully',
            'contractId' => $contractId,
            'contractNumber' => $contractNumber
        ]);
    } else {
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => 'Failed to issue contract: ' . $conn->error]);
    }
    $stmt->close();
} else {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Method not allowed']);
}

$conn->close();
?>

