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
$timestamp = date("Y-m-d H:i:s");
$currentHour = (int) date("H");
$currentMinute = (int) date("i");

// ✅ Function: Check if it's raining using weather API
function isRaining()
{
  $apiKey = "f0a6be9d7e20d0d5ba1c451cd3c506cf";
  $city = "Batangas,PH";
  $units = "metric";
  $apiUrl = "https://api.openweathermap.org/data/2.5/weather?q=$city&units=$units&appid=$apiKey";

  try {
    $response = @file_get_contents($apiUrl);
    if ($response === false) {
      return false; // If API fails, assume no rain (don't block data collection)
    }
    $weatherData = json_decode($response, true);
    if (isset($weatherData['weather'][0]['main'])) {
      $weatherMain = strtolower($weatherData['weather'][0]['main']);
      // Check for rain-related conditions
      $rainConditions = ['rain', 'drizzle', 'thunderstorm', 'shower'];
      return in_array($weatherMain, $rainConditions);
    }
  } catch (Exception $e) {
    return false; // If error, assume no rain
  }
  return false;
}

// ✅ Function: Check if current time is within allowed collection windows
// Daytime: 6am-6pm, Nighttime: 6pm-11pm
function isWithinCollectionWindow($hour)
{
  // Daytime window: 6am (6) to 6pm (18)
  if ($hour >= 6 && $hour < 18) {
    return true;
  }
  // Nighttime window: 6pm (18) to 11pm (23) - from 18:00 to 23:59
  if ($hour >= 18 && $hour <= 23) {
    return true;
  }
  return false;
}

// ✅ Function: Check if enough time has passed since last reading (10 minute interval)
function canCollectData($conn, $location, $minIntervalMinutes = 10)
{
  // Get the last reading timestamp for this location
  $checkSql = "SELECT timestamp FROM readings 
               WHERE location = ? 
               ORDER BY timestamp DESC LIMIT 1";
  $checkStmt = $conn->prepare($checkSql);
  $checkStmt->bind_param("s", $location);
  $checkStmt->execute();
  $result = $checkStmt->get_result();

  if ($result->num_rows === 0) {
    $checkStmt->close();
    return true; // No previous reading, allow first reading
  }

  $lastReading = $result->fetch_assoc();
  $lastTimestamp = strtotime($lastReading['timestamp']);
  $currentTimestamp = time();
  $minutesPassed = ($currentTimestamp - $lastTimestamp) / 60;

  $checkStmt->close();

  // Check if at least minIntervalMinutes (10 mins) have passed
  if ($minutesPassed >= $minIntervalMinutes) {
    return true;
  }

  return false; // Not enough time passed
}

// ✅ Function: Check if we can collect soil moisture and get last valid value if needed
// Purpose: During heavy rain, soil becomes too wet and readings are inaccurate.
// Solution: Wait 5-15 minutes after rain starts before accepting new soil moisture readings.
// During wait period, use the last known valid soil moisture value to maintain data continuity.
function getSoilMoistureValue($conn, $location, $currentSoil, $minWaitMinutes = 5, $maxWaitMinutes = 15)
{
  // Check if it's currently raining
  if (!isRaining()) {
    return ['value' => $currentSoil, 'skipped' => false]; // Not raining, use current reading
  }

  // Get the last valid soil moisture reading for this location
  $checkSql = "SELECT soil, timestamp FROM readings 
               WHERE location = ? AND soil > 0 
               ORDER BY timestamp DESC LIMIT 1";
  $checkStmt = $conn->prepare($checkSql);
  $checkStmt->bind_param("s", $location);
  $checkStmt->execute();
  $result = $checkStmt->get_result();

  if ($result->num_rows === 0) {
    $checkStmt->close();
    return ['value' => $currentSoil, 'skipped' => false]; // No previous reading, allow first reading
  }

  $lastReading = $result->fetch_assoc();
  $lastTimestamp = strtotime($lastReading['timestamp']);
  $currentTimestamp = time();
  $minutesPassed = ($currentTimestamp - $lastTimestamp) / 60;

  $checkStmt->close();

  // Wait at least minWaitMinutes (5 mins) after rain starts
  if ($minutesPassed < $minWaitMinutes) {
    // Not enough time passed, use last valid value
    error_log("Soil moisture reading skipped due to rain delay. Using last known value. Location: $location, Minutes since last reading: " . round($minutesPassed, 2));
    return ['value' => (float) $lastReading['soil'], 'skipped' => true];
  }

  // Enough time has passed (5-15 mins), use current reading but log it
  if ($minutesPassed < $maxWaitMinutes) {
    error_log("Soil moisture collected after rain delay. Location: $location, Minutes since last reading: " . round($minutesPassed, 2));
  }

  return ['value' => $currentSoil, 'skipped' => false];
}

// Basic validation
if ($location && is_numeric($soil) && is_numeric($temp) && is_numeric($humidity) && is_numeric($soil_temp)) {
  // ✅ Check if current time is within allowed collection windows (6am-6pm or 6pm-11pm)
  if (!isWithinCollectionWindow($currentHour)) {
    http_response_code(400);
    $currentTime = date("H:i:s");
    error_log("Data collection blocked - Outside collection window. Location: $location, Time: $currentTime");
    echo "Data collection is only allowed during: 6:00 AM - 6:00 PM (Daytime) or 6:00 PM - 11:00 PM (Nighttime). Current time: $currentTime";
    exit;
  }

  // ✅ Check if enough time has passed since last reading (10 minute interval)
  if (!canCollectData($conn, $location, 10)) {
    http_response_code(429); // Too Many Requests
    $currentTime = date("H:i:s");
    error_log("Data collection blocked - Interval too short. Location: $location, Time: $currentTime");
    echo "Data collection interval: Please wait at least 10 minutes between readings. Current time: $currentTime";
    exit;
  }

  // ✅ Check if we should collect soil moisture data (rain delay check)
  // This will return the soil value to use (current or last valid if raining)
  $soilData = getSoilMoistureValue($conn, $location, (float) $soil, 5, 15);
  $soil = $soilData['value']; // Use the appropriate soil moisture value

  // Prepare and bind (fix: should be "dddd" for 4 doubles)
  $stmt = $conn->prepare("INSERT INTO readings (soil, temp, humidity, soil_temp, location) VALUES (?, ?, ?, ?, ?)");
  $stmt->bind_param("dddd s", $soil, $temp, $humidity, $soil_temp, $location);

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