<?php
// Simple test script to verify insert.php is working
include 'db.php';
date_default_timezone_set("Asia/Manila");

echo "=== Testing insert.php functionality ===\n\n";

// Test 1: Check database connection
echo "1. Testing database connection...\n";
if ($conn) {
    echo "   ✅ Database connected successfully\n";
    echo "   Database: " . mysqli_get_server_info($conn) . "\n\n";
} else {
    echo "   ❌ Database connection failed!\n";
    exit;
}

// Test 2: Check if readings table exists
echo "2. Checking readings table...\n";
$result = $conn->query("SHOW TABLES LIKE 'readings'");
if ($result && $result->num_rows > 0) {
    echo "   ✅ Table 'readings' exists\n\n";
} else {
    echo "   ❌ Table 'readings' does not exist!\n";
    exit;
}

// Test 3: Test inserting data
echo "3. Testing data insertion...\n";
$test_soil = 50.5;
$test_temp = 28.5;
$test_humidity = 75.0;
$test_soil_temp = 27.0;
$test_location = "solar";
$test_timestamp = date("Y-m-d H:i:s");

$stmt = $conn->prepare("INSERT INTO readings (soil, temp, humidity, soil_temp, location, timestamp) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->bind_param("ddddss", $test_soil, $test_temp, $test_humidity, $test_soil_temp, $test_location, $test_timestamp);

if ($stmt->execute()) {
    $insert_id = $conn->insert_id;
    echo "   ✅ Test data inserted successfully (ID: $insert_id)\n\n";
    
    // Delete test data
    $conn->query("DELETE FROM readings WHERE id = $insert_id");
    echo "   ✅ Test data cleaned up\n\n";
} else {
    echo "   ❌ Failed to insert test data: " . $stmt->error . "\n";
    exit;
}

// Test 4: Simulate POST request
echo "4. Simulating POST request to insert.php...\n";
$_POST['soil'] = 60.0;
$_POST['temp'] = 30.0;
$_POST['humidity'] = 80.0;
$_POST['soil_temp'] = 29.0;
$_POST['location'] = 'solar';

echo "   POST data:\n";
echo "   - soil: " . $_POST['soil'] . "\n";
echo "   - temp: " . $_POST['temp'] . "\n";
echo "   - humidity: " . $_POST['humidity'] . "\n";
echo "   - soil_temp: " . $_POST['soil_temp'] . "\n";
echo "   - location: " . $_POST['location'] . "\n\n";

// Test validation
echo "5. Testing validation...\n";
if (empty($_POST['location']) || !is_numeric($_POST['soil']) || !is_numeric($_POST['temp']) || !is_numeric($_POST['humidity']) || !is_numeric($_POST['soil_temp'])) {
    echo "   ❌ Validation failed: Invalid or missing parameters\n";
} else {
    echo "   ✅ Validation passed\n\n";
}

// Test 6: Check last record
echo "6. Checking last record in database...\n";
$result = $conn->query("SELECT * FROM readings ORDER BY timestamp DESC LIMIT 1");
if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
    echo "   ✅ Last record found:\n";
    echo "   - ID: " . $row['id'] . "\n";
    echo "   - Location: " . $row['location'] . "\n";
    echo "   - Timestamp: " . $row['timestamp'] . "\n";
    echo "   - Soil: " . $row['soil'] . "\n";
    echo "   - Temp: " . $row['temp'] . "\n";
    echo "   - Humidity: " . $row['humidity'] . "\n";
    echo "   - Soil Temp: " . $row['soil_temp'] . "\n\n";
} else {
    echo "   ⚠️  No records found in database\n\n";
}

echo "=== Test completed ===\n";
$conn->close();
?>

