<?php
include '../db.php';

$year = date('Y');
$months = [];
for ($m = 1; $m <= 12; $m++) {
  $months[] = date('Y-m', strtotime("$year-$m-01"));
}

// Get available years from database
$years = [(int) $year]; // Always include the current year

$yearQuery = "SELECT DISTINCT YEAR(timestamp) as year FROM readings ORDER BY year DESC";
$yearResult = $conn->query($yearQuery);
if ($yearResult && $yearResult->num_rows > 0) {
  while ($row = $yearResult->fetch_assoc()) {
    $years[] = (int) $row['year'];
  }
}

// --- Dito idinagdag ang mga taon pagkatapos ng kasalukuyang taon (hanggang 5 taon sa hinaharap) ---
$future_years_count = 5;
for ($i = 1; $i <= $future_years_count; $i++) {
  $years[] = (int) $year + $i;
}
// --------------------------------------------------------------------------------------------------

// Ensure the list is unique and sorted descendingly (most recent year first)
$years = array_unique($years);
rsort($years);

$selectedMonth = isset($_GET['month']) ? $_GET['month'] : date('Y-m');
$selectedYear = isset($_GET['year']) ? $_GET['year'] : date('Y');
$view = isset($_GET['view']) ? $_GET['view'] : 'monthly';

/* ✅ Function: Fetch average data per day (for line/bar charts) */
function fetch_site_month_data_avg($conn, $site, $month)
{
  $site = $conn->real_escape_string($site);
  $month = $conn->real_escape_string($month);
  $sql = "SELECT soil AS soil_moisture, temp AS air_temp, humidity, soil_temp, location, timestamp
          FROM readings
          WHERE LOWER(location)=LOWER('{$site}')
          AND DATE_FORMAT(timestamp, '%Y-%m')='{$month}'
          ORDER BY timestamp ASC";
  $res = $conn->query($sql);
  $rows = [];
  if ($res) {
    while ($r = $res->fetch_assoc()) {
      $rows[] = $r;
    }
  }

  // Group per day and average values
  $grouped = [];
  foreach ($rows as $r) {
    $date = date('Y-m-d', strtotime($r['timestamp']));
    $grouped[$date][] = $r;
  }

  $filtered = [];
  foreach ($grouped as $date => $records) {
    $avg = [
      'soil_temp' => array_sum(array_column($records, 'soil_temp')) / count($records),
      'soil_moisture' => array_sum(array_column($records, 'soil_moisture')) / count($records),
      'humidity' => array_sum(array_column($records, 'humidity')) / count($records),
      'air_temp' => array_sum(array_column($records, 'air_temp')) / count($records),
      'timestamp' => $date,
      'location' => $records[0]['location']
    ];
    $filtered[] = $avg;
  }

  return $filtered;
}

/* ❌ Removed: fetch_site_month_data_raw (No longer needed for Pie Chart) */

/* ✅ Function: Fetch average data per month (for yearly view) */
function fetch_site_year_data_avg($conn, $site, $year)
{
  $site = $conn->real_escape_string($site);
  $year = $conn->real_escape_string($year);
  $sql = "SELECT soil AS soil_moisture, temp AS air_temp, humidity, soil_temp, location, timestamp
          FROM readings
          WHERE LOWER(location)=LOWER('{$site}')
          AND YEAR(timestamp)='{$year}'
          ORDER BY timestamp ASC";
  $res = $conn->query($sql);
  $rows = [];
  if ($res) {
    while ($r = $res->fetch_assoc()) {
      $rows[] = $r;
    }
  }

  // Group per month and average values
  $grouped = [];
  foreach ($rows as $r) {
    $month = date('Y-m', strtotime($r['timestamp']));
    $grouped[$month][] = $r;
  }

  // Sort months chronologically
  ksort($grouped);

  $filtered = [];
  foreach ($grouped as $month => $records) {
    $avg = [
      'soil_temp' => array_sum(array_column($records, 'soil_temp')) / count($records),
      'soil_moisture' => array_sum(array_column($records, 'soil_moisture')) / count($records),
      'humidity' => array_sum(array_column($records, 'humidity')) / count($records),
      'air_temp' => array_sum(array_column($records, 'air_temp')) / count($records),
      'timestamp' => $month,
      'location' => $records[0]['location']
    ];
    $filtered[] = $avg;
  }

  return $filtered;
}

/* ❌ Removed: fetch_site_year_data_raw (No longer needed for Pie Chart) */

if ($view === 'yearly') {
  $solarData = fetch_site_year_data_avg($conn, 'solar', $selectedYear);
  $nonSolarData = fetch_site_year_data_avg($conn, 'nonsolar', $selectedYear);
  // Removed raw data fetching for pie charts
} else {
  $solarData = fetch_site_month_data_avg($conn, 'solar', $selectedMonth);
  $nonSolarData = fetch_site_month_data_avg($conn, 'nonsolar', $selectedMonth);
  // Removed raw data fetching for pie charts
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <title>Analysis Report Dashboard</title>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
    body {
      font-family: "Poppins", sans-serif;
      background: #f5f6fa;
      margin: 0;
      color: #333;
    }

    h2 {
      margin: 10px 0;
      color: #004aad;
    }

    .section {
      background: #fff;
      padding: 20px;
      border-radius: 12px;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
      margin-bottom: 30px;
    }

    /* Adjusted grid for charts-top to remove pie chart space */
    .charts-top {
      display: grid;
      grid-template-columns: 1fr;
      /* Only one main chart now */
      gap: 15px;
      align-items: stretch;
    }

    .chart-box {
      background: #fafafa;
      border-radius: 10px;
      padding: 10px;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
    }

    .sensor-charts {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 12px;
      margin-top: 12px;
    }

    /* Adjusted height for the main chart (formerly bar/line) */
    .charts-top .chart-box canvas {
      height: 300px !important;
    }

    .sensor-charts canvas {
      width: 100% !important;
      height: 120px !important;
    }

    .sensor-charts .chart-box {
      height: 140px;
    }

    .interpretation {
      font-size: 13px;
      color: #555;
      margin-top: 8px;
      text-align: center;
      background: #f9fafc;
      padding: 6px 10px;
      border-radius: 8px;
    }

    @media (max-width:800px) {
      .charts-top {
        grid-template-columns: 1fr;
      }

      .sensor-charts {
        grid-template-columns: 1fr;
      }
    }

    .main-layout {
      display: flex;
      min-height: 100vh;
    }

    .main-content {
      flex: 1;
      padding: 30px 25px;
    }

    .month-select {
      margin-bottom: 20px;
      display: flex;
      align-items: center;
      gap: 10px;
      flex-wrap: wrap;
    }

    select {
      padding: 8px 12px;
      border-radius: 8px;
      border: 1px solid #ccc;
      font-size: 14px;
    }

    .download-btn {
      padding: 8px 16px;
      background: #004aad;
      color: #fff;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      font-size: 14px;
      display: inline-flex;
      align-items: center;
      gap: 6px;
      text-decoration: none;
      transition: background 0.3s;
    }

    .download-btn:hover {
      background: #00337a;
    }

    .download-btn:active {
      transform: scale(0.98);
    }
  </style>
</head>

<body>
  <div class="main-layout">
    <?php include 'sidebar.php'; ?>
    <div class="main-content">
      <div class="month-select">
        <form method="get" id="monthForm">
          <label for="view"><strong>📊 View Type:</strong></label>
          <select name="view" id="view" onchange="document.getElementById('monthForm').submit()">
            <option value="monthly" <?= $view == 'monthly' ? 'selected' : '' ?>>Monthly (Daily Data)</option>
            <option value="yearly" <?= $view == 'yearly' ? 'selected' : '' ?>>Yearly (Monthly Summary)</option>
          </select>
          <?php if ($view === 'monthly'): ?>
            <label for="month"><strong>📅 Select Month:</strong></label>
            <select name="month" id="month" onchange="document.getElementById('monthForm').submit()">
              <?php foreach ($months as $m): ?>
                <option value="<?= $m ?>" <?= $m == $selectedMonth ? 'selected' : '' ?>>
                  <?= date('F Y', strtotime($m . '-01')) ?>
                </option>
              <?php endforeach; ?>
            </select>
            <span style="color: #666; font-size: 13px; font-style: italic;">Showing daily averages for selected
              month</span>
          <?php elseif ($view === 'yearly'): ?>
            <label for="year"><strong>📅 Select Year:</strong></label>
            <select name="year" id="year" onchange="document.getElementById('monthForm').submit()">
              <?php foreach ($years as $y): ?>
                <option value="<?= $y ?>" <?= $y == $selectedYear ? 'selected' : '' ?>><?= $y ?></option>
              <?php endforeach; ?>
            </select>
            <span style="color: #666; font-size: 13px; font-style: italic;">Showing monthly averages for year
              <?= $selectedYear ?></span>
          <?php endif; ?>
        </form>
        <a href="export_analysis_report.php?view=<?= $view ?>&month=<?= $selectedMonth ?>&year=<?= $selectedYear ?>"
          class="download-btn" title="Download CSV Report">
          📥 Download CSV
        </a>
      </div>

      <h2>🌞 Solar Farm Report
        <?php if ($view === 'yearly'): ?>
          <span style="font-size: 0.7em; color: #666; font-weight: normal;">- Year <?= $selectedYear ?></span>
        <?php else: ?>
          <span style="font-size: 0.7em; color: #666; font-weight: normal;">-
            <?= date('F Y', strtotime($selectedMonth . '-01')) ?></span>
        <?php endif; ?>
      </h2>
      <div class="section">
        <div class="charts-top">
          <div class="chart-box">
            <canvas id="solarStackedArea"></canvas>
            <div class="interpretation" id="solarStackedAreaText"></div>
          </div>
        </div>

        <div class="sensor-charts">
          <div class="chart-box"><canvas id="solarTemp"></canvas>
            <div class="interpretation" id="solarTempText"></div>
          </div>
          <div class="chart-box"><canvas id="solarMoisture"></canvas>
            <div class="interpretation" id="solarMoistureText"></div>
          </div>
          <div class="chart-box"><canvas id="solarHumidity"></canvas>
            <div class="interpretation" id="solarHumidityText"></div>
          </div>
          <div class="chart-box"><canvas id="solarAirTemp"></canvas>
            <div class="interpretation" id="solarAirTempText"></div>
          </div>
        </div>
      </div>

      <h2>🌾 Non-Solar Farm Report
        <?php if ($view === 'yearly'): ?>
          <span style="font-size: 0.7em; color: #666; font-weight: normal;">- Year <?= $selectedYear ?></span>
        <?php else: ?>
          <span style="font-size: 0.7em; color: #666; font-weight: normal;">-
            <?= date('F Y', strtotime($selectedMonth . '-01')) ?></span>
        <?php endif; ?>
      </h2>
      <div class="section">
        <div class="charts-top">
          <div class="chart-box">
            <canvas id="nonSolarStackedArea"></canvas>
            <div class="interpretation" id="nonSolarStackedAreaText"></div>
          </div>
        </div>

        <div class="sensor-charts">
          <div class="chart-box"><canvas id="nonSolarTemp"></canvas>
            <div class="interpretation" id="nonSolarTempText"></div>
          </div>
          <div class="chart-box"><canvas id="nonSolarMoisture"></canvas>
            <div class="interpretation" id="nonSolarMoistureText"></div>
          </div>
          <div class="chart-box"><canvas id="nonSolarHumidity"></canvas>
            <div class="interpretation" id="nonSolarHumidityText"></div>
          </div>
          <div class="chart-box"><canvas id="nonSolarAirTemp"></canvas>
            <div class="interpretation" id="nonSolarAirTempText"></div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script>
    const solarRows = <?php echo json_encode($solarData); ?>;
    const nonSolarRows = <?php echo json_encode($nonSolarData); ?>;
    // Removed raw data arrays
    const view = '<?php echo $view; ?>';

    // --- Helper Functions ---
    function col(arr, key) {
      return arr.map(r => r && r[key] ? Number(r[key]) : 0);
    }

    function ensureData(arr, len = 5) {
      if (!arr || !arr.length) return Array(len).fill(0);
      return arr;
    }

    function ensureLabels(arr, len = 5) {
      if (!arr || !arr.length) {
        return Array(len).fill(0).map((_, i) => view === 'yearly' ? `Month ${i + 1}` : `Day ${i + 1}`);
      }
      return arr;
    }

    // Removed dist, getColor, barInterpretation, and pieInterpretation functions

    function stackedAreaInterpretation(dataArr, label, labelsArr) {
      if (!dataArr.length || dataArr.every(arr => arr.every(v => v === 0))) return `No ${label} data available.`;

      const firstLabel = labelsArr[0];
      const lastLabel = labelsArr[labelsArr.length - 1];
      const trends = dataArr.map((data, index) => {
        const trendLabel = ['Soil Temp', 'Soil Moisture', 'Humidity'][index];
        const first = Number(data[0]).toFixed(1);
        const last = Number(data[data.length - 1]).toFixed(1);
        const trend = Number(last) > Number(first) ? "increased" : Number(last) < Number(first) ? "decreased" : "remained stable";
        return `${trendLabel} ${trend} (${first} -> ${last})`;
      });

      return `Overall trends from ${firstLabel} to ${lastLabel}: ${trends.join(', ')}.`;
    }


    function trendInterpretation(data, label, labelsArr, unit = "") {
      if (!data || data.length < 2) return `${label} data unavailable.`;
      const avg = (data.reduce((a, b) => a + b, 0) / data.length).toFixed(1);
      const first = Number(data[0]).toFixed(1);
      const last = Number(data[data.length - 1]).toFixed(1);
      const trend = Number(last) > Number(first) ? "increased" : Number(last) < Number(first) ? "decreased" : "remained stable";
      return `${label} ${trend} from ${labelsArr[0]} (${first}${unit}) to ${labelsArr[labelsArr.length - 1]} (${last}${unit}). Average: ${avg}${unit}.`;
    }

    function moistureConditionText(arr) {
      if (!arr.length || arr.every(v => v === 0)) return "No moisture data available.";
      const avg = (arr.reduce((a, b) => a + b, 0) / arr.length).toFixed(1);
      if (avg > 60) return "Soil moisture remained good on recorded days.";
      if (avg >= 40) return "Soil moisture was moderate, may need monitoring.";
      return "Soil moisture levels were low, indicating dryness.";
    }


    // --- Chart Functions ---
    function lineChart(ctx, label, data, color, labels) {
      return new Chart(ctx, {
        type: 'line',
        data: {
          labels,
          datasets: [{
            label,
            data,
            borderColor: color,
            backgroundColor: color + '33',
            fill: true,
            tension: .3
          }]
        },
        options: {
          maintainAspectRatio: false,
          spanGaps: true,
          plugins: { legend: { display: false } },
          scales: { y: { beginAtZero: true } }
        }
      });
    }

    function stackedAreaChart(ctx, labels, temp, moisture, humidity, siteName) {
      return new Chart(ctx, {
        type: 'line',
        data: {
          labels,
          datasets: [
            {
              label: 'Soil Temp (°C)',
              data: temp,
              borderColor: '#FF7043',
              backgroundColor: '#FF704340', // Red-Orange (Soil Temp)
              fill: true,
              tension: 0.4,
              pointRadius: 0
            },
            {
              label: 'Soil Moisture (%)',
              data: moisture,
              borderColor: '#42A5F5',
              backgroundColor: '#42A5F540', // Blue (Soil Moisture)
              fill: true,
              tension: 0.4,
              pointRadius: 0
            },
            {
              label: 'Humidity (%)',
              data: humidity,
              borderColor: '#66BB6A',
              backgroundColor: '#66BB6A40', // Green (Humidity)
              fill: true,
              tension: 0.4,
              pointRadius: 0
            }
          ]
        },
        options: {
          maintainAspectRatio: false,
          spanGaps: true,
          plugins: {
            legend: { position: 'bottom' },
            title: {
              display: true,
              text: `${siteName} - Combined Sensor Readings`,
              font: { size: 16 }
            }
          },
          scales: {
            x: {
              title: {
                display: true,
                text: view === 'yearly' ? 'Month' : 'Day'
              }
            },
            y: {
              stacked: true, // Key for stacked area
              beginAtZero: true,
              title: {
                display: true,
                text: 'Sensor Reading Values'
              }
            }
          }
        }
      });
    }


    // --- Prepare Data ---
    function getLabels(rows) {
      return ensureLabels(rows.map(r => {
        const dateStr = r.timestamp.includes('-') && r.timestamp.split('-').length === 2
          ? r.timestamp + '-01'
          : r.timestamp;

        if (view === 'yearly') {
          return new Date(dateStr).toLocaleDateString('en-US', { month: 'short', year: 'numeric' });
        } else {
          return new Date(dateStr).toLocaleDateString('en-US', { month: 'short', day: 'numeric' });
        }
      }), 0); // Use 0 as fallback length, so empty array returns empty labels
    }

    let solarLabels = getLabels(solarRows);
    let nonSolarLabels = getLabels(nonSolarRows);

    let sTemp = ensureData(col(solarRows, 'soil_temp'));
    let sMoist = ensureData(col(solarRows, 'soil_moisture'));
    let sHum = ensureData(col(solarRows, 'humidity'));
    let sAirTemp = ensureData(col(solarRows, 'air_temp'));

    let nsTemp = ensureData(col(nonSolarRows, 'soil_temp'));
    let nsMoist = ensureData(col(nonSolarRows, 'soil_moisture'));
    let nsHum = ensureData(col(nonSolarRows, 'humidity'));
    let nsAirTemp = ensureData(col(nonSolarRows, 'air_temp'));

    // --- Render Charts ---
    // Stacked Area Charts (replacing bar charts)
    stackedAreaChart(
      document.getElementById('solarStackedArea'),
      solarLabels,
      sTemp,
      sMoist,
      sHum,
      'Solar Farm'
    );
    stackedAreaChart(
      document.getElementById('nonSolarStackedArea'),
      nonSolarLabels,
      nsTemp,
      nsMoist,
      nsHum,
      'Non-Solar Farm'
    );

    // Individual Line Charts (Unchanged)
    lineChart(document.getElementById('solarTemp'), 'Soil Temp', sTemp, '#FF7043', solarLabels);
    lineChart(document.getElementById('solarMoisture'), 'Soil Moisture', sMoist, '#42A5F5', solarLabels);
    lineChart(document.getElementById('solarHumidity'), 'Humidity', sHum, '#66BB6A', solarLabels);
    lineChart(document.getElementById('solarAirTemp'), 'Air Temp', sAirTemp, '#FFA726', solarLabels);

    lineChart(document.getElementById('nonSolarTemp'), 'Soil Temp', nsTemp, '#FF7043', nonSolarLabels);
    lineChart(document.getElementById('nonSolarMoisture'), 'Soil Moisture', nsMoist, '#42A5F5', nonSolarLabels);
    lineChart(document.getElementById('nonSolarHumidity'), 'Humidity', nsHum, '#66BB6A', nonSolarLabels);
    lineChart(document.getElementById('nonSolarAirTemp'), 'Air Temp', nsAirTemp, '#FFA726', nonSolarLabels);

    // --- Display Interpretations ---
    document.getElementById('solarStackedAreaText').innerText = stackedAreaInterpretation([sTemp, sMoist, sHum], "Solar Sensor", solarLabels);
    // Removed solarPieText
    document.getElementById('solarTempText').innerText = trendInterpretation(sTemp, "Soil Temperature", solarLabels, "°C");
    document.getElementById('solarMoistureText').innerText = moistureConditionText(sMoist);
    document.getElementById('solarHumidityText').innerText = trendInterpretation(sHum, "Humidity", solarLabels, "%");
    document.getElementById('solarAirTempText').innerText = trendInterpretation(sAirTemp, "Air Temperature", solarLabels, "°C");

    document.getElementById('nonSolarStackedAreaText').innerText = stackedAreaInterpretation([nsTemp, nsMoist, nsHum], "Non-Solar Sensor", nonSolarLabels);
    // Removed nonSolarPieText
    document.getElementById('nonSolarTempText').innerText = trendInterpretation(nsTemp, "Soil Temperature", nonSolarLabels, "°C");
    document.getElementById('nonSolarMoistureText').innerText = moistureConditionText(nsMoist);
    document.getElementById('nonSolarHumidityText').innerText = trendInterpretation(nsHum, "Humidity", nonSolarLabels, "%");
    document.getElementById('nonSolarAirTempText').innerText = trendInterpretation(nsAirTemp, "Air Temperature", nonSolarLabels, "°C");
  </script>

</body>

</html>