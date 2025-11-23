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
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Maintenance Management - Blessed Saint John Memorial (Admin)</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <link rel="stylesheet" href="adminMaintenance.css">
</head>

<body>

    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="../adminDashboard/adminDashboard.php">Blessed Saint John Memorial</a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item"><a class="nav-link" href="../adminDashboard/adminDashboard.php">Home</a></li>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle active" href="#" id="managementDropdown" role="button"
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
                            <li class="nav-item"><a class="dropdown-item active" href="adminMaintenance.php">Maintenance
                                    Management</a></li>
                        </ul>
                    </li>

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
    <div class="row justify-content-center chart-row">
        <div class="col-md-6">
            <div class="card shadow-sm mb-4 chart-card">
                <div class="card-body">
                    <h5 class="card-title text-center"><i class="fas fa-chart-bar me-2"></i>Maintenance Requests Summary
                    </h5>
                    <canvas id="maintenanceStatusChart"></canvas>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card shadow-sm mb-4 chart-card">
                <div class="card-body">
                    <h5 class="card-title text-center"><i class="fas fa-chart-pie me-2"></i>Status Distribution</h5>
                    <canvas id="statusPieChart"></canvas>
                </div>
            </div>
        </div>
    </div>


    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h2 class="h5 m-0"><i class="fas fa-list-alt me-2"></i>Service Request Records</h2>
        </div>

        <div class="card-body pt-3 pb-2">
            <div class="row g-3 mb-3 align-items-end">
                <div class="col-md-3">
                    <label for="searchClient" class="form-label visually-hidden">Search</label>
                    <input type="text" class="form-control auto-filter-trigger" id="searchClient"
                        placeholder="Search by Client/Lot No.">
                </div>
                <div class="col-md-3">
                    <label for="filterServiceType" class="form-label visually-hidden">Service Type</label>
                    <select class="form-select auto-filter-trigger" id="filterServiceType">
                        <option value="" selected>Service Type (All)</option>
                        <option value="General Cleaning">General Cleaning</option>
                        <option value="Grass Trimming">Grass Trimming</option>
                        <option value="Minor Repair">Minor Repair</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="filterStatus" class="form-label visually-hidden">Status</label>
                    <select class="form-select auto-filter-trigger" id="filterStatus">
                        <option value="" selected>Status (All)</option>
                        <option value="Pending">Pending</option>
                        <option value="Completed">Completed</option>
                        <option value="Cancelled">Cancelled</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <button class="btn clear-filter-btn w-100" type="button" id="clearFiltersBtn"><i
                            class="fas fa-undo me-1"></i> Clear Filters</button>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover" id="maintenanceTable">
                    <thead>
                        <tr>
                            <th>Client Name</th>
                            <th class="text-center">Area</th>
                            <th class="text-center">Block</th>
                            <th class="text-center">Row No.</th>
                            <th class="text-center">Lot No.</th>
                            <th>Requested Date</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="maintenanceTableBody">
                        <!-- Rows will be injected by JavaScript -->
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-between align-items-center mt-3">
                <span class="text-muted small">Showing <span id="recordStart">1</span> to <span id="recordEnd">10</span>
                    of <span id="recordTotal">15</span> records</span>
                <nav>
                    <ul class="pagination pagination-sm m-0">
                        <li class="page-item" id="prevPage"><a class="page-link" href="#"
                                aria-label="Previous">Previous</a></li>
                        <li class="page-item" id="nextPage"><a class="page-link" href="#" aria-label="Next">Next</a>
                        </li>
                    </ul>
                </nav>
            </div>
        </div>
    </div>
    </div>
    <footer class="footer mt-5">
        <div class="container text-center">
            <p class="m-0">
                <strong>Blessed Saint John Memorial</strong> |
                <i class="fas fa-envelope"></i> <a href="mailto:saintjohnmp123@gmail.com">saintjohnmp123@gmail.com</a> |
                <i class="fas fa-phone"></i> <a href="tel:+639978442421">+63 997 844 2421</a>
            </p>
        </div>
    </footer>

    <div class="modal fade" id="requestModal" tabindex="-1" aria-labelledby="requestModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="requestModalLabel">Service Request Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="updateStatusForm">
                        <input type="hidden" id="modalRequestId">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <p><strong>Client Name:</strong> <span id="modalClientName"></span></p>
                                <p><strong>Contact:</strong> <span id="modalClientContact"></span></p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Lot Location:</strong> <span id="modalLotLocation"></span></p>
                                <p><strong>Service Type:</strong> <span id="modalServiceType"></span></p>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <p><strong>Requested Date:</strong> <span id="modalRequestedDateTime"></span></p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Submitted On:</strong> <span id="modalSubmittedOn"></span></p>
                            </div>
                        </div>
                        <hr>
                        <div class="mb-3">
                            <p><strong>Client Additional Notes:</strong></p>
                            <p class="p-2 border rounded bg-light" id="modalClientNotes" class="fst-italic">No client
                                notes provided.</p>
                        </div>
                        <hr>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="updateStatus" class="form-label">Update Status</label>
                                <select class="form-select" id="updateStatus" required>
                                    <option value="Pending">Pending</option>
                                    <option value="Completed">Completed (Admin Only)</option>
                                    <option value="Cancelled">Cancelled (Admin Only)</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="scheduledDateTime" class="form-label">Scheduled Date/Time (For 'Pending'
                                    status update)</label>
                                <input type="datetime-local" class="form-control" id="scheduledDateTime">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="adminNotes" class="form-label">Admin/Secretary Internal Notes</label>
                            <textarea class="form-control" id="adminNotes" rows="3"
                                placeholder="Enter notes regarding scheduling, assigned personnel, or completion details."></textarea>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" id="saveStatusBtn"><i class="fas fa-save me-1"></i>
                        Save Status Update</button>
                </div>
            </div>
        </div>
    </div>
    <style>
        /* ==== Chart Layout ==== */
        .chart-row {
            margin-top: 100px;
            /* adjust top space if needed */
        }

        .chart-card {
            max-width: 100%;
            margin: 0 auto;
            padding: 1rem;
            border-radius: 10px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
        }

        /* Make charts smaller and responsive */
        .chart-card canvas {
            max-height: 250px;
            width: 100% !important;
            height: auto !important;
        }

        /* Center chart titles */
        .chart-card .card-title {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 1rem;
        }

        /* Make sure it stacks nicely on mobile */
        @media (max-width: 767px) {
            .chart-row {
                flex-direction: column;
            }

            .chart-card {
                margin-bottom: 20px;
            }
        }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        window.API_BASE = '/stJohnCmsApp/cms.api/';
    </script>

    <script src="adminMaintenance.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // ✅ Load charts after the page and data are ready
        document.addEventListener('DOMContentLoaded', async () => {
            await fetchMaintenanceRequests();
            await renderCharts();
        });

        // ✅ Chart rendering function (runs both)
        async function renderCharts() {
            const counts = await fetchMaintenanceCounts();
            if (!counts) return;

            // ---- BAR CHART ----
            const barCtx = document.getElementById('maintenanceStatusChart');
            new Chart(barCtx, {
                type: 'bar',
                data: {
                    labels: ['Pending', 'Completed', 'Cancelled'],
                    datasets: [{
                        label: 'Number of Requests',
                        data: [counts.pending, counts.completed, counts.cancelled],
                        backgroundColor: ['#ffc107', '#28a745', '#dc3545'],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    scales: { y: { beginAtZero: true } },
                    plugins: { legend: { display: false } }
                }
            });

            // ---- PIE CHART ----
            const pieCtx = document.getElementById('statusPieChart');
            new Chart(pieCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Pending', 'In Progress', 'Completed', 'Cancelled'],
                    datasets: [{
                        label: 'Number of Requests',
                        data: [
                            counts.pending,
                            counts.in_progress,
                            counts.completed,
                            counts.cancelled
                        ],
                        backgroundColor: ['#ffc107', '#17a2b8', '#28a745', '#dc3545'],
                        borderWidth: 1
                    }]

                },
                options: {
                    responsive: true,
                    plugins: { legend: { position: 'bottom' } }
                }
            });
        }
    </script>

</body>

</html>