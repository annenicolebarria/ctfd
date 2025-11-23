<?php
include '../db.php';
date_default_timezone_set("Asia/Manila");

$selectedMonth = isset($_GET['month']) ? $_GET['month'] : date('Y-m');
$selectedYear = isset($_GET['year']) ? $_GET['year'] : date('Y');
$view = isset($_GET['view']) ? $_GET['view'] : 'monthly';

// Reuse the same functions from analysis_report.php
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

// Fetch data based on view
if ($view === 'yearly') {
    $solarData = fetch_site_year_data_avg($conn, 'solar', $selectedYear);
    $nonSolarData = fetch_site_year_data_avg($conn, 'nonsolar', $selectedYear);
    $filename = "analysis_report_year_{$selectedYear}.csv";
    $periodLabel = "Year {$selectedYear}";
} else {
    $solarData = fetch_site_month_data_avg($conn, 'solar', $selectedMonth);
    $nonSolarData = fetch_site_month_data_avg($conn, 'nonsolar', $selectedMonth);
    $filename = "analysis_report_month_{$selectedMonth}.csv";
    $periodLabel = date('F Y', strtotime($selectedMonth . '-01'));
}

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

// Solar Farm Section
fputcsv($output, ['=== SOLAR FARM DATA ===']);
if ($view === 'yearly') {
    fputcsv($output, ['Month', 'Soil Moisture (%)', 'Soil Temperature (°C)', 'Humidity (%)', 'Air Temperature (°C)']);
} else {
    fputcsv($output, ['Date', 'Soil Moisture (%)', 'Soil Temperature (°C)', 'Humidity (%)', 'Air Temperature (°C)']);
}

if (count($solarData) > 0) {
    foreach ($solarData as $row) {
        $date = $view === 'yearly'
            ? date('F Y', strtotime($row['timestamp'] . '-01'))
            : date('Y-m-d', strtotime($row['timestamp']));
        fputcsv($output, [
            $date,
            number_format($row['soil_moisture'], 2),
            number_format($row['soil_temp'], 2),
            number_format($row['humidity'], 2),
            number_format($row['air_temp'], 2)
        ]);
    }

    // Calculate and add averages
    $avgSoilMoisture = array_sum(array_column($solarData, 'soil_moisture')) / count($solarData);
    $avgSoilTemp = array_sum(array_column($solarData, 'soil_temp')) / count($solarData);
    $avgHumidity = array_sum(array_column($solarData, 'humidity')) / count($solarData);
    $avgAirTemp = array_sum(array_column($solarData, 'air_temp')) / count($solarData);

    fputcsv($output, []); // Empty row
    fputcsv($output, [
        'Average',
        number_format($avgSoilMoisture, 2),
        number_format($avgSoilTemp, 2),
        number_format($avgHumidity, 2),
        number_format($avgAirTemp, 2)
    ]);
} else {
    fputcsv($output, ['No data available']);
}

fputcsv($output, []); // Empty row
fputcsv($output, []); // Empty row

// Non-Solar Farm Section
fputcsv($output, ['=== NON-SOLAR FARM DATA ===']);
if ($view === 'yearly') {
    fputcsv($output, ['Month', 'Soil Moisture (%)', 'Soil Temperature (°C)', 'Humidity (%)', 'Air Temperature (°C)']);
} else {
    fputcsv($output, ['Date', 'Soil Moisture (%)', 'Soil Temperature (°C)', 'Humidity (%)', 'Air Temperature (°C)']);
}

if (count($nonSolarData) > 0) {
    foreach ($nonSolarData as $row) {
        $date = $view === 'yearly'
            ? date('F Y', strtotime($row['timestamp'] . '-01'))
            : date('Y-m-d', strtotime($row['timestamp']));
        fputcsv($output, [
            $date,
            number_format($row['soil_moisture'], 2),
            number_format($row['soil_temp'], 2),
            number_format($row['humidity'], 2),
            number_format($row['air_temp'], 2)
        ]);
    }

    // Calculate and add averages
    $avgSoilMoisture = array_sum(array_column($nonSolarData, 'soil_moisture')) / count($nonSolarData);
    $avgSoilTemp = array_sum(array_column($nonSolarData, 'soil_temp')) / count($nonSolarData);
    $avgHumidity = array_sum(array_column($nonSolarData, 'humidity')) / count($nonSolarData);
    $avgAirTemp = array_sum(array_column($nonSolarData, 'air_temp')) / count($nonSolarData);

    fputcsv($output, []); // Empty row
    fputcsv($output, [
        'Average',
        number_format($avgSoilMoisture, 2),
        number_format($avgSoilTemp, 2),
        number_format($avgHumidity, 2),
        number_format($avgAirTemp, 2)
    ]);
} else {
    fputcsv($output, ['No data available']);
}

fclose($output);
exit;
?>