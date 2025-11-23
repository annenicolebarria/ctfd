<?php
include '../db.php';
date_default_timezone_set("Asia/Manila");

$location = isset($_GET['location']) ? $_GET['location'] : 'solar';
$date = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');

header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="solar_farm_data_' . $date . '.csv"');

$output = fopen('php://output', 'w');

// Header row
fputcsv($output, ['Timestamp', 'Soil Moisture (%)', 'Soil Temp (°C)', 'Humidity (%)', 'Air Temp (°C)']);

$stmt = $conn->prepare("SELECT timestamp, soil, soil_temp, humidity, temp FROM readings WHERE location=? AND DATE(timestamp)=? ORDER BY timestamp ASC");
$stmt->bind_param("ss", $location, $date);
$stmt->execute();
$result = $stmt->get_result();

while ($row = $result->fetch_assoc()) {
  fputcsv($output, [$row['timestamp'], $row['soil'], $row['soil_temp'], $row['humidity'], $row['temp']]);
}

fclose($output);
exit;
?>