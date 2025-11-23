<?php
// testInterest.php - simple tool to test interest calculations
// Place at c:\xampp\htdocs\stJohnCmsApp\testInterest.php and open
// http://localhost/stJohnCmsApp/testInterest.php?remaining=50000&annual=24&months=3&mode=simple

function calc_interest_simple($remaining, $annualPercent, $monthsLate)
{
    $annualRate = floatval($annualPercent) / 100.0;
    $monthlyRate = $annualRate / 12.0;
    $interest = $remaining * $monthlyRate * floatval($monthsLate);
    $total = $remaining + $interest;
    return [
        'remaining' => round($remaining, 2),
        'annual_percent' => $annualPercent,
        'months_late' => $monthsLate,
        'monthly_rate' => round($monthlyRate, 6),
        'interest' => round($interest, 2),
        'total_due' => round($total, 2)
    ];
}

function calc_interest_compound($remaining, $annualPercent, $monthsLate)
{
    $annualRate = floatval($annualPercent) / 100.0;
    $monthlyRate = $annualRate / 12.0;
    $factor = pow(1 + $monthlyRate, floatval($monthsLate));
    $compounded = $remaining * ($factor - 1);
    $total = $remaining * $factor;
    return [
        'remaining' => round($remaining, 2),
        'annual_percent' => $annualPercent,
        'months_late' => $monthsLate,
        'monthly_rate' => round($monthlyRate, 6),
        'compounded_interest' => round($compounded, 2),
        'total_due' => round($total, 2)
    ];
}

$remaining = isset($_GET['remaining']) ? floatval($_GET['remaining']) : 50000;
$annualPercent = isset($_GET['annual']) ? floatval($_GET['annual']) : 24;
$monthsLate = isset($_GET['months']) ? intval($_GET['months']) : 12;
$mode = isset($_GET['mode']) ? $_GET['mode'] : 'simple'; // 'simple' or 'compound'

if ($mode === 'compound') {
    $res = calc_interest_compound($remaining, $annualPercent, $monthsLate);
} else {
    $res = calc_interest_simple($remaining, $annualPercent, $monthsLate);
}
?>
<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Interest Test</title>
    <style>
        body {
            font-family: Segoe UI, Arial, sans-serif;
            padding: 18px;
            background: #fff
        }

        .card {
            background: #f8f9fa;
            padding: 16px;
            border-radius: 6px;
            max-width: 760px;
            margin: 12px auto;
            border: 1px solid #e6e6e6
        }
    </style>
</head>

<body>
    <div class="card">
        <h2>Interest Test</h2>
        <p><strong>Mode:</strong> <?php echo htmlspecialchars($mode); ?> (use <code>?mode=simple</code> or
            <code>?mode=compound</code>)</p>
        <p><strong>Inputs</strong>: Remaining = ₱<?php echo number_format($res['remaining'], 2); ?>, Annual =
            <?php echo $res['annual_percent']; ?>%, Months late = <?php echo $res['months_late']; ?></p>
        <ul>
            <li>Monthly rate = <?php echo (round(($res['monthly_rate'] * 100), 4)); ?>%</li>
            <?php if ($mode === 'compound'): ?>
                <li>Compounded interest = ₱<?php echo number_format($res['compounded_interest'], 2); ?></li>
            <?php else: ?>
                <li>Interest = ₱<?php echo number_format($res['interest'], 2); ?></li>
            <?php endif; ?>
            <li>Total due = ₱<?php echo number_format($res['total_due'], 2); ?></li>
        </ul>
        <p>Try other values with query params, e.g.: <code>?remaining=50000&annual=24&months=3&mode=simple</code></p>
        <p>Examples:</p>
        <ul>
            <li><a href="?remaining=50000&annual=24&months=12&mode=simple">50,000 remaining, 24% annual, 12 months
                    (simple)</a></li>
            <li><a href="?remaining=50000&annual=24&months=12&mode=compound">50,000 remaining, 24% annual, 12 months
                    (compound)</a></li>
            <li><a href="?remaining=50000&annual=24&months=3&mode=simple">50,000 remaining, 24% annual, 3 months
                    (simple)</a></li>
        </ul>
    </div>
</body>

</html>