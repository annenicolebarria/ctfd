<?php
include '../db.php';
date_default_timezone_set("Asia/Manila");

$selectedMonth = isset($_GET['month']) ? $_GET['month'] : date('Y-m');
$selectedYear = isset($_GET['year']) ? $_GET['year'] : date('Y');
$view = isset($_GET['view']) ? $_GET['view'] : 'monthly';
$selectedWeekStart = isset($_GET['week_start']) ? $_GET['week_start'] : date('Y-m-d', strtotime('monday this week'));
$selectedWeekEnd = isset($_GET['week_end']) ? $_GET['week_end'] : date('Y-m-d', strtotime('sunday this week'));

// --- (A) MGA FUNCTIONS PARA SA INTERPRETATION (AVERAGED DATA) ---
// Ito ay kinopya mula sa logic ng analysis.report.php (web page)
// Nag-a-average per day
function fetch_site_month_data_avg($conn, $site, $month)
{
    $site = $conn->real_escape_string($site);
    $month = $conn->real_escape_string($month);
    // Dinagdag ang filter para sa valid data
    // UPDATED: Removed time restriction para 24/7 data collection
    $sql = "SELECT soil AS soil_moisture, temp AS air_temp, humidity, soil_temp, location, timestamp
            FROM readings
            WHERE LOWER(location)=LOWER('{$site}')
            AND DATE_FORMAT(timestamp, '%Y-%m')='{$month}'
            AND soil >= 0 AND temp >= 0 AND humidity >= 0 AND soil_temp >= 0
            ORDER BY timestamp ASC";
    $res = $conn->query($sql);
    $rows = [];
    if ($res) {
        while ($r = $res->fetch_assoc()) {
            $rows[] = $r;
        }
    }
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

// Nag-a-average per month
function fetch_site_year_data_avg($conn, $site, $year)
{
    $site = $conn->real_escape_string($site);
    $year = $conn->real_escape_string($year);
    // Dinagdag ang filter para sa valid data
    // UPDATED: Removed time restriction para 24/7 data collection
    $sql = "SELECT soil AS soil_moisture, temp AS air_temp, humidity, soil_temp, location, timestamp
            FROM readings
            WHERE LOWER(location)=LOWER('{$site}')
            AND YEAR(timestamp)='{$year}'
            AND soil >= 0 AND temp >= 0 AND humidity >= 0 AND soil_temp >= 0
            ORDER BY timestamp ASC";
    $res = $conn->query($sql);
    $rows = [];
    if ($res) {
        while ($r = $res->fetch_assoc()) {
            $rows[] = $r;
        }
    }
    $grouped = [];
    foreach ($rows as $r) {
        $month_key = date('Y-m', strtotime($r['timestamp']));
        $grouped[$month_key][] = $r;
    }
    ksort($grouped);
    $filtered = [];
    foreach ($grouped as $month_key => $records) {
        $avg = [
            'soil_temp' => array_sum(array_column($records, 'soil_temp')) / count($records),
            'soil_moisture' => array_sum(array_column($records, 'soil_moisture')) / count($records),
            'humidity' => array_sum(array_column($records, 'humidity')) / count($records),
            'air_temp' => array_sum(array_column($records, 'air_temp')) / count($records),
            'timestamp' => $month_key,
            'location' => $records[0]['location']
        ];
        $filtered[] = $avg;
    }
    return $filtered;
}

// --- (B) MGA FUNCTIONS PARA SA RAW DATA DUMP ---
// Ito ang dating code mo, pinalitan ko lang ang pangalan
// Dinagdag ang filter para sa valid data
function fetch_site_month_data_raw($conn, $site, $month)
{
    $site = $conn->real_escape_string($site);
    $month = $conn->real_escape_string($month);
    $sql = "SELECT soil AS soil_moisture, temp AS air_temp, humidity, soil_temp, location, timestamp
            FROM readings
            WHERE LOWER(location)=LOWER('{$site}')
            AND DATE_FORMAT(timestamp, '%Y-%m')='{$month}'
            AND soil >= 0 AND temp >= 0 AND humidity >= 0 AND soil_temp >= 0
            ORDER BY timestamp ASC"; // Kinukuha lahat, pati gabi
    $res = $conn->query($sql);
    $rows = [];
    if ($res) {
        while ($r = $res->fetch_assoc()) {
            $rows[] = $r;
        }
    }
    return $rows;
}

// Dinagdag ang filter para sa valid data
function fetch_site_year_data_raw($conn, $site, $year)
{
    $site = $conn->real_escape_string($site);
    $year = $conn->real_escape_string($year);
    $sql = "SELECT soil AS soil_moisture, temp AS air_temp, humidity, soil_temp, location, timestamp
            FROM readings
            WHERE LOWER(location)=LOWER('{$site}')
            AND YEAR(timestamp)='{$year}'
            AND soil >= 0 AND temp >= 0 AND humidity >= 0 AND soil_temp >= 0
            ORDER BY timestamp ASC";
    $res = $conn->query($sql);
    $rows = [];
    if ($res) {
        while ($r = $res->fetch_assoc()) {
            $rows[] = $r;
        }
    }
    return $rows;
}

// Nag-a-average per week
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
            AND soil >= 0 AND temp >= 0 AND humidity >= 0 AND soil_temp >= 0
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

// Dinagdag ang filter para sa valid data
function fetch_site_week_data_raw($conn, $site, $startDate, $endDate)
{
    $site = $conn->real_escape_string($site);
    $startDate = $conn->real_escape_string($startDate);
    $endDate = $conn->real_escape_string($endDate);
    $sql = "SELECT soil AS soil_moisture, temp AS air_temp, humidity, soil_temp, location, timestamp
            FROM readings
            WHERE LOWER(location)=LOWER('{$site}')
            AND DATE(timestamp) >= '{$startDate}'
            AND DATE(timestamp) <= '{$endDate}'
            AND soil >= 0 AND temp >= 0 AND humidity >= 0 AND soil_temp >= 0
            ORDER BY timestamp ASC";
    $res = $conn->query($sql);
    $rows = [];
    if ($res) {
        while ($r = $res->fetch_assoc()) {
            $rows[] = $r;
        }
    }
    return $rows;
}


// --- (C) MGA BAGONG PHP FUNCTIONS PARA SA INTERPRETATION ---

define('SOIL_GOOD', 60);
define('SOIL_MODERATE', 40);

function calculate_frequency_php($avg_rows)
{
    $counts = ['good' => 0, 'moderate' => 0, 'bad' => 0];
    if (empty($avg_rows)) {
        return $counts;
    }
    foreach ($avg_rows as $r) {
        $moisture = $r['soil_moisture'] ?? 0;
        if ($moisture > SOIL_GOOD) {
            $counts['good']++;
        } elseif ($moisture >= SOIL_MODERATE) {
            $counts['moderate']++;
        } else {
            $counts['bad']++;
        }
    }
    return $counts;
}

function get_frequency_interpretation_php($frequencyData, $siteName, $view)
{
    $good = $frequencyData['good'];
    $moderate = $frequencyData['moderate'];
    $bad = $frequencyData['bad'];
    $total = $good + $moderate + $bad;
    $unit = $view === 'yearly' ? 'months' : ($view === 'weekly' ? 'weeks' : 'days');

    if ($total === 0) {
        return "No soil moisture data recorded for {$siteName} to calculate quality frequency.";
    }

    $goodPercent = round(($good / $total) * 100);
    $modPercent = round(($moderate / $total) * 100);
    $badPercent = round(($bad / $total) * 100);

    return "Out of {$total} recorded {$unit} for {$siteName}: {$good} ({$goodPercent}%) were Good, {$moderate} ({$modPercent}%) were Moderate, and {$bad} ({$badPercent}%) were Bad.";
}

function get_trend_interpretation_php($avg_rows, $key, $label, $unit = "")
{
    if (empty($avg_rows)) {
        return "{$label} data unavailable.";
    }

    $data = array_column($avg_rows, $key);
    $data = array_filter($data, function ($v) {
        return $v > 0;
    }); // Filter out 0s

    if (empty($data)) {
        return "{$label} data unavailable.";
    }

    $avg = number_format(array_sum($data) / count($data), 1);

    if (count($data) < 2) {
        return "{$label} average: {$avg}{$unit}. Not enough data for trend.";
    }

    $first = number_format(reset($data), 1);
    $last = number_format(end($data), 1);
    $trend = "remained stable";
    if (floatval($last) > floatval($first))
        $trend = "increased";
    if (floatval($last) < floatval($first))
        $trend = "decreased";

    // Get corresponding timestamps
    $firstTimestamp = $avg_rows[array_key_first($data)]['timestamp'];
    $lastTimestamp = $avg_rows[array_key_last($data)]['timestamp'];

    return "{$label} {$trend} from {$firstTimestamp} ({$first}{$unit}) to {$lastTimestamp} ({$last}{$unit}). Average: {$avg}{$unit}.";
}

// --- (D) MAIN SCRIPT LOGIC ---

// Fetch data based on view
if ($view === 'yearly') {
    // KUNIN ANG AVG DATA PARA SA INTERPRETATION
    $solarAvgData = fetch_site_year_data_avg($conn, 'solar', $selectedYear);
    $nonSolarAvgData = fetch_site_year_data_avg($conn, 'nonsolar', $selectedYear);
    // KUNIN ANG RAW DATA PARA SA DUMP
    $solarRawData = fetch_site_year_data_raw($conn, 'solar', $selectedYear);
    $nonSolarRawData = fetch_site_year_data_raw($conn, 'nonsolar', $selectedYear);

    $filename = "analysis_report_year_{$selectedYear}.csv";
    $periodLabel = "Year {$selectedYear}";
} elseif ($view === 'weekly') {
    // KUNIN ANG AVG DATA PARA SA INTERPRETATION
    $solarAvgData = fetch_site_week_data_avg($conn, 'solar', $selectedWeekStart, $selectedWeekEnd);
    $nonSolarAvgData = fetch_site_week_data_avg($conn, 'nonsolar', $selectedWeekStart, $selectedWeekEnd);
    // KUNIN ANG RAW DATA PARA SA DUMP
    $solarRawData = fetch_site_week_data_raw($conn, 'solar', $selectedWeekStart, $selectedWeekEnd);
    $nonSolarRawData = fetch_site_week_data_raw($conn, 'nonsolar', $selectedWeekStart, $selectedWeekEnd);

    $filename = "analysis_report_week_{$selectedWeekStart}_to_{$selectedWeekEnd}.csv";
    $periodLabel = "Week of " . date('M d', strtotime($selectedWeekStart)) . " to " . date('M d', strtotime($selectedWeekEnd));
} else {
    // KUNIN ANG AVG DATA PARA SA INTERPRETATION
    $solarAvgData = fetch_site_month_data_avg($conn, 'solar', $selectedMonth);
    $nonSolarAvgData = fetch_site_month_data_avg($conn, 'nonsolar', $selectedMonth);
    // KUNIN ANG RAW DATA PARA SA DUMP
    $solarRawData = fetch_site_month_data_raw($conn, 'solar', $selectedMonth);
    $nonSolarRawData = fetch_site_month_data_raw($conn, 'nonsolar', $selectedMonth);

    $filename = "analysis_report_month_{$selectedMonth}.csv";
    $periodLabel = date('F Y', strtotime($selectedMonth . '-01'));
}

// --- (E) GENERATE INTERPRETATION STRINGS ---

// Solar
$solarFrequency = calculate_frequency_php($solarAvgData);
$solarFreqInterp = get_frequency_interpretation_php($solarFrequency, "Solar Farm", $view);
$solarMoistureTrend = get_trend_interpretation_php($solarAvgData, 'soil_moisture', 'Soil Moisture', '%');
$solarSoilTempTrend = get_trend_interpretation_php($solarAvgData, 'soil_temp', 'Soil Temperature', '°C');
$solarHumidityTrend = get_trend_interpretation_php($solarAvgData, 'humidity', 'Humidity', '%');
$solarAirTempTrend = get_trend_interpretation_php($solarAvgData, 'air_temp', 'Air Temperature', '°C');

// Non-Solar
$nonSolarFrequency = calculate_frequency_php($nonSolarAvgData);
$nonSolarFreqInterp = get_frequency_interpretation_php($nonSolarFrequency, "Non-Solar Farm", $view);
$nonSolarMoistureTrend = get_trend_interpretation_php($nonSolarAvgData, 'soil_moisture', 'Soil Moisture', '%');
$nonSolarSoilTempTrend = get_trend_interpretation_php($nonSolarAvgData, 'soil_temp', 'Soil Temperature', '°C');
$nonSolarHumidityTrend = get_trend_interpretation_php($nonSolarAvgData, 'humidity', 'Humidity', '%');
$nonSolarAirTempTrend = get_trend_interpretation_php($nonSolarAvgData, 'air_temp', 'Air Temperature', '°C');


// --- (F) OUTPUT TO CSV ---

// Set headers for CSV download
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Pragma: no-cache');
header('Expires: 0');

$output = fopen('php://output', 'w');

// Add BOM for UTF-8 to ensure proper Excel display
fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF));

// Report header
fputcsv($output, ['Analysis Report - ' . $periodLabel]);
fputcsv($output, ['Generated: ' . date('Y-m-d H:i:s')]);
fputcsv($output, []); // Empty row



// Solar Interpretation
fputcsv($output, ['--- SOLAR FARM ---']);
fputcsv($output, ['Soil Quality Frequency', $solarFreqInterp]);
fputcsv($output, ['Soil Moisture Trend', $solarMoistureTrend]);
fputcsv($output, ['Soil Temperature Trend', $solarSoilTempTrend]);
fputcsv($output, ['Humidity Trend', $solarHumidityTrend]);
fputcsv($output, ['Air Temperature Trend', $solarAirTempTrend]);
fputcsv($output, []);

// Non-Solar Interpretation
fputcsv($output, ['--- NON-SOLAR FARM ---']);
fputcsv($output, ['Soil Quality Frequency', $nonSolarFreqInterp]);
fputcsv($output, ['Soil Moisture Trend', $nonSolarMoistureTrend]);
fputcsv($output, ['Soil Temperature Trend', $nonSolarSoilTempTrend]);
fputcsv($output, ['Humidity Trend', $nonSolarHumidityTrend]);
fputcsv($output, ['Air Temperature Trend', $nonSolarAirTempTrend]);
fputcsv($output, []);
fputcsv($output, []);

// --- KASALUKUYANG SECTION: RAW DATA ---
fputcsv($output, ['=== RAW DATA DUMP ===']);
fputcsv($output, ['(All recorded data, 24/7)']);
fputcsv($output, []);

// Solar Farm Section
fputcsv($output, ['=== SOLAR FARM (RAW) ===']);
fputcsv($output, ['Timestamp', 'Soil Moisture (%)', 'Soil Temperature (°C)', 'Humidity (%)', 'Air Temperature (°C)']);

if (count($solarRawData) > 0) {
    foreach ($solarRawData as $row) {
        fputcsv($output, [
            $row['timestamp'], // Gagamitin ang raw timestamp
            number_format($row['soil_moisture'], 2),
            number_format($row['soil_temp'], 2),
            number_format($row['humidity'], 2),
            number_format($row['air_temp'], 2)
        ]);
    }
} else {
    fputcsv($output, ['No data available']);
}

fputcsv($output, []); // Empty row

// Non-Solar Farm Section
fputcsv($output, ['=== NON-SOLAR FARM (RAW) ===']);
fputcsv($output, ['Timestamp', 'Soil Moisture (%)', 'Soil Temperature (°C)', 'Humidity (%)', 'Air Temperature (°C)']);

if (count($nonSolarRawData) > 0) {
    foreach ($nonSolarRawData as $row) {
        fputcsv($output, [
            $row['timestamp'], // Gagamitin ang raw timestamp
            number_format($row['soil_moisture'], 2),
            number_format($row['soil_temp'], 2),
            number_format($row['humidity'], 2),
            number_format($row['air_temp'], 2)
        ]);
    }
} else {
    fputcsv($output, ['No data available']);
}

fclose($output);
exit;
?>