<?php
session_start();
include '../db.php';
if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit();
}
date_default_timezone_set("Asia/Manila");
$date = date("Y-m-d");
$currentPage = 'comparison';

// ✅ WEATHER DATA
$apiKey = "f0a6be9d7e20d0d5ba1c451cd3c506cf";
$city = "Batangas,PH";
$units = "metric";
$apiUrl = "https://api.openweathermap.org/data/2.5/weather?q=$city&units=$units&appid=$apiKey";
$response = file_get_contents($apiUrl);
$weatherData = json_decode($response, true);
$temp = round($weatherData['main']['temp']);
$desc = ucfirst($weatherData['weather'][0]['description']);
$humidity = $weatherData['main']['humidity'];
$wind = $weatherData['wind']['speed'];
$icon = $weatherData['weather'][0]['icon'];
$time = date("g:i A");
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Comparison</title>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }

    /* HEADER */
    .top-header {
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      margin-bottom: 15px;
      flex-wrap: wrap;
      position: relative;
    }

    .top-header>div:first-child {
      text-align: center;
      width: 100%;
    }

    .top-header h1 {
      color: #004aad;
      font-size: 26px;
      margin: 0;
    }

    .subtitle {
      color: #666;
      font-size: 14px;
      margin-top: 3px;
    }

    .profile-section {
      display: flex;
      align-items: center;
      gap: 10px;
      position: absolute;
      right: 0;
      top: 0;
      margin: 10px 30px 0 0;
    }

    .username {
      color: #004aad;
      font-weight: 600;
    }

    .profile-btn {
      background: #fff;
      border: none;
      border-radius: 50%;
      width: 42px;
      height: 42px;
      box-shadow: 0 3px 8px rgba(0, 0, 0, 0.1);
      display: flex;
      align-items: center;
      justify-content: center;
    }

    /* WEATHER + CARD ROW */
    .top-row {
      display: flex;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 20px;
      margin-bottom: 25px;
    }

    .weather-panel {
      flex: 1;
      min-width: 260px;
      background: linear-gradient(135deg, #e3f0ff 0%, #b3dbfc 60%, #73b9f3 100%);
      border-radius: 20px;
      padding: 20px;
      color: #004aad;
      text-align: center;
      box-shadow: 0 4px 24px rgba(115, 185, 243, 0.18);
    }

    .weather-panel img {
      width: 70px;
      height: 70px;
    }

    .weather-panel .temp {
      font-size: 28px;
      font-weight: 700;
    }

    .weather-panel .desc {
      font-size: 16px;
      margin-top: -5px;
    }

    .weather-panel .details {
      font-size: 14px;
      line-height: 1.5;
    }

    .cards-row {
      display: flex;
      flex: 2;
      justify-content: center;
      gap: 20px;
      flex-wrap: wrap;
    }

    .card {
      background: #fff;
      border-radius: 20px;
      padding: 20px;
      text-align: center;
      width: 220px;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
      transition: 0.3s;
      cursor: pointer;
    }

    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
    }

    .card h3 {
      color: #004aad;
      margin-bottom: 10px;
    }

    .card p {
      font-size: 15px;
      margin: 4px 0;
    }

    .good {
      color: green;
      font-weight: bold;
    }

    .poor {
      color: red;
      font-weight: bold;
    }

    /* CHART AREA */
    .top-nav {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 20px;
      flex-wrap: wrap;
    }

    .top-nav h2 {
      color: #004aad;
      font-size: 20px;
    }

    .date-box {
      background-color: white;
      padding: 10px 20px;
      border-radius: 10px;
      box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    }

    .charts {
      display: flex;
      flex-direction: column;
      gap: 35px;
    }

    .chart-box {
      background-color: white;
      border-radius: 15px;
      padding: 8px 25px 40px 50px;
      box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
      width: 95%;
      height: 360px;
    }

    canvas {
      width: 98% !important;
      height: 90% !important;
    }

    footer {
      text-align: center;
      color: #888;
      font-size: 13px;
      padding: 15px 0;
      margin-top: auto;
    }
  </style>
</head>

<body>
  <?php include 'sidebar.php'; ?>

  <div class="main">
    <!-- HEADER -->
    <div class="top-header">
      <div>
        <h1>Soil Quality Summary Overview</h1>
        <div class="subtitle">Monitoring current field performance at a glance</div>
      </div>
      <div class="profile-section">
        <span class="username"><?= htmlspecialchars($_SESSION['user_name']); ?></span>
        <span class="profile-btn" style="pointer-events:none;">
          <img src="https://img.icons8.com/ios-filled/32/004aad/user-male-circle.png" alt="Profile"
            style="width:28px; height:28px;">
        </span>
      </div>
    </div>

    <!-- WEATHER + CARDS -->
    <div class="top-row">
      <div class="weather-panel">
        <img src="https://openweathermap.org/img/wn/<?= $icon ?>@2x.png" alt="Weather Icon">
        <div class="temp"><?= $temp ?>°C</div>
        <div class="desc"><?= $desc ?></div>
        <div class="details">
          💧 Humidity: <strong><?= $humidity ?>%</strong><br>
          🌬 Wind: <strong><?= $wind ?> km/h</strong><br>
          🕒 <?= $time ?>
        </div>
      </div>

      <div class="cards-row">
        <div class="card"
          onclick="window.location.href='dashboard.php?date=' + document.getElementById('datePicker').value">
          <h3>Solar Farm</h3>
          <p>Moisture: <span id="solar-moisture">--</span>%</p>
          <p>Temperature: <span id="solar-temp">--</span>°C</p>
          <p>Humidity: <span id="solar-humidity">--</span>%</p>
          <p>Overall: <span id="solar-status" class="good">--</span></p>
        </div>

        <div class="card"
          onclick="window.location.href='nonsolar_dashboard.php?date=' + document.getElementById('datePicker').value">
          <h3>Non-Solar Farm</h3>
          <p>Moisture: <span id="nonsolar-moisture">--</span>%</p>
          <p>Temperature: <span id="nonsolar-temp">--</span>°C</p>
          <p>Humidity: <span id="nonsolar-humidity">--</span>%</p>
          <p>Overall: <span id="nonsolar-status" class="poor">--</span></p>
        </div>
      </div>
    </div>

    <!-- CHART SECTION -->
    <div class="top-nav">
      <h2>Solar Farm and Non-Solar Farm Comparison</h2>
      <div style="display:flex;align-items:center;gap:10px;">
        <span style="font-size:15px; color:#004aad; font-weight:600;">Filter Date</span>
        <div class="date-box">
          <input type="date" id="datePicker" value="<?= $date; ?>">
        </div>
      </div>
    </div>

    <div class="charts">
      <div class="chart-box">
        <h4>Soil Moisture</h4><canvas id="moistureChart"></canvas>
      </div>
      <div class="chart-box">
        <h4>Soil Temperature</h4><canvas id="tempChart"></canvas>
      </div>
      <div class="chart-box">
        <h4>Humidity</h4><canvas id="humidityChart"></canvas>
      </div>
      <div class="chart-box">
        <h4>Air Temperature</h4><canvas id="airTempChart"></canvas>
      </div>
    </div>

    <footer>&copy; <?= date('Y') ?> Soil Quality Monitoring System. All rights reserved.</footer>
  </div>

  <script>
    // ✅ Chart config generator
    function createConfig(label) {
      let yMin = 0, yMax = 100;
      switch (label) {
        case 'Soil Temperature': yMin = 10; yMax = 45; break;
        case 'Humidity': yMin = 40; yMax = 100; break;
        case 'Air Temperature': yMin = 15; yMax = 40; break;
      }
      return {
        type: 'line',
        data: {
          labels: [], datasets: [
            { label: 'Solar Farm', data: [], borderColor: 'green', backgroundColor: 'rgba(0,128,0,0.2)', fill: true, tension: 0.4, pointRadius: 2 },
            { label: 'Non-Solar Farm', data: [], borderColor: 'blue', backgroundColor: 'rgba(0,0,255,0.2)', fill: true, tension: 0.4, pointRadius: 2 }
          ]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          spanGaps: true, // 🟩 FIX: allows continuous lines even if data has nulls
          scales: {
            x: {
              title: {
                display: true,
                text: 'Time (6:00 AM - 6:00 PM)'
              },
              ticks: {
                maxRotation: 45,
                minRotation: 45,
                autoSkip: false, // Show all labels
                maxTicksLimit: 13 // Show all 13 hours (6am to 6pm)
              }
            },
            y: { min: yMin, max: yMax }
          },
          plugins: {
            legend: {
              display: true,
              position: 'top'
            }
          }
        }
      };
    }

    const moistureChart = new Chart(document.getElementById('moistureChart'), createConfig('Soil Moisture'));
    const tempChart = new Chart(document.getElementById('tempChart'), createConfig('Soil Temperature'));
    const humidityChart = new Chart(document.getElementById('humidityChart'), createConfig('Humidity'));
    const airTempChart = new Chart(document.getElementById('airTempChart'), createConfig('Air Temperature'));

    // ✅ Generate full time range from 6 AM to 6 PM (hourly intervals)
    function generateFullTimeRange() {
      const times = [];
      for (let hour = 6; hour <= 18; hour++) {
        const timeStr = `${hour.toString().padStart(2, '0')}:00`;
        times.push(timeStr);
      }
      return times;
    }

    // ✅ Format time for display (e.g., "06:00" -> "6:00 AM")
    function formatTime(timeStr) {
      if (!timeStr) return '';
      const parts = timeStr.split(':');
      if (parts.length < 2) return timeStr;
      const hour = parseInt(parts[0]);
      const minute = parts[1] || '00';
      const period = hour >= 12 ? 'PM' : 'AM';
      const displayHour = hour === 0 ? 12 : hour > 12 ? hour - 12 : hour;
      return `${displayHour}:${minute} ${period}`;
    }

    // ✅ Find closest time slot for a given time (rounds to nearest hour)
    function findTimeSlot(timeStr, timeSlots) {
      if (!timeStr) return null;
      const parts = timeStr.split(':');
      const hour = parseInt(parts[0]);
      const minute = parseInt(parts[1] || 0);

      // Round to nearest hour (if minute >= 30, round up)
      const roundedHour = minute >= 30 ? hour + 1 : hour;
      const slot = `${roundedHour.toString().padStart(2, '0')}:00`;

      return timeSlots.indexOf(slot);
    }

    // ✅ Load charts + update cards based on selected date
    function loadComparisonData(date) {
      Promise.all([
        fetch(`../get_data.php?location=solar&date=${date}`).then(res => res.json()),
        fetch(`../get_data.php?location=nonsolar&date=${date}`).then(res => res.json())
      ])
        .then(([solar, nonsolar]) => {
          // Generate full time range from 6 AM to 6 PM
          const fullTimeRange = generateFullTimeRange();
          const labels = fullTimeRange.map(formatTime);

          // Function to map data to full time range (hourly buckets)
          function alignDataToTimeRange(times, values) {
            // Group data by hour
            const hourlyData = new Map();

            times.forEach((time, index) => {
              if (values[index] !== null && values[index] !== undefined) {
                const parts = time.split(':');
                const hour = parseInt(parts[0]);
                const hourKey = `${hour.toString().padStart(2, '0')}:00`;

                if (!hourlyData.has(hourKey)) {
                  hourlyData.set(hourKey, []);
                }
                hourlyData.get(hourKey).push(values[index]);
              }
            });

            // Find first available data point
            let firstDataValue = null;
            let firstDataIndex = -1;
            for (let i = 0; i < fullTimeRange.length; i++) {
              const timeSlot = fullTimeRange[i];
              if (hourlyData.has(timeSlot)) {
                const hourValues = hourlyData.get(timeSlot);
                firstDataValue = hourValues.reduce((a, b) => a + b, 0) / hourValues.length;
                firstDataIndex = i;
                break;
              }
            }

            // For each hour in the full time range, get the average of readings in that hour
            // If no data before first data point, use first data value (extend line backwards)
            return fullTimeRange.map((timeSlot, index) => {
              if (hourlyData.has(timeSlot)) {
                const hourValues = hourlyData.get(timeSlot);
                // Calculate average for the hour
                const sum = hourValues.reduce((a, b) => a + b, 0);
                return sum / hourValues.length;
              }
              // If before first data point, use first data value to extend line
              if (firstDataValue !== null && index < firstDataIndex) {
                return firstDataValue;
              }
              return null; // No data for this hour (after last data point)
            });
          }

          function alignData(times, values) {
            return alignDataToTimeRange(times, values);
          }

          [moistureChart, tempChart, humidityChart, airTempChart].forEach((chart, i) => {
            const keys = ['moisture', 'soil_temp', 'humidity', 'air_temp'];
            chart.data.labels = labels;
            chart.data.datasets[0].data = alignData(solar.time, solar[keys[i]]);
            chart.data.datasets[1].data = alignData(nonsolar.time, nonsolar[keys[i]]);
            chart.update();
          });

          // ✅ Update cards
          function average(arr) {
            const valid = arr.filter(v => v !== null && v !== undefined);
            return valid.length ? valid.reduce((a, b) => a + parseFloat(b), 0) / valid.length : 0;
          }

          function getOverallStatus(moisture, temp, humidity) {
            let good = 0, bad = 0;
            if (moisture >= 40 && moisture <= 70) good++; else bad++;
            if (temp >= 20 && temp <= 35) good++; else bad++;
            if (humidity >= 60 && humidity <= 80) good++; else bad++;
            return good >= 2 ? { text: "Good", class: "good" } : { text: "Poor", class: "poor" };
          }

          function updateCard(prefix, data) {
            const el = id => document.getElementById(`${prefix}-${id}`);
            if (!data.time || data.time.length === 0) {
              el('moisture').textContent = "--";
              el('temp').textContent = "--";
              el('humidity').textContent = "--";
              el('status').textContent = "--";
              el('status').className = "";
              return;
            }
            const avgM = average(data.moisture), avgT = average(data.soil_temp), avgH = average(data.humidity);
            el('moisture').textContent = avgM.toFixed(1);
            el('temp').textContent = avgT.toFixed(1);
            el('humidity').textContent = avgH.toFixed(1);
            const status = getOverallStatus(avgM, avgT, avgH);
            el('status').textContent = status.text;
            el('status').className = status.class;
          }

          updateCard('solar', solar);
          updateCard('nonsolar', nonsolar);
        })
        .catch(err => console.error("Failed to load comparison data:", err));
    }

    const picker = document.getElementById("datePicker");
    loadComparisonData(picker.value);
    picker.addEventListener("change", () => loadComparisonData(picker.value));
  </script>
</body>

</html>