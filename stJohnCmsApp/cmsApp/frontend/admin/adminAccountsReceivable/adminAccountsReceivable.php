<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../../../../cms.api/auth_helper.php';

// Authentication
requireAuth('../../auth/login/login.php');
requireAdminOrSecretary('../../auth/login/login.php');

$userId = getCurrentUserId();
$userName = getCurrentUserName();
$userRole = getCurrentUserRole();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Financial Management | Admin Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="adminAccountsReceivable.css">
    <link rel="stylesheet" href="../shared/adminShared.css">
</head>

<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="../adminDashboard/adminDashboard.php">
                <i class="fas fa-church me-2"></i>Blessed Saint John Memorial
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="../adminDashboard/adminDashboard.php">Dashboard</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="managementDropdown" role="button"
                            data-bs-toggle="dropdown">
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
                            <li><a class="dropdown-item active"
                                    href="../adminAccountsReceivable/adminAccountsReceivable.php">Financial
                                    Management</a></li>
                            <li><a class="dropdown-item" href="../adminMaintenance/adminMaintenance.php">Maintenance
                                    Management</a></li>
                        </ul>
                    </li>
                    <?php if (getCurrentUserRole() === 'Admin'): ?>
                        <!-- ✅ Admin sees full dropdown -->
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="adminToolsDropdown" role="button"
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
                <div class="dropdown">
                    <a class="nav-link dropdown-toggle text-white" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="fas fa-user me-1"></i><?php echo htmlspecialchars($userName); ?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="../../auth/login/login.php"><i
                                    class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>

    <main class="container-fluid py-4">
        <div class="row mb-4">
            <div class="col-12">
                <h2 class="mb-4"><i class="fas fa-file-invoice-dollar me-2"></i>Financial Management</h2>
            </div>
        </div>

        <!-- Summary Cards -->
        <div class="row mb-4">
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="card bg-primary text-white">
                    <div class="card-body">
                        <h6 class="card-subtitle mb-2">Total Outstanding</h6>
                        <h3 class="card-title" id="totalOutstanding">₱0.00</h3>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="card bg-danger text-white">
                    <div class="card-body">
                        <h6 class="card-subtitle mb-2">Total Overdue</h6>
                        <h3 class="card-title" id="totalOverdue">₱0.00</h3>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="card bg-success text-white">
                    <div class="card-body">
                        <h6 class="card-subtitle mb-2">Current (0-30 days)</h6>
                        <h3 class="card-title" id="totalCurrent">₱0.00</h3>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="card bg-info text-white">
                    <div class="card-body">
                        <h6 class="card-subtitle mb-2">Total Accounts</h6>
                        <h3 class="card-title" id="totalAccounts">0</h3>
                    </div>
                </div>
            </div>
        </div>

        <!-- Aging Summary -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-chart-bar me-2"></i>Aging Summary</h5>
                    </div>
                    <div class="card-body">
                        <div class="row text-center">
                            <div class="col-md-3">
                                <div class="p-3 border rounded">
                                    <h6 class="text-muted">0-30 Days</h6>
                                    <h4 class="text-success" id="agingCurrent">₱0.00</h4>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="p-3 border rounded">
                                    <h6 class="text-muted">31-60 Days</h6>
                                    <h4 class="text-warning" id="aging30">₱0.00</h4>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="p-3 border rounded">
                                    <h6 class="text-muted">61-90 Days</h6>
                                    <h4 class="text-orange" id="aging60">₱0.00</h4>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="p-3 border rounded">
                                    <h6 class="text-muted">90+ Days</h6>
                                    <h4 class="text-danger" id="aging90">₱0.00</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabs Navigation -->
        <ul class="nav nav-tabs mb-4" id="accountsTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="receivables-tab" data-bs-toggle="tab" data-bs-target="#receivables"
                    type="button" role="tab">
                    <i class="fas fa-file-invoice-dollar me-2"></i>Financial Management
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="payment-history-tab" data-bs-toggle="tab" data-bs-target="#payment-history"
                    type="button" role="tab">
                    <i class="fas fa-history me-2"></i>Payment History
                </button>
            </li>
        </ul>

        <!-- Tab Content -->
        <div class="tab-content" id="accountsTabContent">
            <!-- Financial Management Tab -->
            <div class="tab-pane fade show active" id="receivables" role="tabpanel">
                <!-- Filters and Search -->
                <div class="row mb-3">
                    <div class="col-lg-4 col-md-6 mb-2">
                        <input type="text" class="form-control" id="searchInput"
                            placeholder="Search by Client Name, Lot, or Contact...">
                    </div>
                    <div class="col-lg-3 col-md-6 mb-2">
                        <select class="form-select" id="agingFilter">
                            <option value="all">All Aging Categories</option>
                            <option value="current">Current (0-30 days)</option>
                            <option value="days30">31-60 Days</option>
                            <option value="days60">61-90 Days</option>
                            <option value="days90">90+ Days</option>
                        </select>
                    </div>
                    <div class="col-lg-2 col-md-6 mb-2">
                        <select class="form-select" id="statusFilter">
                            <option value="all">All Status</option>
                            <option value="overdue">Overdue Only</option>
                            <option value="current">Current Only</option>
                        </select>
                    </div>
                    <div class="col-lg-3 col-md-6 mb-2">
                        <button class="btn btn-outline-secondary w-100" id="clearFiltersBtn">
                            <i class="fas fa-redo me-1"></i>Clear Filters
                        </button>
                    </div>
                </div>

                <!-- Receivables Table -->
                <div class="card shadow">
                    <div class="card-header">
                        <i class="fas fa-table me-2"></i>Outstanding Accounts
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>Client Name</th>
                                        <th>Contact</th>
                                        <th>Lot Details</th>
                                        <th>Total Price</th>
                                        <th>Down Payment</th>
                                        <th>Total Paid</th>
                                        <th>Outstanding</th>
                                        <th>Min. Monthly</th>
                                        <th>Penalty</th>
                                        <th>Total Due</th>
                                        <th>Days Overdue</th>
                                        <th>Next Due Date</th>
                                        <th>Method</th>
                                        <th>Reference/OR No.</th>
                                        <th>Status</th>
                                        <th>Payment Confirmation</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="receivablesTableBody">
                                    <tr>
                                        <td colspan="17" class="text-center text-muted">Loading...</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="d-flex justify-content-center align-items-center p-3">
                            <button class="btn btn-sm btn-outline-info me-3" id="prevPageBtn" disabled>Previous</button>
                            <span id="pageInfo" class="align-self-center fw-bold">Page 1 of 1</span>
                            <button class="btn btn-sm btn-outline-info ms-3" id="nextPageBtn" disabled>Next</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Payment History Tab -->
            <div class="tab-pane fade" id="payment-history" role="tabpanel">
                <!-- Payment History Filters -->
                <div class="row mb-3">
                    <div class="col-lg-6 col-md-6 mb-2">
                        <input type="text" class="form-control" id="paymentHistorySearch"
                            placeholder="Search by Client Name, Reservation ID, or Reference...">
                    </div>
                    <div class="col-lg-3 col-md-6 mb-2">
                        <select class="form-select" id="paymentStatusFilter">
                            <option value="all">All Status</option>
                            <option value="Pending">Pending</option>
                            <option value="Confirmed">Confirmed</option>
                            <option value="Paid">Paid</option>
                            <option value="Void">Void</option>
                            <option value="Rejected">Rejected</option>
                        </select>
                    </div>
                    <div class="col-lg-3 col-md-6 mb-2">
                        <button class="btn btn-outline-secondary w-100" id="clearPaymentHistoryFiltersBtn">
                            <i class="fas fa-redo me-1"></i>Clear Filters
                        </button>
                    </div>
                </div>

                <!-- Payment History Table -->
                <div class="card shadow">
                    <div class="card-header">
                        <i class="fas fa-history me-2"></i>Payment History
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Client Name</th>
                                        <th>Reservation ID</th>
                                        <th>Reference Number</th>
                                        <th>Amount (₱)</th>
                                        <th>Payment Method</th>
                                        <th>Status</th>
                                        <th class="text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="paymentHistoryTableBody">
                                    <tr>
                                        <td colspan="8" class="text-center text-muted">Loading...</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="d-flex justify-content-center align-items-center p-3">
                            <button class="btn btn-sm btn-outline-info me-3" id="prevPaymentHistoryPageBtn"
                                disabled>Previous</button>
                            <span id="paymentHistoryPageInfo" class="align-self-center fw-bold">Page 1 of 1</span>
                            <button class="btn btn-sm btn-outline-info ms-3" id="nextPaymentHistoryPageBtn"
                                disabled>Next</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Details Modal -->
    <div class="modal fade" id="detailsModal" tabindex="-1" aria-labelledby="detailsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="detailsModalLabel">
                        <i class="fas fa-info-circle me-2"></i>Reservation Details
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body" id="detailsModalBody">
                    <div class="text-center">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Payment Confirmation Modal -->
    <div class="modal fade" id="paymentConfirmModal" tabindex="-1" aria-labelledby="paymentConfirmModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="paymentConfirmModalLabel"><i
                            class="fas fa-check-circle me-2"></i>Payment Confirmation for <span
                            id="pcModalClient"></span></h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Reference</th>
                                    <th>Amount (₱)</th>
                                    <th>Method</th>
                                    <th>Status</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="paymentConfirmTableBody">
                                <tr>
                                    <td colspan="6" class="text-center text-muted">Loading...</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <footer class="footer text-center py-3 mt-5">
        <div class="container">
            <p class="m-0">
                <strong>Blessed Saint John Memorial</strong> |
                <i class="fas fa-envelope"></i> <a href="mailto:saintjohnmp123@gmail.com">saintjohnmp123@gmail.com</a> |
                <i class="fas fa-phone"></i> <a href="tel:+639978442421">+63 997 844 2421</a>
            </p>
        </div>
    </footer>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function noAccessMessage(event) {
            event.preventDefault();
            alert('Access denied. Admin privileges required.');
        }
    </script>
    <script src="adminAccountsReceivable.js"></script>
</body>

</html>