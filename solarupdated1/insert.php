<?php
// Connect to the database
$conn = new mysqli("localhost", "root", "", "dbsolar");

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Get sensor data from URL or POST
$location = $_GET['location'] ?? $_POST['location'] ?? '';
$soil = $_GET['soil'] ?? $_POST['soil'] ?? '';
$temp = $_GET['temp'] ?? $_POST['temp'] ?? '';
$humidity = $_GET['humidity'] ?? $_POST['humidity'] ?? '';
$soil_temp = $_GET['soil_temp'] ?? $_POST['soil_temp'] ?? '';
$date = date("Y-m-d");
$time = date("H:i:s");

// Basic validation
if ($location && is_numeric($soil) && is_numeric($temp) && is_numeric($humidity) && is_numeric($soil_temp)) {
  // Prepare and bind
  $stmt = $conn->prepare("INSERT INTO readings (soil, temp, humidity, soil_temp, location) VALUES (?, ?, ?, ?, ?)");
  $stmt->bind_param("ddd ds", $soil, $temp, $humidity, $soil_temp, $location);

if ($stmt->execute()) {
  echo "Data inserted successfully";

  // Update sensor_status table for real-time status
  $timestamp = date("Y-m-d H:i:s");

  // Only update if data is valid (not all zeros)
  if ($soil != 0 || $temp != 0 || $humidity != 0 || $soil_temp != 0) {
    $sensors = [
      'Soil Moisture' => $soil,
      'Temperature' => $temp,
      'Humidity' => $humidity,
      'Soil Temperature' => $soil_temp
    ];

    foreach ($sensors as $sensor_name => $value) {
      if ($value != 0) { // Only update if sensor value is not zero
        $update_stmt = $conn->prepare("INSERT INTO sensor_status (sensor_name, last_reported, farm_type) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE last_reported = VALUES(last_reported)");
        $update_stmt->bind_param("sss", $sensor_name, $timestamp, $location);
        $update_stmt->execute();
        $update_stmt->close();
      }
    }
  }
} else {
  echo "Error inserting data: " . $stmt->error;
}
$stmt->close();
} else {
  echo "Invalid or missing parameters.";
}

$conn->close();
?>