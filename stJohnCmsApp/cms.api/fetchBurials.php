<?php
session_start();
require_once "db_connect.php";

header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(["status" => "error", "message" => "Authentication required. Please log in."]);
    exit;
}

$userId = $_SESSION['user_id'];

try {
    $sql = "
        SELECT 
            b.burialId,
            b.reservationId,
            b.deceasedName,
            b.burialDate,
            b.area,
            b.block,
            b.rowNumber,
            b.lotNumber,
            b.status,                -- ✅ include this
            b.deceasedValidId,
            b.deathCertificate,
            b.burialPermit,
            b.createdAt,
            b.updatedAt,
            r.clientValidId
        FROM burials b
        LEFT JOIN reservations r ON b.reservationId = r.reservationId
        WHERE b.userId = ?
        ORDER BY b.createdAt DESC
    ";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();

    $burials = [];
    while ($row = $result->fetch_assoc()) {
        $burials[] = [
            'burialId' => $row['burialId'],
            'deceasedName' => $row['deceasedName'],
            'burialDate' => $row['burialDate'],
            'area' => $row['area'],
            'block' => $row['block'],
            'rowNumber' => $row['rowNumber'],
            'lotNumber' => $row['lotNumber'],
            'status' => ucfirst(strtolower($row['status'] ?? 'Pending')), // normalize
            'deceasedValidId' => $row['deceasedValidId'],
            'deathCertificate' => $row['deathCertificate'],
            'burialPermit' => $row['burialPermit'],
            'createdAt' => $row['createdAt'],
            'updatedAt' => $row['updatedAt'],
            'clientValidId' => $row['clientValidId']
        ];
    }

    echo json_encode(["status" => "success", "data" => $burials]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => "Server error: " . $e->getMessage()]);
}
?>