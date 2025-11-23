<?php
session_start();
include '../db.php';
date_default_timezone_set("Asia/Manila");

// Protektahan ang page, para sa admin lang
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$message = '';

// Check kung nag-submit ng form
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $location = $_POST['location'];
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];
    $num_readings = (int) $_POST['num_readings'];

    // Kunin ang start at end time
    $start_time = strtotime($start_date . ' 00:00:00');
    $end_time = strtotime($end_date . ' 23:59:59');

    // Validation
    if ($end_time <= $start_time) {
        $message = "<p class='message error'>Error: Ang 'End Date' ay dapat mas huli kaysa sa 'Start Date'.</p>";
    } elseif ($num_readings <= 0 || $num_readings > 10000) {
        $message = "<p class='message error'>Error: Ang bilang ng readings ay dapat nasa pagitan ng 1 at 10,000.</p>";
    } else {
        // Ihanda ang SQL statement para mabilis ang insert
        $stmt = $conn->prepare("INSERT INTO readings (soil, temp, humidity, soil_temp, location, timestamp) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ddddss", $soil, $temp, $humidity, $soil_temp, $location_param, $timestamp_str);

        $location_param = $location; // Itakda ang location
        $success_count = 0;

        for ($i = 0; $i < $num_readings; $i++) {
            // Gumawa ng realistic random data
            $soil = rand(200, 900) / 10.0;      // 20.0% - 90.0%
            $temp = rand(250, 350) / 10.0;      // 25.0°C - 35.0°C (Air Temp)
            $humidity = rand(600, 950) / 10.0;  // 60.0% - 95.0%
            $soil_temp = rand(260, 320) / 10.0; // 26.0°C - 32.0°C (Soil Temp)

            // Gumawa ng random na oras sa loob ng date range
            $random_time = rand($start_time, $end_time);
            $timestamp_str = date('Y-m-d H:i:s', $random_time);

            // I-execute ang insert
            if ($stmt->execute()) {
                $success_count++;
            }
        }

        $stmt->close();
        $message = "<p class='message success'>Successfully generated $success_count na readings para sa '$location' mula $start_date hanggang $end_date.</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Data Simulator</title>
    <style>
        /* Kopyahin ang styles mula sa sensor_report.php para consistent */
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

        .filters {
            display: flex;
            gap: 20px;
            margin-bottom: 20px;
            flex-wrap: wrap;
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .filters label {
            font-weight: bold;
            font-size: 14px;
            margin-bottom: 5px;
            display: block;
        }

        .filters input,
        .filters select {
            padding: 8px;
            border-radius: 5px;
            border: 1px solid #ccc;
            font-family: 'Segoe UI', sans-serif;
            width: 180px;
        }

        .sim-btn {
            background: #4CAF50;
            /* Green */
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            font-weight: bold;
        }

        .sim-btn:hover {
            background: #45a049;
        }

        .message {
            padding: 15px;
            border-radius: 5px;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .success {
            background: #e8f5e9;
            color: #2e7d32;
            border: 1px solid #c8e6c9;
        }

        .error {
            background: #ffebee;
            color: #c62828;
            border: 1px solid #ffcdd2;
        }

        .how-to {
            margin-top: 30px;
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            font-size: 14px;
            line-height: 1.6;
        }

        .how-to h3 {
            margin-top: 0;
            color: #004aad;
        }

        .how-to li {
            margin-bottom: 10px;
        }
    </style>
</head>

<body>

    <?php include 'sidebar.php'; ?>

    <div class="main">
        <h2>Sensor Data Simulator</h2>
        <p>Gamitin ang tool na ito para gumawa ng random historical data para ma-test ang Analysis Report.</p>

        <?php echo $message; ?>

        <form class="filters" method="POST" action="simulator.php">
            <div>
                <label for="location">Site:</label>
                <select name="location" id="location" required>
                    <option value="solar">Solar Farm</option>
                    <option value="nonsolar">Non-Solar Farm</option>
                </select>
            </div>
            <div>
                <label for="start_date">Start Date:</label>
                <input type="date" name="start_date" id="start_date" required value="<?php echo date('Y-m-01'); ?>">
            </div>
            <div>
                <label for="end_date">End Date:</label>
                <input type="date" name="end_date" id="end_date" required value="<?php echo date('Y-m-t'); ?>">
            </div>
            <div>
                <label for="num_readings">Bilang ng Readings:</label>
                <input type="number" name="num_readings" id="num_readings" value="500" min="1" max="10000"
                    style="width:100px;">
            </div>
            <div style="align-self: end;">
                <button type="submit" class="sim-btn">GENERATE DATA</button>
            </div>
        </form>

        <div class="how-to">
            <h3>Paano Gamitin:</h3>
            <ol>
                <li><strong>Para i-test ang 'Monthly' view:</strong> Pumili ng Start Date at End Date sa loob ng
                    parehong buwan (hal. November 1 hanggang November 30).</li>
                <li><strong>Para i-test ang 'Yearly' view:</strong> Pumili ng Start Date at End Date na sumasaklaw sa
                    maraming buwan sa loob ng isang taon (hal. January 1 hanggang December 31).</li>
                <li>Piliin ang site (Solar o Non-Solar) at ang dami ng data na gusto mong i-generate.</li>
                <li>I-click ang "GENERATE DATA".</li>
                <li>Pumunta sa <a href="analysis_report.php">Analysis Report</a> page at piliin ang buwan o taon na
                    iyong ginawan ng data para makita ang resulta.</li>
            </ol>
        </div>

    </div>

</body>

</html>