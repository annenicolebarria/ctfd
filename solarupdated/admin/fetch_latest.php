<?php
include '../db.php';
header('Content-Type: application/json');

function getLatest($conn, $location) {
  $stmt = $conn->prepare("SELECT soil AS soil_moisture, soil_temp AS soil_temperature, humidity
                          FROM readings WHERE location = ? ORDER BY timestamp DESC LIMIT 1");
  $stmt->bind_param("s", $location);
  $stmt->execute();
  $result = $stmt->get_result();
  if ($row = $result->fetch_assoc()) {
    return [
      'soil_moisture' => round($row['soil_moisture'], 1),
      'soil_temperature' => $row['soil_temperature'] !== null ? round($row['soil_temperature'], 1) : '--',
      'humidity' => round($row['humidity'], 1)
    ];
  }
  return ['soil_moisture' => '--', 'soil_temperature' => '--', 'humidity' => '--'];
}

echo json_encode([
  'solar' => getLatest($conn, 'solar'),
  'nonsolar' => getLatest($conn, 'nonsolar')
]);
?>
