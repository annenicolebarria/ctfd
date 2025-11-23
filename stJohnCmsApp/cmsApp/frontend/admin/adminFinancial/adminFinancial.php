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
    <title>Financial Tracking | Admin Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="adminFinancial.css">

    <style>
        :root {
            --gold: #EFBF04;
            --info: #0d6efd;
            --success: #198754;
            --pending: #ffc107;
            --danger: #dc3545;
        }

        .status-rejected {
            color: var(--danger);
            font-weight: 600;
        }

        .action-btn {
            background: none;
            border: none;
            padding: 0.25rem 0.5rem;
        }

        /* Style for the new approve button */
        .action-btn.btn-approve-payment {
            color: var(--success);
        }

        .action-btn.btn-approve-payment:hover {
            color: #146c43;
        }

        .action-btn:disabled {
            color: #adb5bd;
            cursor: not-allowed;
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
                            data-bs-toggle="dropdown" aria-expanded="false">Management</a>
                        <ul class="dropdown-menu" aria-labelledby="managementDropdown">
                            <li><a class="dropdown-item" href="../adminAppointment/adminAppointment.php">Appointment and
                                    Inquiry Management
                                    Management</a></li>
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
                <div class="dropdown d-none d-lg-flex">
                    <a href="#" class="nav-link dropdown-toggle d-flex align-items-center" id="userDropdown"
                        role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <span id="user-name-display-desktop">Admin User</span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                        <li><a class="dropdown-item" href="../../../frontend/auth/login/login.php"
                                id="logoutLinkDesktop"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>

    <main class="main-content container-fluid">
        <h2 class="mb-4">Financial Tracking & Payment Validation</h2>
        <div class="row mb-5 g-3">
            <div class="col-md-4">
                <div class="card card-income-summary shadow">
                    <div class="card-body">
                        <h5 class="card-title text-muted text-uppercase">Total Income (YTD)</h5>
                        <h3 class="card-text text-success" id="totalIncomeYTD">₱0.00</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-income-summary shadow">
                    <div class="card-body">
                        <h5 class="card-title text-muted text-uppercase">Income This Month</h5>
                        <h3 class="card-text text-info" id="incomeThisMonth">₱0.00</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-income-summary shadow">
                    <div class="card-body">
                        <h5 class="card-title text-muted text-uppercase">Attention Needed</h5>
                        <h3 class="card-text text-danger" id="attentionCount">0 Pending</h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="card shadow">
            <div class="card-header"><i class="fas fa-table me-2"></i>Payment Records</div>
            <div class="card-body">
                <div class="row mb-4 g-3">
                    <div class="col-lg-4 col-md-6"><input type="text" class="form-control" id="paymentSearch"
                            placeholder="Search by Client Name, Lot, Reference No., Reservation ID, Email, or Contact">
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <select class="form-select" id="paymentStatusFilter">
                            <option value="all">Filter by Status (All)</option>
                            <option value="Pending">Pending</option>
                            <option value="Paid">Paid</option>
                            <option value="Partially Paid">Partially Paid</option>
                            <option value="Completed">Completed</option>
                        </select>
                    </div>
                    <div class="col-lg-2 col-md-6"><button class="btn btn-outline-info w-100" id="clearFiltersBtn"><i
                                class="fas fa-redo"></i> Clear</button></div>
                </div>
                <div class="d-flex justify-content-end mb-3 gap-2">
                    <button class="btn btn-outline-secondary" id="viewHistoryBtn">
                        <i class="fas fa-clock"></i> View History
                    </button>
                    <button class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#walkInModal">
                        + Walk-in Payment
                    </button>
                </div>


                <div class="table-responsive rounded">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Client Name</th>
                                <th>Area-Block-Row-Lot</th>
                                <th>Amount Paid (₱)</th>
                                <th>Method</th>
                                <th>Reference/OR No.</th>
                                <th>Status</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="paymentTableBody"></tbody>
                    </table>
                    <p id="noPaymentsMessage" class="text-center p-4 d-none">No payment records found.</p>
                </div>
                <div class="d-flex justify-content-center align-items-center p-3">
                    <button class="btn btn-sm btn-outline-info me-3" id="prevPageBtn">Previous</button>
                    <span id="pageInfo" class="align-self-center fw-bold">Page 1 of 1</span>
                    <button class="btn btn-sm btn-outline-info ms-3" id="nextPageBtn">Next</button>
                </div>
            </div>
        </div>
    </main>

    <footer class="footer text-center">
        <div class="container d-flex flex-column flex-md-row justify-content-center align-items-center">
            <p class="m-0"><strong>Blessed Saint John Memorial</strong> | <i class="fas fa-envelope"></i> <a
                    href="mailto:saintjohnmp123@gmail.com">saintjohnmp123@gmail.com</a> | <i class="fas fa-phone"></i>
                <a href="tel:+639978442421">+63 997 844 2421</a>
            </p>
        </div>
    </footer>

    <!-- Modal for Editing Payment Details -->
    <div class="modal fade" id="paymentModal" tabindex="-1" aria-labelledby="paymentModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="paymentModalLabel"><i class="fas fa-edit me-2"></i> Edit Payment Record
                    </h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="paymentForm">
                    <div class="modal-body"><input type="hidden" id="editPaymentId">
                        <p class="mb-1 text-muted">Record for: <strong id="recordClientName"></strong> (Lot: <strong
                                id="recordLot"></strong>)</p>
                        <hr>
                        <div class="row mb-3">
                            <div class="col-md-6"><label for="editAmountPaid" class="form-label small">Amount Paid
                                    (₱)</label><input type="number" step="0.01" class="form-control" id="editAmountPaid"
                                    required></div>
                            <div class="col-md-6"><label for="editStatus" class="form-label small">Update
                                    Status</label><select class="form-select" id="editStatus" required>
                                    <option value="Pending">Pending</option>
                                    <option value="Paid">Paid</option>
                                    <option value="Partially Paid">Partially Paid</option>
                                    <option value="Completed">Completed</option>
                                </select></div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6"><label for="editPaymentMethod" class="form-label small">Payment
                                    Method</label><select class="form-select" id="editPaymentMethod" required>
                                    <option value="GCash">GCash</option>
                                    <option value="Bank Transfer">Bank Transfer</option>
                                    <option value="Cash">Cash</option>
                                    <option value="N/A">N/A</option>
                                </select></div>
                            <div class="col-md-6"><label for="editReference" class="form-label small">Reference/OR
                                    No.</label><input type="text" class="form-control" id="editReference"></div>
                        </div>
                        <div class="row mb-3 align-items-center border-top pt-3">
                            <div class="col-md-8"><label class="form-label small mb-0">Digital Proof Status</label>
                                <p id="proofStatusValue" class="fw-bold mb-0 text-truncate">None Uploaded</p>
                            </div>
                            <div class="col-md-4 text-end"><button type="button" class="btn btn-outline-primary btn-sm"
                                    id="viewProofBtn" disabled><i class="fas fa-file-alt me-1"></i> View Proof</button>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer"><button type="button" class="btn btn-secondary"
                            data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-primary">Save
                            Changes</button></div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal for Viewing Proof Document -->
    <div class="modal fade" id="proofViewerModal" tabindex="-1" aria-labelledby="proofViewerModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="proofViewerModalLabel"><i class="fas fa-eye me-2"></i> Digital Proof
                        Viewer: <span id="proofClientName"></span></h5><button type="button" class="btn-close"
                        data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center p-0"><img id="proofImage" class="img-fluid d-none"
                        alt="Proof of Payment" style="max-height: 80vh; margin: auto;">
                    <div id="proofPlaceholder" class="d-none text-muted p-5 border-bottom"></div>
                </div>
                <div class="modal-footer justify-content-center"><a href="#" class="btn btn-success"
                        id="proofDownloadLink" download><i class="fas fa-download me-1"></i> Download Original File</a>
                </div>
            </div>
        </div>
    </div>
    <option value="Rejected">Rejected</option>

    <!-- Universal Confirmation Modal (For Approval and other actions) -->
    <div class="modal fade" id="confirmationModal" tabindex="-1" aria-labelledby="confirmationModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="confirmationModalLabel"><i class="fas fa-check-circle me-2"></i> Confirm
                        Action</h5><button type="button" class="btn-close" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p id="confirmationMessage">Are you sure?</p>
                    <div class="form-check mt-3"><input class="form-check-input" type="checkbox"
                            id="confirmCheckbox"><label class="form-check-label" for="confirmCheckbox">I have verified
                            this action and wish to proceed.</label></div>
                </div>
                <div class="modal-footer"><button type="button" class="btn btn-secondary"
                        data-bs-dismiss="modal">Cancel</button><button type="button" class="btn btn-primary"
                        id="finalConfirmBtn" disabled>Confirm</button></div>
            </div>
        </div>
    </div>


    <!-- Walk-in Payment Modal -->
    <div class="modal fade" id="walkInModal" tabindex="-1" aria-labelledby="walkInModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">

            <div class="modal-content">
                <div class="modal-header bg-warning">
                    <h5 class="modal-title" id="walkInModalLabel">Walk-in Payment Form</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <form id="walkInPaymentForm" enctype="multipart/form-data">
                        <!-- CLIENT INFO -->
                        <h6 class="mb-2 fw-bold">Client Information</h6>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Client Name *</label>
                                <input type="text" class="form-control" name="client_name" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Address *</label>
                                <input type="text" class="form-control" name="address" required>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Contact Number *</label>
                                <input type="text" class="form-control" name="contact_number" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Upload Valid ID *</label>
                                <input type="file" class="form-control" name="valid_id" accept="image/*,application/pdf"
                                    required>
                            </div>
                        </div>

                        <!-- LOT SELECTION -->
                        <h6 class="mb-2 fw-bold mt-3">Lot Selection</h6>
                        <div class="row mb-3">
                            <div class="col-md-12">
                                <label class="form-label">Select Lot/Reservation *</label>
                                <select class="form-select" id="walkInLotSelect" name="reservation_id" required>
                                    <option value="">-- Search and Select Lot --</option>
                                </select>
                                <small class="form-text text-muted">Search by client name, lot number, or reservation
                                    ID</small>
                            </div>
                        </div>

                        <!-- PAYMENT INFO -->
                        <h6 class="mb-2 fw-bold">Payment Details</h6>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Payment Method *</label>
                                <select class="form-select" name="payment_method" required>
                                    <option value="">-- Select Method --</option>
                                    <option value="GCash">GCash</option>
                                    <option value="Bank Transfer">Bank Transfer</option>
                                    <option value="Cash">Cash (on site)</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="months_to_pay">Months to Pay</label>
                                <select class="form-select" id="months_to_pay" name="months_to_pay" required>
                                    <option value="1" selected>1 Month</option>
                                    <option value="2">2 Months</option>
                                    <option value="3">3 Months</option>
                                    <option value="6">6 Months</option>
                                    <option value="12">12 Months</option>
                                </select>
                            </div>

                            <div class="form-group mt-3">
                                <label for="calculated_amount">Calculated Amount to Pay</label>
                                <input type="text" class="form-control" id="calculated_amount" name="amount_display"
                                    value="₱1,200.00" readonly>
                                <input type="hidden" id="numeric_amount" name="amount_value">
                            </div>


                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Upload Payment Proof *</label>
                                <input type="file" class="form-control" name="payment_proof"
                                    accept="image/*,application/pdf" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Reference No. / Remarks</label>
                                <input type="text" class="form-control" name="reference_no">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Additional Notes</label>
                            <textarea class="form-control" name="notes" rows="2"></textarea>
                        </div>

                        <div class="text-end">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-success">Submit Payment</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal: Payment History -->
    <div class="modal fade" id="historyModal" tabindex="-1" aria-labelledby="historyModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="historyModalLabel">
                        <i class="fas fa-history me-2"></i> Payment History
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <!-- ✅ Move search bar here -->
                    <div class="mb-3 d-flex justify-content-between align-items-center px-3">
                        <input type="text" id="historySearch" class="form-control w-50"
                            placeholder="Search by Client Name or Lot">
                        <button class="btn btn-outline-secondary" id="clearHistorySearch">
                            <i class="fas fa-redo"></i> Clear
                        </button>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-striped align-middle">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Reservation ID</th>
                                    <th>Reference Number</th>
                                    <th>Amount (₱)</th>
                                    <th>Status</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="historyTableBody"></tbody>
                        </table>

                        <p id="noHistoryMessage" class="text-center p-4 text-muted d-none">No history available.</p>
                    </div>
                </div>


                <!-- ✅ Script order -->
                <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
                <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
                <script src="adminFinancial.js"></script>

</body>

</html>

<script>
    // Load reservations for walk-in payment lot selection
    async function loadReservationsForWalkIn() {
        const select = document.getElementById('walkInLotSelect');
        if (!select) return;

        try {
            const response = await fetch('/stJohnCmsApp/cms.api/getAllReservationsForPayment.php');
            const data = await response.json();

            if (data.status === 'success') {
                // Clear existing options except the first one
                select.innerHTML = '<option value="">-- Search and Select Lot --</option>';

                data.data.forEach(reservation => {
                    const option = document.createElement('option');
                    option.value = reservation.reservationId;
                    option.textContent = reservation.display;
                    select.appendChild(option);
                });
            }
        } catch (error) {
            console.error('Error loading reservations:', error);
        }
    }

    // Load reservations when modal is opened
    $('#walkInModal').on('show.bs.modal', function () {
        loadReservationsForWalkIn();
    });

    $('#walkInPaymentForm').on('submit', function (e) {
        e.preventDefault();

        const formData = new FormData(this);

        $.ajax({
            url: '/stJohnCmsApp/cms.api/processWalkInPayment.php', // ✅ correct, matches disk path
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            dataType: 'json',
            success: function (response) {
                if (response.success) {
                    // Close walk-in modal
                    $('#walkInModal').modal('hide');

                    // 🔹 Force reload Payment History data from server
                    fetch('/stJohnCmsApp/cms.api/getPaymentHistory.php')
                        .then(res => res.json())
                        .then(data => {
                            if (data.status === 'success') {
                                const records = data.data || [];
                                const tbody = document.getElementById('historyTableBody');
                                tbody.innerHTML = ''; // clear old

                                records.sort((a, b) => new Date(b.date) - new Date(a.date));
                                records.forEach(rec => {
                                    const row = document.createElement('tr');
                                    row.innerHTML = `
                        <td>${rec.date || '—'}</td>
                        <td>${rec.reservationId || '—'}</td>
                        <td>${rec.referenceNumber || 'N/A'}</td>
                        <td>₱${parseFloat(rec.amountPaid || 0).toLocaleString('en-PH', { minimumFractionDigits: 2 })}</td>
                        <td><span class="${rec.status === 'Confirmed' ? 'text-success fw-bold' : 'text-danger fw-bold'}">${rec.status}</span></td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-outline-warning btn-void-history" data-id="${rec.id}">
                                <i class="fas fa-ban"></i> VOID
                            </button>
                        </td>`;
                                    tbody.appendChild(row);
                                });

                                // Show the modal after refresh
                                $('#historyModal').modal('show');
                            } else {
                                alert('❌ Error: ' + response.message);
                            }
                        })
                        .catch(err => alert('⚠️ Error fetching history: ' + err));
                } else {
                    alert('❌ Error: ' + response.message);
                }
            }, // ✅ CLOSE success
            error: function (xhr, status, error) {
                alert('⚠️ Submission failed: ' + error);
            }
        }); // ✅ CLOSE $.ajax
    }); // ✅ CLOSE form submit

</script>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const monthlyRate = 1200; // fixed monthly rate
        const monthsSelect = document.getElementById("months_to_pay");
        const calculatedAmount = document.getElementById("calculated_amount");
        const numericAmount = document.getElementById("numeric_amount");

        function updateAmount() {
            const months = parseInt(monthsSelect.value);
            const total = monthlyRate * months;
            calculatedAmount.value = "₱" + total.toLocaleString("en-PH", { minimumFractionDigits: 2 });
            numericAmount.value = total; // numeric value for PHP
        }

        monthsSelect.addEventListener("change", updateAmount);
        updateAmount(); // initialize on load
    });
</script>


</body>

</html>