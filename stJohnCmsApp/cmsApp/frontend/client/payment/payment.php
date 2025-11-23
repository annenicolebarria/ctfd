<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="payment.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.16.105/pdf.min.js"></script>
    <style>
        /* Custom CSS for maximizing space and yellow progress bar */
        body {
            padding-top: 56px;
            background-color: #f8f9fa;
        }

        .container {
            max-width: 1200px;
        }

        main {
            padding-top: 1rem !important;
            padding-bottom: 1rem !important;
        }

        .card {
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075) !important;
        }

        /* Custom yellow-based progress bar */
        .progress-bar-yellow {
            background-color: #ffc107 !important;
            /* Bootstrap yellow color */
        }

        /* ====== GLOBAL FONT & SIZE IMPROVEMENT ====== */
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap');

        body,
        button,
        input,
        select,
        label,
        p,
        strong,
        span {
            font-family: 'Poppins', sans-serif !important;
            font-size: 0.88rem !important;
            color: #212529;
        }

        /* Headings */
        h2,
        h3,
        .h5 {
            font-weight: 600;
            font-family: 'Poppins', sans-serif;
            color: #212121;
        }

        h2.text-center {
            font-size: 1.3rem !important;
            letter-spacing: 0.3px;
        }

        h3.h5 {
            font-size: 1rem !important;
        }

        /* ====== CARD STYLE POLISH ====== */
        .card {
            border-radius: 12px;
            padding: 1.2rem !important;
            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.05) !important;
            background-color: #fff;
        }

        /* Smooth color sections */
        .payment-section.bg-light {
            background: #fafafa !important;
        }

        /* ====== BUTTONS ====== */
        .btn-primary,
        .btn-warning {
            font-size: 0.9rem !important;
            font-weight: 600;
            border-radius: 10px !important;
            letter-spacing: 0.3px;
        }

        .btn-lg {
            padding: 0.6rem 1.2rem !important;
        }

        /* ====== TABLES ====== */
        .payment-history-table th,
        .payment-history-table td {
            font-size: 0.83rem !important;
        }

        /* ====== FORM CONTROLS ====== */
        .form-label {
            font-weight: 500;
            color: #444;
        }

        .form-control,
        .form-select {
            border-radius: 8px;
            font-size: 0.85rem !important;
            padding: 0.4rem 0.75rem;
        }

        .form-control:focus,
        .form-select:focus {
            box-shadow: 0 0 0 0.2rem rgba(255, 193, 7, 0.25);
            border-color: #ffc107;
        }

        /* ====== PAYMENT SUMMARY ====== */
        .text-primary {
            color: #007bff !important;
        }

        .text-success {
            color: #198754 !important;
        }

        .text-danger {
            color: #dc3545 !important;
        }

        .text-dark {
            color: #212529 !important;
        }

        /* ====== PAYMENT METHOD CARDS ====== */
        .payment-method {
            transition: all 0.2s ease;
            cursor: pointer;
        }

        .payment-method:hover {
            transform: translateY(-3px);
            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.1);
        }

        .payment-method.active {
            border: 2px solid #ffc107;
            background: #fff9e6;
        }

        /* ====== PROGRESS BAR ====== */
        .progress {
            height: 18px !important;
            border-radius: 8px;
        }

        .progress-bar-yellow {
            background: linear-gradient(90deg, #ffc107, #ffca2c) !important;
        }

        /* ====== FOOTER ====== */
        .footer {
            background: #ffca2c;
            color: #212529;
        }

        .footer a {
            color: #212529;
            text-decoration: none;
            font-weight: 500;
        }

        .footer a:hover {
            text-decoration: underline;
        }

        /* ====== RESPONSIVE FIX ====== */
        @media (max-width: 992px) {
            body {
                font-size: 0.85rem !important;
            }

            h2.text-center {
                font-size: 1.1rem !important;
            }

            .btn-lg {
                width: 100%;
            }
        }

        /* === TABLE CONTENT IMPROVEMENTS === */

        /* Round table edges + subtle shadow */
        .payment-history-table {
            border-collapse: separate;
            border-spacing: 0 8px;
        }

        .payment-history-table thead {
            background: linear-gradient(90deg, #ffc107, #ffca2c);
            color: #212529;
            font-weight: 600;
            border-radius: 10px;
        }

        .payment-history-table thead th {
            border: none;
            text-align: center;
            padding: 0.75rem;
        }

        .payment-history-table tbody tr {
            background: #ffffff;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
            transition: all 0.2s ease-in-out;
            border-radius: 8px;
        }

        .payment-history-table tbody td {
            padding: 0.9rem 0.5rem;
            vertical-align: middle;
            font-size: 0.9rem;
            color: #333;
        }

        /* Hover effect */
        .payment-history-table tbody tr:hover {
            background: #fff9db;
            transform: scale(1.01);
        }

        /* Status highlight badges */
        .payment-history-table td:nth-child(3) {
            font-weight: 600;
        }

        .payment-history-table td:nth-child(3):contains("Pending"),
        .payment-history-table td:nth-child(3):has(.status-pending) {
            color: #c67c00;
        }

        .payment-history-table td:nth-child(3):contains("Confirmed"),
        .payment-history-table td:nth-child(3):has(.status-confirmed) {
            color: #198754;
        }

        .payment-history-table td:nth-child(3):contains("Rejected"),
        .payment-history-table td:nth-child(3):has(.status-rejected) {
            color: #dc3545;
        }

        /* Amount highlight */
        .payment-history-table td:nth-child(4) {
            font-weight: 600;
            color: #1e7e34;
        }

        /* Document link styling */
        .payment-history-table a {
            color: #0d6efd;
            font-weight: 500;
            text-decoration: none;
        }

        .payment-history-table a:hover {
            text-decoration: underline;
        }

        /* Smooth fade-in when new rows load */
        #paymentHistoryBody tr {
            animation: fadeInRows 0.3s ease-in-out;
        }

        @keyframes fadeInRows {
            from {
                opacity: 0;
                transform: translateY(5px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* --- FINAL ROW + STATUS STYLE (striped + padded) --- */
        .payment-history-table tbody tr:nth-child(odd) {
            background-color: #f6f6f6;
            /* light gray */
        }

        .payment-history-table tbody tr:nth-child(even) {
            background-color: #ffffff;
            /* white */
        }

        .payment-history-table tbody tr {
            border-radius: 10px;
            transition: all 0.3s ease;
        }

        /* adds padding for each cell */
        .payment-history-table tbody td {
            padding-top: 16px;
            padding-bottom: 16px;
            vertical-align: middle;
        }

        /* Hover = soft shadow and subtle lift */
        .payment-history-table tbody tr:hover {
            background-color: #eeeeee !important;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            transform: scale(1.005);
            z-index: 1;
        }

        /* === STATUS BADGES === */
        .payment-history-table td.status {
            font-weight: 600;
            text-transform: capitalize;
            border-radius: 25px;
            padding: 0.4rem 1rem;
            display: flex;
            justify-content: center;
            align-items: center;
            min-width: 100px;
            text-align: center;
        }

        /* ✅ Confirmed */
        .payment-history-table td.status-confirmed {
            color: #198754;
            background: linear-gradient(145deg, #e9f7ef, #dff7e3);
            border: 1px solid rgba(25, 135, 84, 0.25);
            box-shadow: inset 0 1px 2px rgba(25, 135, 84, 0.1);
        }

        /* 🕓 Pending */
        .payment-history-table td.status-pending {
            color: #0d6efd;
            background: linear-gradient(145deg, #e8f1ff, #dbe7ff);
            border: 1px solid rgba(13, 110, 253, 0.25);
            box-shadow: inset 0 1px 2px rgba(13, 110, 253, 0.1);
        }

        /* ❌ Rejected */
        .payment-history-table td.status-rejected {
            color: #dc3545;
            background: linear-gradient(145deg, #fdebec, #fce1e2);
            border: 1px solid rgba(220, 53, 69, 0.25);
            box-shadow: inset 0 1px 2px rgba(220, 53, 69, 0.1);
        }

        /* Add space above Payment History section */
        .payment-section.card.my-4.border-0.bg-white {
            margin-top: 3rem !important;
            /* adds more vertical space above */
        }

        /* optional: slightly increase padding inside */
        .payment-section.card.my-4.border-0.bg-white h3 {
            margin-bottom: 1.5rem;
            /* adds spacing under the title */
        }

        /* --- FINAL ROW + STATUS STYLE (with top padding) --- */
        .payment-history-table tbody tr {
            background-color: #f6f6f6;
            /* soft gray */
            border-radius: 10px;
            transition: all 0.3s ease;
            padding-top: 12px;
            /* adds vertical breathing room */
            padding-bottom: 12px;
        }

        /* adds padding for each cell too */
        .payment-history-table tbody td {
            padding-top: 16px;
            padding-bottom: 16px;
        }

        /* Hover = lighter gray */
        .payment-history-table tbody tr:hover {
            background-color: #eeeeee !important;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            transform: scale(1.005);
        }

        /* === STATUS BADGES === */
        .payment-history-table td.status {
            font-weight: 600;
            text-transform: capitalize;
            border-radius: 25px;
            padding: 0.4rem 1rem;
            display: flex;
            justify-content: center;
            align-items: center;
            min-width: 100px;
            text-align: center;
        }

        /* === Make GCash / Bank Details appear side-by-side and wider === */
        #gcash-details,
        #bank-details {
            max-width: 100% !important;
            width: 100%;
            padding: 2.5rem 3rem !important;
            border-radius: 14px;
        }

        /* Flexbox layout for better alignment */
        #gcash-details .row,
        #bank-details .row {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 3.5rem;
            /* Space between QR and input side */
        }

        /* QR side wider */
        #gcash-details .col-md-6.text-center,
        #bank-details .col-md-6.text-center {
            flex: 0 0 50%;
            max-width: 50%;
        }

        /* Input side also wider */
        #gcash-details .col-md-6,
        #bank-details .col-md-6 {
            flex: 0 0 45%;
            max-width: 45%;
        }

        /* Bigger QR */
        .qr-code-section img {
            max-width: 300px;
            width: 100%;
            border: 2px solid #ddd;
            border-radius: 10px;
            padding: 10px;
        }

        /* Responsive fix */
        @media (max-width: 991px) {

            #gcash-details .row,
            #bank-details .row {
                flex-direction: column;
                gap: 1.5rem;
                align-items: center;
            }

            #gcash-details .col-md-6,
            #bank-details .col-md-6 {
                max-width: 100%;
            }

            .qr-code-section img {
                max-width: 220px;
            }
        }


        /* ✅ Confirmed */
        .payment-history-table td.status-confirmed {
            color: #198754;
            background: linear-gradient(145deg, #e9f7ef, #dff7e3);
            border: 1px solid rgba(25, 135, 84, 0.25);
            box-shadow: inset 0 1px 2px rgba(25, 135, 84, 0.1);
        }

        /* 🕓 Pending */
        .payment-history-table td.status-pending {
            color: #0d6efd;
            background: linear-gradient(145deg, #e8f1ff, #dbe7ff);
            border: 1px solid rgba(13, 110, 253, 0.25);
            box-shadow: inset 0 1px 2px rgba(13, 110, 253, 0.1);
        }

        /* ❌ Rejected */
        .payment-history-table td.status-rejected {
            color: #dc3545;
            background: linear-gradient(145deg, #fdebec, #fce1e2);
            border: 1px solid rgba(220, 53, 69, 0.25);
            box-shadow: inset 0 1px 2px rgba(220, 53, 69, 0.1);
        }

        #toggleHistoryBtn {
            background: linear-gradient(90deg, #ffc107, #ffca2c);
            border: none;
            color: #212529;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
            transition: all 0.2s ease-in-out;
        }

        #toggleHistoryBtn:hover {
            background: #ffdb4d;
            transform: scale(1.02);
        }

        #howToPaySection {
            transition: all 0.3s ease;
        }

        /* optional fade animation when it moves */
        #howToPaySection.moved {
            opacity: 0.95;
            transform: translateY(10px);
        }

        #gcash-details .btn-outline-secondary,
        #bank-details .btn-outline-secondary {
            border: none;
            font-size: 1rem;
            padding: 0.25rem 0.5rem;
            color: #555;
        }

        #gcash-details .btn-outline-secondary:hover,
        #bank-details .btn-outline-secondary:hover {
            background-color: #f0f0f0;
            color: #000;
        }

        /* === MAKE GCash / Bank Details CARD BIGGER === */
        #gcash-details,
        #bank-details {
            max-width: 100% !important;
            /* full width inside container */
            width: 100%;
            padding: 2.5rem 2rem !important;
            /* more breathing space */
        }

        /* Make the inside layout more balanced and wide */
        #gcash-details .row,
        #bank-details .row {
            display: flex;
            justify-content: space-evenly;
            align-items: flex-start;
            gap: 3rem;
            /* bigger space between QR and inputs */
        }

        /* QR side */
        #gcash-details .col-md-6.text-center,
        #bank-details .col-md-6.text-center {
            flex: 0 0 48%;
            /* wider QR area */
            max-width: 48%;
        }

        /* Input side */
        #gcash-details .col-md-6,
        #bank-details .col-md-6 {
            flex: 0 0 48%;
            /* make input section wider too */
            max-width: 48%;
        }

        /* QR styling */
        .qr-code-section img {
            max-width: 280px;
            /* bigger QR image */
            width: 100%;
            border: 2px solid #ddd;
            border-radius: 10px;
            padding: 8px;
        }

        /* Responsive fix for smaller screens */
        @media (max-width: 991px) {

            #gcash-details .row,
            #bank-details .row {
                flex-direction: column;
                gap: 1.5rem;
                align-items: center;
            }

            #gcash-details .col-md-6,
            #bank-details .col-md-6 {
                max-width: 100%;
            }

            .qr-code-section img {
                max-width: 220px;
            }
        }
    </style>
</head>

<b>

    <nav class="navbar navbar-expand-lg fixed-top shadow-sm">
        <div class="container-fluid">
            <a class="navbar-brand d-flex align-items-center gap-2" href="#">
                <span class="fw-bold">Blessed Saint John Memorial</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link" href="../clientDashboard/clientDashboard.php">Home</a></li>

                    <li class="nav-item"><a class="nav-link" href="../cemeteryMap/cemeteryMap.php">Reservation</a></li>
                    <li class="nav-item"><a class="nav-link" href="../lotReservation/lotReservation.php">History</a>
                    </li>
                    <li class="nav-item"><a class="nav-link active" aria-current="page"
                            href="../payment/payment.php">Payment</a></li>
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

    <main class="container py-4">
        <div class="p-4 rounded-3 bg-white">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="text-center mb-0">Accounts Receivable</h2>
                <button type="button" class="btn btn-warning px-4 py-2 fw-semibold shadow-sm"
                    data-bs-toggle="modal" data-bs-target="#paymentHistoryModal">
                    <i class="fa-solid fa-clock-rotate-left me-2"></i> Payment History
                </button>
            </div>

            <!-- Payment History Modal -->
            <div class="modal fade" id="paymentHistoryModal" tabindex="-1"
                aria-labelledby="paymentHistoryModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-xl modal-dialog-centered">
                    <div class="modal-content border-0 shadow-lg">
                        <div class="modal-header bg-warning text-dark">
                            <h5 class="modal-title fw-bold" id="paymentHistoryModalLabel">
                                <i class="fa-solid fa-clock-rotate-left me-2"></i> Payment History
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>

                        <div class="modal-body bg-white p-4">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div class="d-flex align-items-center gap-2">
                                    <label for="filter-lot-select"
                                        class="form-label mb-0 fw-semibold">Filter by
                                        Lot:</label>
                                    <select id="filter-lot-select" class="form-select form-select-sm"
                                        style="width: 250px;">
                                        <option value="">All Reserved Lots</option>
                                    </select>
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table class="payment-history-table table table-striped table-hover small">
                                    <thead>
                                        <tr>
                                            <th>Date Paid</th>
                                            <th>Status</th>
                                            <th>Amount</th>
                                            <th>Method</th>
                                            <th>Reference</th>
                                            <th>Document</th>
                                        </tr>
                                    </thead>
                                    <tbody id="paymentHistoryBody">
                                        <tr>
                                            <td colspan="6" class="text-center text-muted">No payments found</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="modal-footer bg-light">
                            <button type="button" class="btn btn-success" id="downloadTransactionsBtn">
                                <i class="fas fa-download me-2"></i> Download All Transactions (CSV)
                            </button>
                            <button type="button" class="btn btn-secondary"
                                data-bs-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Summary Cards -->
            <div class="row mb-4">
                <div class="col-md-3 col-6 mb-3">
                    <div class="card text-center p-3 border-0 shadow-sm">
                        <h6 class="text-muted mb-2 small">Total Lot Price</h6>
                        <strong id="summary-total-price" class="text-dark h5 d-block">₱0.00</strong>
                    </div>
                </div>
                <div class="col-md-3 col-6 mb-3">
                    <div class="card text-center p-3 border-0 shadow-sm">
                        <h6 class="text-muted mb-2 small">Total Paid</h6>
                        <strong id="summary-total-paid" class="text-success h5 d-block">₱0.00</strong>
                    </div>
                </div>
                <div class="col-md-3 col-6 mb-3">
                    <div class="card text-center p-3 border-0 shadow-sm">
                        <h6 class="text-muted mb-2 small">Pending Payments</h6>
                        <strong id="summary-pending" class="text-warning h5 d-block">₱0.00</strong>
                    </div>
                </div>
                <div class="col-md-3 col-6 mb-3">
                    <div class="card text-center p-3 border-0 shadow-sm">
                        <h6 class="text-muted mb-2 small">Total Due (with Penalty)</h6>
                        <strong id="summary-total-due" class="text-danger h5 d-block">₱0.00</strong>
                    </div>
                </div>
            </div>

            <!-- Accounts Receivable Table -->
            <div class="card p-4 border-0 shadow-sm">
                <div class="table-responsive">
                    <table class="table table-striped table-hover" id="accountsReceivableTable">
                        <thead class="table-warning">
                            <tr>
                                <th>Lot Details</th>
                                <th>Lot Type</th>
                                <th>Total Lot Price</th>
                                <th>Total Paid</th>
                                <th>Pending</th>
                                <th>Penalty</th>
                                <th>Total Due</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody id="accountsReceivableBody">
                            <tr>
                                <td colspan="9" class="text-center text-muted py-4">
                                    <div class="spinner-border spinner-border-sm me-2" role="status">
                                        <span class="visually-hidden">Loading...</span>
                                    </div>
                                    Loading accounts receivable...
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>

    <!-- Payment Modal -->
    <div class="modal fade" id="paymentModal" tabindex="-1" aria-labelledby="paymentModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title fw-bold" id="paymentModalLabel">
                        <i class="fas fa-money-bill-wave me-2"></i>Submit Payment
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="paymentForm" enctype="multipart/form-data">
                    <div class="modal-body bg-white p-4">
                        <!-- Selected Lot Info -->
                        <div id="selectedLotInfoPayment" class="card p-3 bg-light mb-3">
                            <h6 class="card-title mb-2"><strong>Selected Lot:</strong></h6>
                            <p class="mb-1" id="paymentLotDisplay">-</p>
                            <div class="row mt-2">
                                <div class="col-md-6">
                                    <small class="text-muted"><strong>Total Price:</strong> <span id="paymentTotalPrice">₱0.00</span></small>
                                </div>
                                <div class="col-md-6">
                                    <small class="text-muted"><strong>Total Paid:</strong> <span id="paymentTotalPaid">₱0.00</span></small>
                                </div>
                                <div class="col-md-6">
                                    <small class="text-muted"><strong>Pending:</strong> <span id="paymentPending">₱0.00</span></small>
                                </div>
                                <div class="col-md-6">
                                    <small class="text-muted"><strong>Remaining:</strong> <span id="paymentRemaining">₱0.00</span></small>
                                </div>
                            </div>
                        </div>

                        <input type="hidden" id="paymentReservationId" name="reservationId" value="">

                        <!-- Payment Method Selection -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Choose Payment Method <span class="text-danger">*</span></label>
                            <div class="payment-methods d-flex gap-3">
                                <div class="payment-method-card card p-3 flex-fill text-center border" onclick="selectPaymentMethod(this, 1)" style="cursor: pointer;">
                                    <i class="fas fa-mobile-alt fa-2x mb-2 text-primary"></i>
                                    <span class="fw-bold">GCash</span>
                                </div>
                                <div class="payment-method-card card p-3 flex-fill text-center border" onclick="selectPaymentMethod(this, 2)" style="cursor: pointer;">
                                    <i class="fas fa-university fa-2x mb-2 text-success"></i>
                                    <span class="fw-bold">Bank Transfer</span>
                                </div>
                            </div>
                            <input type="hidden" id="paymentMethodId" name="paymentMethodId" required>
                        </div>

                        <!-- GCash Details -->
                        <div id="gcashPaymentDetails" style="display: none;" class="mb-3">
                            <div class="card p-3 bg-light">
                                <div class="row">
                                    <div class="col-md-6 text-center mb-3">
                                        <img src="gcashqr.jpg" alt="GCash QR" class="img-fluid border rounded mb-2" style="max-width: 200px;">
                                        <p class="fw-bold mb-1">Blessed Saint John Memorial</p>
                                        <p class="mb-0"><strong>0997 844 2421</strong></p>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="gcashRef" class="form-label">Transaction Reference Number <span class="text-danger">*</span></label>
                                            <input type="text" id="gcashRef" name="reference" class="form-control" placeholder="Enter GCash reference number">
                                        </div>
                                        <div>
                                            <label for="gcashProof" class="form-label">Upload Proof of Payment <span class="text-danger">*</span></label>
                                            <input type="file" id="gcashProof" name="proofFile" class="form-control" accept="image/*,application/pdf">
                                            <small class="text-muted">Accepted: PDF, JPG, PNG</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Bank Details -->
                        <div id="bankPaymentDetails" style="display: none;" class="mb-3">
                            <div class="card p-3 bg-light">
                                <div class="row">
                                    <div class="col-md-6 text-center mb-3">
                                        <img src="bankqr.jpg" alt="Bank QR" class="img-fluid border rounded mb-2" style="max-width: 200px;">
                                        <p class="mb-1"><strong>Bank:</strong> BDO</p>
                                        <p class="mb-1"><strong>Account Name:</strong> Blessed Saint John Memorial</p>
                                        <p class="mb-0"><strong>Account Number:</strong> 9876 5432 1098</p>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="bankRef" class="form-label">Transaction Reference Number <span class="text-danger">*</span></label>
                                            <input type="text" id="bankRef" name="reference" class="form-control" placeholder="Enter bank reference number">
                                        </div>
                                        <div>
                                            <label for="bankProof" class="form-label">Upload Proof of Payment <span class="text-danger">*</span></label>
                                            <input type="file" id="bankProof" name="proofFile" class="form-control" accept="image/*,application/pdf">
                                            <small class="text-muted">Accepted: PDF, JPG, PNG</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Payment Amount -->
                        <div class="mb-3">
                            <label for="paymentAmount" class="form-label fw-semibold">Payment Amount <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">₱</span>
                                <input type="number" id="paymentAmount" name="amount" class="form-control" min="0" step="0.01" required>
                            </div>
                            <small class="text-muted" id="paymentAmountHelp">Enter the amount you want to pay</small>
                            <div id="paymentAmountError" class="text-danger small mt-1" style="display: none;"></div>
                        </div>

                        <div class="alert alert-info mb-0">
                            <i class="fas fa-info-circle me-2"></i>
                            <strong>Note:</strong> Your payment will be marked as <strong>"Pending"</strong> until admin confirms it. Once confirmed, your balance will be updated automatically.
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-paper-plane me-2"></i>Submit Payment
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="docModal" tabindex="-1" aria-labelledby="docModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="docModalLabel">Document Preview</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p id="docFilename" class="fw-bold"></p>
                        <img id="img-preview" class="img-fluid" style="display:none;" alt="Image Preview">
                        <canvas id="pdf-canvas" style="display:none;"></canvas>
                        <div id="pdfControls" class="d-flex justify-content-center align-items-center gap-2 mt-2"
                            style="display:none;">
                            <button id="prevPage" class="btn btn-secondary">Prev</button>
                            <span id="pageInfo"></span>
                            <button id="nextPage" class="btn btn-secondary">Next</button>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <label for="replaceFileInput" class="btn btn-warning mb-0">
                            <i class="fas fa-sync-alt"></i> Replace
                        </label>
                        <input type="file" id="replaceFileInput" hidden accept="image/*,application/pdf">
                        <button type="button" class="btn btn-danger" id="deleteBtn">
                            <i class="fas fa-trash-alt"></i> Delete
                        </button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="position-fixed bottom-0 end-0 p-3" style="z-index: 2000;">
            <div id="liveToast" class="toast hide" role="alert" aria-live="assertive" aria-atomic="true">
                <div class="toast-header">
                    <img src="9623b9f2-40b2-4f6c-b8a5-e20ffdad3f86.jpg" class="rounded me-2" alt="St John CMS"
                        style="width:24px;height:24px;">
                    <strong class="me-auto">St John CMS</strong>
                    <small>Just now</small>
                    <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
                <div class="toast-body">
                    You have 24 hours to pay this reservation!
                </div>
            </div>
        </div>


        <footer class="footer text-center py-3">
            <div class="container d-flex flex-column flex-md-row justify-content-center align-items-center">
                <p class="m-0 small">
                    <strong>Blessed Saint John Memorial</strong> |
                    <i class="fas fa-envelope"></i> <a
                        href="mailto:saintjohnmp123@gmail.com">saintjohnmp123@gmail.com</a> |
                    <i class="fas fa-phone"></i> <a href="tel:+639978442421">+63 997 844 2421</a>
                </p>
            </div>
        </footer>
        <style>
            /* --- Center both columns and add spacing --- */
            .row.g-4 {
                display: flex;
                align-items: flex-start;
                justify-content: center;
                gap: 2rem;
                /* spacing between left and right columns */
            }

            /* --- Adjust columns width for symmetry --- */
            .col-lg-6 {
                flex: 0 0 48%;
                max-width: 48%;
                display: flex;
                flex-direction: column;
                justify-content: flex-start;
            }

            /* --- Add padding to right side (Choose Payment Method) when panels are closed --- */
            #online-payment-fields {
                transition: all 0.3s ease;
                margin-top: 1rem;
                padding-top: 1.2rem;
            }

            /* Add padding only when both panels are hidden */
            #online-payment-fields:empty,
            #online-payment-fields:not(:has(#gcash-details[style*='display: block']), :has(#bank-details[style*='display: block'])) {
                padding-bottom: 3rem;
                /* adds space when closed */
            }

            /* --- Smoothly balance when one method is open --- */
            #gcash-details,
            #bank-details {
                transition: all 0.3s ease;
            }

            /* --- Responsive --- */
            @media (max-width: 991px) {
                .row.g-4 {
                    flex-direction: column;
                    align-items: center;
                }

                .col-lg-6 {
                    max-width: 100%;
                }
            }

            /* Payment Method Card Styles */
            .payment-method-card {
                transition: all 0.2s ease;
                cursor: pointer;
            }

            .payment-method-card:hover {
                transform: translateY(-3px);
                box-shadow: 0 3px 8px rgba(0, 0, 0, 0.1);
            }

            .payment-method-card.border-primary {
                background: #e7f3ff !important;
            }

            /* default spacing (when closed) */
            #payment-form {
                transition: margin-top 0.3s ease;
                margin-top: 0px;
            }

            /* kapag bukas ang payment method */
            .payment-method-open #payment-form {
                margin-top: 60px;
                /* adjust this value para mas bumaba */
            }
        </style>
        <script>
            function selectMethod(element, method) {
                document.querySelectorAll(".payment-method").forEach(btn => btn.classList.remove("active"));
                if (element) element.classList.add("active");

                const gcash = document.getElementById("gcash-details");
                const bank = document.getElementById("bank-details");
                const howToPay = document.getElementById("howToPaySection");
                const selectLotCard = document.querySelector("#payment-form .payment-section.bg-light");

                const chooseSection = Array.from(document.querySelectorAll(".payment-section.card.mb-4.p-3.border-0.bg-light"))
                    .find(div => div.querySelector("h3")?.textContent.includes("Choose Payment Method"));

                if (chooseSection) chooseSection.style.display = "none";
                gcash.style.display = "none";
                bank.style.display = "none";

                if (method === "gcash") gcash.style.display = "block";
                if (method === "bank") bank.style.display = "block";

                if (selectLotCard && howToPay && (!selectLotCard.nextElementSibling || selectLotCard.nextElementSibling.id !== "howToPaySection")) {
                    selectLotCard.insertAdjacentElement("afterend", howToPay);
                    howToPay.classList.add("moved");
                }
            }

            function closeMethod() {
                const gcash = document.getElementById("gcash-details");
                const bank = document.getElementById("bank-details");
                const howToPay = document.getElementById("howToPaySection");
                const footer = document.querySelector("footer");

                const chooseSection = Array.from(document.querySelectorAll(".payment-section.card.mb-4.p-3.border-0.bg-light"))
                    .find(div => div.querySelector("h3")?.textContent.includes("Choose Payment Method"));

                gcash.style.display = "none";
                bank.style.display = "none";
                if (chooseSection) chooseSection.style.display = "block";

                if (footer && howToPay && footer.parentNode) {
                    footer.parentNode.insertBefore(howToPay, footer);
                    howToPay.classList.remove("moved");
                }

                document.querySelectorAll(".payment-method").forEach(btn => btn.classList.remove("active"));
            }

        </script>
        <script>
            document.addEventListener("DOMContentLoaded", () => {
                const filterSelect = document.getElementById("filter-lot-select");
                const paymentHistoryBody = document.getElementById("paymentHistoryBody");
                const modal = document.getElementById("paymentHistoryModal");
                let allPayments = [];

                if (!filterSelect || !modal) {
                    console.error("❌ Missing filter-lot-select or paymentHistoryModal element.");
                    return;
                }

                // 🔸 When modal opens, load both payments & reserved lots
                modal.addEventListener("shown.bs.modal", async () => {
                    try {
                        // 🧾 Load all payments
                        const resPay = await fetch("/stJohnCmsApp/cms.api/save_payment.php?mode=getPayments", {
                            credentials: "include"
                        });
                        const payJson = await resPay.json();
                        allPayments = payJson.data || [];
                        renderPaymentTable(allPayments);

                        // 🧱 Load reserved lots for dropdown
                        const resLots = await fetch("/stJohnCmsApp/cms.api/getReservedLots.php", {
                            credentials: "include"
                        });
                        const lotsJson = await resLots.json();
                        const lots = Array.isArray(lotsJson.data) ? lotsJson.data : [];

                        console.log("✅ Reserved lots loaded:", lots);

                        // Clear dropdown first
                        filterSelect.innerHTML = `<option value="">All Reserved Lots</option>`;

                        if (lots.length === 0) {
                            const opt = document.createElement("option");
                            opt.value = "";
                            opt.textContent = "No reserved lots found";
                            filterSelect.appendChild(opt);
                            return;
                        }

                        // Add reserved lots to dropdown
                        lots.forEach(lot => {
                            const id = lot.reservationId;
                            if (!id) return;
                            const label = `${lot.area ? "A" + lot.area : ""} B${lot.block || "-"} R${lot.rowNumber || "-"} L${lot.lotNumber || "-"}`;
                            const opt = document.createElement("option");
                            opt.value = id;
                            opt.textContent = label;
                            filterSelect.appendChild(opt);
                        });
                    } catch (err) {
                        console.error("⚠️ Error loading lots/payments:", err);
                    }
                });

                // 🔸 Filter table when a lot is selected
                filterSelect.addEventListener("change", e => {
                    const id = e.target.value;
                    if (!id) {
                        renderPaymentTable(allPayments);
                        return;
                    }
                    const filtered = allPayments.filter(p => String(p.reservationId) === String(id));
                    renderPaymentTable(filtered);
                });

                // 🔸 Function to render table data
                function renderPaymentTable(payments) {
                    if (!paymentHistoryBody) return;
                    if (!payments.length) {
                        paymentHistoryBody.innerHTML = `
                <tr><td colspan="6" class="text-center text-muted">No payments found.</td></tr>`;
                        return;
                    }

                    paymentHistoryBody.innerHTML = payments.map(p => {
                        const status = p.status || "Pending";
                        const statusClass =
                            status === "Confirmed" ? "badge bg-success" :
                                status === "Pending" ? "badge bg-warning text-dark" :
                                    status === "Rejected" ? "badge bg-danger" :
                                        "badge bg-secondary";
                        const dateText = p.datePaid ? new Date(p.datePaid).toLocaleDateString() : "N/A";
                        const amount = new Intl.NumberFormat('en-PH', { style: 'currency', currency: 'PHP' }).format(Number(p.amount || 0));
                        const method = p.paymentMethodId == 1 ? "GCash" :
                            p.paymentMethodId == 2 ? "Bank" : "Cash";
                        const doc = p.document
                            ? `<a href="${p.document}" target="_blank" class="btn btn-sm btn-info">View</a>`
                            : "—";

                        return `
                <tr>
                    <td>${dateText}</td>
                    <td><span class="${statusClass}">${status}</span></td>
                    <td>${amount}</td>
                    <td>${method}</td>
                    <td>${p.reference || "—"}</td>
                    <td>${doc}</td>
                </tr>`;
                    }).join("");
                }
            });
        </script>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
        <script src="payment.js"></script>
        </body>

</html>