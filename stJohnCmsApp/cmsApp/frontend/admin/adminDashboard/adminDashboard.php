<?php
// Include authentication helper
require_once '../../../../cms.api/auth_helper.php';

// Require authentication - redirect to login if not logged in
requireAuth('../../auth/login/login.php');

// Require admin or secretary role for this page
requireAdminOrSecretary('../../auth/login/login.php');

// Get current user information
$userId = getCurrentUserId();
$userName = getCurrentUserName();
$userRole = getCurrentUserRole();
$isSecretary = ($userRole === 'Secretary');

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Blessed Saint John Memorial</title>
    <link rel="stylesheet" href="./resources/ol.css">
    <link rel="stylesheet" href="resources/fontawesome-all.min.css">
    <link href="resources/photon-geocoder-autocomplete.min.css" rel="stylesheet">
    <link rel="stylesheet" href="./resources/ol-layerswitcher.css">
    <link rel="stylesheet" href="./resources/qgis2web.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="adminDashboard.css">
</head>

<body>
    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">Blessed Saint John Memorial</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item active"><a class="nav-link active"
                            href="../adminDashboard/adminDashboard.php">Home</a></li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="managementDropdown" role="button"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            Management
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="managementDropdown">
                            <li><a class="dropdown-item" href="../adminAppointment/adminAppointment.php">Appointment and
                                    Inquiry Management</a></li>
                            <li><a class="dropdown-item" href="../adminCemeteryMap/adminCemeteryMap.php">Cemetery Map
                                    Management</a></li>
                            <li><a class="dropdown-item" href="../adminReservation/adminReservation.php">Lot Acquisition
                                    Management</a></li>
                            <li><a class="dropdown-item" href="../adminBurial/adminBurial.php">Burial Record
                                    Management</a></li>
                            <!-- Financial Tracking removed -->
                            <li><a class="dropdown-item"
                                    href="../adminAccountsReceivable/adminAccountsReceivable.php">Financial
                                    Management</a></li>
                            <li><a class="dropdown-item" href="../adminMaintenance/adminMaintenance.php">Maintenance
                                    Management</a></li>
                        </ul>
                        <?php if (getCurrentUserRole() === 'Admin'): ?>
                            <!-- ✅ Admin sees full dropdown -->
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle active" href="#" id="adminToolsDropdown" role="button"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                Admin Tools
                            </a>
                            <ul class="dropdown-menu" aria-labelledby="adminToolsDropdown">
                                <li><a class="dropdown-item" href="../adminAuditLogs/adminAuditLogs.php">Audit Logs</a></li>
                                <li><a class="dropdown-item" href="../adminUserManagement/adminUserManagement.php">User
                                        Management</a></li>
                                <li><a class="dropdown-item" href="../adminLotTypes/adminLotTypes.php">Lot Types
                                        Management</a></li>
                                <li><a class="dropdown-item" href="../adminReports/adminReports.php">Reports Module</a></li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <!-- ❌ Secretary sees only the label -->
                        <li class="nav-item">
                            <a class="nav-link text-muted" href="#" onclick="noAccessMessage(event)"
                                style="cursor:not-allowed;">
                                Admin Tools
                            </a>
                        </li>
                    <?php endif; ?>

                </ul>

                <div class="d-lg-none mt-3 pt-3 border-top border-dark-subtle">
                    <div class="d-flex align-items-center mb-2">
                        <span id="user-name-display-mobile"
                            class="fw-bold"><?php echo htmlspecialchars($userName); ?></span>
                        <small class="text-muted ms-2">(<?php echo htmlspecialchars($userRole); ?>)</small>
                    </div>
                    <a href="../../../../cms.api/logout.php" id="logoutLinkMobile" class="mobile-logout-link">
                        <i class="fas fa-sign-out-alt me-2"></i>Logout
                    </a>
                </div>
            </div>

            <div class="dropdown d-none d-lg-flex">
                <a href="#" class="nav-link dropdown-toggle d-flex align-items-center" id="userDropdown" role="button"
                    data-bs-toggle="dropdown" aria-expanded="false">
                    <span id="user-name-display-desktop"><?php echo htmlspecialchars($userName); ?></span>
                    <small class="text-muted ms-2">(<?php echo htmlspecialchars($userRole); ?>)</small>
                </a>
                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                    <li><a class="dropdown-item" href="../../../../cms.api/logout.php" id="logoutLinkDesktop"><i
                                class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>


    <div class="main-content">
        <h1 class="mb-4">Admin Dashboard</h1>

        <section class="overview">
            <h2 class="h4 mb-4 text-muted">System-Wide Summary</h2>

            <div class="row g-4">

                <div class="col-md-6 col-lg-3">
                    <div class="card shadow-sm dashboard-card"
                        onclick="location.href='../adminReservation/adminReservation.php'">
                        <div class="card-body">
                            <h3 class="card-title text-primary"><i class="fas fa-file-contract me-2"></i>Reservation
                                Metrics</h3>
                            <hr>
                            <p class="m-0"><strong>Total Reservations: <span class="fw-bold"
                                        id="total-reservations">0</span></strong></p>
                            <p class="m-0">Today: <span id="today-reservations">0</span></p>
                            <p class="m-0">This Week: <span id="week-reservations">0</span></p>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="card shadow-sm dashboard-card"
                        onclick="location.href='../adminFinancial/adminFinancial.php'">
                        <div class="card-body">
                            <h3 class="card-title text-success"><i class="fas fa-money-bill-wave me-2"></i>Weekly
                                Earning</h3>
                            <hr>
                            <p class="m-0"><strong>This Week's Earning:</strong> <span class="fw-bold text-success"
                                    id="weekly-earning">₱0</span></p>
                            <p class="m-0"><strong>Last Week's Earning:</strong> <span class="fw-bold text-info"
                                    id="last-week-earning">₱0</span></p>
                            <p class="m-0">Outstanding Balances: <span id="outstanding-balances"
                                    class="fw-bold text-danger">₱0</span></p>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="card shadow-sm dashboard-card"
                        onclick="location.href='../adminMaintenance/adminMaintenance.php'">
                        <div class="card-body">
                            <h3 class="card-title text-info"><i class="fas fa-tools me-2"></i>Maintenance Requests</h3>
                            <hr>
                            <p class="m-0">Pending: <span id="pending-maintenance-count" class="fw-bold">0</span></p>
                            <p class="m-0">In Progress: <span id="inprogress-maintenance-count">0</span></p>
                            <p class="m-0">Completed: <span id="completed-maintenance-count">0</span></span></p>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="card shadow-sm dashboard-card"
                        onclick="location.href='../adminAppointment/adminAppointment.php'">
                        <div class="card-body">
                            <h3 class="card-title text-warning"><i class="fas fa-calendar-alt me-2"></i>Appointment
                                Statuses</h3>
                            <hr>
                            <p class="m-0">Scheduled: <span id="scheduled-appointment-count">0</span></p>
                            <p class="m-0">Completed: <span id="completed-appointment-count">0</span></p>
                            <p class="m-0">Cancelled: <span id="cancelled-appointment-count">0</span></p>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="card shadow-sm dashboard-card"
                        onclick="location.href='../adminCemeteryMap/adminCemeteryMap.php'">
                        <div class="card-body">
                            <h3 class="card-title text-secondary"><i class="fas fa-box-open me-2"></i>Lot Classification
                            </h3>
                            <hr>
                            <p class="m-0">Available: <span class="fw-bold text-success" id="available-lots">0</span>
                            </p>
                            <p class="m-0">Reserved: <span class="fw-bold text-warning" id="reserved-lots">0</span></p>
                            <p class="m-0">Occupied: <span class="fw-bold text-danger" id="occupied-lots">0</span></p>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="card shadow-sm dashboard-card"
                        onclick="location.href='../adminUserManagement/adminUserManagement.php'">
                        <div class="card-body">
                            <h3 class="card-title text-dark"><i class="fas fa-users me-2"></i>Users & Clients</h3>
                            <hr>
                            <p class="m-0"><strong>Registered Clients: </strong><span
                                    id="registered-clients-count">0</span></p>
                            <p class="m-0">Active users (24h): <span id="active-users-count">0</span></p>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="card shadow-sm dashboard-card"
                        onclick="location.href='../adminAuditLogs/adminAuditLogs.php'">
                        <div class="card-body">
                            <h3 class="card-title text-info"><i class="fas fa-clock me-2"></i>Recent Activity</h3>
                            <hr>
                            <div id="recent-activity-content">
                                <p class="m-0"><i class="fas fa-spinner fa-spin"></i> Loading recent activities...</p>
                            </div>
                            <p class="m-0 text-muted small" id="last-activity-time">Loading...</p>
                        </div>
                    </div>
                </div>



            </div>
        </section>
        <div class="wide-card">
            <div class="card-header">
                <i class="fas fa-chart-line"></i> System Performance Overview
            </div>
            <div class="card-body">
                <div class="chart-row">
                    <!-- Left Chart -->
                    <div class="chart-container">
                        <canvas id="paymentsChart"></canvas>
                    </div>

                    <!-- Right Chart -->
                    <div class="chart-container">
                        <canvas id="reservationsChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <script>
        document.addEventListener("DOMContentLoaded", async () => {
            // Load weekly earnings chart data
            try {
                const weeklyRes = await fetch('/stJohnCmsApp/cms.api/getDashboardChartData.php?type=weekly');
                const weeklyData = await weeklyRes.json();

                if (weeklyData.success) {
                    const ctx1 = document.getElementById('paymentsChart');
                    if (ctx1 && window.paymentsChart) {
                        window.paymentsChart.destroy();
                    }

                    window.paymentsChart = new Chart(ctx1, {
                        type: 'bar',
                        data: {
                            labels: weeklyData.labels || ['Week 1', 'Week 2', 'Week 3', 'Week 4', 'Week 5', 'Week 6'],
                            datasets: [{
                                label: 'Weekly Earning (₱)',
                                data: weeklyData.data || [0, 0, 0, 0, 0, 0],
                                backgroundColor: '#198754'
                            }]
                        },
                        options: {
                            responsive: true,
                            plugins: {
                                legend: { position: 'top' },
                                title: { display: true, text: 'Weekly Earning (Last 6 Weeks)' }
                            },
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    ticks: {
                                        callback: function (value) {
                                            return '₱' + value.toLocaleString('en-PH');
                                        }
                                    }
                                }
                            }
                        }
                    });
                }
            } catch (err) {
                console.error('Error loading weekly earnings chart:', err);
                // Fallback to empty chart
                const ctx1 = document.getElementById('paymentsChart');
                if (ctx1) {
                    window.paymentsChart = new Chart(ctx1, {
                        type: 'bar',
                        data: {
                            labels: ['Week 1', 'Week 2', 'Week 3', 'Week 4', 'Week 5', 'Week 6'],
                            datasets: [{
                                label: 'Weekly Earning (₱)',
                                data: [0, 0, 0, 0, 0, 0],
                                backgroundColor: '#198754'
                            }]
                        },
                        options: {
                            responsive: true,
                            plugins: {
                                legend: { position: 'top' },
                                title: { display: true, text: 'Weekly Earning' }
                            }
                        }
                    });
                }
            }

            // Load monthly reservations chart data
            try {
                const monthlyRes = await fetch('/stJohnCmsApp/cms.api/getDashboardChartData.php?type=monthly');
                const monthlyData = await monthlyRes.json();

                if (monthlyData.success) {
                    const ctx2 = document.getElementById('reservationsChart');
                    if (ctx2 && window.reservationsChart) {
                        window.reservationsChart.destroy();
                    }

                    window.reservationsChart = new Chart(ctx2, {
                        type: 'line',
                        data: {
                            labels: monthlyData.labels || ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                            datasets: [{
                                label: 'Reservations',
                                data: monthlyData.data || [0, 0, 0, 0, 0, 0],
                                borderColor: '#0d6efd',
                                backgroundColor: 'rgba(13,110,253,0.1)',
                                fill: true,
                                tension: 0.3
                            }]
                        },
                        options: {
                            responsive: true,
                            plugins: {
                                legend: { position: 'top' },
                                title: { display: true, text: 'Monthly Reservation Trends (Last 6 Months)' }
                            },
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    ticks: {
                                        stepSize: 1
                                    }
                                }
                            }
                        }
                    });
                }
            } catch (err) {
                console.error('Error loading monthly reservations chart:', err);
                // Fallback to empty chart
                const ctx2 = document.getElementById('reservationsChart');
                if (ctx2) {
                    window.reservationsChart = new Chart(ctx2, {
                        type: 'line',
                        data: {
                            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                            datasets: [{
                                label: 'Reservations',
                                data: [0, 0, 0, 0, 0, 0],
                                borderColor: '#0d6efd',
                                backgroundColor: 'rgba(13,110,253,0.1)',
                                fill: true,
                                tension: 0.3
                            }]
                        },
                        options: {
                            responsive: true,
                            plugins: {
                                legend: { position: 'top' },
                                title: { display: true, text: 'Monthly Reservation Trends' }
                            }
                        }
                    });
                }
            }
        });
    </script>
    <style>
        /* ===== FIX: Charts inside the section cleanly ===== */
        .wide-card {
            border: none;
            border-radius: 16px;
            background-color: #fffdf7;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);
            margin: 2rem auto;
            padding: 1.5rem 2rem 2rem 2rem;
            transition: all 0.3s ease;
            max-width: 98%;
            position: relative;
            z-index: 0;
            /* ✅ keeps it under the header */
        }

        .wide-card .card-header {
            background: linear-gradient(90deg, #fff8cc, #efbf04);
            border-radius: 12px 12px 0 0;
            padding: 0.75rem 1.5rem;
            font-weight: 700;
            color: #3a3200;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            box-shadow: inset 0 -1px 0 rgba(0, 0, 0, 0.1);
            z-index: 2;
            position: relative;
        }

        .wide-card .card-body {
            padding: 2rem 1rem;
            background: #fff;
            border-radius: 0 0 16px 16px;
            z-index: 1;
        }

        /* Charts container (side by side) */
        .chart-row {
            display: flex;
            justify-content: space-between;
            align-items: stretch;
            gap: 2rem;
            flex-wrap: wrap;
            margin-top: 1rem;
        }

        /* Smaller but well-aligned chart boxes */
        .chart-container {
            flex: 1;
            min-width: 380px;
            max-width: 47%;
            background-color: #fff;
            border-radius: 10px;
            padding: 0.75rem 1rem;
            box-shadow: 0 2px 6px rgba(239, 191, 4, 0.1);
            transition: transform 0.25s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .chart-container:hover {
            transform: scale(1.015);
        }

        /* Chart size */
        .chart-container canvas {
            width: 100% !important;
            height: 260px !important;
            /* ✅ smaller, balanced with cards above */
        }

        /* Row spacing */
        .chart-row {
            display: flex;
            justify-content: space-between;
            align-items: stretch;
            flex-wrap: wrap;
            gap: 1.25rem;
            margin-top: 0.75rem;
        }

        /* Responsive fix */
        @media (max-width: 992px) {
            .chart-row {
                flex-direction: column;
            }

            .chart-container {
                max-width: 100%;
            }
        }
    </style>
    <footer class="footer bg-dark text-white py-3 mt-5">
        <div class="container text-center">
            <p class="m-0">
                <strong>Blessed Saint John Memorial</strong> |
                <i class="fas fa-envelope"></i> <a href="mailto:saintjohnmp123@gmail.com"
                    class="text-white">saintjohnmp123@gmail.com</a> |
                <i class="fas fa-phone"></i> <a href="tel:+639978442421" class="text-white">+63 997 844 2421</a>
            </p>
        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.2.0"></script>


    <script src="resources/qgis2web_expressions.js"></script>
    <script src="./resources/functions.js"></script>
    <script src="./resources/ol.js"></script>
    <script src="./resources/ol-layerswitcher.js"></script>
    <script src="resources/photon-geocoder-autocomplete.min.js"></script>
    <script src="layers/nondescriptbuildings_1.js"></script>
    <script src="layers/geo_2.js"></script>
    <script src="styles/nondescriptbuildings_1_style.js"></script>
    <script src="styles/geo_2_style.js"></script>
    <script src="./layers/layers.js" type="text/javascript"></script>
    <script src="./resources/Autolinker.min.js"></script>
    <script src="./resources/qgis2web.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script type="module" src="/stJohnCmsApp/cmsApp/frontend/environment.js"></script>
    <script src="adminDashboard.js"></script>
</body>

</html>