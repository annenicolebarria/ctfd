<?php
include '../db.php';
session_start();
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
if (isset($_SESSION['message'])) {
  echo "<script>alert('" . $_SESSION['message'] . "');</script>";
  unset($_SESSION['message']);
}
date_default_timezone_set("Asia/Manila");
$date = isset($_GET['date']) ? $_GET['date'] : date("Y-m-d");

$readings = [];
if (isset($_GET['fetch']) && $_GET['fetch'] === '1') {
  $stmt = $conn->prepare("SELECT soil, temp, humidity, soil_temp, timestamp FROM readings WHERE location = ? AND DATE(timestamp) = ? ORDER BY timestamp ASC");
  $location = 'nonsolar';
  $stmt->bind_param("ss", $location, $date);
  $stmt->execute();
  $result = $stmt->get_result();
  $time = [];
  $moisture = [];
  $soilTemp = [];
  $humidity = [];
  $airTemp = [];
  while ($row = $result->fetch_assoc()) {
      $time[] = date('H:i', strtotime($row['timestamp']));
      $moisture[] = $row['soil'];
      $soilTemp[] = $row['soil_temp'];
      $humidity[] = $row['humidity'];
      $airTemp[] = $row['temp']; 
  }
  header('Content-Type: application/json');
  echo json_encode([
      'time' => $time,
      'moisture' => $moisture,
      'soil_temp' => $soilTemp,
      'humidity' => $humidity,
      'air_temp' => $airTemp
  ]);
  exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Non-Solar Farm Dashboard</title>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      display: flex;
    }
    .main {
      flex: 1;
      background-color: #f4f4f4;
      padding: 20px;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }
    .top-nav {
      display: flex;
      justify-content: center;
      align-items: center;
      margin-bottom: 20px;
      flex-wrap: wrap;
      gap: 30px;
    }
    .tabs {
      display: flex;
      justify-content: center;
      flex: 1;
    }
    .tabs a {
      text-decoration: none;
      color: black;
      margin-right: 20px;
      font-weight: bold;
      padding-bottom: 5px;
      border-bottom: 2px solid transparent;
    }
    .tabs a.active {
      color: #004aad;
      border-bottom: 2px solid #004aad;
    }
    .tabs a:hover {
      opacity: 0.8;
    }
    .date-box {
      background-color: white;
      padding: 10px 20px;
      border-radius: 10px;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
    .date-box input[type="date"] {
      border: none;
      background: transparent;
      font-size: 16px;
      font-family: 'Segoe UI', sans-serif;
      cursor: pointer;
    }
    .date-box input[type="date"]:focus {
      outline: none;
    }
    .cards {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
      gap: 20px;
      margin-bottom: 20px;
    }
    .card {
      background-color: white;
      border-radius: 15px;
      padding: 20px;
      text-align: center;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
      cursor: pointer;
      transition: transform 0.2s;
    }
    .card:hover {
      transform: scale(1.03);
    }
    .card h3 {
      margin-bottom: 10px;
    }
    .charts {
      display: flex;
      flex-direction: column;
      gap: 40px;
    }
    .chart-box {
      background-color: white;
      border-radius: 15px;
      padding: 8px 25px 40px 50px;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
      width: 95%;
      height: 360px;
    }
    canvas {
      width: 98% !important;
      height: 90% !important;
    }
    .username {
      color: #004aad;
      font-weight: 600;
      font-size: 14px;
    }
  </style>
</head>
<body>

  <?php include 'sidebar.php'; ?>

  <div class="main">
    <div class="top-nav">
      <div style="display: flex; align-items: center; gap: 10px;">
        <span style="font-size:15px; color:#004aad; font-weight:600;">Filter Date</span>
        <div class="date-box"><input type="date" id="datePicker" value="<?php echo $date; ?>" /></div>
      </div>

      <div style="flex:1; text-align:center;">
        <span style="font-size:20px; color:#004aad; font-weight:700;">Non-Solar Farm Dashboard</span>
      </div>

      <div style="display: flex; align-items: center; gap: 10px; margin-left: auto;">
        <span class="username"><?= htmlspecialchars($_SESSION['user_name']) ?></span>
        <span class="profile-btn" style="pointer-events:none;">
          <img src="https://img.icons8.com/ios-filled/32/004aad/user-male-circle.png" alt="Profile" style="width:28px; height:28px;">
        </span>
      </div>
    </div>

    <h2 style="margin-bottom:10px; color:#004aad;">Current Readings</h2>
    <div class="cards">
      <!-- Removed Overall Soil Readings card -->
      <div class="card"><h3>Soil Moisture</h3><p id="moistureVal">--%</p></div>
      <div class="card"><h3>Soil Temperature</h3><p id="soilTempVal">--°C</p></div>
      <div class="card"><h3>Humidity</h3><p id="humidityVal">--%</p></div>
      <div class="card"><h3>Temperature</h3><p id="airTempVal">--°C</p></div>
    </div>

  

    <h2 style="margin-bottom:10px; color:#004aad;">Graphical Readings</h2>
    <div class="charts">
      <!-- Removed Overall Graphical Readings chart -->
      <div class="chart-box">
        <h4>Soil Moisture</h4>
        <canvas id="moistureChart"></canvas>
        <div style="margin-top:10px; font-size:0.9em; color:#555;">
          <strong>Threshold Indicator:</strong> <span style="color:green;">Good (20-60%)</span> | <span style="color:orange;">Moderate (10-20%)</span> | <span style="color:red;">Bad/Critical (<10% or >60%)</span>
        </div>
      </div>
      <div class="chart-box">
        <h4>Soil Temperature</h4>
        <canvas id="tempChart"></canvas>
        <div style="margin-top:10px; font-size:0.9em; color:#555;">
          <strong>Threshold Indicator:</strong> <span style="color:green;">Good (20-30°C)</span> | <span style="color:orange;">Moderate (30-35°C)</span> | <span style="color:red;">Bad/Critical (<20°C or >35°C)</span>
        </div>
      </div>
      <div class="chart-box">
        <h4>Humidity</h4>
        <canvas id="humidityChart"></canvas>
        <div style="margin-top:10px; font-size:0.9em; color:#555;">
          <strong>Threshold Indicator:</strong> <span style="color:green;">Good (60-80%)</span> | <span style="color:red;">Bad/Critical (<60% or >80%)</span>
        </div>
      </div>
      <div class="chart-box">
        <h4>Temperature</h4>
        <canvas id="temperature"></canvas>
        <div style="margin-top:10px; font-size:0.9em; color:#555;">
          <strong>Threshold Indicator:</strong> <span style="color:green;">Good (20-30°C)</span> | <span style="color:red;">Bad/Critical (<20°C or >30°C)</span>
        </div>
      </div>
    </div>

    <footer style="margin-top:auto; text-align:center; color:#888; font-size:13px; padding:10px 0;">
      &copy; <?= date('Y') ?> Non-Solar Farm Dashboard. All rights reserved.
    </footer>
  </div>

  <script>
    const thresholds = {
      soilMoisture: { bad: [0, 10], moderate: [10, 20], good: [20, 60], critical: [60, 100] },
      soilTemp: { bad: [0, 20], good: [20, 30], critical: [35, 100] },
      humidity: { bad: [0, 60], good: [60, 80], critical: [80, 100] },
      airTemp: { bad: [0, 20], good: [20, 30], critical: [30, 100] }
    };

    const moistureChart = new Chart(document.getElementById('moistureChart'), createChartConfig('Soil Moisture', '#007bff'));
    const tempChart = new Chart(document.getElementById('tempChart'), createChartConfig('Soil Temperature', '#ff9800'));
    const humidityChart = new Chart(document.getElementById('humidityChart'), createChartConfig('Humidity', '#00b894'));
    const airTempChart = new Chart(document.getElementById('temperature'), createChartConfig('Temperature', '#e74c3c'));

    function getColor(value, sensor) {
      const t = thresholds[sensor];
      if (sensor === 'soilMoisture') {
        if (value < t.bad[1]) return 'red';
        if (value >= t.moderate[0] && value < t.moderate[1]) return 'orange';
        if (value >= t.good[0] && value < t.good[1]) return 'green';
        return 'red';
      } else if (sensor === 'soilTemp') {
        if (value < t.bad[1]) return 'red';
        if (value >= t.good[0] && value < t.good[1]) return 'green';
        if (value >= 30 && value <= 35) return 'orange';
        return 'red';
      } else if (sensor === 'humidity') {
        if (value < t.bad[1]) return 'red';
        if (value >= t.good[0] && value < t.good[1]) return 'green';
        return 'red';
      } else if (sensor === 'airTemp') {
        if (value < t.bad[1]) return 'red';
        if (value >= t.good[0] && value < t.good[1]) return 'green';
        return 'red';
      }
      return 'gray';
    }

    function createChartConfig(label, color) {
      let yMin, yMax;
      if (label === 'Soil Temperature') { yMin = 15; yMax = 40; }
      if (label === 'Soil Moisture') { yMin = 0; yMax = 100; }
      if (label === 'Humidity') { yMin = 50; yMax = 100; }
      if (label === 'Air Temperature' || label === 'Temperature') { yMin = 15; yMax = 40; }
      return {
        type: 'line',
        data: {
          labels: [],
          datasets: [{
            label,
            data: [],
            borderColor: color,
            backgroundColor: color + '22',
            fill: true,
            tension: 0.4,
            pointRadius: 3,
            pointBackgroundColor: [], // Will be set dynamically
            pointBorderColor: color, // USE SAME AS LINE COLOR, REMOVES BLACK BORDER
          }]
        },
        options: {
          responsive: true, maintainAspectRatio: false,
          plugins: { legend: { display: true } },
          scales: {
            x: { grid: { color: "#e0e0e0" }, ticks: { autoSkip: true } },
            y: { min: yMin, max: yMax, grid: { color: "#e0e0e0" } }
          }
        }
      };
    }

    function scaleMoisture(raw) {
      // Moisture is already in % (0-100), no scaling needed
      return Number(raw);
}
    function scaleSoilTemp(raw) {
      // Assume sensor gives °C directly, else adjust here
      return Number(raw);
    }
    // AYUSIN: Kung humidity ay percent na sa database, huwag nang i-scale!
    function scaleHumidity(raw) {
      return Number(raw);
    }
    function scaleAirTemp(raw) {
      // Assume sensor gives °C directly, else adjust here
      return Number(raw);
    }

    // Update your loadData function to use scaling for all sensors
    function loadData(site, date) {
      fetch(`nonsolar_dashboard.php?location=${site}&date=${date}&fetch=1`)
        .then(res => res.json())
        .then(data => {
          const time = data.time;
          const moisture = data.moisture.map(v => scaleMoisture(Number(v)));
          const soilTemp = data.soil_temp.map(v => scaleSoilTemp(Number(v)));
          const humidity = data.humidity.map(v => scaleHumidity(Number(v))); // NO SCALING!
          const airTemp = data.air_temp.map(v => scaleAirTemp(Number(v)));

          if (!time.length) {
            [moistureChart, tempChart, humidityChart, airTempChart].forEach(c => {
              c.data.labels = [];
              c.data.datasets[0].data = [];
              c.update();
            });
            document.getElementById('moistureVal').textContent = '--%';
            document.getElementById('soilTempVal').textContent = '--°C';
            document.getElementById('humidityVal').textContent = '--%';
            document.getElementById('airTempVal').textContent = '--°C';
            return;
          }

          // Update Moisture
          moistureChart.data.labels = time;
          moistureChart.data.datasets[0].data = moisture;
          moistureChart.data.datasets[0].pointBackgroundColor = moisture.map(v => getColor(v, 'soilMoisture'));
          moistureChart.update();

          // Soil Temp
          tempChart.data.labels = time;
          tempChart.data.datasets[0].data = soilTemp;
          tempChart.data.datasets[0].pointBackgroundColor = soilTemp.map(v => getColor(v, 'soilTemp'));
          tempChart.update();

          // Humidity
          humidityChart.data.labels = time;
          humidityChart.data.datasets[0].data = humidity;
          humidityChart.data.datasets[0].pointBackgroundColor = humidity.map(v => getColor(v, 'humidity'));
          humidityChart.update();

          // Air Temp
          airTempChart.data.labels = time;
          airTempChart.data.datasets[0].data = airTemp;
          airTempChart.data.datasets[0].pointBackgroundColor = airTemp.map(v => getColor(v, 'airTemp'));
          airTempChart.update();

          // Update cards
          document.getElementById('moistureVal').textContent = moisture.at(-1) + '%';
          document.getElementById('moistureVal').style.color = getColor(moisture.at(-1), 'soilMoisture');

          document.getElementById('soilTempVal').textContent = soilTemp.at(-1) + '°C';
          document.getElementById('soilTempVal').style.color = getColor(soilTemp.at(-1), 'soilTemp');

          document.getElementById('humidityVal').textContent = humidity.at(-1) + '%';
          document.getElementById('humidityVal').style.color = getColor(humidity.at(-1), 'humidity');

          document.getElementById('airTempVal').textContent = airTemp.at(-1) + '°C';
          document.getElementById('airTempVal').style.color = getColor(airTemp.at(-1), 'airTemp');
        })
        .catch(err => console.error("Failed to load data:", err));
    }

    window.onload = () => {
      const currentDate = document.getElementById("datePicker").value;
      loadData('nonsolar', currentDate);
    };
    document.getElementById("datePicker").addEventListener("change", e => {
      loadData('nonsolar', e.target.value);
    });
  </script>
</body>
</html>
