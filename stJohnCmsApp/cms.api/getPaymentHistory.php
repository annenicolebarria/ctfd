<?php
require_once 'db_connect.php';
header('Content-Type: application/json');

try {
    $query = "
        SELECT 
            p.paymentId AS id,
            p.reservationId AS reservationId,
            p.reference AS referenceNumber,
            p.amount AS amountPaid,
            p.status AS status,
            DATE(p.createdAt) AS date,
            COALESCE(r.clientName, CONCAT(u.firstName, ' ', u.lastName), 'N/A') AS clientName,
            p.document,
            CASE 
                WHEN p.paymentMethodId = 1 THEN 'GCash'
                WHEN p.paymentMethodId = 2 THEN 'Bank Transfer'
                WHEN p.paymentMethodId = 3 THEN 'Cash'
                ELSE 'N/A'
            END AS paymentMethod
        FROM payments p
        LEFT JOIN reservations r ON p.reservationId = r.reservationId
        LEFT JOIN user u ON p.userId = u.userId
        WHERE p.status NOT IN ('Deleted')
        ORDER BY p.createdAt DESC
    ";

    $result = $conn->query($query);

    $data = [];
    while ($row = $result->fetch_assoc()) {
        // Ensure clientName is properly formatted
        if (empty($row['clientName']) || $row['clientName'] === ' ') {
            $row['clientName'] = 'N/A';
        } else {
            $row['clientName'] = trim($row['clientName']);
        }
        
        // Ensure amountPaid is properly formatted as float
        $row['amountPaid'] = floatval($row['amountPaid'] ?? 0);
        
        $data[] = $row;
    }

    echo json_encode([
        'status' => 'success',
        'data' => $data
    ]);
} catch (Exception $e) {
    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage()
    ]);
}
?>