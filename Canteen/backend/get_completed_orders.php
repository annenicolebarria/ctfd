<?php
include 'db.php'; // connection file mo

header('Content-Type: application/json');

$query = "SELECT * FROM orders WHERE status='Complete'";
$result = mysqli_query($conn, $query);

$orders = [];
while ($row = mysqli_fetch_assoc($result)) {
    // kung naka-JSON ang items field, decode mo:
    $row['items'] = json_decode($row['items'], true);
    $orders[] = $row;
}

echo json_encode($orders);
?>