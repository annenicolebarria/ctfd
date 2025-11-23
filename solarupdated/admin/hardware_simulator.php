<?php
session_start();
include '../db.php';
date_default_timezone_set("Asia/Manila");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$response_message = '';
$base_url = "http://" . $_SERVER['HTTP_HOST'] . str_replace("/admin/hardware_simulator.php", "", $_SERVER['REQUEST_URI']);

// --- ITO ANG LOGIC PARA "TANDAAN" ANG ORAS ---
// Itatakda natin ang default value ng oras
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Kung nag-submit, gamitin ang oras na isinubmit
    $sim_time_value = $_POST['sim_time'];
} else {
    // Kung unang load ng page, gamitin ang totoong oras
    $sim_time_value = date('H:i');
}
// --- HANGGANG DITO ---


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $location = $_POST['location'];
    $soil = $_POST['soil'];
    $temp = $_POST['temp'];
    $humidity = $_POST['humidity'];
    $soil_temp = $_POST['soil_temp'];
    $sim_time = $_POST['sim_time']; // Kunin ang oras mula sa form

    $query_params = http_build_query([
        'location' => $location,
        'soil' => $soil,
        'temp' => $temp,
        'humidity' => $humidity,
        'soil_temp' => $soil_temp,
        'sim_time' => $sim_time // Ipadala ang oras galing sa form
    ]);

    $url = $base_url . "/insert.php?" . $query_params;

    if (ini_get('allow_url_fopen')) {
        $response = @file_get_contents($url); // Added @ to suppress warnings if URL fetch fails
        if ($response === false) {
            $response_message = "<div class='msg error'>Error: Hindi matawagan ang insert.php. Check server logs.</div>";
        } else {
            $response_message = "<div class='msg info'><b>Response mula sa insert.php:</b><br>" . htmlspecialchars($response) . "</div>";
        }
    } else {
        $response_message = "<div class='msg error'>Error: Naka-off ang 'allow_url_fopen' sa iyong server (php.ini).</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Hardware Simulator</title>
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            display: flex;
        }

        .main {
            flex: 1;
            padding: 20px;
            background-color: #f4f4f4;
        }

        h2 {
            color: #004aad;
            margin-top: 0;
        }

        .simulator-form {
            background: #fff;
            padding: 20px 25px;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
        }

        .form-grid div {
            display: flex;
            flex-direction: column;
        }

        .form-grid label {
            font-weight: bold;
            font-size: 14px;
            margin-bottom: 5px;
        }

        .form-grid input,
        .form-grid select {
            padding: 8px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        .btn {
            background: #004aad;
            color: white;
            border: none;
            padding: 10px 18px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            font-weight: bold;
            margin-top: 15px;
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

        .instructions {
            margin-top: 30px;
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            font-size: 14px;
            line-height: 1.6;
        }

        .instructions h3 {
            margin-top: 0;
            color: #004aad;
        }

        .instructions li {
            margin-bottom: 10px;
        }
    </style>
</head>

<body>
    <?php include 'sidebar.php'; ?>
    <div class="main">
        <h2>Hardware Simulator (Test ng `insert.php`)</h2>
        <p>.</p>
        <div class="simulator-form">
            <form method="POST" action="hardware_simulator.php">
                <div class="form-grid">
                    <div>
                        <label for="location">Site:</label>
                        <select name="location" id="location" required>
                            <option value="solar">Solar Farm</option>
                            <option value="nonsolar">Non-Solar Farm</option>
                        </select>
                    </div>
                    <div>
                        <label for="soil">Soil Moisture (%):</label>
                        <input type="number" step="0.1" name="soil" id="soil" value="65.5" required>
                    </div>
                    <div>
                        <label for="temp">Air Temp (°C):</label>
                        <input type="number" step="0.1" name="temp" id="temp" value="28.5" required>
                    </div>
                    <div>
                        <label for="humidity">Humidity (%):</label>
                        <input type="number" step="0.1" name="humidity" id="humidity" value="80.0" required>
                    </div>
                    <div>
                        <label for="soil_temp">Soil Temp (°C):</label>
                        <input type="number" step="0.1" name="soil_temp" id="soil_temp" value="27.2" required>
                    </div>

                    <div>
                        <label for="sim_time">Simulated Time:</label>
                        <input type="time" name="sim_time" id="sim_time"
                            value="<?php echo htmlspecialchars($sim_time_value); ?>" required>
                    </div>
                </div>
                <button type="submit" class="btn">SEND DATA</button>
            </form>
            <?php echo $response_message; ?>
        </div>

    </div>
</body>

</html>