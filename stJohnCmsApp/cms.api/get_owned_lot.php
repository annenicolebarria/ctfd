<?php
session_start();
require_once __DIR__ . "/db_connect.php";

header('Content-Type: application/json');

// Prevent any accidental output
ob_clean();

if (!isset($_SESSION['user_id'])) {
    echo json_encode([
        "success" => false,
        "message" => "Not logged in"
    ]);
    exit;
}

$userId = intval($_SESSION['user_id']);

// Make sure PHP stops *all* warnings from printing HTML
error_reporting(0);

// Query for user's reservations with contracts (including 'Reserved' status for walk-in reservations)
$sql = "SELECT 
            r.reservationId,
            r.lotId,
            r.status,
            r.createdAt,
            r.clientName,
            r.area,
            r.block,
            r.rowNumber,
            r.lotNumber,
            l.lotNumber AS lotLotNumber,
            l.block AS lotBlock,
            l.area AS lotArea,
            c.contractId,
            c.contractNumber,
            c.issuedDate,
            c.status AS contractStatus,
            lt.typeName AS lotType,
            lt.price AS lotPrice
        FROM reservations r
        INNER JOIN lots l ON r.lotId = l.lotId
        LEFT JOIN contracts c ON r.reservationId = c.reservationId AND c.status = 'Active'
        LEFT JOIN lot_types lt ON r.lotTypeId = lt.lotTypeId
        WHERE r.userId = ?
        AND r.status IN ('Reserved', 'Reserved Slot', 'On Process', 'Paid')
        ORDER BY r.createdAt DESC";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    echo json_encode([
        "success" => false,
        "message" => "SQL Error: " . $conn->error
    ]);
    exit;
}

$stmt->bind_param("i", $userId);
$stmt->execute();
$res = $stmt->get_result();

$contracts = [];
while ($row = $res->fetch_assoc()) {
    $contracts[] = [
        'reservationId' => $row['reservationId'],
        'lotId' => $row['lotId'],
        'status' => $row['status'],
        'createdAt' => $row['createdAt'],
        'clientName' => $row['clientName'],
        'area' => $row['area'] ?: $row['lotArea'],
        'block' => $row['block'] ?: $row['lotBlock'],
        'rowNumber' => $row['rowNumber'],
        'lotNumber' => $row['lotNumber'] ?: $row['lotLotNumber'],
        'contractId' => $row['contractId'],
        'contractNumber' => $row['contractNumber'],
        'issuedDate' => $row['issuedDate'],
        'contractStatus' => $row['contractStatus'],
        'lotType' => $row['lotType'],
        'lotPrice' => $row['lotPrice']
    ];
}

if (count($contracts) > 0) {
    echo json_encode([
        "success" => true,
        "contracts" => $contracts
    ]);
} else {
    echo json_encode([
        "success" => false,
        "message" => "No reservations or contracts found"
    ]);
}

exit;
