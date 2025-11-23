<?php
// simulate.php
require 'db.php';

// ---- config (optional via query params) ----
// ?month=2025-11  or  ?range=2025-01:2025-03
$month = isset($_GET['month']) ? $_GET['month'] : date('Y-m');
$range = isset($_GET['range']) ? $_GET['range'] : null; // e.g. 2025-01:2025-03
$seed = isset($_GET['seed']) ? intval($_GET['seed']) : null; // stable randomness per run

if ($seed !== null)
    srand($seed);

// helper: random float
function frand($min, $max)
{
    return $min + (mt_rand() / mt_getrandmax()) * ($max - $min);
}

function fillMonth(mysqli $conn, string $ym)
{
    // profiles per site para makita ang pagkakaiba
    $profiles = [
        'solar' => [
            'soil_min' => 30,
            'soil_max' => 65, // medyo mas tuyo
            'air_min' => 26,
            'air_max' => 35,
            'hum_min' => 45,
            'hum_max' => 70,
            'st_min' => 22,
            'st_max' => 31
        ],
        'nonsolar' => [
            'soil_min' => 40,
            'soil_max' => 80, // mas basa
            'air_min' => 24,
            'air_max' => 32,
            'hum_min' => 55,
            'hum_max' => 78,
            'st_min' => 21,
            'st_max' => 29
        ],
    ];

    $start = DateTime::createFromFormat('Y-m-d H:i:s', "{$ym}-01 08:00:00");
    if (!$start)
        return 0;
    $end = (clone $start)->modify('last day of this month')->setTime(18, 0, 0);

    // optional: non-unique index for speed (safe kahit may duplicates)
    $conn->query("CREATE INDEX IF NOT EXISTS idx_loc_ts ON readings (location, timestamp)");


    $stmt = $conn->prepare("INSERT IGNORE INTO readings (soil,temp,humidity,soil_temp,location,timestamp) VALUES (?,?,?,?,?,?)");
    $ins = 0;

    for ($d = clone $start; $d <= $end; $d->modify('+1 day')) {
        for ($h = 8; $h <= 18; $h++) {
            foreach (['solar', 'nonsolar'] as $loc) {
                $p = $profiles[$loc];
                $ts = (clone $d)->setTime($h, 0, 0)->format('Y-m-d H:i:s');

                // diurnal effect (mas mainit/mataas bandang hapon)
                $dayFactor = 1 + (abs($h - 14) * -0.03); // peak around 2pm
                $soil = max(0, min(100, frand($p['soil_min'], $p['soil_max']) * $dayFactor));
                $air = frand($p['air_min'], $p['air_max']) + ($h - 12) * 0.15;
                $hum = max(30, min(100, frand($p['hum_min'], $p['hum_max']) - ($h - 12) * 0.25));
                $soilt = frand($p['st_min'], $p['st_max']) + ($h - 12) * 0.10;

                $stmt->bind_param('ddddss', $soil, $air, $hum, $soilt, $loc, $ts);
                $ins += $stmt->execute() ? 1 : 0;
            }
        }
    }
    return $ins;
}

$total = 0;
if ($range) {
    [$yma, $ymb] = array_map('trim', explode(':', $range, 2));
    $a = DateTime::createFromFormat('Y-m', $yma);
    $b = DateTime::createFromFormat('Y-m', $ymb);
    if ($a && $b && $a <= $b) {
        $cur = clone $a;
        while ($cur <= $b) {
            $total += fillMonth($conn, $cur->format('Y-m'));
            $cur->modify('+1 month');
        }
    }
} else {
    $total = fillMonth($conn, $month);
}

header('Content-Type: text/plain');
echo "Simulated inserts: {$total}\n";
echo "Done.\n";
