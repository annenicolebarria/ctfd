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

$userId = $_SESSION['user_id'];
$role = getCurrentUserRole();

$reservationId = isset($_GET['reservationId']) ? intval($_GET['reservationId']) : 0;
$lotId = isset($_GET['lotId']) ? intval($_GET['lotId']) : 0;

if ($reservationId > 0) {
    // Get contract by reservation ID
    $sql = "
        SELECT c.*, r.clientName, r.address, r.contactNumber, r.clientValidId,
               r.area, r.block, r.rowNumber, r.lotNumber, r.lotId,
               lt.typeName AS lotType, lt.price AS lotPrice,
               u.firstName, u.lastName, u.email,
               CONCAT(u.firstName, ' ', u.lastName) AS ownerName,
               u.email AS username
        FROM contracts c
        INNER JOIN reservations r ON c.reservationId = r.reservationId
        LEFT JOIN lot_types lt ON r.lotTypeId = lt.lotTypeId
        LEFT JOIN user u ON r.userId = u.userId
        WHERE c.reservationId = ?
    ";
    
    // If client, only show their own contracts
    if ($role === 'Client') {
        $sql .= " AND r.userId = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ii", $reservationId, $userId);
    } else {
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $reservationId);
    }
    
    $stmt->execute();
    $result = $stmt->get_result();
    $contract = $result->fetch_assoc();
    $stmt->close();
    
    if ($contract) {
        echo json_encode(['status' => 'success', 'data' => $contract]);
    } else {
        http_response_code(404);
        echo json_encode(['status' => 'error', 'message' => 'Contract not found']);
    }
} elseif ($lotId > 0) {
    // Get contract by lot ID
    $sql = "
        SELECT c.*, r.clientName, r.address, r.contactNumber, r.clientValidId,
               r.area, r.block, r.rowNumber, r.lotNumber, r.lotId,
               lt.typeName AS lotType, lt.price AS lotPrice,
               u.firstName, u.lastName, u.email,
               CONCAT(u.firstName, ' ', u.lastName) AS ownerName,
               u.email AS username
        FROM contracts c
        INNER JOIN reservations r ON c.reservationId = r.reservationId
        LEFT JOIN lot_types lt ON r.lotTypeId = lt.lotTypeId
        LEFT JOIN user u ON r.userId = u.userId
        WHERE r.lotId = ? AND c.status = 'Active'
        ORDER BY c.issuedDate DESC
        LIMIT 1
    ";
    
    // If client, only show their own contracts
    if ($role === 'Client') {
        $sql = "
            SELECT c.*, r.clientName, r.address, r.contactNumber, r.clientValidId,
                   r.area, r.block, r.rowNumber, r.lotNumber, r.lotId,
                   lt.typeName AS lotType, lt.price AS lotPrice,
                   u.firstName, u.lastName, u.email,
                   CONCAT(u.firstName, ' ', u.lastName) AS ownerName,
                   u.email AS username
            FROM contracts c
            INNER JOIN reservations r ON c.reservationId = r.reservationId
            LEFT JOIN lot_types lt ON r.lotTypeId = lt.lotTypeId
            LEFT JOIN user u ON r.userId = u.userId
            WHERE r.lotId = ? AND r.userId = ? AND c.status = 'Active'
            ORDER BY c.issuedDate DESC
            LIMIT 1
        ";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ii", $lotId, $userId);
    } else {
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $lotId);
    }
    
    $stmt->execute();
    $result = $stmt->get_result();
    $contract = $result->fetch_assoc();
    $stmt->close();
    
    if ($contract) {
        echo json_encode(['status' => 'success', 'data' => $contract]);
    } else {
        echo json_encode(['status' => 'success', 'data' => null]);
    }
} else {
    // Get all contracts for current user (if client) or all contracts (if admin/secretary)
    if ($role === 'Client') {
        $sql = "
            SELECT c.*, r.clientName, r.address, r.contactNumber, r.clientValidId,
                   r.area, r.block, r.rowNumber, r.lotNumber, r.lotId,
                   lt.typeName AS lotType, lt.price AS lotPrice,
                   u.firstName, u.lastName, u.email,
                   CONCAT(u.firstName, ' ', u.lastName) AS ownerName,
                   u.email AS username
            FROM contracts c
            INNER JOIN reservations r ON c.reservationId = r.reservationId
            LEFT JOIN lot_types lt ON r.lotTypeId = lt.lotTypeId
            LEFT JOIN user u ON r.userId = u.userId
            WHERE r.userId = ? AND c.status = 'Active'
            ORDER BY c.issuedDate DESC
        ";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $userId);
    } else {
        $sql = "
            SELECT c.*, r.clientName, r.address, r.contactNumber, r.clientValidId,
                   r.area, r.block, r.rowNumber, r.lotNumber, r.lotId,
                   lt.typeName AS lotType, lt.price AS lotPrice,
                   u.firstName, u.lastName, u.email,
                   CONCAT(u.firstName, ' ', u.lastName) AS ownerName,
                   u.email AS username
            FROM contracts c
            INNER JOIN reservations r ON c.reservationId = r.reservationId
            LEFT JOIN lot_types lt ON r.lotTypeId = lt.lotTypeId
            LEFT JOIN user u ON r.userId = u.userId
            WHERE c.status = 'Active'
            ORDER BY c.issuedDate DESC
        ";
        $stmt = $conn->prepare($sql);
    }
    
    $stmt->execute();
    $result = $stmt->get_result();
    $contracts = [];
    while ($row = $result->fetch_assoc()) {
        $contracts[] = $row;
    }
    $stmt->close();
    
    echo json_encode(['status' => 'success', 'data' => $contracts]);
}

$conn->close();
?>

