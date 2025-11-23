<?php
ob_clean();
header('Content-Type: application/json; charset=utf-8');
session_start();
require_once __DIR__ . "/db_connect.php";

// ✅ Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode([
        "status" => "error",
        "message" => "User not logged in",
        "data" => []
    ]);
    exit;
}

$userId = $_SESSION['user_id'];
$level = $_GET['level'] ?? 'reserved';

try {
    // ✅ Define allowed statuses
    if ($level === 'process') {
        // For maintenance & payment (On Process ↑)
        $statuses = ['On Process', 'Reserved Slot', 'Reserved', 'Paid', 'Buried'];
    } else {
        // For burial (Reserved Slot ↑)
        $statuses = ['Reserved Slot', 'Reserved', 'Paid', 'Buried'];
    }

    $placeholders = implode(',', array_fill(0, count($statuses), '?'));

    $sql = "
        SELECT 
            r.reservationId,
            r.clientName,
            r.lotId,
            r.area,
            r.block,
            r.rowNumber,
            r.lotNumber,
            r.lotTypeId,
            r.reservationDate,
            r.createdAt,
            lt.typeName AS lot_type_name,
            COALESCE(lt.price, 0) AS price,
            COALESCE(r.monthlyPayment, lt.monthlyPayment, 0) AS monthlyPayment,
            COALESCE(lt.description, '') AS description,
            r.status
        FROM reservations r
        LEFT JOIN lot_types lt ON r.lotTypeId = lt.lotTypeId
        WHERE r.userId = ?
          AND r.status IN ($placeholders)
        ORDER BY FIELD(r.status, 'On Process', 'Reserved Slot', 'Reserved', 'Paid', 'Buried')
    ";

    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        throw new Exception("SQL prepare failed: " . $conn->error);
    }

    // ✅ Bind parameters dynamically
    $types = str_repeat('s', count($statuses) + 1);
    $params = array_merge([$types, $userId], $statuses);
    $tmp = [];
    foreach ($params as $key => $value) {
        $tmp[$key] = &$params[$key];
    }
    call_user_func_array([$stmt, 'bind_param'], $tmp);

    $stmt->execute();
    $result = $stmt->get_result();

    $data = [];
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }

    echo json_encode([
        "status" => "success",
        "message" => "Reserved lots fetched successfully",
        "data" => $data
    ]);

    $stmt->close();
    $conn->close();

} catch (Exception $e) {
    echo json_encode([
        "status" => "error",
        "message" => "Error: " . $e->getMessage(),
        "data" => []
    ]);
}
