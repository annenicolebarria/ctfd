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
$selectedWeekStart = isset($_GET['week_start']) ? $_GET['week_start'] : date('Y-m-d', strtotime('monday this week'));
$selectedWeekEnd = isset($_GET['week_end']) ? $_GET['week_end'] : date('Y-m-d', strtotime('sunday this week'));

/* ✅ Function: Fetch average data per day (for line/bar charts) */
function fetch_site_month_data_avg($conn, $site, $month)
{
  $site = $conn->real_escape_string($site);
  $month = $conn->real_escape_string($month);

  // --- UPDATED: Removed time restriction para 24/7 data collection ---
  $sql = "SELECT soil AS soil_moisture, temp AS air_temp, humidity, soil_temp, location, timestamp
          FROM readings
          WHERE LOWER(location)=LOWER('{$site}')
          AND DATE_FORMAT(timestamp, '%Y-%m')='{$month}'
          ORDER BY timestamp ASC";
  // --- Shows all data regardless of time (24/7 collection) ---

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

  // --- UPDATED: Removed time restriction para 24/7 data collection ---
  $sql = "SELECT soil AS soil_moisture, temp AS air_temp, humidity, soil_temp, location, timestamp
          FROM readings
          WHERE LOWER(location)=LOWER('{$site}')
          AND YEAR(timestamp)='{$year}'
          ORDER BY timestamp ASC";
  // --- Shows all data regardless of time (24/7 collection) ---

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

/* ✅ Function: Fetch average data per week (for weekly view) */
function fetch_site_week_data_avg($conn, $site, $startDate, $endDate)
{
  $site = $conn->real_escape_string($site);
  $startDate = $conn->real_escape_string($startDate);
  $endDate = $conn->real_escape_string($endDate);

  $sql = "SELECT soil AS soil_moisture, temp AS air_temp, humidity, soil_temp, location, timestamp
          FROM readings
          WHERE LOWER(location)=LOWER('{$site}')
          AND DATE(timestamp) >= '{$startDate}'
          AND DATE(timestamp) <= '{$endDate}'
          ORDER BY timestamp ASC";

  $res = $conn->query($sql);
  $rows = [];
  if ($res) {
    while ($r = $res->fetch_assoc()) {
      $rows[] = $r;
    }
  }

  // Group per week and average values
  $grouped = [];
  foreach ($rows as $r) {
    $date = date('Y-m-d', strtotime($r['timestamp']));
    $weekStart = date('Y-m-d', strtotime('monday this week', strtotime($date)));
    $weekKey = $weekStart . '_to_' . date('Y-m-d', strtotime('sunday this week', strtotime($date)));
    $grouped[$weekKey][] = $r;
  }

  // Sort weeks chronologically
  ksort($grouped);

  $filtered = [];
  foreach ($grouped as $weekKey => $records) {
    $avg = [
      'soil_temp' => array_sum(array_column($records, 'soil_temp')) / count($records),
      'soil_moisture' => array_sum(array_column($records, 'soil_moisture')) / count($records),
      'humidity' => array_sum(array_column($records, 'humidity')) / count($records),
      'air_temp' => array_sum(array_column($records, 'air_temp')) / count($records),
      'timestamp' => $weekKey,
      'location' => $records[0]['location']
    ];
    $filtered[] = $avg;
  }

  return $filtered;
}

if ($view === 'yearly') {
  $solarData = fetch_site_year_data_avg($conn, 'solar', $selectedYear);
  $nonSolarData = fetch_site_year_data_avg($conn, 'nonsolar', $selectedYear);
  // Removed raw data fetching for pie charts
} elseif ($view === 'weekly') {
  $solarData = fetch_site_week_data_avg($conn, 'solar', $selectedWeekStart, $selectedWeekEnd);
  $nonSolarData = fetch_site_week_data_avg($conn, 'nonsolar', $selectedWeekStart, $selectedWeekEnd);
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
            <option value="weekly" <?= $view == 'weekly' ? 'selected' : '' ?>>Weekly (Weekly Summary)</option>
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
            <span style="color: #666; font-size: 13px; font-style: italic;"></span>
          <?php elseif ($view === 'yearly'): ?>
            <label for="year"><strong>📅 Select Year:</strong></label>
            <select name="year" id="year" onchange="document.getElementById('monthForm').submit()">
              <?php foreach ($years as $y): ?>
                <option value="<?= $y ?>" <?= $y == $selectedYear ? 'selected' : '' ?>><?= $y ?></option>
              <?php endforeach; ?>
            </select>
          <?php elseif ($view === 'weekly'): ?>
            <label for="week_start"><strong>📅 Week Start:</strong></label>
            <input type="date" name="week_start" id="week_start" value="<?= $selectedWeekStart ?>" onchange="document.getElementById('monthForm').submit()">
            <label for="week_end"><strong>Week End:</strong></label>
            <input type="date" name="week_end" id="week_end" value="<?= $selectedWeekEnd ?>" onchange="document.getElementById('monthForm').submit()">
          <?php endif; ?>
        </form>
        <a href="export_analysis.report.php?view=<?= $view ?>&month=<?= $selectedMonth ?>&year=<?= $selectedYear ?>&week_start=<?= $selectedWeekStart ?>&week_end=<?= $selectedWeekEnd ?>"
          class="download-btn" title="Download CSV Report">
          Download CSV
        </a>
      </div>

      <h2>🌞 Solar Farm Report
        <?php if ($view === 'yearly'): ?>
          <span style="font-size: 0.7em; color: #666; font-weight: normal;">- Year <?= $selectedYear ?></span>
        <?php elseif ($view === 'weekly'): ?>
          <span style="font-size: 0.7em; color: #666; font-weight: normal;">- Week of <?= date('M d', strtotime($selectedWeekStart)) ?> to <?= date('M d', strtotime($selectedWeekEnd)) ?></span>
        <?php else: ?>
          <span style="font-size: 0.7em; color: #666; font-weight: normal;">-
            <?= date('F Y', strtotime($selectedMonth . '-01')) ?></span>
        <?php endif; ?>
      </h2>
      <div class="section">
        <div class="charts-top">
          <div class="chart-box">
            <canvas id="solarFrequencyChart"></canvas>
            <div class="interpretation" id="solarFrequencyChartText"></div>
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
        <?php elseif ($view === 'weekly'): ?>
          <span style="font-size: 0.7em; color: #666; font-weight: normal;">- Week of <?= date('M d', strtotime($selectedWeekStart)) ?> to <?= date('M d', strtotime($selectedWeekEnd)) ?></span>
        <?php else: ?>
          <span style="font-size: 0.7em; color: #666; font-weight: normal;">-
            <?= date('F Y', strtotime($selectedMonth . '-01')) ?></span>
        <?php endif; ?>
      </h2>
      <div class="section">
        <div class="charts-top">
          <div class="chart-box">
            <canvas id="nonSolarFrequencyChart"></canvas>
            <div class="interpretation" id="nonSolarFrequencyChartText"></div>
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
    const view = '<?php echo $view; ?>';

    // --- BAGONG SECTION: Mga Tuntunin at Kulay ---
    // Mga tuntunin para sa Soil Moisture
    const SOIL_GOOD = 60; // Pataas sa 60 ay 'Good'
    const SOIL_MODERATE = 40; // Sa pagitan ng 40 at 60 ay 'Moderate'
    // Mababa sa 40 ay 'Bad'

    // Mga Kulay
    const COLOR_GOOD = '#28a745';     // Green
    const COLOR_MODERATE = '#fd7e14'; // Orange
    const COLOR_BAD = '#dc3545';      // Red
    const COLOR_NEUTRAL = '#004aad';  // Asul (para sa lahat ng line charts)
    // -------------------------------------------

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


    function trendInterpretation(data, label, labelsArr, unit = "") {
      if (!data || data.length < 1) return `${label} data unavailable.`; // Changed to < 1

      const validData = data.filter(d => d !== 0); // Filter out zero values if they represent missing data
      if (validData.length < 1) return `${label} data unavailable.`;

      const avg = (validData.reduce((a, b) => a + b, 0) / validData.length).toFixed(1);

      if (validData.length < 2) {
        return `${label} average: ${avg}${unit}. Not enough data for trend.`;
      }

      const first = Number(validData[0]).toFixed(1);
      const last = Number(validData[validData.length - 1]).toFixed(1);
      const trend = Number(last) > Number(first) ? "increased" : Number(last) < Number(first) ? "decreased" : "remained stable";

      // Get corresponding labels for first and last valid data points
      const firstLabelIndex = data.indexOf(validData[0]);
      const lastLabelIndex = data.lastIndexOf(validData[validData.length - 1]);
      const firstLabel = labelsArr[firstLabelIndex] || 'start';
      const lastLabel = labelsArr[lastLabelIndex] || 'end';

      return `${label} ${trend} from ${firstLabel} (${first}${unit}) to ${lastLabel} (${last}${unit}). Average: ${avg}${unit}.`;
    }


    function moistureTrendInterpretation(data, label, labelsArr, unit = "") {
      return trendInterpretation(data, label, labelsArr, unit);
    }

    // --- BAGONG FUNCTION: Para bilangin ang Good/Moderate/Bad ---

    function calculateFrequency(rows) {
      let counts = { good: 0, moderate: 0, bad: 0 };
      if (!rows || rows.length === 0) {
        return counts;
      }

      rows.forEach(r => {
        const moisture = r && r['soil_moisture'] ? Number(r['soil_moisture']) : 0;

        // Ituring na missing data ang 0, huwag bilangin
        if (moisture === 0) {
          return;
        }

        if (moisture > SOIL_GOOD) {
          counts.good++;
        } else if (moisture >= SOIL_MODERATE) {
          counts.moderate++;
        } else {
          counts.bad++;
        }
      });
      return counts;
    }


    function frequencyInterpretation(frequencyData, siteName) {
      const { good, moderate, bad } = frequencyData;
      const total = good + moderate + bad;
      const unit = view === 'yearly' ? 'months' : (view === 'weekly' ? 'weeks' : 'days');

      if (total === 0) {
        return `No soil moisture data recorded for ${siteName} to calculate quality frequency.`;
      }

      const goodPercent = ((good / total) * 100).toFixed(0);
      const modPercent = ((moderate / total) * 100).toFixed(0);
      const badPercent = ((bad / total) * 100).toFixed(0);

      return `Out of ${total} recorded ${unit} for ${siteName}:
        <b>${good} (${goodPercent}%)</b> were Good,
        <b>${moderate} (${modPercent}%)</b> were Moderate, and
        <b>${bad} (${badPercent}%)</b> were Bad.`;
    }


    // --- Chart Functions ---

    function lineChart(ctx, label, data, labels) {
      return new Chart(ctx, {
        type: 'line',
        data: {
          labels,
          datasets: [{
            label,
            data,
            borderColor: COLOR_NEUTRAL,
            backgroundColor: COLOR_NEUTRAL + '33',
            // === START: BINAGO ANG STYLE DITO ===
            fill: false, // <-- BINAGO: Inalis ang fill
            tension: 0.3,
            pointRadius: 0, // <-- BINAGO: Walang dots
            borderWidth: 1.5, // <-- DINAGDAG: Manipis na linya
            pointHoverRadius: 0 // <-- DINAGDAG: Walang dot kahit i-hover
            // === END: BINAGO ANG STYLE DITO ===
          }]
        },
        options: {
          maintainAspectRatio: false,
          spanGaps: true,
          plugins: { legend: { display: false } },
          scales: {
            y: {
              beginAtZero: false
            }
          }
        }
      });
    }

    // --- BAGONG FUNCTION: Frequency Bar Chart ---

    function frequencyBarChart(ctx, frequencyData, siteName) {
      const unit = view === 'yearly' ? 'Months' : 'Days';
      return new Chart(ctx, {
        type: 'bar',
        data: {
          labels: ['Good', 'Moderate', 'Bad'],
          datasets: [
            {
              label: `Count (${unit})`,
              data: [frequencyData.good, frequencyData.moderate, frequencyData.bad],
              backgroundColor: [
                COLOR_GOOD,
                COLOR_MODERATE,
                COLOR_BAD
              ],
              borderColor: [
                COLOR_GOOD.replace(')', ', 0.8)'),
                COLOR_MODERATE.replace(')', ', 0.8)'),
                COLOR_BAD.replace(')', ', 0.8)')
              ],
              borderWidth: 1
            }
          ]
        },
        options: {
          maintainAspectRatio: false,
          plugins: {
            legend: { display: false },
            title: {
              display: true,
              text: `${siteName} - Soil Quality Frequency`,
              font: { size: 16 }
            }
          },
          scales: {
            x: {
              title: {
                display: true,
                text: 'Soil Quality Condition'
              }
            },
            y: {
              beginAtZero: true,
              title: {
                display: true,
                text: `Count of ${unit}`
              },
              ticks: {
                stepSize: 1
              }
            }
          }
        }
      });
    }


    // --- Prepare Data ---
    function getLabels(rows) {
      return ensureLabels(rows.map(r => {
        if (view === 'weekly') {
          // For weekly view, format as "Week of MM/DD - MM/DD"
          if (r.timestamp.includes('_to_')) {
            const parts = r.timestamp.split('_to_');
            const startDate = new Date(parts[0]);
            const endDate = new Date(parts[1]);
            return startDate.toLocaleDateString('en-US', { month: 'short', day: 'numeric' }) + ' - ' + 
                   endDate.toLocaleDateString('en-US', { month: 'short', day: 'numeric' });
          }
          return r.timestamp;
        }
        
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

    // --- BAGONG DATA: Kalkulahin ang frequency counts ---
    const solarFrequency = calculateFrequency(solarRows);
    const nonSolarFrequency = calculateFrequency(nonSolarRows);

    // --- Render Charts ---
    frequencyBarChart(
      document.getElementById('solarFrequencyChart'),
      solarFrequency,
      'Solar Farm'
    );
    frequencyBarChart(
      document.getElementById('nonSolarFrequencyChart'),
      nonSolarFrequency,
      'Non-Solar Farm'
    );


    // Individual Line Charts
    lineChart(document.getElementById('solarTemp'), 'Soil Temp', sTemp, solarLabels);
    lineChart(document.getElementById('solarMoisture'), 'Soil Moisture', sMoist, solarLabels);
    lineChart(document.getElementById('solarHumidity'), 'Humidity', sHum, solarLabels);
    lineChart(document.getElementById('solarAirTemp'), 'Air Temp', sAirTemp, solarLabels);

    lineChart(document.getElementById('nonSolarTemp'), 'Soil Temp', nsTemp, nonSolarLabels);
    lineChart(document.getElementById('nonSolarMoisture'), 'Soil Moisture', nsMoist, nonSolarLabels);
    lineChart(document.getElementById('nonSolarHumidity'), 'Humidity', nsHum, nonSolarLabels);
    lineChart(document.getElementById('nonSolarAirTemp'), 'Air Temp', nsAirTemp, nonSolarLabels);

    // --- Display Interpretations ---
    document.getElementById('solarFrequencyChartText').innerHTML = frequencyInterpretation(solarFrequency, "Solar Farm");
    document.getElementById('solarTempText').innerText = trendInterpretation(sTemp, "Soil Temperature", solarLabels, "°C");
    document.getElementById('solarMoistureText').innerText = moistureTrendInterpretation(sMoist, "Soil Moisture", solarLabels, "%");
    document.getElementById('solarHumidityText').innerText = trendInterpretation(sHum, "Humidity", solarLabels, "%");
    document.getElementById('solarAirTempText').innerText = trendInterpretation(sAirTemp, "Air Temperature", solarLabels, "°C");

    document.getElementById('nonSolarFrequencyChartText').innerHTML = frequencyInterpretation(nonSolarFrequency, "Non-Solar Farm");
    document.getElementById('nonSolarTempText').innerText = trendInterpretation(nsTemp, "Soil Temperature", nonSolarLabels, "°C");
    document.getElementById('nonSolarMoistureText').innerText = moistureTrendInterpretation(nsMoist, "Soil Moisture", nonSolarLabels, "%");
    document.getElementById('nonSolarHumidityText').innerText = trendInterpretation(nsHum, "Humidity", nonSolarLabels, "%");
    document.getElementById('nonSolarAirTempText').innerText = trendInterpretation(nsAirTemp, "Air Temperature", nonSolarLabels, "°C");
  </script>

</body>

</html>