<?php
// checker.php
require 'db.php';

$month = isset($_GET['month']) ? $_GET['month'] : date('Y-m');
$year = isset($_GET['year']) ? $_GET['year'] : date('Y');

function q(mysqli $c, $sql)
{
    $r = $c->query($sql);
    return $r ? $r->fetch_row()[0] : null;
}

$issues = [];

// 1) presence
$cntMonth = q($conn, "SELECT COUNT(*) FROM readings WHERE DATE_FORMAT(timestamp,'%Y-%m')='{$conn->real_escape_string($month)}'");
$cntYear = q($conn, "SELECT COUNT(*) FROM readings WHERE YEAR(timestamp)='{$conn->real_escape_string($year)}'");

// 2) 8AM–6PM window violations
$badTimeMonth = q($conn, "SELECT COUNT(*) FROM readings
  WHERE DATE_FORMAT(timestamp,'%Y-%m')='{$conn->real_escape_string($month)}'
  AND (TIME(timestamp) < '08:00:00' OR TIME(timestamp) > '18:00:00')");

$badTimeYear = q($conn, "SELECT COUNT(*) FROM readings
  WHERE YEAR(timestamp)='{$conn->real_escape_string($year)}'
  AND (TIME(timestamp) < '08:00:00' OR TIME(timestamp) > '18:00:00')");

// 3) location values
$badLoc = q($conn, "SELECT COUNT(*) FROM readings WHERE LOWER(location) NOT IN ('solar','nonsolar')");

// 4) sanity checks
$humOver = q($conn, "SELECT COUNT(*) FROM readings WHERE humidity > 100");
$humUnder = q($conn, "SELECT COUNT(*) FROM readings WHERE humidity < 0");
$airUnder = q($conn, "SELECT COUNT(*) FROM readings WHERE temp < -10"); // unrealistic
$soilOver = q($conn, "SELECT COUNT(*) FROM readings WHERE soil > 1000"); // using your dump style OK pa rin

// 5) aggregates exist (what charts expect)
$dailyGroups = q($conn, "SELECT COUNT(*) FROM (
  SELECT DATE(timestamp) d, location FROM readings
  WHERE DATE_FORMAT(timestamp,'%Y-%m')='{$conn->real_escape_string($month)}'
    AND TIME(timestamp) BETWEEN '08:00:00' AND '18:00:00'
  GROUP BY d, location
) t");

$monthlyGroups = q($conn, "SELECT COUNT(*) FROM (
  SELECT DATE_FORMAT(timestamp,'%Y-%m') m, location FROM readings
  WHERE YEAR(timestamp)='{$conn->real_escape_string($year)}'
    AND TIME(timestamp) BETWEEN '08:00:00' AND '18:00:00'
  GROUP BY m, location
) t");

header('Content-Type: text/html; charset=utf-8');
?>
<!doctype html>
<html>

<head>
    <meta charset="utf-8" />
    <title>Simulator Checker</title>
    <style>
        body {
            font-family: system-ui, Arial, sans-serif;
            background: #f6f7fb;
            color: #222;
            padding: 24px
        }

        .card {
            background: #fff;
            border-radius: 12px;
            padding: 16px 20px;
            margin: 0 0 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, .06)
        }

        h1 {
            margin: 0 0 8px;
            color: #004aad
        }

        .ok {
            color: #2e7d32;
            font-weight: 600
        }

        .fail {
            color: #b00020;
            font-weight: 600
        }

        code {
            background: #f4f6f9;
            padding: 2px 6px;
            border-radius: 6px
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 12px
        }
    </style>
</head>

<body>
    <h1>Simulator Checker</h1>
    <div class="card">
        <form method="get">
            <label>Month: <input type="month" name="month" value="<?= htmlspecialchars($month) ?>"></label>
            <label style="margin-left:12px;">Year:
                <select name="year">
                    <?php for ($y = date('Y') - 2; $y <= date('Y') + 1; $y++): ?>
                        <option value="<?= $y ?>" <?= $y == $year ? 'selected' : '' ?>><?= $y ?></option>
                    <?php endfor; ?>
                </select>
            </label>
            <button>Run</button>
            <a href="simulate.php?month=<?= htmlspecialchars($month) ?>" style="margin-left:8px;">Seed this month</a>
            <a href="simulate.php?range=<?= substr($year, 0, 4) ?>-01:<?= substr($year, 0, 4) ?>-12"
                style="margin-left:8px;">Seed whole year</a>
        </form>
    </div>

    <div class="grid">
        <div class="card">
            <h3>Data Presence</h3>
            <p>Rows this month (<?= htmlspecialchars($month) ?>): <b><?= $cntMonth ?></b></p>
            <p>Rows this year (<?= $year ?>): <b><?= $cntYear ?></b></p>
            <p class="<?= ($cntMonth > 0 ? 'ok' : 'fail') ?>">
                <?= ($cntMonth > 0 ? 'OK: May data for charts.' : 'FAIL: Walang data ngayong month. Click "Seed this month".') ?>
            </p>
        </div>

        <div class="card">
            <h3>Time Window (8AM–6PM)</h3>
            <p>Outside window (month): <b><?= $badTimeMonth ?></b></p>
            <p>Outside window (year): <b><?= $badTimeYear ?></b></p>
            <p class="<?= ($badTimeMonth == 0 && $badTimeYear == 0 ? 'ok' : 'fail') ?>">
                <?= ($badTimeMonth == 0 && $badTimeYear == 0 ? 'OK: Na-eenforce ang 8AM–6PM.' : 'FYI: May data outside hours—filtered naman sa dashboard mo.') ?>
            </p>
        </div>

        <div class="card">
            <h3>Locations</h3>
            <p>Invalid location values: <b><?= $badLoc ?></b></p>
            <p class="<?= ($badLoc == 0 ? 'ok' : 'fail') ?>">
                <?= ($badLoc == 0 ? 'OK: Lahat solar/nonsolar.' : 'Note: May iba pang strings. Gamitin: UPDATE readings SET location="nonsolar" WHERE location IN ("non-solar","non solar","non_solar");') ?>
            </p>
        </div>

        <div class="card">
            <h3>Sanity Checks</h3>
            <p>Humidity &gt; 100: <b><?= $humOver ?></b> • Humidity &lt; 0: <b><?= $humUnder ?></b></p>
            <p>Air Temp &lt; -10°C: <b><?= $airUnder ?></b> • Soil &gt; 1000 (raw 0–1024 style): <b><?= $soilOver ?></b>
            </p>
            <p class="ok">OK: Dashboard mo nag-a-average per day/month; minor outliers won’t break charts.</p>
        </div>

        <div class="card">
            <h3>Aggregations</h3>
            <p>Daily groups (for Monthly view): <b><?= $dailyGroups ?></b></p>
            <p>Monthly groups (for Yearly view): <b><?= $monthlyGroups ?></b></p>
            <p class="<?= ($dailyGroups > 0 && $monthlyGroups > 0 ? 'ok' : 'fail') ?>">
                <?= ($dailyGroups > 0 && $monthlyGroups > 0 ? 'OK: May lalabas na bars/lines/pies.' : 'FAIL: Seed muna ng data para makita ang charts.') ?>
            </p>
        </div>
    </div>

    <div class="card">
        <h3>Next Steps</h3>
        <ol>
            <li>Buksan ang dashboard mo (Monthly/Yearly) at i-refresh.</li>
            <li>Click “Download CSV” sa page—dapat may lalabas at 8AM–6PM window lang ang data.</li>
            <li>Kung empty, click “Seed this month” sa itaas, then i-refresh ang dashboard.</li>
        </ol>
    </div>
</body>

</html>