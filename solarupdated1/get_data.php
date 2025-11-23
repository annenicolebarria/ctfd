<?php
header('Content-Type: application/json; charset=utf-8');

$conn = new mysqli("localhost", "root", "", "dbsolar");
if ($conn->connect_error) {
  http_response_code(500);
  echo json_encode(['error' => 'DB connection failed: ' . $conn->connect_error]);
  exit;
}

$location = $_GET['location'] ?? '';
$date = $_GET['date'] ?? '';

$data = [
  'moisture' => [],
  'soil_temp' => [],
  'humidity' => [],
  'air_temp' => [],
  'time' => []
];

if ($location === '' || $date === '') {
  echo json_encode($data);
  exit;
}

$sql = "SELECT 
          soil AS moisture,
          soil_temp,
          humidity,
          temp AS air_temp,
          TIME(timestamp) AS time
        FROM readings
        WHERE location = ? AND DATE(timestamp) = ?
        ORDER BY timestamp ASC";

$stmt = $conn->prepare($sql);
if (!$stmt) {
  http_response_code(500);
  echo json_encode(['error' => 'SQL Error: ' . $conn->error]);
  exit;
}

$stmt->bind_param("ss", $location, $date);
$stmt->execute();
$result = $stmt->get_result();

while ($row = $result->fetch_assoc()) {
  $data['moisture'][] = (float)$row['moisture'];
  $data['soil_temp'][] = (float)$row['soil_temp'];
  $data['humidity'][]  = (float)$row['humidity'];
  $data['air_temp'][]  = (float)$row['air_temp'];
  $data['time'][]      = $row['time'];
}

echo json_encode($data);