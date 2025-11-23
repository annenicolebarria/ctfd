<?php
session_start();
include '../db.php';
date_default_timezone_set("Asia/Manila");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$response_message = '';
$base_url = "http://" . $_SERVER['HTTP_HOST'] . str_replace("/admin/test_simulator.php", "", $_SERVER['REQUEST_URI']);


$sim_time_value = date('H:i');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $location = $_POST['location'];
    $soil = $_POST['soil'];
    $temp = $_POST['temp'];
    $humidity = $_POST['humidity'];
    $soil_temp = $_POST['soil_temp'];
    $sim_time = $_POST['sim_time'] ?? date('H:i');

    $postData = http_build_query([
        'location' => $location,
        'soil' => $soil,
        'temp' => $temp,
        'humidity' => $humidity,
        'soil_temp' => $soil_temp,
        'sim_time' => $sim_time
    ]);


    $url = $base_url . "/insert.php";

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($response === false) {
        $response_message = "<div class='msg error'>Error: Hindi matawagan ang insert.php. Check server logs.</div>";
    } else {
        // Determine message type based on response
        $msgClass = 'info';
        if (strpos($response, 'Warning') !== false || strpos($response, 'Abnormal') !== false) {
            $msgClass = 'warning';
        } elseif (strpos($response, 'Error') !== false) {
            $msgClass = 'error';
        } elseif (strpos($response, 'successfully') !== false) {
            $msgClass = 'success';
        }

        $response_message = "<div class='msg {$msgClass}'><b>HTTP {$httpCode} - Server Response:</b><br>" . nl2br(htmlspecialchars($response)) . "</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Arduino Test Simulator</title>
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            display: flex;
            background-color: #f4f7fb;
        }

        .main {
            flex: 1;
            padding: 25px 30px;
        }

        h2 {
            color: #004aad;
            margin-top: 0;
        }

        .simulator-form {
            background: #fff;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 15px;
            margin-bottom: 20px;
        }

        .form-grid div {
            display: flex;
            flex-direction: column;
        }

        .form-grid label {
            font-weight: bold;
            font-size: 14px;
            margin-bottom: 5px;
            color: #333;
        }

        .form-grid input,
        .form-grid select {
            padding: 10px;
            border-radius: 5px;
            border: 1px solid #ccc;
            font-size: 14px;
        }

        .scenarios {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 10px;
            margin-bottom: 20px;
        }

        .scenario-btn {
            padding: 12px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            font-weight: bold;
            transition: 0.3s;
        }

        .scenario-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
        }

        .scenario-normal {
            background: #4CAF50;
            color: white;
        }

        .scenario-heavy-rain {
            background: #2196F3;
            color: white;
        }

        .scenario-extreme {
            background: #FF5722;
            color: white;
        }

        .scenario-low {
            background: #FF9800;
            color: white;
        }

        .btn {
            background: #004aad;
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
            margin-top: 10px;
        }

        .btn:hover {
            background: #00337a;
        }

        .msg {
            padding: 15px;
            border-radius: 5px;
            font-weight: bold;
            margin: 20px 0 0 0;
            border: 1px solid;
        }

        .msg.error {
            background: #ffebee;
            color: #c62828;
            border-color: #ffcdd2;
        }

        .msg.info {
            background: #e3f2fd;
            color: #0d47a1;
            border-color: #bbdefb;
        }

        .msg.success {
            background: #e8f5e9;
            color: #2e7d32;
            border-color: #c8e6c9;
        }

        .msg.warning {
            background: #fff3e0;
            color: #e65100;
            border-color: #ffe0b2;
        }

        .instructions {
            margin-top: 30px;
            background: #fff;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            font-size: 14px;
            line-height: 1.8;
        }

        .instructions h3 {
            margin-top: 0;
            color: #004aad;
        }

        .instructions ul {
            margin: 10px 0;
            padding-left: 20px;
        }

        .instructions li {
            margin-bottom: 10px;
        }

        .test-checklist {
            background: #fff9c4;
            padding: 15px;
            border-radius: 5px;
            margin-top: 15px;
            border-left: 4px solid #fbc02d;
        }

        .test-checklist h4 {
            margin-top: 0;
            color: #f57f17;
        }

        .test-checklist ul {
            margin: 10px 0;
        }
    </style>
</head>

<body>
    <?php include 'sidebar.php'; ?>
    <div class="main">
        <h2>🧪 Arduino & System Test Simulator</h2>
        <p>Ito ang tool para i-test ang system mo kahit wala pang hardware. Simulate mo ang Arduino data sending.</p>

        <div class="simulator-form">
            <form method="POST" action="test_simulator.php" id="testForm">
                <div class="form-grid">
                    <div>
                        <label for="location">Site/Location:</label>
                        <select name="location" id="location" required>
                            <option value="solar">Solar Farm</option>
                            <option value="nonsolar" selected>Non-Solar Farm</option>
                        </select>
                    </div>
                    <div>
                        <label for="soil">Soil Moisture (%):</label>
                        <input type="number" step="0.1" name="soil" id="soil" value="65.5" required>
                    </div>
                    <div>
                        <label for="temp">Air Temperature (°C):</label>
                        <input type="number" step="0.1" name="temp" id="temp" value="28.5" required>
                    </div>
                    <div>
                        <label for="humidity">Humidity (%):</label>
                        <input type="number" step="0.1" name="humidity" id="humidity" value="75.0" required>
                    </div>
                    <div>
                        <label for="soil_temp">Soil Temperature (°C):</label>
                        <input type="number" step="0.1" name="soil_temp" id="soil_temp" value="27.2" required>
                    </div>
                    <div>
                        <label for="sim_time">Simulated Time:</label>
                        <input type="time" name="sim_time" id="sim_time"
                            value="<?php echo htmlspecialchars($sim_time_value); ?>" required>
                    </div>
                </div>

                <div>
                    <label style="margin-bottom: 10px; display: block;"><strong>Quick Test Scenarios:</strong></label>
                    <div class="scenarios">
                        <button type="button" class="scenario-btn scenario-normal" onclick="setScenario('normal')">
                            ✅ Normal Values
                        </button>
                        <button type="button" class="scenario-btn scenario-heavy-rain"
                            onclick="setScenario('heavy-rain')">
                            🌧️ Heavy Rain (Humidity > 95%)
                        </button>
                        <button type="button" class="scenario-btn scenario-heavy-rain"
                            onclick="setScenario('heavy-rain-soil')">
                            🌧️ Heavy Rain (Soil > 90%)
                        </button>
                        <button type="button" class="scenario-btn scenario-extreme" onclick="setScenario('extreme')">
                            ⛈️ Extreme (Both High)
                        </button>
                        <button type="button" class="scenario-btn scenario-low" onclick="setScenario('low')">
                            ☀️ Low Values
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn">📤 Send Data (Simulate Arduino)</button>
            </form>

            <?php echo $response_message; ?>
        </div>

        <div class="instructions">
            <h3>📖 Paano i-Test ang System:</h3>

            <div class="test-checklist">
                <h4>✅ Test Checklist para sa Heavy Rain Detection:</h4>
                <ul>
                    <li><strong>Test 1 - Normal Data:</strong> I-click ang "Normal Values" button, then Send. Dapat
                        successful ang insertion.</li>
                    <li><strong>Test 2 - First Heavy Rain Detection:</strong> I-click ang "Heavy Rain" button, then
                        Send. Dapat ma-insert ang first abnormal reading.</li>
                    <li><strong>Test 3 - Pause Period:</strong> After Test 2, wait 1 minute lang, then Send ulit with
                        heavy rain values. Dapat may warning na "Collection paused" kasi < 15 mins pa lang.</li>
                    <li><strong>Test 4 - Simulate 15+ Minutes:</strong> I-change ang "Simulated Time" to 15+ minutes
                        ahead (hal. 10:00 → 10:16), then Send. Dapat ma-resume na ang collection (ma-insert na ulit).
                    </li>
                    <li><strong>Test 5 - Normal After Rain:</strong> After pause period, send normal values. Dapat
                        successful ulit.</li>
                </ul>
            </div>

            <h4>🎯 Testing Scenarios:</h4>
            <ul>
                <li><strong>✅ Normal Values:</strong> Regular sensor readings (Soil: 50-70%, Humidity: 60-80%, Temp:
                    25-30°C)</li>
                <li><strong>🌧️ Heavy Rain (Humidity > 95%):</strong> Simulates heavy rain detected via high humidity
                </li>
                <li><strong>🌧️ Heavy Rain (Soil > 90%):</strong> Simulates saturated soil from heavy rain</li>
                <li><strong>⛈️ Extreme:</strong> Both humidity and soil moisture are abnormally high</li>
                <li><strong>☀️ Low Values:</strong> Very low readings (sunny day scenario)</li>
            </ul>

            <h4>🔍 What to Check:</h4>
            <ul>
                <li><strong>15-Minute Interval:</strong> Try sending data twice within 15 minutes - dapat may error na
                    "already logged within interval"</li>
                <li><strong>Heavy Rain Detection:</strong> Send heavy rain values → Dapat may warning message</li>
                <li><strong>Pause/Resume:</strong> After heavy rain detected, wait 15-30 mins (change simulated time),
                    then try again</li>
                <li><strong>Database:</strong> Check sa dashboard/comparison page kung naka-save ang data</li>
            </ul>

            <h4>💡 Tips:</h4>
            <ul>
                <li>Gamitin ang "Simulated Time" para i-test ang 15-minute interval at pause/resume logic</li>
                <li>I-check ang database directly (phpMyAdmin) para makita ang actual timestamps</li>
                <li>I-check ang Comparison page para makita kung nag-appear ang data sa dashboard</li>
                <li>Try sending multiple readings in sequence para ma-test ang different scenarios</li>
            </ul>
        </div>
    </div>

    <script>
        function setScenario(type) {
            const form = document.getElementById('testForm');

            switch (type) {
                case 'normal':
                    document.getElementById('soil').value = '65.5';
                    document.getElementById('temp').value = '28.5';
                    document.getElementById('humidity').value = '75.0';
                    document.getElementById('soil_temp').value = '27.2';
                    break;

                case 'heavy-rain':
                    // Heavy rain via high humidity (>95%)
                    document.getElementById('soil').value = '75.0';
                    document.getElementById('temp').value = '26.0';
                    document.getElementById('humidity').value = '96.5'; // > 95% = Heavy Rain
                    document.getElementById('soil_temp').value = '26.5';
                    break;

                case 'heavy-rain-soil':
                    // Heavy rain via saturated soil (>90%)
                    document.getElementById('soil').value = '92.0'; // > 90% = Saturated
                    document.getElementById('temp').value = '27.0';
                    document.getElementById('humidity').value = '85.0';
                    document.getElementById('soil_temp').value = '27.0';
                    break;

                case 'extreme':
                    // Both humidity and soil are abnormally high
                    document.getElementById('soil').value = '95.0'; // > 90%
                    document.getElementById('temp').value = '25.5';
                    document.getElementById('humidity').value = '97.5'; // > 95%
                    document.getElementById('soil_temp').value = '26.0';
                    break;

                case 'low':
                    // Low values (sunny day)
                    document.getElementById('soil').value = '30.0';
                    document.getElementById('temp').value = '32.0';
                    document.getElementById('humidity').value = '45.0';
                    document.getElementById('soil_temp').value = '30.5';
                    break;
            }
        }
    </script>
</body>

</html>