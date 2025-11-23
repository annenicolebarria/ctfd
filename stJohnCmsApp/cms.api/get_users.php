<?php
header('Content-Type: application/json');

// Prevent warnings from breaking JSON output
error_reporting(E_ALL);
ini_set('display_errors', 0);

require_once __DIR__ . '/db_connect.php';

$response = [
    "success" => false,
    "data" => [],
    "message" => ""
];

// Correct table name is `user`
$query = "
    SELECT 
        userId,
        CONCAT(firstName, ' ', lastName) AS fullName,
        email,
        contactNumber
    FROM user
    ORDER BY firstName ASC
";

$result = mysqli_query($conn, $query);

if (!$result) {
    $response["message"] = "Database query error: " . mysqli_error($conn);
    echo json_encode($response);
    exit;
}

while ($row = mysqli_fetch_assoc($result)) {
    $response["data"][] = $row;
}

$response["success"] = true;
echo json_encode($response);
exit;
