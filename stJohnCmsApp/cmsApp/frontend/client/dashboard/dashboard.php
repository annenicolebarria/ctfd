<?php
require_once '../../../../cms.api/db_connect.php';

$months = [];
$amounts = [];
$varianceData = [];

try {
    // 🧮 1️⃣ Fetch confirmed payments grouped by month
    $sql = "
        SELECT 
            DATE_FORMAT(datePaid, '%b %Y') AS month,
            YEAR(datePaid) AS yr,
            MONTH(datePaid) AS mo,
            SUM(amount) AS total
        FROM payments
        WHERE status = 'Confirmed'
        GROUP BY YEAR(datePaid), MONTH(datePaid)
        ORDER BY yr, mo
    ";
    $result = $conn->query($sql);

    // 🧾 2️⃣ Build month + totals
    $prevTotal = null;
    while ($row = $result->fetch_assoc()) {
        $months[] = $row['month'];
        $amounts[] = (float) $row['total'];

        // 🧮 3️⃣ Compute variance = % change vs. previous month
        if ($prevTotal !== null && $prevTotal > 0) {
            $variance = (($row['total'] - $prevTotal) / $prevTotal) * 100;
        } else {
            $variance = 0;
        }

        $varianceData[] = [
            'month' => $row['month'],
            'projected' => number_format($prevTotal ?: $row['total'] * 0.9, 2),
            'actual' => number_format($row['total'], 2),
            'variance' => round($variance, 1)
        ];

        $prevTotal = $row['total'];
    }
} catch (Exception $e) {
    $months = [];
    $amounts = [];
    $varianceData = [];
}

$conn->close();
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Client Dashboard</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.min.js"></script>
    <style>
        :root {
            --gold: #EFBF04;
            --dark-gold: #ac8f1d;
            --black: #000;
            --white: #fff;
            --light-bg: #f8f9fa;
            --shadow-light: rgba(0, 0, 0, 0.05);
            --shadow-medium: rgba(0, 0, 0, 0.1);
            --text-muted: #6c757d;
            --border-color: #e9ecef;
            --card-bg: #fff;
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
            background-color: var(--light-bg);
            color: #333;
            scrollbar-width: none;
            -ms-overflow-style: none;
            padding-top: 70px;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        body::-webkit-scrollbar {
            display: none;
        }

        /* 🧭 NAVBAR */
        .navbar {
            background: var(--gold) !important;
            box-shadow: 0 2px 6px var(--shadow-medium);
        }

        .navbar-brand,
        .navbar .nav-link {
            color: var(--black) !important;
            font-weight: 500;
        }

        .navbar .nav-link.active {
            font-weight: 700;
            text-decoration: underline;
        }

        .navbar-toggler {
            border-color: var(--dark-gold);
        }

        .nav-link:hover,
        .nav-link.active {
            color: var(--black) !important;
        }

        .dropdown-toggle::after {
            color: var(--gold);
        }

        .mobile-logout-link {
            color: var(--black);
            text-decoration: none;
            font-weight: 500;
        }

        .mobile-logout-link:hover {
            color: var(--gold);
        }

        .dashboard-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 2rem 1rem;
        }

        .dashboard-title {
            font-size: 2rem;
            font-weight: 700;
            color: var(--black);
            margin-bottom: 2rem;
        }

        .grid-top {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .grid-bottom {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1.5rem;
        }

        .card {
            background: var(--card-bg);
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: 0 2px 8px var(--shadow-light);
            border: none;
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .card-title {
            font-size: 1.1rem;
            font-weight: 600;
        }

        select {
            padding: 0.5rem 1rem;
            border: 1px solid var(--border-color);
            border-radius: 6px;
            font-size: 0.9rem;
            cursor: pointer;
            background: white;
            font-family: 'Poppins', sans-serif;
        }

        select.small {
            padding: 0.25rem 0.5rem;
            font-size: 0.8rem;
        }

        .runway-number {
            font-size: 3rem;
            font-weight: 700;
            color: #10B981;
            margin-bottom: 0.25rem;
        }

        .runway-label {
            font-size: 1.2rem;
            font-weight: 400;
        }

        .cash-need-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 2rem 0 0.5rem 0;
        }

        .cash-need-label {
            font-size: 0.9rem;
            color: var(--text-muted);
        }

        .cash-amount {
            font-size: 2rem;
            font-weight: 700;
            color: #10B981;
        }

        .chart-container {
            position: relative;
            height: 200px;
        }

        .donut-container {
            margin: 0 auto 1.5rem;
            width: 140px;
            height: 140px;
        }

        .legend {
            margin-bottom: 1rem;
        }

        .legend-item {
            display: flex;
            align-items: center;
            margin-bottom: 0.5rem;
        }

        .legend-color {
            width: 12px;
            height: 12px;
            border-radius: 2px;
            margin-right: 0.5rem;
        }

        .legend-text {
            font-size: 0.85rem;
            color: var(--text-muted);
        }

        .expense-total {
            margin-top: 1.5rem;
        }

        .expense-label {
            font-size: 0.85rem;
            color: var(--text-muted);
            margin-bottom: 0.25rem;
        }

        .expense-amount {
            font-size: 2rem;
            font-weight: 700;
            color: #10B981;
        }

        table {
            width: 100%;
            font-size: 0.85rem;
            border-collapse: collapse;
        }

        th {
            text-align: left;
            padding: 0.5rem 0;
            font-weight: 500;
            color: var(--text-muted);
            border-bottom: 1px solid var(--border-color);
        }

        td {
            padding: 0.75rem 0;
            border-bottom: 1px solid var(--border-color);
        }

        .variance-positive {
            color: #10B981;
        }

        .variance-negative {
            color: #EF4444;
        }

        .section-title {
            font-weight: 600;
            font-size: 0.9rem;
            margin-bottom: 0.75rem;
        }

        .load-more {
            margin-top: 1rem;
            color: var(--gold);
            background: none;
            border: none;
            cursor: pointer;
            font-size: 0.85rem;
            font-weight: 500;
            font-family: 'Poppins', sans-serif;
        }

        .load-more:hover {
            color: var(--dark-gold);
        }

        .alert {
            display: flex;
            gap: 0.75rem;
            padding: 1rem;
            margin-bottom: 0.75rem;
            border-radius: 8px;
            position: relative;
        }

        .alert-success {
            background: #D1FAE5;
        }

        .alert-info {
            background: #DBEAFE;
        }

        .alert-error {
            background: #FEE2E2;
        }

        .alert-icon {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            color: white;
            font-weight: bold;
        }

        .alert-success .alert-icon {
            background: #10B981;
        }

        .alert-info .alert-icon {
            background: #3B82F6;
        }

        .alert-error .alert-icon {
            background: #EF4444;
        }

        .alert-message {
            font-size: 0.85rem;
            line-height: 1.4;
            padding-right: 1rem;
        }

        .alert-info-btn {
            position: absolute;
            top: 0.5rem;
            right: 0.5rem;
            background: none;
            border: none;
            cursor: pointer;
            font-size: 1rem;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .alert-success .alert-info-btn {
            color: #059669;
        }

        .alert-info .alert-info-btn {
            color: #2563EB;
        }

        .alert-error .alert-info-btn {
            color: #DC2626;
        }


        .footer {
            background-color: #EFBF04;
            color: #000000;
            padding: 1rem;
            margin-top: auto;
            font-size: 0.8rem;
        }

        .footer a {
            color: #000000;
            text-decoration: none;
        }

        .footer a:hover {
            text-decoration: underline;
        }

        @media (max-width: 1024px) {
            .grid-top {
                grid-template-columns: 1fr;
            }

            .grid-bottom {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .dashboard-container {
                padding: 1rem;
            }

            .dashboard-title {
                font-size: 1.5rem;
            }
        }

        /* --- DESKTOP STYLES (for screens larger than 992px) --- */
        @media (min-width: 992px) {
            .main-content {
                padding-top: 2rem;
                padding-bottom: 2rem;
            }

            .card {
                padding: 1.5rem;
            }

            .card-header,
            .card-body {
                padding: 1.5rem;
            }

            .card-title {
                font-size: 1.25rem;
            }

            /* Hide the scroll wrapper on desktop */
            .table-responsive-mobile {
                overflow-x: hidden;
            }
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg fixed-top shadow-sm">
        <div class="container-fluid">
            <a class="navbar-brand d-flex align-items-center gap-2" href="#">
                <span class="fw-bold">Cemetery Management System</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link" aria-current="page"
                            href="../clientDashboard/clientDashboard.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link active" href="../dashboard/dashboard.php">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="../cemeteryMap/cemeteryMap.php">Reservation</a></li>
                    <li class="nav-item"><a class="nav-link" href="../lotReservation/lotReservation.php">History</a>
                    </li>
                    <li class="nav-item"><a class="nav-link" href="../payment/payment.php">Payment</a></li>
                    <li class="nav-item"><a class="nav-link" href="../burialRecord/burialRecord.php">Burial Record</a>
                    </li>
                    <li class="nav-item"><a class="nav-link"
                            href="../maintenanceServiceRequest/maintenanceServiceRequest.php">Maintenance Request</a>
                    </li>
                </ul>

                <div class="d-lg-none mt-3 pt-3 border-top border-dark-subtle">
                    <div class="d-flex align-items-center mb-2">
                        <span id="user-name-display-mobile" class="fw-bold">User Name</span>
                    </div>
                    <a href="../../auth/login/login.php" id="logoutLinkMobile" class="mobile-logout-link">
                        <i class="fas fa-sign-out-alt me-2"></i>Logout
                    </a>
                </div>
            </div>

            <div class="dropdown d-none d-lg-block">
                <a href="#" class="nav-link dropdown-toggle d-flex align-items-center" id="userDropdown" role="button"
                    data-bs-toggle="dropdown" aria-expanded="false">
                    <span id="user-name-display-desktop">User Name</span>
                </a>
                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                    <li><a class="dropdown-item" href="../settings/settings.php">
                            <i class="fas fa-cog me-2"></i>Settings
                        </a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="../../auth/login/login.php" id="logoutLinkDesktop">
                            <i class="fas fa-sign-out-alt me-2"></i>Logout
                        </a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="dashboard-container">
        <h1 class="dashboard-title">Financial Dashboard</h1>

        <!-- Top Row -->
        <div class="grid-top">
            <!-- Cash Flows Card -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Cash Flows</h3>
                    <select id="timeRange">
                        <option>12 Months</option>
                        <option>6 Months</option>
                        <option>3 Months</option>
                    </select>
                </div>
                <div class="chart-container">
                    <canvas id="cashFlowChart"></canvas>
                </div>
            </div>

            <!-- Runway Card -->
            <div class="card">
                <h3 class="card-title">Runway</h3>
                <div class="runway-number">
                    9 <span class="runway-label">Months</span>
                </div>
                <div class="cash-need-header">
                    <span class="cash-need-label">Cash Need</span>
                    <select class="small">
                        <option>18 months</option>
                        <option>12 months</option>
                        <option>24 months</option>
                    </select>
                </div>
                <div class="cash-amount">$ 1,200,000</div>
            </div>
        </div>

        <!-- Bottom Row -->
        <div class="grid-bottom">
            <!-- Expenses Card -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Expenses</h3>
                    <select class="small">
                        <option>Last Month</option>
                        <option>Last Quarter</option>
                    </select>
                </div>
                <div class="donut-container">
                    <canvas id="expenseChart"></canvas>
                </div>
                <div class="legend">
                    <div class="legend-item">
                        <div class="legend-color" style="background: #7C3AED;"></div>
                        <span class="legend-text">Headcount</span>
                    </div>
                    <div class="legend-item">
                        <div class="legend-color" style="background: #EC4899;"></div>
                        <span class="legend-text">Sales & Marketing</span>
                    </div>
                    <div class="legend-item">
                        <div class="legend-color" style="background: #10B981;"></div>
                        <span class="legend-text">General & Admin</span>
                    </div>
                    <div class="legend-item">
                        <div class="legend-color" style="background: #F59E0B;"></div>
                        <span class="legend-text">Technology</span>
                    </div>
                    <div class="legend-item">
                        <div class="legend-color" style="background: #8B5CF6;"></div>
                        <span class="legend-text">Other</span>
                    </div>
                </div>
                <div class="expense-total">
                    <div class="expense-label">Last Month</div>
                    <div class="expense-amount">10,782</div>
                </div>
            </div>
            <!-- Variance Card -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Variance</h3>
                    <select class="small">
                        <option>Last 3 Months</option>
                        <option>Last 6 Months</option>
                    </select>
                </div>
                <div class="section-title">Revenue</div>
                <table id="varianceTable">
                    <thead>
                        <tr>
                            <th>Month</th>
                            <th>Projected</th>
                            <th>Actual</th>
                            <th>Variance</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>



            <!-- Alerts Card (Dynamic) -->
            <div class="card" id="alertsCard">
                <h3 class="card-title">Alerts</h3>
                <div id="alertsContainer" style="margin-top: 1.5rem;">
                    <p class="text-muted text-center">Loading alerts...</p>
                </div>
                <button class="load-more" id="reloadAlertsBtn">Reload Alerts</button>
            </div>
            <script>
                async function loadAlerts() {
                    const container = document.getElementById('alertsContainer');
                    container.innerHTML = '<p class="text-muted text-center">Loading alerts...</p>';

                    try {
                        const res = await fetch('../../../cms.api/fetchAlerts.php');

                        const data = await res.json();

                        if (!data || !data.data || data.data.length === 0) {
                            container.innerHTML = '<p class="text-muted text-center">No new alerts found.</p>';
                            return;
                        }

                        container.innerHTML = ''; // clear placeholder

                        data.data.forEach(a => {
                            let colorClass = 'alert-info';
                            let icon = 'ℹ️';

                            if (a.type === 'payment') {
                                colorClass = 'alert-success';
                                icon = '₱';
                            } else if (a.type === 'reservation') {
                                colorClass = 'alert-info';
                                icon = '🕐';
                            } else if (a.type === 'maintenance') {
                                colorClass = 'alert-error';
                                icon = '🛠️';
                            }

                            container.insertAdjacentHTML('beforeend', `
                <div class="alert ${colorClass}">
                    <div class="alert-icon">${icon}</div>
                    <div class="alert-message">${a.message}</div>
                    <button class="alert-info-btn">ⓘ</button>
                </div>
            `);
                        });
                    } catch (err) {
                        console.error('Error loading alerts:', err);
                        container.innerHTML = '<p class="text-danger text-center">Failed to load alerts.</p>';
                    }
                }

                // initial load + reload button
                document.addEventListener('DOMContentLoaded', loadAlerts);
                document.getElementById('reloadAlertsBtn').addEventListener('click', loadAlerts);
            </script>


            <footer class="footer text-center">
                <div class="container-fluid">
                    <p class="m-0">
                        <strong>Blessed Saint John Memorial</strong> | <a
                            href="mailto:saintjohnmp123@gmail.com">saintjohnmp123@gmail.com</a> | <a
                            href="tel:+639978442421">+63 997 844 2421</a>
                    </p>
                </div>
            </footer>

            <script>
                const dbMonths = <?php echo json_encode($months); ?>;
                const dbAmounts = <?php echo json_encode($amounts); ?>;
                const dbVariance = <?php echo json_encode($varianceData); ?>;
            </script>


            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
            <script>
                // Cash Flow Chart (Dynamic from Database)
                const cashFlowCtx = document.getElementById('cashFlowChart').getContext('2d');
                const cashFlowChart = new Chart(cashFlowCtx, {
                    type: 'line',
                    data: {
                        labels: dbMonths,
                        datasets: [{
                            label: 'Cash Flow (Confirmed Payments)',
                            data: dbAmounts,
                            borderColor: '#10B981',
                            backgroundColor: 'rgba(16, 185, 129, 0.1)',
                            borderWidth: 3,
                            tension: 0.4,
                            pointRadius: 4,
                            pointBackgroundColor: '#10B981'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                grid: { color: '#e9ecef' },
                                ticks: { color: '#6c757d' }
                            },
                            x: {
                                grid: { color: '#e9ecef' },
                                ticks: { color: '#6c757d' }
                            }
                        }
                    }
                });


                // Expense Donut Chart
                const expenseCtx = document.getElementById('expenseChart').getContext('2d');
                const expenseChart = new Chart(expenseCtx, {
                    type: 'doughnut',
                    data: {
                        labels: ['Headcount', 'Sales & Marketing', 'General & Admin', 'Technology', 'Other'],
                        datasets: [{
                            data: [40, 25, 20, 10, 5],
                            backgroundColor: [
                                '#7C3AED',
                                '#EC4899',
                                '#10B981',
                                '#F59E0B',
                                '#8B5CF6'
                            ],
                            borderWidth: 0
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: true,
                        plugins: {
                            legend: {
                                display: false
                            },
                            tooltip: {
                                callbacks: {
                                    label: function (context) {
                                        return context.label + ': ' + context.parsed + '%';
                                    }
                                }
                            }
                        },
                        cutout: '60%'
                    }
                });
                // 🧾 Populate Variance Table Dynamically
                const varianceTableBody = document.querySelector('#varianceTable tbody');
                dbVariance.forEach(row => {
                    const tr = document.createElement('tr');

                    tr.innerHTML = `
         <td>${row.month}</td>
    <td>₱${row.projected}</td>
    <td>₱${row.actual}</td>
    <td class="${row.variance >= 0 ? 'variance-positive' : 'variance-negative'}">
        ${row.variance >= 0 ? '+' : ''}${row.variance}%
    </td>
    `;

                    varianceTableBody.appendChild(tr);
                });

            </script>
            <script>
                const dbMonths = <?php echo json_encode($months); ?>;
                const dbAmounts = <?php echo json_encode($amounts); ?>;
                const dbVariance = <?php echo json_encode($varianceData); ?>;
            </script>


</body>

</html>