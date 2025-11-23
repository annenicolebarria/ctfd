<?php
include '../db.php';

$year = date('Y');
$months = [];
for ($m = 1; $m <= 12; $m++) {
  $months[] = date('Y-m', strtotime("$year-$m-01"));
}

$years = [];
for ($y = $year; $y <= 2030; $y++) {
  $years[] = $y;
}

$selectedMonth = isset($_GET['month']) ? $_GET['month'] : date('Y-m');
$selectedYear = isset($_GET['year']) ? $_GET['year'] : date('Y');
$view = isset($_GET['view']) ? $_GET['view'] : 'monthly';

/* ✅ Function: Fetch average data per day (for line/bar charts)
      Only between 08:00 and 18:00 */
function fetch_site_month_data_avg($conn, $site, $month)
{
  $site = $conn->real_escape_string($site);
  $month = $conn->real_escape_string($month);
  $sql = "SELECT soil AS soil_moisture, temp AS air_temp, humidity, soil_temp, location, timestamp
          FROM readings
          WHERE LOWER(location)=LOWER('{$site}')
          AND DATE_FORMAT(timestamp, '%Y-%m')='{$month}'
          AND TIME(timestamp) BETWEEN '08:00:00' AND '18:00:00'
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

/* ✅ Function: Fetch ALL raw data (for pie chart)
      Only between 08:00 and 18:00 */
function fetch_site_month_data_raw($conn, $site, $month)
{
  $site = $conn->real_escape_string($site);
  $month = $conn->real_escape_string($month);
  $sql = "SELECT soil AS soil_moisture
          FROM readings
          WHERE LOWER(location)=LOWER('{$site}')
          AND DATE_FORMAT(timestamp, '%Y-%m')='{$month}'
          AND TIME(timestamp) BETWEEN '08:00:00' AND '18:00:00'";
  $res = $conn->query($sql);
  $data = [];
  if ($res) {
    while ($r = $res->fetch_assoc()) {
      $data[] = (float) $r['soil_moisture'];
    }
  }
  return $data;
}

/* ✅ Function: Fetch average data per month (for yearly view)
      Only between 08:00 and 18:00 */
function fetch_site_year_data_avg($conn, $site, $year)
{
  $site = $conn->real_escape_string($site);
  $year = $conn->real_escape_string($year);
  $sql = "SELECT soil AS soil_moisture, temp AS air_temp, humidity, soil_temp, location, timestamp
          FROM readings
          WHERE LOWER(location)=LOWER('{$site}')
          AND YEAR(timestamp)='{$year}'
          AND TIME(timestamp) BETWEEN '08:00:00' AND '18:00:00'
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

/* ✅ Function: Fetch ALL raw data for year (for pie chart)
      Only between 08:00 and 18:00 */
function fetch_site_year_data_raw($conn, $site, $year)
{
  $site = $conn->real_escape_string($site);
  $year = $conn->real_escape_string($year);
  $sql = "SELECT soil AS soil_moisture
          FROM readings
          WHERE LOWER(location)=LOWER('{$site}')
          AND YEAR(timestamp)='{$year}'
          AND TIME(timestamp) BETWEEN '08:00:00' AND '18:00:00'";
  $res = $conn->query($sql);
  $data = [];
  if ($res) {
    while ($r = $res->fetch_assoc()) {
      $data[] = (float) $r['soil_moisture'];
    }
  }
  return $data;
}

if ($view === 'yearly') {
  $solarData = fetch_site_year_data_avg($conn, 'solar', $selectedYear);
  $nonSolarData = fetch_site_year_data_avg($conn, 'nonsolar', $selectedYear);
  $solarMoistureRaw = fetch_site_year_data_raw($conn, 'solar', $selectedYear);
  $nonSolarMoistureRaw = fetch_site_year_data_raw($conn, 'nonsolar', $selectedYear);
} else {
  $solarData = fetch_site_month_data_avg($conn, 'solar', $selectedMonth);
  $nonSolarData = fetch_site_month_data_avg($conn, 'nonsolar', $selectedMonth);
  $solarMoistureRaw = fetch_site_month_data_raw($conn, 'solar', $selectedMonth);
  $nonSolarMoistureRaw = fetch_site_month_data_raw($conn, 'nonsolar', $selectedMonth);
}

/* ✅ Downloadable CSV ng report analysis (uses current view/filters) */
if (isset($_GET['download']) && $_GET['download'] === 'csv') {
  header('Content-Type: text/csv; charset=utf-8');
  $filename = $view === 'yearly'
    ? "analysis_{$selectedYear}_8am-6pm.csv"
    : "analysis_{$selectedMonth}_8am-6pm.csv";
  header('Content-Disposition: attachment; filename="' . $filename . '"');

  $output = fopen('php://output', 'w');
  // Headings
  fputcsv($output, ['view', 'period', 'site', 'timestamp', 'soil_temp', 'soil_moisture', 'humidity', 'air_temp']);

  $rowsToWrite = [
    ['site' => 'solar', 'rows' => $solarData],
    ['site' => 'nonsolar', 'rows' => $nonSolarData]
  ];

  foreach ($rowsToWrite as $bundle) {
    foreach ($bundle['rows'] as $r) {
      fputcsv($output, [
        $view,
        ($view === 'yearly' ? $selectedYear : $selectedMonth),
        $bundle['site'],
        $r['timestamp'],
        isset($r['soil_temp']) ? round($r['soil_temp'], 2) : '',
        isset($r['soil_moisture']) ? round($r['soil_moisture'], 2) : '',
        isset($r['humidity']) ? round($r['humidity'], 2) : '',
        isset($r['air_temp']) ? round($r['air_temp'], 2) : '',
      ]);
    }
  }
  fclose($output);
  exit;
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

    .charts-top {
      display: grid;
      grid-template-columns: 65% 30%;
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

    canvas {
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

    .download-wrap a {
      text-decoration: none;
      background: #004aad;
      color: #fff;
      padding: 8px 12px;
      border-radius: 8px;
    }
  </style>
</head>

<body>
  <div class="main-layout">
    <?php include 'sidebar.php'; ?>
    <div class="main-content">
      <div class="month-select">
        <form method="get" id="monthForm">
          <label for="view">📊 View:</label>
          <select name="view" id="view" onchange="document.getElementById('monthForm').submit()">
            <option value="monthly" <?= $view == 'monthly' ? 'selected' : '' ?>>Monthly</option>
            <option value="yearly" <?= $view == 'yearly' ? 'selected' : '' ?>>Yearly</option>
          </select>
          <?php if ($view === 'monthly'): ?>
            <label for="month">📅 Select Month:</label>
            <select name="month" id="month" onchange="document.getElementById('monthForm').submit()">
              <?php foreach ($months as $m): ?>
                <option value="<?= $m ?>" <?= $m == $selectedMonth ? 'selected' : '' ?>>
                  <?= date('F Y', strtotime($m . '-01')) ?>
                </option>
              <?php endforeach; ?>
            </select>
          <?php elseif ($view === 'yearly'): ?>
            <label for="year">📅 Select Year:</label>
            <select name="year" id="year" onchange="document.getElementById('monthForm').submit()">
              <?php foreach ($years as $y): ?>
                <option value="<?= $y ?>" <?= $y == $selectedYear ? 'selected' : '' ?>><?= $y ?></option>
              <?php endforeach; ?>
            </select>
          <?php endif; ?>
          <!-- ✅ Download CSV button (respects current filters) -->
          <span class="download-wrap">
            <a
              href="?view=<?= htmlspecialchars($view) ?>&month=<?= htmlspecialchars($selectedMonth) ?>&year=<?= htmlspecialchars($selectedYear) ?>&download=csv">
              Download CSV</a>
          </span>
          <small style="opacity:.8;">(Data window: 6:00 AM–6:00 PM only)</small>
        </form>
      </div>

      <!-- Solar -->
      <h2>🌞 Solar Farm Report</h2>
      <div class="section">
        <div class="charts-top">
          <div class="chart-box">
            <canvas id="solarBar"></canvas>
            <div class="interpretation" id="solarBarText"></div>
          </div>
          <div class="chart-box">
            <canvas id="solarPie"></canvas>
            <div class="interpretation" id="solarPieText"></div>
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

      <!-- Non-Solar -->
      <h2>🌾 Non-Solar Farm Report</h2>
      <div class="section">
        <div class="charts-top">
          <div class="chart-box"><canvas id="nonSolarBar"></canvas>
            <div class="interpretation" id="nonSolarBarText"></div>
          </div>
          <div class="chart-box"><canvas id="nonSolarPie"></canvas>
            <div class="interpretation" id="nonSolarPieText"></div>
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
    const solarMoistureRaw = <?php echo json_encode($solarMoistureRaw); ?>;
    const nonSolarMoistureRaw = <?php echo json_encode($nonSolarMoistureRaw); ?>;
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
        return Array(len).fill(0).map((_, i) => `Day ${i + 1} (8AM–6PM)`);
      }
      return arr;
    }

    function dist(arr) {
      if (!arr || !arr.length) return [0, 0, 0];
      let g = 0, c = 0, b = 0;
      arr.forEach(v => {
        if (v > 60) g++;
        else if (v >= 40) c++;
        else b++;
      });
      const total = g + c + b;
      if (total === 0) return [0, 0, 0];
      return [
        ((g / total) * 100).toFixed(1),
        ((c / total) * 100).toFixed(1),
        ((b / total) * 100).toFixed(1)
      ];
    }

    function getColor(value) {
      if (value > 60) return '#4CAF50';
      if (value >= 40) return '#FFC107';
      return '#F44336';
    }

    // --- Interpretation Functions ---
    function trendInterpretation(data, label, labelsArr, unit = "") {
      if (!data || data.length < 2) return `${label} data unavailable.`;
      const avg = (data.reduce((a, b) => a + b, 0) / data.length).toFixed(1);
      const first = Number(data[0]).toFixed(1);
      const last = Number(data[data.length - 1]).toFixed(1);
      const trend = Number(last) > Number(first) ? "increased" : Number(last) < Number(first) ? "decreased" : "remained stable";
      return `${label} ${trend} from ${labelsArr[0]} (${first}${unit}) to ${labelsArr[labelsArr.length - 1]} (${last}${unit}). Average: ${avg}${unit}.`;
    }

    function barInterpretation(avgArr, label) {
      if (!avgArr.length || avgArr.every(v => v === 0)) return `No ${label} data available.`;
      const avgMonth = (avgArr.reduce((a, b) => Number(a) + Number(b), 0) / avgArr.length).toFixed(1);
      let status = avgMonth >= 60 ? "very good" : avgMonth >= 40 ? "moderate" : "poor";
      return `Average ${label.toLowerCase()} is ${avgMonth}, indicating ${status} condition.`;
    }

    function moistureConditionText(arr) {
      if (!arr.length || arr.every(v => v === 0)) return "No moisture data available.";
      const avg = (arr.reduce((a, b) => a + b, 0) / arr.length).toFixed(1);
      if (avg > 60) return "Soil moisture remained good on recorded days.";
      if (avg >= 40) return "Soil moisture was moderate, may need monitoring.";
      return "Soil moisture levels were low, indicating dryness.";
    }

    function pieInterpretation(distribution) {
      const [g, c, b] = distribution;
      if ((Number(g) + Number(c) + Number(b)) === 0) return "No moisture data available.";
      return `Moisture distribution — Good: ${g}%, Critical: ${c}%, Bad: ${b}%.`;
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

    function barChart(ctx, label, data, labels) {
      const colors = data.map(v => getColor(v));
      return new Chart(ctx, {
        type: 'bar',
        data: {
          labels,
          datasets: [{
            label,
            data,
            backgroundColor: colors,
            borderRadius: 6,
            barThickness: 30
          }]
        },
        options: {
          maintainAspectRatio: false,
          plugins: { legend: { display: false } },
          scales: { y: { beginAtZero: true } }
        }
      });
    }

    function pieChart(ctx, data) {
      return new Chart(ctx, {
        type: 'pie',
        data: {
          labels: ['Good', 'Critical', 'Bad'],
          datasets: [{
            data,
            backgroundColor: ['#4CAF50', '#FFC107', '#F44336']
          }]
        },
        options: {
          maintainAspectRatio: false,
          plugins: { legend: { position: 'bottom' } }
        }
      });
    }

    // --- Prepare Data ---
    // Note: labels annotated with (8AM–6PM) as requested
    let solarLabels = ensureLabels(solarRows.map(r => {
      if (view === 'yearly') {
        return new Date(r.timestamp + '-01').toLocaleDateString('en-US', { month: 'short', year: 'numeric' }) + ' (8AM–6PM)';
      } else {
        return new Date(r.timestamp).toLocaleDateString('en-US', { month: 'short', day: 'numeric' }) + ' (8AM–6PM)';
      }
    }));
    let nonSolarLabels = ensureLabels(nonSolarRows.map(r => {
      if (view === 'yearly') {
        return new Date(r.timestamp + '-01').toLocaleDateString('en-US', { month: 'short', year: 'numeric' }) + ' (8AM–6PM)';
      } else {
        return new Date(r.timestamp).toLocaleDateString('en-US', { month: 'short', day: 'numeric' }) + ' (8AM–6PM)';
      }
    }));

    let sTemp = ensureData(col(solarRows, 'soil_temp'));
    let sMoist = ensureData(col(solarRows, 'soil_moisture'));
    let sHum = ensureData(col(solarRows, 'humidity'));
    let sAirTemp = ensureData(col(solarRows, 'air_temp'));

    let nsTemp = ensureData(col(nonSolarRows, 'soil_temp'));
    let nsMoist = ensureData(col(nonSolarRows, 'soil_moisture'));
    let nsHum = ensureData(col(nonSolarRows, 'humidity'));
    let nsAirTemp = ensureData(col(nonSolarRows, 'air_temp'));

    function avg(a, b, c) {
      const out = [];
      for (let i = 0; i < a.length; i++) {
        const va = Number(a[i] ?? 0);
        const vb = Number(b[i] ?? 0);
        const vc = Number(c[i] ?? 0);
        out.push(((va + vb + vc) / 3).toFixed(2));
      }
      return out;
    }

    const sBar = avg(sTemp, sMoist, sHum);
    const nsBar = avg(nsTemp, nsMoist, nsHum);

    const sPie = dist(solarMoistureRaw);
    const nsPie = dist(nonSolarMoistureRaw);

    // --- Render Charts (Always) ---
    barChart(document.getElementById('solarBar'), 'Solar Avg', sBar, solarLabels);
    pieChart(document.getElementById('solarPie'), sPie);
    lineChart(document.getElementById('solarTemp'), 'Soil Temp', sTemp, '#FF7043', solarLabels);
    lineChart(document.getElementById('solarMoisture'), 'Soil Moisture', sMoist, '#42A5F5', solarLabels);
    lineChart(document.getElementById('solarHumidity'), 'Humidity', sHum, '#66BB6A', solarLabels);
    lineChart(document.getElementById('solarAirTemp'), 'Air Temp', sAirTemp, '#FFA726', solarLabels);

    barChart(document.getElementById('nonSolarBar'), 'Non-Solar Avg', nsBar, nonSolarLabels);
    pieChart(document.getElementById('nonSolarPie'), nsPie);
    lineChart(document.getElementById('nonSolarTemp'), 'Soil Temp', nsTemp, '#FF7043', nonSolarLabels);
    lineChart(document.getElementById('nonSolarMoisture'), 'Soil Moisture', nsMoist, '#42A5F5', nonSolarLabels);
    lineChart(document.getElementById('nonSolarHumidity'), 'Humidity', nsHum, '#66BB6A', nonSolarLabels);
    lineChart(document.getElementById('nonSolarAirTemp'), 'Air Temp', nsAirTemp, '#FFA726', nonSolarLabels);

    // --- Display Interpretations ---
    document.getElementById('solarBarText').innerText = barInterpretation(sBar, "Sensor Reading");
    document.getElementById('solarPieText').innerText = pieInterpretation(sPie);
    document.getElementById('solarTempText').innerText = trendInterpretation(sTemp, "Soil Temperature", solarLabels, "°C");
    document.getElementById('solarMoistureText').innerText = moistureConditionText(sMoist);
    document.getElementById('solarHumidityText').innerText = trendInterpretation(sHum, "Humidity", solarLabels, "%");
    document.getElementById('solarAirTempText').innerText = trendInterpretation(sAirTemp, "Air Temperature", solarLabels, "°C");

    document.getElementById('nonSolarBarText').innerText = barInterpretation(nsBar, "Sensor Reading");
    document.getElementById('nonSolarPieText').innerText = pieInterpretation(nsPie);
    document.getElementById('nonSolarTempText').innerText = trendInterpretation(nsTemp, "Soil Temperature", nonSolarLabels, "°C");
    document.getElementById('nonSolarMoistureText').innerText = moistureConditionText(nsMoist);
    document.getElementById('nonSolarHumidityText').innerText = trendInterpretation(nsHum, "Humidity", nonSolarLabels, "%");
    document.getElementById('nonSolarAirTempText').innerText = trendInterpretation(nsAirTemp, "Air Temperature", nonSolarLabels, "°C");
  </script>

</body>

</html>