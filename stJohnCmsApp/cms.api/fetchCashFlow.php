<?php
require_once "db_connect.php";
header("Content-Type: application/json");

try {
    // Fetch total confirmed payments grouped by month
    $query = "
        SELECT 
            DATE_FORMAT(datePaid, '%b %Y') AS month,
            SUM(amount) AS total
        FROM payments
        WHERE status = 'Confirmed'
        GROUP BY YEAR(datePaid), MONTH(datePaid)
        ORDER BY MIN(datePaid)
    ";
    $result = $conn->query($query);

    $months = [];
    $amounts = [];
    $varianceData = [];

    while ($row = $result->fetch_assoc()) {
        $months[] = $row['month'];
        $amounts[] = (float) $row['total'];

        // Dummy projected/variance for now (can later link to actual projections table)
        $projected = round($row['total'] * 0.9); // example projection = 90% of total
        $variance = $row['total'] - $projected;
        $variancePercent = $projected ? round(($variance / $projected) * 100, 1) : 0;

        $varianceData[] = [
            'month' => $row['month'],
            'projected' => number_format($projected, 2),
            'actual' => number_format($row['total'], 2),
            'variance' => $variancePercent
        ];
    }

    echo json_encode([
        "success" => true,
        "months" => $months,
        "amounts" => $amounts,
        "varianceData" => $varianceData
    ]);
} catch (Exception $e) {
    echo json_encode(["success" => false, "message" => $e->getMessage()]);
}

$conn->close();
?>