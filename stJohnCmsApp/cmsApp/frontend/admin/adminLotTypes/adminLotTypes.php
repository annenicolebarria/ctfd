<?php
// Include authentication helper
require_once '../../../../cms.api/auth_helper.php';

// Require authentication - redirect to login if not logged in
requireAuth('../../auth/login/login.php');

// Require admin role only - only admin can manage lot types
requireRole('Admin', '../../auth/login/login.php');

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
    <title>Lot Types Management - BSJM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="adminLotTypes.css">
    <link rel="stylesheet" href="../shared/adminShared.css">
    <style>
        /* Lot Types specific override: set navbar color to requested gold */
        .navbar {
            background-color: #d7a903 !important;
        }
    </style>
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
                    <li class="nav-item"><a class="nav-link" href="../adminDashboard/adminDashboard.php">Home</a></li>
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
                                <li><a class="dropdown-item active" href="../adminLotTypes/adminLotTypes.php">Lot Types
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

    <main class="main-content">
        <div class="container-fluid">
            <div class="row mb-4">
                <div class="col-12">
                    <h1 class="mb-3"><i class="fas fa-tags me-2"></i>Lot Types Management</h1>
                    <div class="alert alert-info d-flex align-items-center" role="alert">
                        <i class="fas fa-info-circle me-2"></i>
                        <div>
                            <strong>Important:</strong> Changes to monthly payment will only affect <strong>NEW
                                reservations</strong>.
                            Existing reservations will keep their original monthly payment value (locked in at creation
                            time).
                        </div>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-list me-2"></i>Lot Types</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Lot Type</th>
                                    <th>Price</th>
                                    <th>Monthly Payment</th>
                                    <th>Payment Months</th>
                                    <th>Last Updated</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="lotTypesTableBody">
                                <tr>
                                    <td colspan="6" class="text-center p-4">
                                        <i class="fas fa-spinner fa-spin me-2"></i>Loading lot types...
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Edit Lot Type Modal -->
    <div class="modal fade" id="editLotTypeModal" tabindex="-1" aria-labelledby="editLotTypeModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="editLotTypeModalLabel">
                        <i class="fas fa-edit me-2"></i>Edit Lot Type
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="editLotTypeForm">
                        <input type="hidden" id="editLotTypeId">

                        <div class="mb-3">
                            <label for="editTypeName" class="form-label">Lot Type Name <span
                                    class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="editTypeName" required>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="editPrice" class="form-label">Total Price (₱) <span
                                        class="text-danger">*</span></label>
                                <input type="number" step="0.01" min="0" class="form-control" id="editPrice" required>
                                <small class="text-muted">Total price of the lot</small>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="editMonthlyPayment" class="form-label">Monthly Payment (₱) <span
                                        class="text-danger">*</span></label>
                                <input type="number" step="0.01" min="0" class="form-control" id="editMonthlyPayment"
                                    required>
                                <small class="text-muted">Minimum monthly payment amount</small>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="editPaymentMonths" class="form-label">Payment Months <span
                                    class="text-danger">*</span></label>
                            <input type="number" step="1" min="1" class="form-control" id="editPaymentMonths" required>
                            <small class="text-muted">Number of months to pay the lot (default: 50 months). Interest
                                (24% annual) applies after this period.</small>
                        </div>

                        <div class="mb-3">
                            <label for="editDescription" class="form-label">Description</label>
                            <textarea class="form-control" id="editDescription" rows="3"></textarea>
                        </div>

                        <div class="alert alert-warning mt-3">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <strong>Note:</strong> Changes to monthly payment will only apply to <strong>new
                                reservations</strong> created after this update.
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="saveLotTypeBtn">
                        <i class="fas fa-save me-2"></i>Save Changes
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="adminLotTypes.js"></script>
</body>

</html>