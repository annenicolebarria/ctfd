<?php
session_start();
include '../db.php';
if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit();
}
date_default_timezone_set("Asia/Manila");
// Kukunin ang date mula sa URL (kung meron) o default sa araw na ito
$date = isset($_GET['date']) ? $_GET['date'] : date("Y-m-d");
$currentPage = 'comparison';

// ✅ WEATHER DATA
$apiKey = "f0a6be9d7e20d0d5ba1c451cd3c506cf";
$city = "Batangas,PH";
$units = "metric";
$apiUrl = "https://api.openweathermap.org/data/2.5/weather?q=$city&units=$units&appid=$apiKey";
$response = @file_get_contents($apiUrl); // Nag-add ng @ para i-suppress ang error kung offline
$weatherData = $response ? json_decode($response, true) : null;

if ($weatherData && $weatherData['cod'] == 200) {
  $temp = round($weatherData['main']['temp']);
  $desc = ucfirst($weatherData['weather'][0]['description']);
  $humidity = $weatherData['main']['humidity'];
  $wind = $weatherData['wind']['speed'];
  $icon = $weatherData['weather'][0]['icon'];
  $time = date("g:i A");
} else {
  // Default values kung sakaling mag-fail ang API call
  $temp = "--";
  $desc = "N/A";
  $humidity = "--";
  $wind = "--";
  $icon = "01d"; // Default icon (clear sky)
  $time = date("g:i A");
}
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
    // ✅ Chart config generator – lahat ng graph magsisimula sa 0
    function createConfig(label) {
      // Fixed 0 lagi ang y-min; yMax lang ang nag-iiba per metric
      let yMax = 105;
      switch (label) {
        case 'Soil Temperature': yMax = 45; break;
        case 'Humidity': yMax = 105; break;
        case 'Air Temperature': yMax = 45; break;
        case 'Soil Moisture': yMax = 105; break;
      }

      return {
        type: 'line',
        data: {
          labels: [],
          datasets: [
            {
              label: 'Solar Farm',
              data: [],
              borderColor: '#007bff',
              backgroundColor: 'rgba(0,123,255,0.2)',
              fill: false,
              tension: 0.4,
              pointRadius: 0,
              borderWidth: 1.5,
              pointHoverRadius: 0
            },
            {
              label: 'Non-Solar Farm',
              data: [],
              borderColor: '#28a745',
              backgroundColor: 'rgba(40,167,69,0.2)',
              fill: false,
              tension: 0.4,
              pointRadius: 0,
              borderWidth: 1.5,
              pointHoverRadius: 0
            }
          ]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          spanGaps: true,
          scales: {
            y: {
              min: 0,
              max: yMax,
              ticks: { beginAtZero: true }
            }
          }
        }
      };
    }

    const moistureChart = new Chart(document.getElementById('moistureChart'), createConfig('Soil Moisture'));
    const tempChart = new Chart(document.getElementById('tempChart'), createConfig('Soil Temperature'));
    const humidityChart = new Chart(document.getElementById('humidityChart'), createConfig('Humidity'));
    const airTempChart = new Chart(document.getElementById('airTempChart'), createConfig('Air Temperature'));


    function loadComparisonData(date) {
      console.log("Loading data for date:", date);

      Promise.all([
        fetch(`../get_data.php?location=solar&date=${date}`)
          .then(res => {
            if (!res.ok) {
              throw new Error(`HTTP error! status: ${res.status}`);
            }
            return res.json();
          })
          .catch(err => {
            console.error("Error fetching solar data:", err);
            return { moisture: [], soil_temp: [], humidity: [], air_temp: [], time: [] };
          }),
        fetch(`../get_data.php?location=nonsolar&date=${date}`)
          .then(res => {
            if (!res.ok) {
              throw new Error(`HTTP error! status: ${res.status}`);
            }
            return res.json();
          })
          .catch(err => {
            console.error("Error fetching nonsolar data:", err);
            return { moisture: [], soil_temp: [], humidity: [], air_temp: [], time: [] };
          })
      ])
        .then(([solar, nonsolar]) => {
          console.log("Solar data:", solar);
          console.log("NonSolar data:", nonsolar);


          if ((!solar.time || solar.time.length === 0) && (!nonsolar.time || nonsolar.time.length === 0)) {
            console.warn("No data found for date:", date);

            [moistureChart, tempChart, humidityChart, airTempChart].forEach(chart => {
              chart.data.labels = [];
              chart.data.datasets[0].data = [];
              chart.data.datasets[1].data = [];
              chart.update();
            });

            updateCard('solar', { time: [] });
            updateCard('nonsolar', { time: [] });
            return;
          }


          function formatTime_12hr(timeStr) {
            if (!timeStr) return "N/A";
            const [hours, minutes] = timeStr.split(':');
            const h = parseInt(hours);
            const m = parseInt(minutes);
            const ampm = h >= 12 ? 'PM' : 'AM';
            const h12 = h % 12 || 12;
            return `${h12}:${String(m).padStart(2, '0')} ${ampm}`;
          }

          const allTimes = new Set([...(solar.time || []), ...(nonsolar.time || [])]);

          const labels_raw = Array.from(allTimes).sort();

          const labels_formatted = labels_raw.map(formatTime_12hr);

          function alignData(times, values) {
            if (!times || !values) return labels_raw.map(() => null);

            return labels_raw.map(label_raw => {
              const index = times.indexOf(label_raw);
              return index !== -1 ? values[index] : null;
            });
          }



          [moistureChart, tempChart, humidityChart, airTempChart].forEach((chart, i) => {
            const keys = ['moisture', 'soil_temp', 'humidity', 'air_temp'];
            const chartNames = ['Soil Moisture', 'Soil Temperature', 'Humidity', 'Air Temperature'];

            console.log(`Updating ${chartNames[i]} chart...`);
            console.log(`  Labels count: ${labels_formatted.length}`);
            console.log(`  Solar time count: ${solar.time ? solar.time.length : 0}`);
            console.log(`  NonSolar time count: ${nonsolar.time ? nonsolar.time.length : 0}`);

            chart.data.labels = labels_formatted;

            const solarData = alignData(solar.time, solar[keys[i]]);
            const nonSolarData = alignData(nonsolar.time, nonsolar[keys[i]]);

            console.log(`  Solar data points: ${solarData.filter(d => d !== null).length}`);
            console.log(`  NonSolar data points: ${nonSolarData.filter(d => d !== null).length}`);

            chart.data.datasets[0].data = solarData;
            chart.data.datasets[1].data = nonSolarData;


            chart.update();
          });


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
            const avgM = average(data.moisture);
            const avgT = average(data.soil_temp);
            const avgH = average(data.humidity);
            const avgA = average(data.air_temp);

            el('moisture').textContent = avgM.toFixed(1);
            el('temp').textContent = avgT.toFixed(1);
            el('humidity').textContent = avgH.toFixed(1);

            const overallReading = (avgA * 0.09) + (avgT * 0.36) + (avgM * 0.33) + (avgH * 0.20);


            const status = getOverallStatus(avgM, avgT, avgH);
            el('status').textContent = overallReading.toFixed(2);
            el('status').className = status.class;
          }

          updateCard('solar', solar);
          updateCard('nonsolar', nonsolar);
        })
        .catch(err => console.error("Failed to load comparison data:", err));
    }

    const picker = document.getElementById("datePicker");


    function formatDateForAPI(dateValue) {

      if (dateValue.match(/^\d{4}-\d{2}-\d{2}$/)) {
        return dateValue;
      }

      if (dateValue.match(/^\d{2}\/\d{2}\/\d{4}$/)) {
        const [month, day, year] = dateValue.split('/');
        return `${year}-${month.padStart(2, '0')}-${day.padStart(2, '0')}`;
      }
      // Try to parse as Date object
      const date = new Date(dateValue);
      if (!isNaN(date.getTime())) {
        const year = date.getFullYear();
        const month = String(date.getMonth() + 1).padStart(2, '0');
        const day = String(date.getDate()).padStart(2, '0');
        return `${year}-${month}-${day}`;
      }
      return dateValue; // Return as is if can't parse
    }

    // Load data on page load
    const initialDate = formatDateForAPI(picker.value);
    console.log("Initial date value:", picker.value, "Formatted:", initialDate);
    loadComparisonData(initialDate);

    // Reload data when date changes
    picker.addEventListener("change", () => {
      const formattedDate = formatDateForAPI(picker.value);
      console.log("Date changed:", picker.value, "Formatted:", formattedDate);
      loadComparisonData(formattedDate);
    });
  </script>
</body>

</html>