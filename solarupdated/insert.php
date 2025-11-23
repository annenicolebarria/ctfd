<?php
// Isama ang database connection
include 'db.php'; //

// Itakda ang timezone sa Pilipinas
date_default_timezone_set("Asia/Manila");

$log_interval_minutes = 60; 

$sim_time = $_GET['sim_time'] ?? $_POST['sim_time'] ?? '';

if (!empty($sim_time)) {

  $time_str = trim($sim_time);
  
  if (preg_match('/\d{1,2}:\d{2}\s*(AM|PM)/i', $time_str)) {
    // Convert 12-hour format to 24-hour format
    $date_obj = DateTime::createFromFormat('g:i A', $time_str);
    if ($date_obj) {
      $time_24 = $date_obj->format('H:i:s');
    } else {
      // Fallback: try with seconds
      $date_obj = DateTime::createFromFormat('g:i:s A', $time_str);
      $time_24 = $date_obj ? $date_obj->format('H:i:s') : substr($time_str, 0, 5) . ':00';
    }
  } else {
    // Already in 24-hour format (HH:MM or HH:MM:SS) - from HTML5 time input
    $time_24 = $time_str;
    // Add seconds if not present (HTML5 time input sends HH:MM only)
    if (strlen($time_24) == 5) {
      $time_24 .= ':00';
    }
  }
  
  // Combine with today's date to create full datetime
  $date_str = date('Y-m-d');
  $simulated_timestamp = strtotime($date_str . ' ' . $time_24);

  // Validate the timestamp
  if ($simulated_timestamp === false) {
    // Fallback: use current time if parsing failed
    $current_hour = (int) date('H');
    $current_time = time();
    $timestamp_for_db = date("Y-m-d H:i:s");
  } else {
    $current_hour = (int) date('H', $simulated_timestamp);      // Oras para sa hour check
    $current_time = $simulated_timestamp;                      // Oras para sa 15-min check
    $timestamp_for_db = date("Y-m-d H:i:s", $simulated_timestamp); // Oras na ilalagay sa DB
  }
} else {
  // Kung galing sa totoong hardware (walang sim_time), gamitin ang totoong oras
  $current_hour = (int) date('H');
  $current_time = time();
  $timestamp_for_db = date("Y-m-d H:i:s");
}
// --- HANGGANG DITO ---

// Kunin ang sensor data
$location = $_GET['location'] ?? $_POST['location'] ?? '';
$soil = $_GET['soil'] ?? $_POST['soil'] ?? '';
$temp = $_GET['temp'] ?? $_POST['temp'] ?? '';
$humidity = $_GET['humidity'] ?? $_POST['humidity'] ?? '';
$soil_temp = $_GET['soil_temp'] ?? $_POST['soil_temp'] ?? '';

// === 1. Basic Validation ===
if (empty($location) || !is_numeric($soil) || !is_numeric($temp) || !is_numeric($humidity) || !is_numeric($soil_temp)) {
  echo "Error: Invalid or missing parameters.";
  exit;
}

// === 1.5. (BINAGO) Check para sa Negative Values ===
// Ito yung request ng client mo na i-disregard ang "basta negative"
if ($soil < 0 || $temp < 0 || $humidity < 0 || $soil_temp < 0) {
  echo "Error: Disregarding negative/error sensor value. Data not saved.";
  exit; // Hihinto dito at hindi isasave ang data
}

// === 1.6. (BAGONG FEATURE) Abnormal Value Detection (Heavy Rain) ===
// Thresholds para sa heavy rain detection
$abnormal_humidity_threshold = 95;  // Humidity > 95% indicates heavy rain
$abnormal_soil_threshold = 90;      // Soil Moisture > 90% indicates saturated soil
$pause_duration_min = 15;           // Minimum pause duration: 15 minutes
$pause_duration_max = 30;           // Maximum pause duration: 30 minutes

// Check kung current values ay abnormal (heavy rain indicators)
$is_abnormal = false;
$abnormal_reason = [];

if ($humidity > $abnormal_humidity_threshold) {
  $is_abnormal = true;
  $abnormal_reason[] = "High Humidity ({$humidity}% > {$abnormal_humidity_threshold}%)";
}

if ($soil > $abnormal_soil_threshold) {
  $is_abnormal = true;
  $abnormal_reason[] = "High Soil Moisture ({$soil}% > {$abnormal_soil_threshold}%)";
}

// Kunin ang last record para sa SPECIFIC location na ito
// IMPORTANT: Filter by location para independent ang solar at nonsolar
$stmt_check = $conn->prepare("SELECT timestamp, humidity, soil, location FROM readings WHERE location = ? ORDER BY timestamp DESC LIMIT 1");
$stmt_check->bind_param("s", $location);
$stmt_check->execute();
$result = $stmt_check->get_result();
$stmt_check->close();

if ($result->num_rows > 0) {
  $last_row = $result->fetch_assoc();
  $last_timestamp = strtotime($last_row['timestamp']);
  $last_humidity = floatval($last_row['humidity']);
  $last_soil = floatval($last_row['soil']);
  $last_location = $last_row['location'] ?? '';

  // Double verify na same location (safety check)
  if ($last_location !== $location) {
    // Kung hindi match ang location, treat as no previous record
    // Proceed to insertion without interval check
  } else {
    // Gagamitin na nito ang $current_time (galing man sa sim o sa totoong oras)
    $minutes_since_last = ($current_time - $last_timestamp) / 60;

    // Check kung last reading ay abnormal din
    $last_was_abnormal = ($last_humidity > $abnormal_humidity_threshold) || ($last_soil > $abnormal_soil_threshold);

    // === HEAVY RAIN PAUSE LOGIC ===
    if ($is_abnormal) {
      // Kung current reading ay abnormal
      if ($last_was_abnormal) {
        // Kung last reading ay abnormal din, nasa pause period tayo
        // Check kung enough time na ang nakalipas (15-30 minutes) para mag-resume
        if ($minutes_since_last < $pause_duration_min) {
          // Mas mababa sa minimum pause duration (15 mins), huwag pa mag-insert
          $remaining_mins = $pause_duration_min - $minutes_since_last;
          echo "Warning: Abnormal values detected (Heavy Rain). Collection paused. Will resume in approximately " . round($remaining_mins) . " minutes. Reasons: " . implode(", ", $abnormal_reason);
          exit;
        } elseif ($minutes_since_last >= $pause_duration_max) {
          // Mas malaki sa maximum pause duration (30 mins), resume na (insert this reading)
          // I-insert ito bilang transition reading mula sa abnormal period
          // Continue to insertion below
        } else {
          // Nasa gitna ng pause period (15-30 mins), huwag pa mag-insert
          $elapsed_mins = $minutes_since_last;
          echo "Warning: Abnormal values still detected (Heavy Rain). Collection paused. Elapsed: " . round($elapsed_mins) . " minutes. Will resume after " . round($pause_duration_max - $elapsed_mins) . " more minutes. Reasons: " . implode(", ", $abnormal_reason);
          exit;
        }
      } else {
        // First time na-detect ang abnormal values (last reading was normal)
        // I-insert ito bilang first abnormal reading, then pause ang next readings
        // Continue to insertion below - this will be the last reading before pause
      }
    } else {
      // Current reading ay normal
      if ($last_was_abnormal && $minutes_since_last < $pause_duration_min) {
        // Last reading ay abnormal pero current ay normal, pero nasa pause period pa
        // Huwag pa mag-insert para sigurado na tapos na ang heavy rain
        $remaining_mins = $pause_duration_min - $minutes_since_last;
        echo "Warning: Recently detected heavy rain. Collection paused. Will resume in approximately " . round($remaining_mins) . " minutes to ensure conditions stabilize.";
        exit;
      }
      // Kung last reading ay normal or tapos na ang pause period, continue to insertion
    }

    // Regular interval check (hindi affected ng abnormal detection)
    // IMPORTANT: Interval check ay PER LOCATION - dapat independent ang solar at nonsolar
    // Kung same simulated time lang pero different location, dapat allowed
    // Pero kung same location at same/different time na within the interval (1 hour), reject
    if ($minutes_since_last < $log_interval_minutes && !$is_abnormal) {
      // Only reject if it's the same location AND within the interval
      // Allow if it's different location (even if same time) - pero dapat hindi na mangyari kasi filtered by location na
      echo "Error: Data already logged for '$location' within the last $log_interval_minutes minutes. (" . round($minutes_since_last, 1) . " mins ago)";
      exit;
    }
  } // End of location match check
} else {
  // Kung walang previous record for this location, proceed to insert (first time)
  // No interval check needed - different location from any existing data
}

// === 4. Lahat ng Checks ay Pasado. I-insert ang Data. ===
// Siguraduhin na kasama ang 'timestamp' sa query
// Convert to proper types before binding
$soil_float = (float)$soil;
$temp_float = (float)$temp;
$humidity_float = (float)$humidity;
$soil_temp_float = (float)$soil_temp;

$stmt = $conn->prepare("INSERT INTO readings (soil, temp, humidity, soil_temp, location, timestamp) VALUES (?, ?, ?, ?, ?, ?)");
// Bind parameters: d=double, s=string (6 parameters: 4 doubles + 2 strings)
$stmt->bind_param("ddddss", $soil_float, $temp_float, $humidity_float, $soil_temp_float, $location, $timestamp_for_db);

if ($stmt->execute()) {
  echo "Data inserted successfully";

  // Gamitin ang $timestamp_for_db para sa sensor status
  $timestamp = $timestamp_for_db;

  if ($soil != 0 || $temp != 0 || $humidity != 0 || $soil_temp != 0) {
    $sensors = [
      'Soil Moisture' => $soil,
      'Temperature' => $temp,
      'Humidity' => $humidity,
      'Soil Temperature' => $soil_temp
    ];

    foreach ($sensors as $sensor_name => $value) {
      if ($value != 0) {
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
$conn->close();
?>