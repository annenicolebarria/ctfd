<?php
session_start();
require_once "db_connect.php";

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

if (!isset($_SESSION['user_id'])) {
    echo json_encode([
        "status" => "error",
        "message" => "User not logged in or session expired.",
        "data" => []
    ]);
    exit;
}

$userId = $_SESSION['user_id'];

// ✅ Fetch lots with status Reserved and above (Reserved, Paid, On Process, Burial On Process, Occupied)
$sql = "
    SELECT 
        r.reservationId,
        r.clientName,
        r.area,
        r.block,
        r.rowNumber,
        r.lotNumber,
        r.lotTypeId,
        r.status,
        lt.typeName AS lot_type_name
    FROM reservations r
    LEFT JOIN lot_types lt ON r.lotTypeId = lt.lotTypeId
    WHERE 
        r.userId = ?
        AND r.status NOT IN ('Cancelled', 'Rejected', 'Archived', 'Available', 'Pending', 'Pending Reservation')
        AND r.status IS NOT NULL
    ORDER BY 
        FIELD(r.status, 'On Process', 'Burial On Process', 'Reserved', 'Paid', 'Occupied'),
        r.area, r.block, r.lotNumber
";

$stmt = $conn->prepare($sql);
if (!$stmt) {
    echo json_encode([
        "status" => "error",
        "message" => "SQL prepare failed: " . $conn->error,
        "data" => []
    ]);
    exit;
}

$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();

$lots = [];
while ($row = $result->fetch_assoc()) {
    $lots[] = [
        "reservationId" => $row["reservationId"],
        "clientName" => $row["clientName"],
        "area" => $row["area"],
        "block" => $row["block"],
        "rowNumber" => $row["rowNumber"],
        "lotNumber" => $row["lotNumber"],
        "lotTypeId" => $row["lotTypeId"],
        "lot_type_name" => $row["lot_type_name"],
        "status" => $row["status"]
    ];
}

$stmt->close();
$conn->close();

if (count($lots) > 0) {
    echo json_encode([
        "status" => "success",
        "message" => "Active reserved lots loaded successfully.",
        "data" => $lots
    ], JSON_PRETTY_PRINT);
} else {
    echo json_encode([
        "status" => "success",
        "message" => "No reserved or active lots found for this user.",
        "data" => []
    ], JSON_PRETTY_PRINT);
}
?>