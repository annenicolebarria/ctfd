<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="initial-scale=1,user-scalable=no,maximum-scale=1,width=device-width">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">

    <title>Cemetery Map Management</title>

    <link rel="stylesheet" href="./resources/ol.css">
    <link rel="stylesheet" href="resources/fontawesome-all.min.css">
    <link href="resources/photon-geocoder-autocomplete.min.css" rel="stylesheet">
    <link rel="stylesheet" href="./resources/ol-layerswitcher.css">
    <link rel="stylesheet" href="./resources/qgis2web.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="cemeteryMap.css">
</head>

<body class="bg-light">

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

                    <li class="nav-item"><a class="nav-link active" aria-current="page"
                            href="cemeteryMap.php">Reservation</a></li>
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
                        <span id="user-name-display-mobile" class="fw-bold">Maria Anjelika Erese</span>
                    </div>
                    <a href="../auth/login/login.php" id="logoutLinkMobile" class="mobile-logout-link">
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

    <main class="main-content">
        <div class="page-header">
            <h1>Cemetery Map Management</h1>
            <p>Manage and view lot statuses on the interactive map.</p>
        </div>

        <div class="map-section">
            <!-- Legend moved to top, simplified -->
            <div class="text-center mb-3">
                <div class="d-inline-flex gap-3 align-items-center">
                    <span class="fw-bold">Legend:</span>
                    <span><span class="legend-color lot-available"></span> Available</span>
                    <span><span class="legend-color lot-reserved"></span> Reserved</span>
                    <span><span class="legend-color lot-occupied"></span> Occupied</span>
                </div>
            </div>

            <style>
                .legend {
                    list-style: none;
                    padding: 0;
                    margin: 10px 0 20px;
                    display: flex;
                    flex-wrap: wrap;
                    gap: 12px;
                    align-items: center;
                }

                .legend li {
                    display: flex;
                    align-items: center;
                    font-size: 14px;
                    gap: 6px;
                }

                .legend-color {
                    display: inline-block;
                    width: 18px;
                    height: 18px;
                    border: 1px solid #333;
                    border-radius: 3px;
                }

                /* === Legend Color Definitions === */
                .legend-color {
                    display: inline-block;
                    width: 18px;
                    height: 18px;
                    border: 1px solid #333;
                    border-radius: 3px;
                    margin-right: 4px;
                    vertical-align: middle;
                }

                .lot-available {
                    background-color: rgba(0, 255, 0, 0.8);
                    /* 🟩 Green */
                }

                .lot-reserved {
                    background-color: rgba(255, 255, 0, 0.8);
                    /* 🟨 Yellow */
                }

                .lot-occupied {
                    background-color: rgba(255, 0, 0, 0.8);
                    /* 🔴 Red */
                }
            </style>



            <div class="text-start">
                <button type="button" class="btn btn-gold btn-lg" id="openCemeteryModal">
                    Cemetery Lot and Mausoleum Options
                </button>
            </div>

            <!-- Custom Modal -->
            <div class="cemetery-modal" id="cemeteryModal">
                <div class="cemetery-modal-dialog">
                    <div class="cemetery-modal-content">
                        <div class="cemetery-modal-header">
                            <h2 class="cemetery-modal-title">Cemetery Lot and Mausoleum Options</h2>
                            <span class="cemetery-close" id="closeCemeteryModal">&times;</span>
                        </div>

                        <div class="cemetery-modal-body">

                            <p class="payment-terms text-center fw-semibold">
                                All lots are payable within 4 years and 2 months (50 months) and can be paid monthly or
                                in advance.
                            </p>

                            <!-- Burial Lots -->
                            <div class="pricing-section mb-4">
                                <h3>Burial Lots</h3>
                                <div class="table-responsive">
                                    <table class="table table-striped align-middle">
                                        <thead>
                                            <tr>
                                                <th>Type</th>
                                                <th>Price</th>
                                                <th>Monthly Payment</th>
                                                <th>Depth Options</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>Regular Lot</td>
                                                <td>₱50,000</td>
                                                <td>₱1,000/month</td>
                                                <td>4 feet or 6 feet</td>
                                            </tr>
                                            <tr>
                                                <td>Regular Lot</td>
                                                <td>₱60,000</td>
                                                <td>₱1,200/month</td>
                                                <td>4 feet or 6 feet</td>
                                            </tr>
                                            <tr>
                                                <td>Premium Lot</td>
                                                <td>₱70,000</td>
                                                <td>₱1,400/month</td>
                                                <td>4 feet or 6 feet</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <!-- Mausoleums -->
                            <div class="pricing-section mb-4">
                                <h3>Mausoleums</h3>
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>Dimensions</th>
                                                <th>Location</th>
                                                <th>Price</th>
                                                <th>Monthly Payment</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>5x4 sqm</td>
                                                <td>Inside the cemetery</td>
                                                <td>₱500,000</td>
                                                <td>₱10,000/month</td>
                                            </tr>
                                            <tr>
                                                <td>5x4 sqm</td>
                                                <td>Along the road/main road</td>
                                                <td>₱600,000</td>
                                                <td>₱12,000/month</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <!-- Special Packages -->
                            <div class="pricing-section mb-4">
                                <h3>Special Packages</h3>
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>Option</th>
                                                <th>Price</th>
                                                <th>Monthly Payment</th>
                                                <th>Depth Options</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>4-Lot Package</td>
                                                <td>₱300,000</td>
                                                <td>₱6,000/month</td>
                                                <td>4 feet or 6 feet</td>
                                            </tr>
                                            <tr>
                                                <td>Exhumation (per person)</td>
                                                <td>₱15,000</td>
                                                <td>One-time payment</td>
                                                <td>N/A</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <!-- Notes -->
                            <div class="instructions card p-3 mt-4">
                                <h3>Important Notes:</h3>
                                <ul>
                                    <li>All mausoleums measure 5 meters by 4 meters (5x4 sqm)</li>
                                    <li>Burial lots offer depth options of either 4 feet or 6 feet</li>
                                    <li>Monthly payment plans span 50 months (4 years and 2 months)</li>
                                    <li>Advance payments are accepted</li>
                                </ul>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

            <script>
                // Open / Close modal JS
                const openModal = document.getElementById("openCemeteryModal");
                const closeModal = document.getElementById("closeCemeteryModal");
                const modal = document.getElementById("cemeteryModal");

                openModal.onclick = () => modal.classList.add("show");
                closeModal.onclick = () => modal.classList.remove("show");
                window.onclick = (e) => { if (e.target === modal) modal.classList.remove("show"); };
            </script>

            <style>
                .legend-color.paid {
                    background-color: rgba(255, 140, 0, 0.7);
                    /* 🟧 orange */
                }

                /* Button */
                .btn-gold {
                    background-color: var(--gold);
                    color: var(--black);
                    border: none;
                    font-weight: 600;
                    transition: 0.3s;
                    font-size: 1rem;
                    /* smaller text */
                    padding: 6px 14px;
                    /* smaller size */
                    border-radius: 6px;
                    /* smoother corners */
                }

                .btn-gold:hover {
                    background-color: var(--dark-gold);
                    color: var(--white);
                }


                /* Custom Modal */
                .cemetery-modal {
                    display: none;
                    position: fixed;
                    inset: 0;
                    background-color: rgba(0, 0, 0, 0.6);
                    z-index: 1055;
                    justify-content: center;
                    align-items: center;
                }

                .cemetery-modal.show {
                    display: flex;
                }

                /* make modal larger and remove inner scroll */
                .cemetery-modal-dialog {
                    width: 700px;
                    max-width: 95%;
                }

                .cemetery-modal-body {
                    padding: 20px;
                    color: var(--text-color);
                    max-height: none;
                    overflow: visible;
                }


                .cemetery-modal-content {
                    background-color: var(--white);
                    border: 2px solid var(--gold);
                    border-radius: 10px;
                    box-shadow: 0 0 10px rgba(239, 191, 4, 0.4);
                    overflow: hidden;
                    display: flex;
                    flex-direction: column;
                    animation: fadeIn 0.25s ease;
                }

                .cemetery-modal-header {
                    background-color: var(--gold);
                    color: var(--black);
                    font-weight: 700;
                    padding: 10px 15px;
                    border-bottom: 2px solid var(--dark-gold);
                    display: flex;
                    justify-content: space-between;
                    align-items: center;
                }


                .cemetery-close {
                    cursor: pointer;
                    font-size: 22px;
                    font-weight: bold;
                    color: var(--black);
                }

                .cemetery-close:hover {
                    color: var(--dark-gold);
                }

                /* Table */
                .table th {
                    background-color: var(--gold);
                    color: var(--black);
                    text-align: center;
                }

                .table td {
                    text-align: center;
                    vertical-align: middle;
                }

                /* Card Notes */
                .instructions {
                    border: 1px solid var(--border-color);
                    background-color: var(--light-bg);
                    border-radius: 6px;
                }

                /* Animation */
                @keyframes fadeIn {
                    from {
                        opacity: 0;
                        transform: scale(0.95);
                    }

                    to {
                        opacity: 1;
                        transform: scale(1);
                    }
                }

                /* === Lot Details View Style (Fixed Dropdown) === */
                #editLotModal .modal-content {
                    border: 2px solid var(--gold);
                    border-radius: 10px;
                    box-shadow: 0 0 10px rgba(239, 191, 4, 0.4);
                    padding: 20px 25px;
                    background-color: #fff;
                }

                #editLotModal h2 {
                    font-weight: 700;
                    font-size: 1.3rem;
                    margin-bottom: 1rem;
                    color: var(--black);
                    text-align: center;
                }

                /* Make text inputs look like details */
                #editLotForm label {
                    font-weight: 600;
                    color: #444;
                    margin-top: 8px;
                }

                #editLotForm input,
                #editLotForm select {
                    background: transparent;
                    border: none;
                    border-bottom: 1px solid #ccc;
                    color: #333;
                    padding: 5px 0;
                    width: 100%;
                    font-size: 0.9rem;
                }

                /* Keep read-only look, but still allow dropdowns to work */
                #editLotForm input[readonly] {
                    pointer-events: none;
                    background-color: #fdfdfd;
                }

                /* Dropdowns should stay active */
                #editLotForm select {
                    background-color: #fff;
                    border: 1px solid #ccc;
                    border-radius: 5px;
                    padding: 6px 8px;
                    cursor: pointer;
                }

                /* Button styling */
                #editLotForm .btn-update {
                    background-color: var(--gold);
                    color: var(--black);
                    font-weight: 600;
                    border: none;
                    padding: 8px 14px;
                    border-radius: 6px;
                    display: block;
                    width: 100%;
                    margin-top: 1rem;
                    transition: 0.3s;
                }

                #editLotForm .btn-update:hover {
                    background-color: var(--dark-gold);
                    color: #fff;
                }

                /* Close button */
                #editLotModal .close-button {
                    font-size: 22px;
                    font-weight: bold;
                    color: #333;
                    cursor: pointer;
                }

                #editLotModal .close-button:hover {
                    color: var(--dark-gold);
                }

                /* === Read-only look for Lot Reservation Form === */
                #reservationModal .reservation-modal-content {
                    border: 2px solid var(--gold);
                    border-radius: 10px;
                    box-shadow: 0 0 15px rgba(239, 191, 4, 0.4);
                    background-color: #fff;
                    padding: 20px 30px;
                }

                .legend {
                    list-style: none;
                    padding: 0;
                }

                .legend li {
                    margin: 5px 0;
                    display: flex;
                    align-items: center;
                    gap: 6px;
                    font-family: Arial, sans-serif;
                }

                .legend-color {
                    display: inline-block;
                    width: 20px;
                    height: 20px;
                    border-radius: 4px;
                    border: 1px solid #ccc;
                }

                /* Status Colors */
                .lot-available {
                    background-color: green;
                }

                /* Removed pending styles - all pending items are hidden */

                .lot-reserved {
                    background-color: yellow;
                }

                .lot-occupied {
                    background-color: red;
                }

                /* Section Titles */
                #reservationModal h3 {
                    font-weight: 700;
                    font-size: 1.1rem;
                    color: #222;
                    border-bottom: 2px solid var(--gold);
                    padding-bottom: 6px;
                    margin-top: 1.5rem;
                    margin-bottom: 1rem;
                }

                /* Labels */
                #reservationForm label {
                    font-weight: 600;
                    color: #444;
                    font-size: 0.9rem;
                    margin-bottom: 3px;
                }

                /* Inputs & Read-only look */
                #reservationForm input,
                #reservationForm textarea,
                #reservationForm select {
                    background-color: #fdfdfd;
                    border: none;
                    border-bottom: 1px solid #ccc;
                    color: #333;
                    border-radius: 0;
                    padding: 6px 4px;
                    font-size: 0.9rem;
                }

                /* Read-only appearance (Lot, Block, etc.) */
                #reservationForm input[readonly],
                #reservationForm textarea[readonly] {
                    pointer-events: none;
                    background-color: #fdfdfd;
                    color: #444;
                }

                /* Keep dropdowns active */
                #reservationForm select {
                    border: 1px solid #ccc;
                    background-color: #fff;
                    border-radius: 5px;
                    padding: 6px 8px;
                    cursor: pointer;
                }

                /* File upload look (minimal) */
                #reservationForm input[type="file"] {
                    border: none;
                    font-size: 0.85rem;
                    color: #444;
                    background: none;
                }

                /* Submit button */
                #reservationForm .btn-gold {
                    background-color: var(--gold);
                    color: var(--black);
                    font-weight: 600;
                    border: none;
                    border-radius: 6px;
                    padding: 10px 16px;
                    margin-top: 1rem;
                    width: 100%;
                    transition: 0.3s;
                }

                #reservationForm .btn-gold:hover {
                    background-color: var(--dark-gold);
                    color: #fff;
                }

                /* Header styling */
                #reservationModal .reservation-modal-header {
                    background-color: var(--gold);
                    border-bottom: 2px solid var(--dark-gold);
                    color: #000;
                    font-weight: 700;
                    padding: 10px 15px;
                }

                /* Close button */
                #reservationModal .reservation-close {
                    font-size: 22px;
                    font-weight: bold;
                    cursor: pointer;
                    color: #000;
                }

                #reservationModal .reservation-close:hover {
                    color: var(--dark-gold);
                }
            </style>








            <!-- Map Container with Side Panel -->
            <div class="row g-3">
                <!-- Map Container -->
                <div class="col-lg-6">
                    <div class="map-placeholder" id="cemeteryMap">
                        <div id="map">
                            <div id="popup" class="ol-popup">
                                <a href="#" id="popup-closer" class="ol-popup-closer"></a>
                                <div id="popup-content"></div>
                            </div>
                        </div>
                        <button id="expandMapBtn" class="expand-btn"><i class="fas fa-expand"></i> Expand Map</button>
                    </div>
                </div>

                <!-- Side Panel for Lot Details -->
                <div class="col-lg-6">
                    <div class="card shadow-sm" id="lotDetailsPanel" style="display:none;">
                        <div class="card-header bg-warning text-dark">
                            <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Purchased Lot Details</h5>
                        </div>
                        <div class="card-body" id="lotDetailsContent">
                            <!-- Details will be populated by JavaScript -->
                        </div>
                    </div>

                    <!-- All Purchased Lots List -->
                    <div class="card shadow-sm mt-3">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0"><i class="fas fa-list me-2"></i>All Purchased Lots</h5>
                        </div>
                        <div class="card-body">
                            <div id="purchasedLotsList" class="list-group">
                                <div class="text-center text-muted py-3">Loading purchased lots...</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>









    <!-- Burial Request Modal -->
    <div class="modal fade" id="burialRequestModal" tabindex="-1" aria-labelledby="burialRequestModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title" id="burialRequestModalLabel">
                        <i class="fas fa-cross me-2"></i>Add Burial for Reserved Lot
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="selectedLotInfoBurial" class="card p-3 bg-light mb-3" style="display: none;">
                        <h6 class="card-title">Selected Lot Details</h6>
                        <div class="row">
                            <div class="col-md-6">
                                <p class="mb-1"><strong>Area:</strong> <span id="burialLotArea">-</span></p>
                                <p class="mb-1"><strong>Block:</strong> <span id="burialLotBlock">-</span></p>
                            </div>
                            <div class="col-md-6">
                                <p class="mb-1"><strong>Row:</strong> <span id="burialLotRow">-</span></p>
                                <p class="mb-1"><strong>Lot:</strong> <span id="burialLotNumber">-</span></p>
                            </div>
                        </div>
                    </div>

                    <form id="burialRequestFormMap">
                        <input type="hidden" id="burialReservationId" name="reservationId" value="">
                        <input type="hidden" id="burialLotId" name="lotId" value="">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="burialDeceasedName" class="form-label">Deceased Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="burialDeceasedName" required>
                            </div>
                            <div class="col-md-6">
                                <label for="burialDateOfDeath" class="form-label">Date of Death <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="burialDateOfDeath" required>
                            </div>
                            <div class="col-md-6">
                                <label for="burialBurialDate" class="form-label">Burial Date <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="burialBurialDate" required>
                            </div>
                            <div class="col-md-6">
                                <label for="burialPlaceOfDeath" class="form-label">Place of Death <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="burialPlaceOfDeath" value="Mangatarem, Pangasinan" required>
                                <div class="form-text">Default: Mangatarem, Pangasinan</div>
                            </div>
                            <div class="col-md-6">
                                <label for="burialDeceasedValidId" class="form-label">Deceased Valid ID <span class="text-danger">*</span></label>
                                <input type="file" class="form-control" id="burialDeceasedValidId" accept=".pdf,.jpg,.jpeg,.png" required>
                                <div class="form-text">Upload deceased person's valid ID (PDF, JPG, PNG)</div>
                            </div>
                            <div class="col-md-6">
                                <label for="burialDeathCertificate" class="form-label">Death Certificate <span class="text-danger">*</span></label>
                                <input type="file" class="form-control" id="burialDeathCertificate" accept=".pdf,.jpg,.jpeg,.png" required>
                                <div class="form-text">Upload death certificate (PDF, JPG, PNG)</div>
                            </div>
                            <div class="col-md-6">
                                <label for="burialBurialPermit" class="form-label">Burial Permit <span class="text-danger">*</span></label>
                                <input type="file" class="form-control" id="burialBurialPermit" accept=".pdf,.jpg,.jpeg,.png" required>
                                <div class="form-text">Upload burial permit (PDF, JPG, PNG)</div>
                            </div>
                            <div class="col-12">
                                <label for="burialNotes" class="form-label">Additional Notes</label>
                                <textarea class="form-control" id="burialNotes" rows="3" placeholder="Any additional information about the burial..."></textarea>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-info" id="submitBurialRequestBtn">
                        <i class="fas fa-paper-plane me-1"></i>Submit Burial Request
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index: 1080">
        <div id="liveToast" class="toast hide bg-light" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="toast-header">
                <i class="fas fa-clock rounded me-2"></i>
                <strong class="me-auto">Your Lot Reservation Timer</strong>
                <small class="toast-time">Counting down...</small>
                <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
            <div class="toast-body">
                Time remaining will be displayed here.
            </div>
        </div>
    </div>
    <footer class="footer text-center py-3">
        <div class="container d-flex flex-column flex-md-row justify-content-center align-items-center">
            <p class="m-0">
                <strong>Blessed Saint John Memorial</strong> |
                <i class="fas fa-envelope"></i> <a href="mailto:saintjohnmp123@gmail.com">saintjohnmp123@gmail.com</a> |
                <i class="fas fa-phone"></i> <a href="tel:+639978442421">+63 997 844 2421</a>
            </p>
        </div>
    </footer>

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
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.16.105/pdf.min.js"></script>
    <script src="cemeteryMap.js"></script>
</body>

</html>