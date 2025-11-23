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
  <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css"
    rel="stylesheet" />
  <link rel="stylesheet" href="adminCemeteryMap.css">
</head>

<body>
  <nav class="navbar navbar-expand-lg fixed-top">
    <div class="container-fluid">
      <a class="navbar-brand fw-bold" href="#">Blessed Saint John Memorial</a>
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
              <li><a class="dropdown-item" href="../adminAppointment/adminAppointment.php">Appointment and Inquiry
                  Management</a>
              </li>
              <li><a class="dropdown-item active" href="../adminCemeteryMap/adminCemeteryMap.php">Cemetery Map
                  Management</a></li>
              <li><a class="dropdown-item" href="..//adminReservation/adminReservation.php">Lot Acquisition
                  Management</a></li>
              <li><a class="dropdown-item" href="../adminBurial/adminBurial.php">Burial Record Management</a></li>
              <!-- Financial Tracking removed -->
              <li><a class="dropdown-item" href="../adminAccountsReceivable/adminAccountsReceivable.php">Accounts
                  Receivable</a></li>
              <li><a class="dropdown-item" href="../adminMaintenance/adminMaintenance.php">Maintenance Management</a>
              </li>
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
                <li><a class="dropdown-item" href="../adminUserManagement/adminUserManagement.php">User Management</a>
                </li>
                <li><a class="dropdown-item" href="../adminLotTypes/adminLotTypes.php">Lot Types Management</a></li>
                <li><a class="dropdown-item" href="../adminReports/adminReports.php">Reports Module</a></li>
              </ul>
            </li>
          <?php else: ?>
            <!-- ❌ Secretary sees only the label -->
            <li class="nav-item">
              <a class="nav-link text-muted" href="#" onclick="noAccessMessage(event)" style="cursor:not-allowed;">
                Admin Tools
              </a>
            </li>
          <?php endif; ?>

        </ul>
      </div>
      <div class="dropdown d-none d-lg-flex">
        <a href="../../auth/login/login.php" class="nav-link dropdown-toggle d-flex align-items-center"
          id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
          Admin User
        </a>
        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
          <li><a class="dropdown-item" href="../../auth/login/login.php" id="logoutLinkDesktop"><i
                class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- MAIN CONTENT (Unchanged) -->
  <main class="main-content">
    <div class="page-header">
      <h1>Cemetery Map Management</h1>
      <p>Manage and view lot statuses on the interactive map.</p>
    </div>

    <div class="map-section">
      <div class="map-legend-container">
        <h4>Legend:</h4>
        <ul class="legend">
          <li><span class="legend-color lot-available"></span> Available</li>
          <li><span class="legend-color lot-reserved"></span> Reserved</li>
          <li><span class="legend-color lot-occupied"></span> Occupied</li>
        </ul>
      </div>

      <style>
        .legend {
          list-style: none;
          padding: 0;
          margin: 10px 0;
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

        /* === Color Definitions === */
        .lot-available {
          background-color: rgba(0, 255, 0, 0.8);
          /* 🟩 Green */
        }

        /* Removed pending - all pending items are hidden */

        .lot-reserved {
          background-color: rgba(255, 255, 0, 0.8);
          /* 🟨 Yellow */
        }

        .lot-occupied {
          background-color: rgba(255, 0, 0, 0.8);
          /* 🔴 Red */
        }
      </style>


      <div class="map-container-wrapper">
        <div class="map-placeholder" id="cemeteryMap">
          <div id="map">
            <div id="popup" class="ol-popup">
              <a href="#" id="popup-closer" class="ol-popup-closer"></a>
              <div id="popup-content"></div>
            </div>
            <!-- Edit Button Overlay - appears next to pin marker -->
            <div id="editButtonOverlay" class="edit-button-overlay" style="display: none;">
              <button id="editLotBtn" class="btn btn-primary btn-sm">
                <i class="fas fa-edit me-1"></i>Edit
              </button>
              <button id="buyLotBtn" class="btn btn-success btn-sm">
                <i class="fas fa-shopping-cart me-1"></i>Buy
              </button>
            </div>
          </div>
          <button id="expandMapBtn" class="expand-btn"><i class="fas fa-expand"></i> Expand Map</button>
        </div>

        <div class="lot-actions-panel">
          <h3>Lot Management</h3>

          <div class="d-flex justify-content-between align-items-center my-2">
            <h4 class="m-0">Existing Lots</h4>
            <div class="btn-group" role="group">
              <button id="walkInReservationBtn" class="btn btn-warning btn-sm">
                <i class="fas fa-hand-holding-usd me-1"></i>Walk-in Reservation
              </button>
              <button id="walkInPaymentBtn" class="btn btn-success btn-sm">
                <i class="fas fa-money-bill-wave me-1"></i>Payment
              </button>
              <button id="walkInBurialBtn" class="btn btn-danger btn-sm">
                <i class="fas fa-cross me-1"></i>Walk-in Burial
              </button>
              <button id="maintenanceBtn" class="btn btn-info btn-sm">
                <i class="fas fa-tools me-1"></i>Maintenance
              </button>
              <button id="exhumationBtn" class="btn btn-secondary btn-sm">
                <i class="fas fa-box-open me-1"></i>Exhumation
              </button>
            </div>
          </div>
          <input type="text" id="lotSearch" class="form-control mb-2"
            placeholder="Search by Lot, Client Name, Deceased Name...">

          <!-- Table Header -->
          <div class="lot-list-header d-none d-md-flex mb-2 p-2 bg-light rounded"
            style="grid-template-columns: 2fr 1fr 1.5fr auto; gap: 1rem; font-weight: 600; font-size: 0.9rem; color: #555;">
            <div>Lot Details</div>
            <div>Status</div>
            <div>Buyer Name</div>
            <div style="text-align: center;">Actions</div>
          </div>

          <div id="lotList" class="lot-list"></div>
          <div class="pagination-controls">
            <button id="prevPageBtn" class="pagination-btn">&laquo; Previous</button>
            <span id="pageInfo">Page 1 of 1</span>
            <button id="nextPageBtn" class="pagination-btn">Next &raquo;</button>
          </div>
          <p class="note"><strong>Note:</strong> All status changes are verified and reflected system-wide across
            dashboards.</p>
        </div>
      </div>
    </div>
  </main>

  <!-- EDIT LOT MODAL -->
  <div id="editLotModal" class="modal">
    <div class="modal-content">
      <span class="close-button">&times;</span>
      <h2>Edit Lot Details</h2>
      <form id="editLotForm">
        <label for="editLotId">Lot ID</label>
        <input type="text" id="editLotId" name="lotId" readonly>

        <label for="editUserId">Assigned User:</label>
        <input type="text" id="editUserId" name="userId">

        <label for="editBlock">Block</label>
        <input type="text" id="editBlock" required>

        <label for="editArea">Area</label>
        <input type="text" id="editArea" required>

        <label for="editRowNum">Row Number</label>
        <input type="text" id="editRowNumber" name="rowNumber">

        <label for="editLotNum">Lot Number</label>
        <input type="text" id="editLotNumber" name="lotNumber">

        <label for="editLotType">Type</label>
        <select id="editLotType" required>
          <option value="">-- Select Type --</option>
          <!-- Lot types will be loaded dynamically by JavaScript -->
        </select>

        <label for="editDepth">Burial Depth</label>
        <select id="editDepth" required>
          <option value="4ft">4ft</option>
          <option value="6ft">6ft</option>
        </select>

        <label for="editStatus">Status</label>
        <select id="editStatus" required>
          <option value="Available">Available</option>
          <option value="Reserved">Reserved</option>
          <option value="Occupied">Occupied</option>
        </select>


        <input type="hidden" id="editGeo" name="geo">

        <button type="submit" class="btn btn-update">Save Changes</button>
      </form>
    </div>
  </div>

  <!-- DELETE LOT MODAL -->
  <div id="deleteLotModal" class="modal">
    <div class="modal-content">
      <span class="close-button">&times;</span>
      <h2>Confirm Deletion</h2>
      <p id="deleteConfirmationText">Are you sure you want to delete this lot? This action cannot be undone.</p>
      <div class="modal-actions">
        <button id="confirmDeleteBtn" class="btn btn-remove">Delete Lot</button>
        <button id="cancelDeleteBtn" class="btn btn-cancel">Cancel</button>
      </div>
    </div>
  </div>
  <!-- WALK-IN RESERVATION MODAL -->
  <div id="walkInModal" class="modal walkin-modal">
    <div class="modal-content form-style">
      <div class="form-header">
        <h2 id="walkInModalTitle">Lot Details</h2>
        <button type="button" class="close-button">&times;</button>
      </div>

      <!-- Step 1: Lot Details -->
      <form id="walkInFormStep1" class="walkin-step" novalidate>
        <div class="form-body">
          <label>Select Available Lot <span style="color:red">*</span></label>
          <select id="availableLotsDropdown" required>
            <option value="">-- Select Available Lot --</option>
          </select>

          <label>Lot ID <span style="color:red">*</span></label>
          <input type="text" id="walkInLotId" readonly required>

          <label>Block <span style="color:red">*</span></label>
          <input type="text" id="walkInBlock" readonly required>

          <label>Area <span style="color:red">*</span></label>
          <input type="text" id="walkInArea" readonly required>

          <label>Row Number</label>
          <input type="text" id="walkInRow" readonly>

          <label>Lot Number</label>
          <input type="text" id="walkInLotNum" readonly>


          <label>Type <span style="color:red">*</span></label>
          <select id="walkInType" required>
            <option value="">-- Select Type --</option>
            <!-- Lot types will be loaded dynamically by JavaScript -->
          </select>
          <small class="text-muted" id="walkInTypeInfo">Select lot type to see pricing details</small>

          <label>Burial Depth <span style="color:red">*</span></label>
          <select id="walkInDepth" required>
            <option value="">-- Select Depth --</option>
            <option value="4ft">4ft</option>
            <option value="6ft">6ft</option>
          </select>

          <div class="text-center">
            <button type="button" id="nextToForm2" class="btn btn-warning w-100 mt-3">Next</button>
          </div>
        </div>
      </form>

      <!-- Step 2: Client Reservation Form -->
      <form id="walkInFormStep2" class="walkin-step" style="display:none;" novalidate>
        <div class="form-body">
          <h4></h4>

          <div class="mb-4">
            <label class="mb-3 d-block">Client Account <span style="color:red">*</span></label>
            <div class="btn-group w-100" role="group" aria-label="Client Account Type">
              <input type="radio" class="btn-check" name="clientAccountType" id="existingClientRadio" value="existing"
                checked autocomplete="off">
              <label class="btn btn-outline-primary" for="existingClientRadio">
                <i class="fas fa-user-check me-2"></i>Select Existing Client
              </label>

              <input type="radio" class="btn-check" name="clientAccountType" id="newClientRadio" value="new"
                autocomplete="off">
              <label class="btn btn-outline-success" for="newClientRadio">
                <i class="fas fa-user-plus me-2"></i>Create New Client Account
              </label>
            </div>
          </div>

          <div id="existingClientSection">
            <label>Select Existing Client <span style="color:red">*</span></label>
            <div class="input-group mb-2">
              <input type="text" id="walkInUserSearch" class="form-control"
                placeholder="Search by name, email, or contact number..." autocomplete="off">
              <button type="button" class="btn btn-outline-primary" id="walkInUserSearchBtn">
                <i class="fas fa-search"></i> Search
              </button>
            </div>
            <select id="walkInUserSelect" class="form-select" required style="width: 100%;">
              <option value="">-- Search Client by Name --</option>
            </select>
            <small class="text-muted">Use search box above or type in dropdown to find a client</small>
          </div>

          <div id="newClientSection" style="display:none;">
            <h5 class="mb-3 mt-3">Create New Account</h5>

            <div class="row mb-3">
              <div class="col-md-6">
                <label>First Name <span style="color:red">*</span></label>
                <input type="text" id="walkInFirstName" class="form-control" placeholder="First Name" required>
              </div>
              <div class="col-md-6">
                <label>Last Name <span style="color:red">*</span></label>
                <input type="text" id="walkInLastName" class="form-control" placeholder="Last Name" required>
              </div>
            </div>

            <div class="mb-3">
              <label>Email Address <span style="color:red">*</span></label>
              <input type="email" id="walkInClientEmail" class="form-control" placeholder="client@example.com" required>
            </div>

            <div class="mb-3">
              <label>User Role <span style="color:red">*</span></label>
              <select id="walkInUserRole" class="form-select" required>
                <option value="">-- Select a Role --</option>
                <option value="Client" selected>Client</option>
              </select>
            </div>

            <div class="mb-3">
              <label>Account Status</label>
              <select id="walkInAccountStatus" class="form-select">
                <option value="Active" selected>Active</option>
                <option value="Inactive">Inactive</option>
              </select>
            </div>

            <div class="mb-3">
              <label>Initial Password <span style="color:red">*</span></label>
              <div class="input-group">
                <input type="password" id="walkInInitialPassword" class="form-control" placeholder="Enter password"
                  required>
                <button class="btn btn-outline-secondary" type="button" id="toggleWalkInPassword"
                  onclick="togglePasswordVisibility('walkInInitialPassword', 'toggleWalkInPassword')">
                  <i class="fas fa-eye" id="walkInPasswordIcon"></i>
                </button>
              </div>
              <small class="text-muted">Password will be set for the new account</small>
            </div>

            <div class="mb-3">
              <label>Confirm Password <span style="color:red">*</span></label>
              <div class="input-group">
                <input type="password" id="walkInConfirmPassword" class="form-control" placeholder="Confirm password"
                  required>
                <button class="btn btn-outline-secondary" type="button" id="toggleWalkInConfirmPassword"
                  onclick="togglePasswordVisibility('walkInConfirmPassword', 'toggleWalkInConfirmPassword')">
                  <i class="fas fa-eye" id="walkInConfirmPasswordIcon"></i>
                </button>
              </div>
              <div id="passwordMatchError" class="text-danger" style="display:none;">Passwords do not match</div>
            </div>
          </div>

          <input type="hidden" id="walkInUserId">

          <label>Client Name <span style="color:red">*</span></label>
          <input type="text" id="walkInClientName" required>

          <label>Contact Number <span style="color:red">*</span></label>
          <input type="text" id="walkInClientContact" required>


          <label>Address <span style="color:red">*</span></label>
          <input type="text" id="walkInClientAddress" required>

          <label>Upload Valid ID <span style="color:red">*</span></label>
          <input type="file" id="walkInValidID" accept="image/*" required>

          <h4>Reservation Details</h4>
          <label>Additional Notes</label>
          <textarea id="walkInNotes" rows="5" placeholder="Optional additional notes..."
            style="min-height: 120px; font-size: 14px; padding: 10px;"></textarea>

          <div class="d-flex justify-content-between mt-3">
            <button type="button" id="backToForm1" class="btn btn-secondary">Back</button>
            <button type="button" id="nextToForm3" class="btn btn-warning">Next</button>
          </div>
        </div>
      </form>
      <!-- Step 3: Payment Portal -->
      <form id="walkInFormStep3" class="walkin-step" style="display:none;" enctype="multipart/form-data" novalidate>
        <div class="form-body">
          <h4>Payment Details</h4>

          <!-- Payment Method -->
          <label>Payment Method <span style="color:red">*</span></label>
          <select id="walkInPaymentMethod" required>
            <option value="">-- Select Method --</option>
            <option value="GCash">GCash</option>
            <option value="Bank Transfer">Bank Transfer</option>
            <option value="Cash">Cash</option>
          </select>

          <!-- Payment Amount (must be at least monthly minimum) -->
          <label>Payment Amount <span style="color:red">*</span></label>
          <input type="number" id="walkInPaymentAmount" placeholder="Enter amount (minimum: monthly payment)" min="0"
            step="0.01" required>
          <small class="text-muted" id="walkInMinPayment">Minimum: ₱0.00 (monthly payment)</small>
          <div id="walkInPaymentError" class="text-danger" style="display:none;"></div>

          <!-- Upload Payment Proof -->
          <label>Upload Payment Proof <span style="color:red">*</span></label>
          <input type="file" id="walkInPaymentImage" accept="image/*" required>
          <div id="paymentPreview" class="mt-2" style="display:none;">
            <p class="fw-semibold">Preview:</p>
            <img id="paymentPreviewImg" src="" alt="Proof of Payment"
              style="width:100%; max-height:250px; object-fit:contain; border:1px solid #ccc; border-radius:5px;">
          </div>

          <!-- Reference No. -->
          <label>Reference No. / Remarks <span style="color:red">*</span></label>
          <input type="text" id="walkInRemarks" placeholder="Enter payment reference or remarks..." required>

          <!-- Notes -->
          <label>Additional Notes</label>
          <textarea id="walkInNotesFinal" rows="2" placeholder="Optional additional notes..."></textarea>

          <div class="d-flex justify-content-between mt-3">
            <button type="button" id="backToForm2" class="btn btn-secondary">Back</button>
            <button type="submit" id="submitWalkIn" class="btn btn-success">Submit Reservation</button>
          </div>
        </div>
      </form>

    </div>
  </div>

  <!-- WALK-IN PAYMENT MODAL -->
  <div id="walkInPaymentModal" class="modal walkin-modal">
    <div class="modal-content form-style">
      <div class="form-header">
        <h2>Walk-in Payment</h2>
        <button type="button" class="close-button">&times;</button>
      </div>
      <form id="walkInPaymentForm" enctype="multipart/form-data" novalidate>
        <div class="form-body">
          <!-- Account Selection -->
          <label>Select Account Name <span style="color:red">*</span></label>
          <div class="input-group mb-2">
            <input type="text" id="walkInPaymentUserSearch" class="form-control"
              placeholder="Search by name, email, or contact number..." autocomplete="off">
            <button type="button" class="btn btn-outline-primary" id="walkInPaymentUserSearchBtn">
              <i class="fas fa-search"></i> Search
            </button>
          </div>
          <select id="walkInPaymentUserSelect" class="form-select" required>
            <option value="">-- Select Client Account --</option>
          </select>
          <small class="text-muted">Use search box above or select from dropdown to view their lots</small>

          <!-- Lot Selection (shown after user is selected) -->
          <label class="mt-3" id="walkInPaymentLotLabel" style="display:none;">Select Lot/Reservation <span
              style="color:red">*</span></label>
          <select id="walkInPaymentLotSelect" class="form-select" required style="display:none;">
            <option value="">-- Select Lot --</option>
          </select>

          <!-- Client Info (auto-filled when lot is selected) -->
          <div id="walkInPaymentClientInfo" class="mt-3 p-3 bg-light rounded" style="display:none;">
            <h6 class="mb-2">Client Information</h6>
            <div class="row">
              <div class="col-md-6">
                <strong>Client Name:</strong> <span id="paymentClientName">-</span>
              </div>
              <div class="col-md-6">
                <strong>Lot Details:</strong> <span id="paymentLotDetails">-</span>
              </div>
            </div>
            <div class="row mt-2">
              <div class="col-md-6">
                <strong>Monthly Payment:</strong> <span id="paymentMonthlyAmount">-</span>
              </div>
              <div class="col-md-6">
                <strong>Total Price:</strong> <span id="paymentTotalPrice">-</span>
              </div>
            </div>
            <hr class="my-2">
            <div class="row mt-2">
              <div class="col-md-6">
                <strong>Total Paid:</strong> <span id="paymentTotalPaid" class="text-success">₱0.00</span>
              </div>
              <div class="col-md-6">
                <strong>Remaining Balance:</strong> <span id="paymentRemainingBalance" class="text-warning">₱0.00</span>
              </div>
            </div>
            <div class="row mt-2" id="paymentPenaltyRow" style="display:none;">
              <div class="col-md-12">
                <strong>Penalty:</strong> <span id="paymentPenalty" class="text-danger">₱0.00</span>
                <small class="text-muted ms-2" id="paymentPenaltyNote"></small>
              </div>
            </div>
          </div>

          <!-- Payment Details -->
          <h6 class="mt-4 mb-2">Payment Details</h6>

          <label>Payment Method <span style="color:red">*</span></label>
          <select id="walkInPaymentModalMethod" class="form-select" required>
            <option value="">-- Select Method --</option>
            <option value="GCash">GCash</option>
            <option value="Bank Transfer">Bank Transfer</option>
            <option value="Cash">Cash (on site)</option>
          </select>

          <label>Payment Amount <span style="color:red">*</span></label>
          <input type="number" id="walkInPaymentModalAmount" class="form-control"
            placeholder="Enter amount (minimum: monthly payment)" min="0" step="0.01" required>
          <small class="text-muted" id="walkInPaymentMinAmount">Minimum: ₱0.00 (monthly payment)</small>
          <div id="walkInPaymentAmountError" class="text-danger" style="display:none;"></div>

          <label>Upload Payment Proof <span style="color:red">*</span></label>
          <input type="file" id="walkInPaymentProof" class="form-control" accept="image/*,application/pdf" required>
          <div id="paymentProofPreview" class="mt-2" style="display:none;">
            <p class="fw-semibold">Preview:</p>
            <img id="paymentProofPreviewImg" src="" alt="Proof of Payment"
              style="width:100%; max-height:250px; object-fit:contain; border:1px solid #ccc; border-radius:5px;">
          </div>

          <label>Reference No. / Remarks <span style="color:red">*</span></label>
          <input type="text" id="walkInPaymentReference" class="form-control"
            placeholder="Enter payment reference or remarks..." required>

          <label>Additional Notes</label>
          <textarea id="walkInPaymentNotes" class="form-control" rows="2"
            placeholder="Optional additional notes..."></textarea>

          <div class="d-flex justify-content-end mt-3">
            <button type="button" class="btn btn-secondary me-2" id="cancelWalkInPayment">Cancel</button>
            <button type="submit" class="btn btn-success">Submit Payment</button>
          </div>
        </div>
      </form>
    </div>
  </div>

  <!-- MAINTENANCE REQUEST MODAL -->
  <div id="maintenanceModal" class="modal walkin-modal">
    <div class="modal-content form-style">
      <div class="form-header">
        <h2>Maintenance Request</h2>
        <button type="button" class="close-button">&times;</button>
      </div>
      <form id="maintenanceForm" enctype="multipart/form-data" novalidate>
        <div class="form-body">
          <!-- Account Selection -->
          <label>Select Account Name <span style="color:red">*</span></label>
          <div class="input-group mb-2">
            <input type="text" id="maintenanceUserSearch" class="form-control"
              placeholder="Search by name, email, or contact number..." autocomplete="off">
            <button type="button" class="btn btn-outline-primary" id="maintenanceUserSearchBtn">
              <i class="fas fa-search"></i> Search
            </button>
          </div>
          <select id="maintenanceUserSelect" class="form-select" required>
            <option value="">-- Select Client Account --</option>
          </select>
          <small class="text-muted">Use search box above or select from dropdown to view their lots</small>

          <!-- Lot Selection (shown after user is selected) -->
          <label class="mt-3" id="maintenanceLotLabel" style="display:none;">Select Lot <span
              style="color:red">*</span></label>
          <select id="maintenanceLotSelect" class="form-select" required style="display:none;">
            <option value="">-- Select Lot --</option>
          </select>

          <!-- Service Type -->
          <label class="mt-3">Service Type <span style="color:red">*</span></label>
          <select id="maintenanceServiceType" class="form-select" required>
            <option value="">-- Select Service Type --</option>
            <option value="General Cleaning">General Cleaning</option>
            <option value="Grass Trimming">Grass Trimming</option>
            <option value="Minor Repair">Minor Repair</option>
          </select>

          <!-- Requested Date -->
          <label class="mt-3">Requested Date & Time <span style="color:red">*</span></label>
          <input type="datetime-local" id="maintenanceRequestedDate" class="form-control" required>

          <!-- Notes -->
          <label class="mt-3">Additional Notes</label>
          <textarea id="maintenanceNotes" class="form-control" rows="3"
            placeholder="Enter any additional notes or special instructions..."></textarea>

          <div class="d-flex justify-content-end mt-3">
            <button type="button" class="btn btn-secondary me-2" id="cancelMaintenance">Cancel</button>
            <button type="submit" class="btn btn-info">Submit Request</button>
          </div>
        </div>
      </form>
    </div>
  </div>

  <!-- WALK-IN BURIAL MODAL -->
  <div id="walkInBurialModal" class="modal walkin-modal">
    <div class="modal-content form-style">
      <div class="form-header">
        <h2>Walk-in Burial</h2>
        <button type="button" class="close-button">&times;</button>
      </div>
      <form id="walkInBurialForm" enctype="multipart/form-data" novalidate>
        <div class="form-body">
          <!-- Account Selection -->
          <label>Select Account Name <span style="color:red">*</span></label>
          <div class="input-group mb-2">
            <input type="text" id="walkInBurialUserSearch" class="form-control"
              placeholder="Search by name, email, or contact number..." autocomplete="off">
            <button type="button" class="btn btn-outline-primary" id="walkInBurialUserSearchBtn">
              <i class="fas fa-search"></i> Search
            </button>
          </div>
          <select id="walkInBurialUserSelect" class="form-select" required>
            <option value="">-- Select Client Account --</option>
          </select>
          <small class="text-muted">Use search box above or select from dropdown to view their reserved lots</small>

          <!-- Lot Selection (shown after user is selected) -->
          <label class="mt-3" id="walkInBurialLotLabel" style="display:none;">Select Lot/Reservation <span
              style="color:red">*</span></label>
          <select id="walkInBurialLotSelect" class="form-select" required style="display:none;">
            <option value="">-- Select Lot --</option>
          </select>

          <!-- Selected Lot Info (shown after lot is selected) -->
          <div id="walkInBurialLotInfo" class="mt-3 p-3 bg-light rounded" style="display:none;">
            <h6 class="mb-2">Selected Lot Details</h6>
            <div class="row">
              <div class="col-md-6">
                <strong>Area:</strong> <span id="walkInBurialArea">-</span>
              </div>
              <div class="col-md-6">
                <strong>Block:</strong> <span id="walkInBurialBlock">-</span>
              </div>
              <div class="col-md-6">
                <strong>Row:</strong> <span id="walkInBurialRow">-</span>
              </div>
              <div class="col-md-6">
                <strong>Lot:</strong> <span id="walkInBurialLotNumber">-</span>
              </div>
            </div>
          </div>

          <input type="hidden" id="walkInBurialReservationId" value="">
          <input type="hidden" id="walkInBurialLotId" value="">

          <!-- Deceased Name -->
          <label class="mt-3">Deceased Name <span style="color:red">*</span></label>
          <input type="text" id="walkInBurialDeceasedName" class="form-control"
            placeholder="Enter deceased person's name" required>

          <!-- Date of Death -->
          <label class="mt-3">Date of Death <span style="color:red">*</span></label>
          <input type="date" id="walkInBurialDateOfDeath" class="form-control" required>

          <!-- Place of Death -->
          <label class="mt-3">Place of Death <span style="color:red">*</span></label>
          <input type="text" id="walkInBurialPlaceOfDeath" class="form-control" value="Mangatarem, Pangasinan" required>
          <small class="text-muted">Default: Mangatarem, Pangasinan</small>

          <!-- Burial Date -->
          <label class="mt-3">Burial Date <span style="color:red">*</span></label>
          <input type="date" id="walkInBurialBurialDate" class="form-control" required>

          <!-- Deceased Valid ID -->
          <label class="mt-3">Deceased Valid ID <span style="color:red">*</span></label>
          <input type="file" id="walkInBurialDeceasedValidId" class="form-control" accept=".pdf,.jpg,.jpeg,.png"
            required>
          <small class="text-muted">Upload deceased person's valid ID (PDF, JPG, PNG)</small>

          <!-- Death Certificate -->
          <label class="mt-3">Death Certificate <span style="color:red">*</span></label>
          <input type="file" id="walkInBurialDeathCertificate" class="form-control" accept=".pdf,.jpg,.jpeg,.png"
            required>
          <small class="text-muted">Upload death certificate (PDF, JPG, PNG)</small>

          <!-- Burial Permit -->
          <label class="mt-3">Burial Permit <span style="color:red">*</span></label>
          <input type="file" id="walkInBurialBurialPermit" class="form-control" accept=".pdf,.jpg,.jpeg,.png" required>
          <small class="text-muted">Upload burial permit (PDF, JPG, PNG)</small>

          <!-- Notes -->
          <label class="mt-3">Additional Notes</label>
          <textarea id="walkInBurialNotes" class="form-control" rows="3"
            placeholder="Enter any additional notes..."></textarea>

          <div class="d-flex justify-content-end mt-3">
            <button type="button" class="btn btn-secondary me-2" id="cancelWalkInBurial">Cancel</button>
            <button type="submit" class="btn btn-danger">Submit Burial</button>
          </div>
        </div>
      </form>
    </div>
  </div>

  <!-- EXHUMATION REQUEST MODAL -->
  <div id="exhumationModal" class="modal walkin-modal">
    <div class="modal-content form-style">
      <div class="form-header">
        <h2>Exhumation Request</h2>
        <button type="button" class="close-button">&times;</button>
      </div>
      <form id="exhumationForm" enctype="multipart/form-data" novalidate>
        <div class="form-body">
          <!-- Account Selection -->
          <label>Select Account Name <span style="color:red">*</span></label>
          <div class="input-group mb-2">
            <input type="text" id="exhumationUserSearch" class="form-control"
              placeholder="Search by name, email, or contact number..." autocomplete="off">
            <button type="button" class="btn btn-outline-primary" id="exhumationUserSearchBtn">
              <i class="fas fa-search"></i> Search
            </button>
          </div>
          <select id="exhumationUserSelect" class="form-select" required>
            <option value="">-- Select Client Account --</option>
          </select>
          <small class="text-muted">Use search box above or select from dropdown to view their lots</small>

          <!-- Lot Selection (shown after user is selected) -->
          <label class="mt-3" id="exhumationLotLabel" style="display:none;">Select Lot <span
              style="color:red">*</span></label>
          <select id="exhumationLotSelect" class="form-select" required style="display:none;">
            <option value="">-- Select Lot --</option>
          </select>

          <!-- Burial Selection (shown after lot is selected) -->
          <label class="mt-3" id="exhumationBurialLabel" style="display:none;">Select Burial Record <span
              style="color:red">*</span></label>
          <select id="exhumationBurialSelect" class="form-select" required style="display:none;">
            <option value="">-- Select Burial --</option>
          </select>

          <!-- Exhumation Date -->
          <label class="mt-3">Exhumation Date <span style="color:red">*</span></label>
          <input type="date" id="exhumationDate" class="form-control" required>

          <!-- Notes -->
          <label class="mt-3">Additional Notes</label>
          <textarea id="exhumationNotes" class="form-control" rows="3"
            placeholder="Enter any additional notes..."></textarea>

          <div class="d-flex justify-content-end mt-3">
            <button type="button" class="btn btn-secondary me-2" id="cancelExhumation">Cancel</button>
            <button type="submit" class="btn btn-secondary">Submit Exhumation</button>
          </div>
        </div>
      </form>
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
  <script>
    // ---- WALK-IN RESERVATION LOGIC ----
    const walkInModal = document.getElementById("walkInModal");
    const steps = document.querySelectorAll(".walkin-step");
    const title = document.getElementById("walkInModalTitle");

    function showStep(step) {
      steps.forEach((form, i) => (form.style.display = i === step ? "block" : "none"));
      const titles = ["Lot Details", "Lot Reservation Form", "Payment Portal"];
      title.textContent = titles[step];
    }

    // 🟡 Quick warning message function
    function showTempWarning(message) {
      let warning = document.createElement("div");
      warning.textContent = `⚠ ${message}`;
      warning.style.position = "fixed";
      warning.style.top = "80px";
      warning.style.left = "50%";
      warning.style.transform = "translateX(-50%)";
      warning.style.background = "#ffc107";
      warning.style.color = "#000";
      warning.style.padding = "10px 20px";
      warning.style.borderRadius = "5px";
      warning.style.fontWeight = "600";
      warning.style.boxShadow = "0 0 10px rgba(0,0,0,0.2)";
      warning.style.zIndex = "9999";
      document.body.appendChild(warning);

      // Fade out after 2 seconds
      setTimeout(() => {
        warning.style.transition = "opacity 0.5s";
        warning.style.opacity = "0";
        setTimeout(() => warning.remove(), 500);
      }, 2000);
    }

    // ---- SEARCH FUNCTIONALITY FOR ALL MODALS ----
    // Generic function to filter dropdown based on search input
    function filterUserDropdown(searchInputId, selectId) {
      const searchInput = document.getElementById(searchInputId);
      const select = document.getElementById(selectId);
      if (!searchInput || !select) return;

      const searchTerm = searchInput.value.toLowerCase().trim();
      const options = select.querySelectorAll('option');

      if (!searchTerm) {
        // Show all options if search is empty
        options.forEach(opt => {
          opt.style.display = '';
          if (opt.value === '') opt.style.display = '';
        });
        return;
      }

      // Filter options
      let hasMatch = false;
      options.forEach(opt => {
        if (opt.value === '') {
          opt.style.display = 'none';
          return;
        }

        const text = opt.textContent.toLowerCase();
        const matches = text.includes(searchTerm);

        opt.style.display = matches ? '' : 'none';
        if (matches) hasMatch = true;
      });

      // If there's a match and only one result, optionally auto-select it
      if (hasMatch) {
        const visibleOptions = Array.from(options).filter(opt => opt.style.display !== 'none' && opt.value !== '');
        if (visibleOptions.length === 1) {
          select.value = visibleOptions[0].value;
          select.dispatchEvent(new Event('change'));
        }
      } else if (searchTerm) {
        // Clear selection if no match
        select.value = '';
      }
    }

    // Setup search for Walk-in Reservation
    const walkInUserSearch = document.getElementById("walkInUserSearch");
    const walkInUserSearchBtn = document.getElementById("walkInUserSearchBtn");
    if (walkInUserSearch && walkInUserSearchBtn) {
      walkInUserSearchBtn.addEventListener("click", () => {
        filterUserDropdown("walkInUserSearch", "walkInUserSelect");
      });
      walkInUserSearch.addEventListener("input", () => {
        filterUserDropdown("walkInUserSearch", "walkInUserSelect");
      });
      walkInUserSearch.addEventListener("keypress", (e) => {
        if (e.key === 'Enter') {
          e.preventDefault();
          filterUserDropdown("walkInUserSearch", "walkInUserSelect");
        }
      });
    }

    // Setup search for Walk-in Payment
    const walkInPaymentUserSearch = document.getElementById("walkInPaymentUserSearch");
    const walkInPaymentUserSearchBtn = document.getElementById("walkInPaymentUserSearchBtn");
    if (walkInPaymentUserSearch && walkInPaymentUserSearchBtn) {
      walkInPaymentUserSearchBtn.addEventListener("click", () => {
        filterUserDropdown("walkInPaymentUserSearch", "walkInPaymentUserSelect");
      });
      walkInPaymentUserSearch.addEventListener("input", () => {
        filterUserDropdown("walkInPaymentUserSearch", "walkInPaymentUserSelect");
      });
      walkInPaymentUserSearch.addEventListener("keypress", (e) => {
        if (e.key === 'Enter') {
          e.preventDefault();
          filterUserDropdown("walkInPaymentUserSearch", "walkInPaymentUserSelect");
        }
      });
    }

    // Setup search for Walk-in Burial
    const walkInBurialUserSearch = document.getElementById("walkInBurialUserSearch");
    const walkInBurialUserSearchBtn = document.getElementById("walkInBurialUserSearchBtn");
    if (walkInBurialUserSearch && walkInBurialUserSearchBtn) {
      walkInBurialUserSearchBtn.addEventListener("click", () => {
        filterUserDropdown("walkInBurialUserSearch", "walkInBurialUserSelect");
      });
      walkInBurialUserSearch.addEventListener("input", () => {
        filterUserDropdown("walkInBurialUserSearch", "walkInBurialUserSelect");
      });
      walkInBurialUserSearch.addEventListener("keypress", (e) => {
        if (e.key === 'Enter') {
          e.preventDefault();
          filterUserDropdown("walkInBurialUserSearch", "walkInBurialUserSelect");
        }
      });
    }

    // Setup search for Maintenance
    const maintenanceUserSearch = document.getElementById("maintenanceUserSearch");
    const maintenanceUserSearchBtn = document.getElementById("maintenanceUserSearchBtn");
    if (maintenanceUserSearch && maintenanceUserSearchBtn) {
      maintenanceUserSearchBtn.addEventListener("click", () => {
        filterUserDropdown("maintenanceUserSearch", "maintenanceUserSelect");
      });
      maintenanceUserSearch.addEventListener("input", () => {
        filterUserDropdown("maintenanceUserSearch", "maintenanceUserSelect");
      });
      maintenanceUserSearch.addEventListener("keypress", (e) => {
        if (e.key === 'Enter') {
          e.preventDefault();
          filterUserDropdown("maintenanceUserSearch", "maintenanceUserSelect");
        }
      });
    }

    // Setup search for Exhumation
    const exhumationUserSearch = document.getElementById("exhumationUserSearch");
    const exhumationUserSearchBtn = document.getElementById("exhumationUserSearchBtn");
    if (exhumationUserSearch && exhumationUserSearchBtn) {
      exhumationUserSearchBtn.addEventListener("click", () => {
        filterUserDropdown("exhumationUserSearch", "exhumationUserSelect");
      });
      exhumationUserSearch.addEventListener("input", () => {
        filterUserDropdown("exhumationUserSearch", "exhumationUserSelect");
      });
      exhumationUserSearch.addEventListener("keypress", (e) => {
        if (e.key === 'Enter') {
          e.preventDefault();
          filterUserDropdown("exhumationUserSearch", "exhumationUserSelect");
        }
      });
    }

    document.getElementById("walkInReservationBtn")?.addEventListener("click", () => {
      walkInModal.style.display = "flex";
      showStep(0);
      populateAvailableLotsDropdown();
      loadUsersDropdown();   // 🟡 ADD THIS
    });

    // ---- WALK-IN PAYMENT MODAL LOGIC ----
    const walkInPaymentModal = document.getElementById("walkInPaymentModal");
    const walkInPaymentForm = document.getElementById("walkInPaymentForm");

    // Open payment modal
    document.getElementById("walkInPaymentBtn")?.addEventListener("click", () => {
      walkInPaymentModal.style.display = "flex";
      loadUsersForPayment();
      // Reset lot selection
      document.getElementById("walkInPaymentLotSelect").style.display = "none";
      document.getElementById("walkInPaymentLotLabel").style.display = "none";
      document.getElementById("walkInPaymentClientInfo").style.display = "none";
      // Reset search input
      if (document.getElementById("walkInPaymentUserSearch")) {
        document.getElementById("walkInPaymentUserSearch").value = "";
      }
    });

    // ---- WALK-IN BURIAL MODAL LOGIC ----
    const walkInBurialModal = document.getElementById("walkInBurialModal");
    const walkInBurialForm = document.getElementById("walkInBurialForm");

    // Open burial modal
    document.getElementById("walkInBurialBtn")?.addEventListener("click", () => {
      walkInBurialModal.style.display = "flex";
      loadUsersForBurial();
      // Reset lot selection
      document.getElementById("walkInBurialLotSelect").style.display = "none";
      document.getElementById("walkInBurialLotLabel").style.display = "none";
      document.getElementById("walkInBurialLotInfo").style.display = "none";
      // Reset search input
      if (document.getElementById("walkInBurialUserSearch")) {
        document.getElementById("walkInBurialUserSearch").value = "";
      }
    });

    // Close burial modal
    walkInBurialModal.querySelector(".close-button")?.addEventListener("click", () => {
      walkInBurialModal.style.display = "none";
      walkInBurialForm.reset();
      document.getElementById("walkInBurialLotInfo").style.display = "none";
      document.getElementById("walkInBurialLotSelect").style.display = "none";
      document.getElementById("walkInBurialLotLabel").style.display = "none";
      document.getElementById("walkInBurialPlaceOfDeath").value = "Mangatarem, Pangasinan";
      if (document.getElementById("walkInBurialUserSearch")) {
        document.getElementById("walkInBurialUserSearch").value = "";
        filterUserDropdown("walkInBurialUserSearch", "walkInBurialUserSelect");
      }
    });

    document.getElementById("cancelWalkInBurial")?.addEventListener("click", () => {
      walkInBurialModal.style.display = "none";
      walkInBurialForm.reset();
      document.getElementById("walkInBurialLotInfo").style.display = "none";
      document.getElementById("walkInBurialLotSelect").style.display = "none";
      document.getElementById("walkInBurialLotLabel").style.display = "none";
      document.getElementById("walkInBurialPlaceOfDeath").value = "Mangatarem, Pangasinan";
      if (document.getElementById("walkInBurialUserSearch")) {
        document.getElementById("walkInBurialUserSearch").value = "";
        filterUserDropdown("walkInBurialUserSearch", "walkInBurialUserSelect");
      }
    });

    // Load users for burial dropdown
    async function loadUsersForBurial() {
      const select = document.getElementById("walkInBurialUserSelect");
      if (!select) return;

      try {
        const res = await fetch('/stJohnCmsApp/cms.api/get_users.php');
        const text = await res.text();
        let data;
        try {
          data = JSON.parse(text);
        } catch (parseErr) {
          console.error("Failed to parse JSON response:", text);
          return;
        }

        if (data.success && Array.isArray(data.data)) {
          select.innerHTML = '<option value="">-- Select Client Account --</option>';

          // Fetch full user data with role to filter for Client role only
          try {
            const fullRes = await fetch('/stJohnCmsApp/cms.api/fetchUsers.php');
            const fullData = await fullRes.json();

            if (fullData.success && Array.isArray(fullData.data)) {
              // Filter only Client role users
              const clientUsers = fullData.data.filter(user =>
                user.role && user.role.toLowerCase() === 'client'
              );

              if (clientUsers.length > 0) {
                clientUsers.forEach(user => {
                  const option = document.createElement('option');
                  option.value = user.userId;
                  option.textContent = `${user.firstName || ''} ${user.lastName || ''} (${user.email || ''})`.trim();
                  select.appendChild(option);
                });
              } else {
                // Fallback: if no clients found, show all users
                data.data.forEach(user => {
                  const option = document.createElement('option');
                  option.value = user.userId;
                  option.textContent = `${user.fullName} (${user.email})`;
                  select.appendChild(option);
                });
              }
            } else {
              // Fallback to basic user data
              data.data.forEach(user => {
                const option = document.createElement('option');
                option.value = user.userId;
                option.textContent = `${user.fullName} (${user.email})`;
                select.appendChild(option);
              });
            }
          } catch (fullErr) {
            console.error("Error loading full user data:", fullErr);
            // Fallback to basic user data
            data.data.forEach(user => {
              const option = document.createElement('option');
              option.value = user.userId;
              option.textContent = `${user.fullName} (${user.email})`;
              select.appendChild(option);
            });
          }
        }
      } catch (err) {
        console.error("Error loading users:", err);
      }
    }

    // Load reservations for selected user (for burial)
    async function loadReservationsForBurial(userId) {
      const lotSelect = document.getElementById("walkInBurialLotSelect");
      const lotLabel = document.getElementById("walkInBurialLotLabel");

      if (!lotSelect || !userId) {
        lotSelect.style.display = "none";
        lotLabel.style.display = "none";
        document.getElementById("walkInBurialLotInfo").style.display = "none";
        return;
      }

      try {
        // Add forBurial parameter to filter out Occupied lots
        const res = await fetch(`/stJohnCmsApp/cms.api/getReservationsByUserId.php?userId=${userId}&forBurial=true`);
        const data = await res.json();

        if (data.status === 'success' && Array.isArray(data.data)) {
          lotSelect.innerHTML = '<option value="">-- Select Lot --</option>';

          if (data.data.length === 0) {
            lotSelect.innerHTML = '<option value="">-- No lots found for this user --</option>';
            lotSelect.style.display = "block";
            lotLabel.style.display = "block";
            document.getElementById("walkInBurialLotInfo").style.display = "none";
            return;
          }

          // Filter out Occupied lots (only show Reserved lots for burial)
          const reservedLots = data.data.filter(reservation => {
            // Exclude if lot status is Occupied
            const lotStatus = (reservation.lotStatus || '').toLowerCase();
            return lotStatus !== 'occupied';
          });

          if (reservedLots.length === 0) {
            lotSelect.innerHTML = '<option value="">-- No reserved lots found for this user --</option>';
            lotSelect.style.display = "block";
            lotLabel.style.display = "block";
            document.getElementById("walkInBurialLotInfo").style.display = "none";
            return;
          }

          reservedLots.forEach(reservation => {
            const option = document.createElement('option');
            option.value = reservation.reservationId;
            option.textContent = reservation.display;
            option.dataset.reservationId = reservation.reservationId || '';
            option.dataset.lotId = reservation.lotId || '';
            option.dataset.area = reservation.area || '';
            option.dataset.block = reservation.block || '';
            option.dataset.rowNumber = reservation.rowNumber || '';
            option.dataset.lotNumber = reservation.lotNumber || '';
            lotSelect.appendChild(option);
          });

          lotSelect.style.display = "block";
          lotLabel.style.display = "block";
        } else {
          lotSelect.style.display = "none";
          lotLabel.style.display = "none";
          document.getElementById("walkInBurialLotInfo").style.display = "none";
        }
      } catch (err) {
        console.error("Error loading reservations:", err);
        lotSelect.style.display = "none";
        lotLabel.style.display = "none";
        document.getElementById("walkInBurialLotInfo").style.display = "none";
      }
    }

    // When user is selected, load their lots
    document.getElementById("walkInBurialUserSelect")?.addEventListener("change", async (e) => {
      const userId = e.target.value;
      if (userId) {
        await loadReservationsForBurial(userId);
        // Reset lot selection and lot info
        document.getElementById("walkInBurialLotSelect").value = "";
        document.getElementById("walkInBurialLotInfo").style.display = "none";
      } else {
        document.getElementById("walkInBurialLotSelect").style.display = "none";
        document.getElementById("walkInBurialLotLabel").style.display = "none";
        document.getElementById("walkInBurialLotInfo").style.display = "none";
      }
    });

    // When lot is selected, show lot info
    document.getElementById("walkInBurialLotSelect")?.addEventListener("change", async (e) => {
      const selectedOption = e.target.options[e.target.selectedIndex];
      const reservationId = selectedOption.dataset.reservationId;
      const lotId = selectedOption.dataset.lotId;

      if (reservationId && lotId) {
        document.getElementById("walkInBurialReservationId").value = reservationId;
        document.getElementById("walkInBurialLotId").value = lotId;

        // Display lot info
        document.getElementById("walkInBurialArea").textContent = selectedOption.dataset.area || 'N/A';
        document.getElementById("walkInBurialBlock").textContent = selectedOption.dataset.block || 'N/A';
        document.getElementById("walkInBurialRow").textContent = selectedOption.dataset.rowNumber || 'N/A';
        document.getElementById("walkInBurialLotNumber").textContent = selectedOption.dataset.lotNumber || 'N/A';
        document.getElementById("walkInBurialLotInfo").style.display = "block";
      } else {
        document.getElementById("walkInBurialLotInfo").style.display = "none";
      }
    });

    // Submit walk-in burial form
    walkInBurialForm?.addEventListener("submit", async (e) => {
      e.preventDefault();

      if (!walkInBurialForm.checkValidity()) {
        walkInBurialForm.classList.add('was-validated');
        alert('Please fill in all required fields and upload all required documents.');
        return;
      }

      const formData = new FormData();
      formData.append('reservationId', document.getElementById("walkInBurialReservationId").value);
      formData.append('lotId', document.getElementById("walkInBurialLotId").value);
      formData.append('deceasedName', document.getElementById("walkInBurialDeceasedName").value.trim());
      formData.append('dateOfDeath', document.getElementById("walkInBurialDateOfDeath").value);
      formData.append('placeOfDeath', document.getElementById("walkInBurialPlaceOfDeath").value.trim());
      formData.append('burialDate', document.getElementById("walkInBurialBurialDate").value);
      formData.append('deceasedValidId', document.getElementById("walkInBurialDeceasedValidId").files[0]);
      formData.append('deathCertificate', document.getElementById("walkInBurialDeathCertificate").files[0]);
      formData.append('burialPermit', document.getElementById("walkInBurialBurialPermit").files[0]);
      formData.append('notes', document.getElementById("walkInBurialNotes").value.trim());

      const submitBtn = walkInBurialForm.querySelector('button[type="submit"]');
      const originalBtnText = submitBtn.innerHTML;

      try {
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Submitting...';

        const res = await fetch('/stJohnCmsApp/cms.api/createWalkInBurial.php', {
          method: 'POST',
          body: formData,
          credentials: 'include'
        });

        const data = await res.json();

        if (data.status === 'success') {
          alert('✅ Burial added successfully!\n\nThe lot status has been changed to Occupied (Red).');

          walkInBurialModal.style.display = "none";
          walkInBurialForm.reset();
          walkInBurialForm.classList.remove('was-validated');
          document.getElementById("walkInBurialLotInfo").style.display = "none";
          document.getElementById("walkInBurialLotSelect").style.display = "none";
          document.getElementById("walkInBurialLotLabel").style.display = "none";
          document.getElementById("walkInBurialPlaceOfDeath").value = "Mangatarem, Pangasinan";

          // Reload lots to update status to Occupied
          setTimeout(async () => {
            if (typeof loadLots === 'function') {
              await loadLots();
            }
            if (typeof refreshLotList === 'function') {
              refreshLotList();
            }
            if (typeof refreshMap === 'function') {
              refreshMap();
            }
          }, 500);
        } else {
          throw new Error(data.message || 'Unknown error');
        }
      } catch (err) {
        console.error('Error submitting burial:', err);
        alert('❌ Error: ' + (err.message || 'Failed to submit burial. Please try again.'));
      } finally {
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalBtnText;
      }
    });

    // Close payment modal
    walkInPaymentModal.querySelector(".close-button")?.addEventListener("click", () => {
      walkInPaymentModal.style.display = "none";
      walkInPaymentForm.reset();
      document.getElementById("walkInPaymentClientInfo").style.display = "none";
      document.getElementById("walkInPaymentLotSelect").style.display = "none";
      document.getElementById("walkInPaymentLotLabel").style.display = "none";
      if (document.getElementById("walkInPaymentUserSearch")) {
        document.getElementById("walkInPaymentUserSearch").value = "";
        filterUserDropdown("walkInPaymentUserSearch", "walkInPaymentUserSelect");
      }
    });

    document.getElementById("cancelWalkInPayment")?.addEventListener("click", () => {
      walkInPaymentModal.style.display = "none";
      walkInPaymentForm.reset();
      document.getElementById("walkInPaymentClientInfo").style.display = "none";
      document.getElementById("walkInPaymentLotSelect").style.display = "none";
      document.getElementById("walkInPaymentLotLabel").style.display = "none";
      if (document.getElementById("walkInPaymentUserSearch")) {
        document.getElementById("walkInPaymentUserSearch").value = "";
        filterUserDropdown("walkInPaymentUserSearch", "walkInPaymentUserSelect");
      }
    });

    // Load users for payment dropdown
    async function loadUsersForPayment() {
      const select = document.getElementById("walkInPaymentUserSelect");
      if (!select) return;

      try {
        const res = await fetch('/stJohnCmsApp/cms.api/get_users.php');
        const text = await res.text();
        let data;
        try {
          data = JSON.parse(text);
        } catch (parseErr) {
          console.error("Failed to parse JSON response:", text);
          return;
        }

        if (data.success && Array.isArray(data.data)) {
          select.innerHTML = '<option value="">-- Select Client Account --</option>';

          // Fetch full user data with role to filter for Client role only
          try {
            const fullRes = await fetch('/stJohnCmsApp/cms.api/fetchUsers.php');
            const fullData = await fullRes.json();

            if (fullData.success && Array.isArray(fullData.data)) {
              // Filter only Client role users
              const clientUsers = fullData.data.filter(user =>
                user.role && user.role.toLowerCase() === 'client'
              );

              if (clientUsers.length > 0) {
                clientUsers.forEach(user => {
                  const option = document.createElement('option');
                  option.value = user.userId;
                  option.textContent = `${user.firstName || ''} ${user.lastName || ''} (${user.email || ''})`.trim();
                  select.appendChild(option);
                });
              } else {
                // Fallback: if no clients found, show all users
                data.data.forEach(user => {
                  const option = document.createElement('option');
                  option.value = user.userId;
                  option.textContent = `${user.fullName} (${user.email})`;
                  select.appendChild(option);
                });
              }
            } else {
              // Fallback to basic user data
              data.data.forEach(user => {
                const option = document.createElement('option');
                option.value = user.userId;
                option.textContent = `${user.fullName} (${user.email})`;
                select.appendChild(option);
              });
            }
          } catch (fullErr) {
            console.error("Error loading full user data:", fullErr);
            // Fallback to basic user data
            data.data.forEach(user => {
              const option = document.createElement('option');
              option.value = user.userId;
              option.textContent = `${user.fullName} (${user.email})`;
              select.appendChild(option);
            });
          }
        }
      } catch (err) {
        console.error("Error loading users:", err);
      }
    }

    // Load reservations for selected user
    async function loadReservationsForUser(userId) {
      const lotSelect = document.getElementById("walkInPaymentLotSelect");
      const lotLabel = document.getElementById("walkInPaymentLotLabel");
      const clientInfo = document.getElementById("walkInPaymentClientInfo");

      if (!lotSelect || !userId) {
        lotSelect.style.display = "none";
        lotLabel.style.display = "none";
        clientInfo.style.display = "none";
        return;
      }

      try {
        const res = await fetch(`/stJohnCmsApp/cms.api/getReservationsByUserId.php?userId=${userId}`);
        const data = await res.json();

        if (data.status === 'success' && Array.isArray(data.data)) {
          lotSelect.innerHTML = '<option value="">-- Select Lot --</option>';

          if (data.data.length === 0) {
            lotSelect.innerHTML = '<option value="">-- No lots found for this user --</option>';
            lotSelect.style.display = "block";
            lotLabel.style.display = "block";
            clientInfo.style.display = "none";
            return;
          }

          data.data.forEach(reservation => {
            const option = document.createElement('option');
            option.value = reservation.reservationId;
            option.textContent = reservation.display;
            option.dataset.clientName = reservation.clientName || '';
            option.dataset.lotDisplay = reservation.lotDisplay || '';
            option.dataset.monthlyPayment = reservation.monthlyPayment || '0';
            option.dataset.totalPrice = reservation.totalPrice || '0';
            option.dataset.area = reservation.area || '';
            option.dataset.block = reservation.block || '';
            option.dataset.rowNumber = reservation.rowNumber || '';
            option.dataset.lotNumber = reservation.lotNumber || '';
            lotSelect.appendChild(option);
          });

          lotSelect.style.display = "block";
          lotLabel.style.display = "block";
        } else {
          lotSelect.style.display = "none";
          lotLabel.style.display = "none";
          clientInfo.style.display = "none";
        }
      } catch (err) {
        console.error("Error loading reservations:", err);
        lotSelect.style.display = "none";
        lotLabel.style.display = "none";
        clientInfo.style.display = "none";
      }
    }

    // When user is selected, load their lots
    document.getElementById("walkInPaymentUserSelect")?.addEventListener("change", async (e) => {
      const userId = e.target.value;
      if (userId) {
        await loadReservationsForUser(userId);
        // Reset lot selection and client info
        document.getElementById("walkInPaymentLotSelect").value = "";
        document.getElementById("walkInPaymentClientInfo").style.display = "none";
      } else {
        document.getElementById("walkInPaymentLotSelect").style.display = "none";
        document.getElementById("walkInPaymentLotLabel").style.display = "none";
        document.getElementById("walkInPaymentClientInfo").style.display = "none";
      }
    });

    // When lot is selected, show client info
    document.getElementById("walkInPaymentLotSelect")?.addEventListener("change", async (e) => {
      const selectedOption = e.target.selectedOptions[0];
      const clientInfo = document.getElementById("walkInPaymentClientInfo");

      if (!selectedOption || !selectedOption.value) {
        clientInfo.style.display = "none";
        return;
      }

      const reservationId = selectedOption.value;

      // Get data from option dataset
      const clientName = selectedOption.dataset.clientName || '-';
      const lotDisplay = selectedOption.dataset.lotDisplay || '-';
      const monthlyPayment = parseFloat(selectedOption.dataset.monthlyPayment || 0);
      const totalPrice = parseFloat(selectedOption.dataset.totalPrice || 0);
      const area = selectedOption.dataset.area || 'N/A';
      const block = selectedOption.dataset.block || 'N/A';
      const rowNumber = selectedOption.dataset.rowNumber || 'N/A';
      const lotNumber = selectedOption.dataset.lotNumber || 'N/A';

      // Update basic client info display
      document.getElementById("paymentClientName").textContent = clientName;
      document.getElementById("paymentLotDetails").textContent =
        `Area ${area}, Block ${block}${rowNumber && rowNumber !== 'N/A' ? ', Row ' + rowNumber : ''}${lotNumber && lotNumber !== 'N/A' ? ', Lot ' + lotNumber : ''}`;
      document.getElementById("paymentMonthlyAmount").textContent =
        `₱${monthlyPayment.toLocaleString('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;
      document.getElementById("paymentTotalPrice").textContent =
        `₱${totalPrice.toLocaleString('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;

      // Fetch payment summary (total paid, remaining balance, penalty)
      try {
        const paymentSummaryRes = await fetch(`/stJohnCmsApp/cms.api/getReservationPaymentSummary.php?reservationId=${reservationId}`);
        const paymentSummaryData = await paymentSummaryRes.json();

        if (paymentSummaryData.status === 'success' && paymentSummaryData.data) {
          const summary = paymentSummaryData.data;

          // Display total paid
          document.getElementById("paymentTotalPaid").textContent =
            `₱${summary.totalPaid.toLocaleString('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;

          // Display remaining balance
          document.getElementById("paymentRemainingBalance").textContent =
            `₱${summary.remainingBalance.toLocaleString('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;

          // Display penalty if exists
          const penaltyRow = document.getElementById("paymentPenaltyRow");
          const penaltySpan = document.getElementById("paymentPenalty");
          const penaltyNote = document.getElementById("paymentPenaltyNote");

          if (summary.hasPenalty && summary.penalty > 0) {
            penaltySpan.textContent =
              `₱${summary.penalty.toLocaleString('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;
            penaltyNote.textContent = `(2% per month × ${summary.monthsLate.toFixed(1)} months late)`;
            penaltyRow.style.display = "block";
          } else {
            penaltyRow.style.display = "none";
          }
        } else {
          // Fallback if API fails
          document.getElementById("paymentTotalPaid").textContent = "₱0.00";
          document.getElementById("paymentRemainingBalance").textContent =
            `₱${totalPrice.toLocaleString('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;
          document.getElementById("paymentPenaltyRow").style.display = "none";
        }
      } catch (err) {
        console.error("Error fetching payment summary:", err);
        // Fallback if API fails
        document.getElementById("paymentTotalPaid").textContent = "₱0.00";
        document.getElementById("paymentRemainingBalance").textContent =
          `₱${totalPrice.toLocaleString('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;
        document.getElementById("paymentPenaltyRow").style.display = "none";
      }

      // Update minimum payment
      document.getElementById("walkInPaymentMinAmount").textContent =
        `Minimum: ₱${monthlyPayment.toLocaleString('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 })} (monthly payment)`;
      document.getElementById("walkInPaymentModalAmount").min = monthlyPayment;

      clientInfo.style.display = "block";
    });

    // Payment proof preview
    document.getElementById("walkInPaymentProof")?.addEventListener("change", (e) => {
      const file = e.target.files[0];
      const preview = document.getElementById("paymentProofPreview");
      const previewImg = document.getElementById("paymentProofPreviewImg");

      if (file && file.type.startsWith('image/')) {
        const reader = new FileReader();
        reader.onload = (event) => {
          previewImg.src = event.target.result;
          preview.style.display = "block";
        };
        reader.readAsDataURL(file);
      } else {
        preview.style.display = "none";
      }
    });

    // Submit payment form
    walkInPaymentForm?.addEventListener("submit", async (e) => {
      e.preventDefault();

      const userId = document.getElementById("walkInPaymentUserSelect").value;
      const reservationId = document.getElementById("walkInPaymentLotSelect").value;
      const paymentMethod = document.getElementById("walkInPaymentModalMethod").value;
      const paymentAmountInput = document.getElementById("walkInPaymentModalAmount");
      const paymentAmount = parseFloat(paymentAmountInput?.value || 0);
      const paymentProof = document.getElementById("walkInPaymentProof").files[0];
      const reference = document.getElementById("walkInPaymentReference").value;
      const notes = document.getElementById("walkInPaymentNotes").value;

      // DEBUG: Log the amount being sent
      console.log("🔍 Walk-in Payment Debug:", {
        userId,
        reservationId,
        paymentMethod,
        paymentAmount: paymentAmount,
        paymentAmountRaw: paymentAmountInput?.value,
        reference,
        notesLength: notes?.length || 0
      });

      if (!userId || !reservationId || !paymentMethod || !paymentAmount || !paymentProof || !reference) {
        showTempWarning("Please select an account and lot, and complete all required fields.");
        console.error("❌ Validation failed:", { userId, reservationId, paymentMethod, paymentAmount, hasProof: !!paymentProof, reference });
        return;
      }

      // Validate amount is a valid number
      if (isNaN(paymentAmount) || paymentAmount <= 0) {
        showTempWarning("Please enter a valid payment amount greater than 0.");
        console.error("❌ Invalid payment amount:", paymentAmount);
        return;
      }

      // Get minimum payment
      const minAmount = parseFloat(paymentAmountInput?.min || 0);
      if (paymentAmount < minAmount) {
        showTempWarning(`Payment amount must be at least ₱${minAmount.toLocaleString('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`);
        return;
      }

      const formData = new FormData();
      formData.append('reservation_id', reservationId);
      formData.append('payment_method', paymentMethod);
      formData.append('amount', paymentAmount); // FIX: Ensure we're sending the actual payment amount, not total price
      formData.append('payment_proof', paymentProof);
      formData.append('reference_no', reference);
      formData.append('notes', notes);

      try {
        const response = await fetch('/stJohnCmsApp/cms.api/processWalkInPayment.php', {
          method: 'POST',
          body: formData,
          credentials: 'include'
        });

        // Get response text first (can only be read once)
        const responseText = await response.text();

        // Check if response is OK
        if (!response.ok) {
          console.error('HTTP Error:', response.status, responseText);
          let errorMessage = 'Failed to process payment.';
          try {
            const errorJson = JSON.parse(responseText);
            errorMessage = errorJson.message || errorMessage;
          } catch (e) {
            errorMessage = `Server error (${response.status}). Please try again.`;
          }
          alert(`❌ ${errorMessage}`);
          return;
        }

        // Try to parse JSON response
        let result;
        try {
          result = JSON.parse(responseText);
        } catch (parseError) {
          console.error('JSON Parse Error:', parseError);
          console.error('Response text:', responseText);
          alert('❌ Invalid response from server. Please check console for details.');
          return;
        }

        if (result.status === 'success') {
          alert(`✅ Payment submitted successfully!\n\nPayment ID: ${result.paymentId || 'N/A'}\nAmount: ₱${paymentAmount.toLocaleString('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`);
          walkInPaymentModal.style.display = "none";
          walkInPaymentForm.reset();
          document.getElementById("walkInPaymentClientInfo").style.display = "none";

          // CRITICAL: Reload lots to update map colors after payment
          // Wait a bit for database to commit, then reload
          setTimeout(async () => {
            console.log('🔄 Reloading lots after walk-in payment');
            if (typeof loadLots === 'function') {
              await loadLots(); // This will call updateMap() and refresh colors
            }
            if (typeof refreshLotList === 'function') {
              refreshLotList();
            }

            // Force map refresh
            if (typeof refreshMap === 'function') {
              refreshMap();
            }
            if (window.jsonSource_geo_2) {
              window.jsonSource_geo_2.getFeatures().forEach(f => f.changed());
              window.jsonSource_geo_2.changed();
            }
            if (typeof lyr_geo_2 !== 'undefined' && lyr_geo_2) {
              lyr_geo_2.changed();
            }
          }, 1000);
        } else {
          alert(`❌ Error: ${result.message || 'Failed to process payment'}`);
        }
      } catch (error) {
        console.error('Error submitting payment:', error);
        alert(`❌ Error submitting payment: ${error.message || 'Please try again.'}`);
      }
    });

    // ---- MAINTENANCE MODAL LOGIC ----
    const maintenanceModal = document.getElementById("maintenanceModal");
    const maintenanceForm = document.getElementById("maintenanceForm");

    // Open maintenance modal
    document.getElementById("maintenanceBtn")?.addEventListener("click", () => {
      maintenanceModal.style.display = "flex";
      loadUsersForMaintenance();
      document.getElementById("maintenanceLotSelect").style.display = "none";
      document.getElementById("maintenanceLotLabel").style.display = "none";
      // Reset search input
      if (document.getElementById("maintenanceUserSearch")) {
        document.getElementById("maintenanceUserSearch").value = "";
      }
    });

    // Close maintenance modal
    maintenanceModal.querySelector(".close-button")?.addEventListener("click", () => {
      maintenanceModal.style.display = "none";
      maintenanceForm.reset();
      document.getElementById("maintenanceLotSelect").style.display = "none";
      document.getElementById("maintenanceLotLabel").style.display = "none";
      if (document.getElementById("maintenanceUserSearch")) {
        document.getElementById("maintenanceUserSearch").value = "";
        filterUserDropdown("maintenanceUserSearch", "maintenanceUserSelect");
      }
    });

    document.getElementById("cancelMaintenance")?.addEventListener("click", () => {
      maintenanceModal.style.display = "none";
      maintenanceForm.reset();
      document.getElementById("maintenanceLotSelect").style.display = "none";
      document.getElementById("maintenanceLotLabel").style.display = "none";
      if (document.getElementById("maintenanceUserSearch")) {
        document.getElementById("maintenanceUserSearch").value = "";
        filterUserDropdown("maintenanceUserSearch", "maintenanceUserSelect");
      }
    });

    // Load users for maintenance
    async function loadUsersForMaintenance() {
      const select = document.getElementById("maintenanceUserSelect");
      if (!select) return;

      try {
        const res = await fetch('/stJohnCmsApp/cms.api/get_users.php');
        const data = await res.json();

        if (data.success && Array.isArray(data.data)) {
          select.innerHTML = '<option value="">-- Select Client Account --</option>';
          data.data.forEach(user => {
            const option = document.createElement('option');
            option.value = user.userId;
            option.textContent = `${user.fullName} (${user.email})`;
            select.appendChild(option);
          });
        }
      } catch (err) {
        console.error("Error loading users:", err);
      }
    }

    // When user is selected, load their lots
    document.getElementById("maintenanceUserSelect")?.addEventListener("change", async (e) => {
      const userId = e.target.value;
      if (userId) {
        await loadReservationsForMaintenance(userId);
      } else {
        document.getElementById("maintenanceLotSelect").style.display = "none";
        document.getElementById("maintenanceLotLabel").style.display = "none";
      }
    });

    // Load reservations for maintenance
    async function loadReservationsForMaintenance(userId) {
      const lotSelect = document.getElementById("maintenanceLotSelect");
      const lotLabel = document.getElementById("maintenanceLotLabel");

      if (!lotSelect || !userId) {
        lotSelect.style.display = "none";
        lotLabel.style.display = "none";
        return;
      }

      try {
        const res = await fetch(`/stJohnCmsApp/cms.api/getReservationsByUserId.php?userId=${userId}`);
        const data = await res.json();

        if (data.status === 'success' && Array.isArray(data.data)) {
          lotSelect.innerHTML = '<option value="">-- Select Lot --</option>';

          if (data.data.length === 0) {
            lotSelect.innerHTML = '<option value="">-- No lots found for this user --</option>';
            lotSelect.style.display = "block";
            lotLabel.style.display = "block";
            return;
          }

          data.data.forEach(reservation => {
            const option = document.createElement('option');
            option.value = reservation.reservationId;
            option.textContent = reservation.display;
            option.dataset.area = reservation.area || '';
            option.dataset.block = reservation.block || '';
            option.dataset.rowNumber = reservation.rowNumber || '';
            option.dataset.lotNumber = reservation.lotNumber || '';
            lotSelect.appendChild(option);
          });

          lotSelect.style.display = "block";
          lotLabel.style.display = "block";
        }
      } catch (err) {
        console.error("Error loading reservations:", err);
      }
    }

    // Submit maintenance form
    maintenanceForm?.addEventListener("submit", async (e) => {
      e.preventDefault();

      const userId = document.getElementById("maintenanceUserSelect").value;
      const reservationId = document.getElementById("maintenanceLotSelect").value;
      const serviceType = document.getElementById("maintenanceServiceType").value;
      const requestedDate = document.getElementById("maintenanceRequestedDate").value;
      const notes = document.getElementById("maintenanceNotes").value;

      if (!userId || !reservationId || !serviceType || !requestedDate) {
        showTempWarning("Please complete all required fields.");
        return;
      }

      const selectedLot = document.getElementById("maintenanceLotSelect").selectedOptions[0];
      const area = selectedLot?.dataset.area || '';
      const block = selectedLot?.dataset.block || '';
      const rowNumber = selectedLot?.dataset.rowNumber || '';
      const lotNumber = selectedLot?.dataset.lotNumber || '';

      try {
        const response = await fetch('/stJohnCmsApp/cms.api/createMaintenanceRequest.php', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
          },
          credentials: 'include',
          body: JSON.stringify({
            userId: userId,
            reservationId: reservationId,
            serviceType: serviceType,
            requestedDate: requestedDate,
            notes: notes,
            area: area,
            block: block,
            rowNumber: rowNumber,
            lotNumber: lotNumber
          })
        });

        const result = await response.json();

        if (result.status === 'success' || result.success) {
          alert(`✅ Maintenance request completed successfully!\n\nRequest ID: ${result.requestId || 'N/A'}\nStatus: Completed (Done)`);
          maintenanceModal.style.display = "none";
          maintenanceForm.reset();
          document.getElementById("maintenanceLotSelect").style.display = "none";
          document.getElementById("maintenanceLotLabel").style.display = "none";
        } else {
          alert(`❌ Error: ${result.message || 'Failed to submit maintenance request'}`);
        }
      } catch (error) {
        console.error('Error submitting maintenance request:', error);
        alert('❌ Error submitting maintenance request. Please try again.');
      }
    });

    // ---- EXHUMATION MODAL LOGIC ----
    const exhumationModal = document.getElementById("exhumationModal");
    const exhumationForm = document.getElementById("exhumationForm");

    // Open exhumation modal
    document.getElementById("exhumationBtn")?.addEventListener("click", () => {
      exhumationModal.style.display = "flex";
      loadUsersForExhumation();
      document.getElementById("exhumationLotSelect").style.display = "none";
      document.getElementById("exhumationLotLabel").style.display = "none";
      document.getElementById("exhumationBurialSelect").style.display = "none";
      document.getElementById("exhumationBurialLabel").style.display = "none";
      // Reset search input
      if (document.getElementById("exhumationUserSearch")) {
        document.getElementById("exhumationUserSearch").value = "";
      }
    });

    // Close exhumation modal
    exhumationModal.querySelector(".close-button")?.addEventListener("click", () => {
      exhumationModal.style.display = "none";
      exhumationForm.reset();
      document.getElementById("exhumationLotSelect").style.display = "none";
      document.getElementById("exhumationLotLabel").style.display = "none";
      document.getElementById("exhumationBurialSelect").style.display = "none";
      document.getElementById("exhumationBurialLabel").style.display = "none";
      if (document.getElementById("exhumationUserSearch")) {
        document.getElementById("exhumationUserSearch").value = "";
        filterUserDropdown("exhumationUserSearch", "exhumationUserSelect");
      }
    });

    document.getElementById("cancelExhumation")?.addEventListener("click", () => {
      exhumationModal.style.display = "none";
      exhumationForm.reset();
      document.getElementById("exhumationLotSelect").style.display = "none";
      document.getElementById("exhumationLotLabel").style.display = "none";
      document.getElementById("exhumationBurialSelect").style.display = "none";
      document.getElementById("exhumationBurialLabel").style.display = "none";
      if (document.getElementById("exhumationUserSearch")) {
        document.getElementById("exhumationUserSearch").value = "";
        filterUserDropdown("exhumationUserSearch", "exhumationUserSelect");
      }
    });

    // Load users for exhumation
    async function loadUsersForExhumation() {
      const select = document.getElementById("exhumationUserSelect");
      if (!select) return;

      try {
        const res = await fetch('/stJohnCmsApp/cms.api/get_users.php');
        const data = await res.json();

        if (data.success && Array.isArray(data.data)) {
          select.innerHTML = '<option value="">-- Select Client Account --</option>';
          data.data.forEach(user => {
            const option = document.createElement('option');
            option.value = user.userId;
            option.textContent = `${user.fullName} (${user.email})`;
            select.appendChild(option);
          });
        }
      } catch (err) {
        console.error("Error loading users:", err);
      }
    }

    // When user is selected, load their lots
    document.getElementById("exhumationUserSelect")?.addEventListener("change", async (e) => {
      const userId = e.target.value;
      if (userId) {
        await loadReservationsForExhumation(userId);
        document.getElementById("exhumationBurialSelect").style.display = "none";
        document.getElementById("exhumationBurialLabel").style.display = "none";
      } else {
        document.getElementById("exhumationLotSelect").style.display = "none";
        document.getElementById("exhumationLotLabel").style.display = "none";
        document.getElementById("exhumationBurialSelect").style.display = "none";
        document.getElementById("exhumationBurialLabel").style.display = "none";
      }
    });

    // Load reservations for exhumation
    async function loadReservationsForExhumation(userId) {
      const lotSelect = document.getElementById("exhumationLotSelect");
      const lotLabel = document.getElementById("exhumationLotLabel");

      if (!lotSelect || !userId) {
        lotSelect.style.display = "none";
        lotLabel.style.display = "none";
        return;
      }

      try {
        // Add forExhumation parameter to show only Occupied lots
        const res = await fetch(`/stJohnCmsApp/cms.api/getReservationsByUserId.php?userId=${userId}&forExhumation=true`);
        const data = await res.json();

        if (data.status === 'success' && Array.isArray(data.data)) {
          lotSelect.innerHTML = '<option value="">-- Select Lot --</option>';

          if (data.data.length === 0) {
            lotSelect.innerHTML = '<option value="">-- No occupied lots found for this user --</option>';
            lotSelect.style.display = "block";
            lotLabel.style.display = "block";
            return;
          }

          // Filter to show only Occupied lots (double-check on frontend)
          const occupiedLots = data.data.filter(reservation => {
            const lotStatus = (reservation.lotStatus || '').toLowerCase();
            return lotStatus === 'occupied';
          });

          if (occupiedLots.length === 0) {
            lotSelect.innerHTML = '<option value="">-- No occupied lots found for this user --</option>';
            lotSelect.style.display = "block";
            lotLabel.style.display = "block";
            return;
          }

          occupiedLots.forEach(reservation => {
            const option = document.createElement('option');
            option.value = reservation.reservationId;
            option.textContent = reservation.display;
            option.dataset.lotId = reservation.lotId || '';
            lotSelect.appendChild(option);
          });

          lotSelect.style.display = "block";
          lotLabel.style.display = "block";
        }
      } catch (err) {
        console.error("Error loading reservations:", err);
      }
    }

    // When lot is selected, load burials for that lot
    document.getElementById("exhumationLotSelect")?.addEventListener("change", async (e) => {
      const reservationId = e.target.value;
      if (reservationId) {
        const selectedOption = e.target.selectedOptions[0];
        const lotId = selectedOption?.dataset.lotId || '';
        await loadBurialsForExhumation(lotId, reservationId);
      } else {
        document.getElementById("exhumationBurialSelect").style.display = "none";
        document.getElementById("exhumationBurialLabel").style.display = "none";
      }
    });

    // Load burials for exhumation
    async function loadBurialsForExhumation(lotId, reservationId) {
      const burialSelect = document.getElementById("exhumationBurialSelect");
      const burialLabel = document.getElementById("exhumationBurialLabel");

      if (!burialSelect) return;

      try {
        const res = await fetch(`/stJohnCmsApp/cms.api/getBurialsByLotId.php?lotId=${lotId}&reservationId=${reservationId}`);
        const data = await res.json();

        if (data.status === 'success' && Array.isArray(data.data)) {
          burialSelect.innerHTML = '<option value="">-- Select Burial --</option>';

          if (data.data.length === 0) {
            burialSelect.innerHTML = '<option value="">-- No burials found for this lot --</option>';
            burialSelect.style.display = "block";
            burialLabel.style.display = "block";
            return;
          }

          data.data.forEach(burial => {
            const option = document.createElement('option');
            option.value = burial.burialId;
            option.textContent = `${burial.deceasedName} - ${burial.burialDate || 'N/A'}`;
            burialSelect.appendChild(option);
          });

          burialSelect.style.display = "block";
          burialLabel.style.display = "block";
        }
      } catch (err) {
        console.error("Error loading burials:", err);
        burialSelect.style.display = "none";
        burialLabel.style.display = "none";
      }
    }

    // Submit exhumation form
    exhumationForm?.addEventListener("submit", async (e) => {
      e.preventDefault();

      const burialId = document.getElementById("exhumationBurialSelect").value;
      const exhumationDate = document.getElementById("exhumationDate").value;
      const notes = document.getElementById("exhumationNotes").value;

      if (!burialId || !exhumationDate) {
        showTempWarning("Please complete all required fields.");
        return;
      }

      try {
        const response = await fetch('/stJohnCmsApp/cms.api/processExhumation.php', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
          },
          credentials: 'include',
          body: JSON.stringify({
            burialId: burialId,
            exhumationDate: exhumationDate,
            notes: notes
          })
        });

        const result = await response.json();

        if (result.status === 'success') {
          alert(`✅ Exhumation processed successfully!\n\nThe lot status has been changed to Reserved (Yellow).`);
          exhumationModal.style.display = "none";
          exhumationForm.reset();
          document.getElementById("exhumationLotSelect").style.display = "none";
          document.getElementById("exhumationLotLabel").style.display = "none";
          document.getElementById("exhumationBurialSelect").style.display = "none";
          document.getElementById("exhumationBurialLabel").style.display = "none";

          // Reload lots to update status to Reserved (Yellow) on map
          setTimeout(async () => {
            if (typeof loadLots === 'function') {
              await loadLots();
            }
            if (typeof refreshLotList === 'function') {
              refreshLotList();
            }
            if (typeof refreshMap === 'function') {
              refreshMap();
            }
          }, 500);
        } else {
          alert(`❌ Error: ${result.message || 'Failed to process exhumation'}`);
        }
      } catch (error) {
        console.error('Error processing exhumation:', error);
        alert('❌ Error processing exhumation. Please try again.');
      }
    });

    walkInModal.querySelector(".close-button").addEventListener("click", () => {
      walkInModal.style.display = "none";
    });

    document.addEventListener("DOMContentLoaded", () => {
      const step1 = document.getElementById("walkInFormStep1");
      const step2 = document.getElementById("walkInFormStep2");
      const step3 = document.getElementById("walkInFormStep3");

      const nextToForm2 = document.getElementById("nextToForm2");
      const nextToForm3 = document.getElementById("nextToForm3");
      const backToForm1 = document.getElementById("backToForm1");
      const backToForm2 = document.getElementById("backToForm2");

      const walkInModalTitle = document.getElementById("walkInModalTitle");

      // ✅ Initialize: Set up account type sections on page load
      function initializeAccountTypeSections() {
        const accountType = document.querySelector('input[name="clientAccountType"]:checked')?.value;
        const existingSection = document.getElementById("existingClientSection");
        const newSection = document.getElementById("newClientSection");
        const userSelect = document.getElementById("walkInUserSelect");

        if (accountType === 'existing') {
          if (existingSection) existingSection.style.display = "block";
          if (newSection) newSection.style.display = "none";
          if (userSelect) userSelect.setAttribute("required", "required");

          // Remove required from new client fields
          const newClientFields = newSection?.querySelectorAll("[required]");
          newClientFields?.forEach(field => field.removeAttribute("required"));
        } else if (accountType === 'new') {
          if (existingSection) existingSection.style.display = "none";
          if (newSection) newSection.style.display = "block";
          if (userSelect) userSelect.removeAttribute("required");

          // Ensure new client fields have required
          const newClientFields = newSection?.querySelectorAll("[required]");
          newClientFields?.forEach(field => field.setAttribute("required", "required"));
        }
      }

      // Initialize on page load
      initializeAccountTypeSections();

      // ✅ Handle account type radio button changes
      document.getElementById("existingClientRadio")?.addEventListener("change", () => {
        const existingSection = document.getElementById("existingClientSection");
        const newSection = document.getElementById("newClientSection");
        const userSelect = document.getElementById("walkInUserSelect");

        if (existingSection) existingSection.style.display = "block";
        if (newSection) newSection.style.display = "none";
        if (userSelect) {
          userSelect.setAttribute("required", "required");
          userSelect.value = ""; // Reset selection
        }

        // Remove required from new client fields
        const newClientFields = newSection?.querySelectorAll("[required]");
        newClientFields?.forEach(field => field.removeAttribute("required"));
      });

      document.getElementById("newClientRadio")?.addEventListener("change", () => {
        const existingSection = document.getElementById("existingClientSection");
        const newSection = document.getElementById("newClientSection");
        const userSelect = document.getElementById("walkInUserSelect");

        if (existingSection) existingSection.style.display = "none";
        if (newSection) newSection.style.display = "block";
        if (userSelect) {
          userSelect.removeAttribute("required");
          userSelect.value = ""; // Reset selection
        }

        // Add required to new client fields
        const newClientFields = newSection?.querySelectorAll("[required]");
        newClientFields?.forEach(field => field.setAttribute("required", "required"));
      });

      // ✅ Validation function (fixed)
      function validateForm(form) {
        let valid = true;
        const requiredFields = form.querySelectorAll("[required]");
        const accountType = document.querySelector('input[name="clientAccountType"]:checked')?.value;

        requiredFields.forEach((input) => {
          // Skip readonly fields — they're auto-filled
          if (input.hasAttribute("readonly")) return;

          // Skip hidden fields or fields inside hidden sections
          if (input.offsetParent === null || input.closest('[style*="display: none"]') || input.closest('[style*="display:none"]')) {
            return;
          }

          // If existing client is selected, skip new client account fields
          if (accountType === 'existing') {
            const newClientSection = document.getElementById('newClientSection');
            if (newClientSection && newClientSection.contains(input)) {
              return; // Skip new client fields when existing client is selected
            }
          }

          // If new client is selected, skip existing client fields
          if (accountType === 'new') {
            const existingClientSection = document.getElementById('existingClientSection');
            if (existingClientSection && existingClientSection.contains(input)) {
              return; // Skip existing client fields when new client is selected
            }
          }

          if (input.type === "file") {
            if (!input.files || input.files.length === 0) valid = false;
          } else if (input.tagName === "SELECT") {
            if (!input.value || input.value.trim() === "") valid = false;
          } else if (input.value.trim() === "") {
            valid = false;
          }
        });

        return valid;
      }


      // ✅ STEP 1 → STEP 2
      nextToForm2.addEventListener("click", (e) => {
        e.preventDefault();

        const isValid = validateForm(step1);
        const lotId = document.getElementById("walkInLotId").value.trim();
        const lotType = document.getElementById("walkInType").value.trim();
        const burialDepth = document.getElementById("walkInDepth").value.trim();

        // Check required fields: Lot ID, Type, and Burial Depth
        if (!lotId || !lotType || !burialDepth) {
          showTempWarning("Please fill in all required fields (Lot ID, Type, and Burial Depth) before proceeding.");
          return;
        }

        if (!isValid) {
          showTempWarning("Please fill in all required fields before proceeding.");
          return;
        }

        step1.style.display = "none";
        step2.style.display = "block";
        walkInModalTitle.textContent = "Client Information";
      });

      // ✅ STEP 2 → STEP 3
      nextToForm3.addEventListener("click", (e) => {
        e.preventDefault();

        const accountType = document.querySelector('input[name="clientAccountType"]:checked')?.value;

        // If creating new account, validate password match
        if (accountType === 'new') {
          const initialPassword = document.getElementById("walkInInitialPassword")?.value || "";
          const confirmPassword = document.getElementById("walkInConfirmPassword")?.value || "";

          if (initialPassword !== confirmPassword) {
            showTempWarning("Passwords do not match. Please check and try again.");
            return;
          }
        }

        const isValid = validateForm(step2);
        if (!isValid) {
          showTempWarning("Please complete all required information first.");
          return;
        }

        step2.style.display = "none";
        step3.style.display = "block";
        walkInModalTitle.textContent = "Payment Portal";
      });

      // ✅ BACK BUTTONS
      backToForm1.addEventListener("click", () => showStep(0));
      backToForm2.addEventListener("click", () => showStep(1));
    });

    // 🟩 Populate Available Lots dropdown for Walk-in
    async function populateAvailableLotsDropdown() {
      const dropdown = document.getElementById("availableLotsDropdown");
      if (!dropdown) return;

      dropdown.innerHTML = `<option value="">-- Select Available Lot --</option>`;

      try {
        const res = await fetch("/stJohnCmsApp/cms.api/get_lots.php");
        const text = await res.text();
        const data = JSON.parse(text);

        if (!data.success) throw new Error(data.message || "Failed to load available lots");

        const availableLots = data.data.filter(
          (l) => String(l.status).trim().toLowerCase() === "available"
        );

        availableLots.forEach((lot) => {
          const option = document.createElement("option");
          option.value = lot.lotId;
          option.textContent = `Lot ${lot.lotNumber} - Block ${lot.block}, Area ${lot.area}`;
          option.dataset.block = lot.block || "";
          option.dataset.area = lot.area || "";
          option.dataset.row = lot.rowNumber || "";
          option.dataset.lotNum = lot.lotNumber || "";
          option.dataset.type = lot.lotTypeId || "";
          option.dataset.depth = lot.buryDepth || "";
          dropdown.appendChild(option);
        });
      } catch (err) {
        console.error("Error populating dropdown:", err);
      }
    }

    // 🔄 Auto-fill when dropdown changes
    document.getElementById("availableLotsDropdown")?.addEventListener("change", (e) => {
      const selected = e.target.selectedOptions[0];
      if (!selected || !selected.value) return;

      document.getElementById("walkInLotId").value = selected.value;
      document.getElementById("walkInBlock").value = selected.dataset.block || "";
      document.getElementById("walkInArea").value = selected.dataset.area || "";
      document.getElementById("walkInRow").value = selected.dataset.row || "";
      document.getElementById("walkInLotNum").value = selected.dataset.lotNum || "";
      document.getElementById("walkInType").value = selected.dataset.type || "";
      document.getElementById("walkInDepth").value = selected.dataset.depth || "";
    });

    // ✅ Final Submit (Step 3) - Complete Walk-in Purchase
    document.getElementById("walkInFormStep3").addEventListener("submit", async (e) => {
      e.preventDefault();

      const isValid = validateForm(document.getElementById("walkInFormStep3"));
      if (!isValid) {
        showTempWarning("Please complete all payment fields before submitting.");
        return;
      }

      // Get all form data
      const lotId = document.getElementById("walkInLotId").value;
      const lotTypeId = document.getElementById("walkInType").value;
      const burialDepth = document.getElementById("walkInDepth").value;
      const block = document.getElementById("walkInBlock").value;
      const area = document.getElementById("walkInArea").value;
      const rowNumber = document.getElementById("walkInRow").value;
      const lotNumber = document.getElementById("walkInLotNum").value;

      const accountType = document.querySelector('input[name="clientAccountType"]:checked')?.value;
      const existingUserId = document.getElementById("walkInUserId").value || null;

      // New account fields (only if creating new account)
      const newClientFirstName = document.getElementById("walkInFirstName")?.value || "";
      const newClientLastName = document.getElementById("walkInLastName")?.value || "";
      const newClientEmail = document.getElementById("walkInClientEmail")?.value || "";
      const newClientRole = document.getElementById("walkInUserRole")?.value || "Client";
      const newClientStatus = document.getElementById("walkInAccountStatus")?.value || "Active";
      const newClientPassword = document.getElementById("walkInInitialPassword")?.value || "";

      const clientName = document.getElementById("walkInClientName").value;
      const contact = document.getElementById("walkInClientContact").value;
      const address = document.getElementById("walkInClientAddress").value;
      const validIdFile = document.getElementById("walkInValidID").files[0];
      const notes = document.getElementById("walkInNotes").value;

      const paymentMethod = document.getElementById("walkInPaymentMethod").value;
      const paymentAmount = parseFloat(document.getElementById("walkInPaymentAmount").value);
      const paymentProof = document.getElementById("walkInPaymentImage").files[0];
      const remarks = document.getElementById("walkInRemarks").value;

      // Validate payment amount is at least monthly minimum
      const selectedType = document.getElementById("walkInType").selectedOptions[0];
      const monthlyMin = parseFloat(selectedType?.dataset.monthly || 0);
      if (paymentAmount < monthlyMin) {
        showTempWarning(`Payment amount must be at least ₱${monthlyMin.toLocaleString('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`);
        return;
      }

      // Create FormData for file uploads
      const formData = new FormData();
      formData.append('lotId', lotId);
      formData.append('lotTypeId', lotTypeId);
      formData.append('burialDepth', burialDepth);
      formData.append('block', block);
      formData.append('area', area);
      formData.append('rowNumber', rowNumber);
      formData.append('lotNumber', lotNumber);
      formData.append('accountType', accountType);
      formData.append('existingUserId', existingUserId || '');
      formData.append('newClientFirstName', newClientFirstName);
      formData.append('newClientLastName', newClientLastName);
      formData.append('newClientEmail', newClientEmail);
      formData.append('newClientRole', newClientRole);
      formData.append('newClientStatus', newClientStatus);
      formData.append('newClientPassword', newClientPassword);
      formData.append('clientName', clientName);
      formData.append('contact', contact);
      formData.append('address', address);
      formData.append('notes', notes);
      formData.append('paymentMethod', paymentMethod);
      formData.append('paymentAmount', paymentAmount);
      formData.append('remarks', remarks);
      if (validIdFile) formData.append('validId', validIdFile);
      if (paymentProof) formData.append('paymentProof', paymentProof);

      try {
        const response = await fetch('/stJohnCmsApp/cms.api/createWalkInPurchase.php', {
          method: 'POST',
          body: formData
        });

        const result = await response.json();

        if (result.status === 'success') {
          alert(`✅ Walk-in Purchase completed successfully!\n\nContract #: ${result.contractNumber || 'N/A'}\nReservation ID: ${result.reservationId}`);
          const reservedLotId = result.lotId || document.getElementById("walkInLotId")?.value;
          walkInModal.style.display = "none";
          // Wait for database to commit, then reload lots and force map refresh
          setTimeout(async () => {
            console.log(`🔄 First reload after walk-in purchase for lotId: ${reservedLotId}`);

            if (typeof loadLots === 'function') {
              await loadLots();

              // Also refresh the lot list to show updated status and owner name
              if (typeof refreshLotList === 'function') {
                refreshLotList();
              }

              // Force map refresh by triggering change events on all features
              if (window.jsonSource_geo_2) {
                window.jsonSource_geo_2.getFeatures().forEach(f => {
                  f.changed();
                });
                window.jsonSource_geo_2.changed();
              }
              if (typeof lyr_geo_2 !== 'undefined' && lyr_geo_2) {
                lyr_geo_2.changed();
                // Force re-render
                if (typeof refreshMap === 'function') {
                  refreshMap();
                }
              }

              // If we know the lot ID, force update that specific feature
              if (reservedLotId) {
                setTimeout(() => {
                  const src = window.jsonSource_geo_2;
                  if (src) {
                    const feature = src.getFeatures().find(f => {
                      const id = f.get('lotId') || f.get('id') || f.get('LotID');
                      return String(id) === String(reservedLotId);
                    });
                    if (feature) {
                      const lot = (window.adminLots || []).find(l => String(l.lotId) === String(reservedLotId));
                      console.log(`🔍 Looking for lot ${reservedLotId} in lots array:`, lot);

                      if (lot && typeof normalizeStatus === 'function' && typeof colors !== 'undefined') {
                        const status = normalizeStatus(lot.status);
                        const color = colors[status] || 'rgba(180,180,180,0.6)';
                        const ownerName = lot.ownerName || lot.clientName || lot.userFullName || '';

                        // CRITICAL: Preserve existing text style - don't change lot number
                        const existingProps = feature.getProperties();
                        const currentStyle = feature.getStyle();
                        const existingTextStyle = currentStyle ? currentStyle.getText() : null;
                        let existingText = existingTextStyle ? existingTextStyle.getText() : '';

                        // If no existing text, try to extract lot number from feature properties
                        // NEVER use lotId as display text - only use lotNumber
                        if (!existingText || existingText.trim() === '') {
                          const featureLotNumber = existingProps.lotNumber || existingProps.LotNumber || '';
                          if (featureLotNumber) {
                            existingText = `Lot ${featureLotNumber}`;
                          } else if (lot.lotNumber) {
                            existingText = `Lot ${lot.lotNumber}`;
                          } else {
                            existingText = ''; // Don't use lotId!
                          }
                        } else {
                          // Extract lot number from existing text (e.g., "Lot 44" -> "44")
                          const match = existingText.match(/Lot\s+(\d+)/i);
                          if (match && match[1]) {
                            const extractedLotNumber = match[1];
                            // Safety check: ensure we're not using lotId as lotNumber
                            if (String(extractedLotNumber) !== String(reservedLotId) && String(extractedLotNumber) !== String(existingProps.lotId)) {
                              existingText = `Lot ${extractedLotNumber}`;
                            } else {
                              // Bad - text contains lotId, try to use lotNumber from props or DB
                              const featureLotNumber = existingProps.lotNumber || lot.lotNumber || '';
                              if (featureLotNumber) {
                                existingText = `Lot ${featureLotNumber}`;
                              } else {
                                existingText = ''; // Don't show lotId
                              }
                            }
                          }
                        }

                        console.log(`🎨 Updating lot ${reservedLotId} to YELLOW (Reserved). Preserving existing text: "${existingText}"`);
                        console.log(`🎨 Color to apply: ${color}, Status: ${status}, OwnerName: ${ownerName}`);

                        // ONLY update status, userId, and ownerName - preserve everything else
                        feature.setProperties({
                          ...existingProps, // Keep ALL existing properties (lotId, lotNumber, etc.)
                          status: status, // Only update status
                          'Lot Status': status,
                          Status: status, // Also set Status (capitalized) for popup
                          userId: lot.userId || '', // Only update userId
                          ownerName: ownerName, // Only update ownerName - CRITICAL for popup display
                          lotNumber: existingProps.lotNumber || lot.lotNumber || '', // Preserve lotNumber
                          // DO NOT touch lotId - it stays as it is
                        });

                        // Preserve existing text style EXACTLY - don't change the lot number display
                        const newStyle = new ol.style.Style({
                          stroke: new ol.style.Stroke({ color: '#333', width: 2 }),
                          fill: new ol.style.Fill({ color: color }), // This makes it YELLOW
                          text: new ol.style.Text({
                            text: existingText, // Use preserved/extracted lot number text
                            font: '12px Calibri,sans-serif',
                            fill: new ol.style.Fill({ color: '#000' }),
                            stroke: new ol.style.Stroke({ color: '#fff', width: 2 }),
                          }),
                        });

                        feature.setStyle(newStyle);
                        feature.changed();

                        // CRITICAL: Ensure layer style function is disabled to prevent override
                        if (typeof lyr_geo_2 !== 'undefined' && lyr_geo_2) {
                          lyr_geo_2.setStyle(null); // Disable layer-level style function
                        }

                        // Force layer refresh multiple times to ensure update
                        if (typeof lyr_geo_2 !== 'undefined' && lyr_geo_2) {
                          lyr_geo_2.changed();
                          setTimeout(() => {
                            lyr_geo_2.changed();
                            // Double-check layer style is disabled
                            if (typeof lyr_geo_2 !== 'undefined' && lyr_geo_2) {
                              lyr_geo_2.setStyle(null);
                            }
                          }, 100);
                        }
                        if (typeof refreshMap === 'function') {
                          refreshMap();
                          setTimeout(() => {
                            refreshMap();
                          }, 100);
                        }

                        // Verify the style was applied
                        const appliedStyle = feature.getStyle();
                        const appliedFill = appliedStyle ? appliedStyle.getFill() : null;
                        const appliedColor = appliedFill ? appliedFill.getColor() : 'N/A';
                        console.log(`✅ Force updated lot ${reservedLotId}: status="${status}", color="${color}", ownerName="${ownerName}"`);
                        console.log(`✅ Applied color on feature: ${appliedColor}`);
                        console.log(`✅ Feature properties after update:`, feature.getProperties());
                        console.log(`✅ ownerName in feature: "${feature.get('ownerName')}"`);
                      } else {
                        console.warn(`❌ Lot ${reservedLotId} not found in lots array after first reload`);
                      }
                    } else {
                      console.warn(`❌ Feature for lot ${reservedLotId} not found on map`);
                    }
                  }
                }, 500); // Increased delay to ensure loadLots() completes
              }

              // Second reload attempt after longer delay to ensure database is fully committed
              setTimeout(async () => {
                console.log(`🔄 Second reload attempt after walk-in purchase for lotId: ${reservedLotId}`);
                if (typeof loadLots === 'function') {
                  await loadLots();
                  if (typeof refreshLotList === 'function') {
                    refreshLotList();
                  }

                  // Force map refresh again
                  if (window.jsonSource_geo_2) {
                    window.jsonSource_geo_2.getFeatures().forEach(f => {
                      f.changed();
                    });
                    window.jsonSource_geo_2.changed();
                  }
                  if (typeof lyr_geo_2 !== 'undefined' && lyr_geo_2) {
                    lyr_geo_2.changed();
                    if (typeof refreshMap === 'function') {
                      refreshMap();
                    }
                  }
                }
              }, 2000); // Second reload after 2 more seconds (total 3 seconds)
            }
          }, 1000); // First reload after 1 second
        } else {
          alert(`❌ Error: ${result.message || 'Failed to process walk-in purchase'}`);
        }
      } catch (error) {
        console.error('Error submitting walk-in purchase:', error);
        alert('❌ Error submitting walk-in purchase. Please try again.');
      }
    });
  </script>
  <script>
    // Make user role available to JS
    const CURRENT_ROLE = "<?php echo htmlspecialchars($userRole); ?>";
  </script>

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
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.16.105/pdf.min.js"></script>
  <script src="./adminCemeteryMap.js"></script>

</body>

</html>

</html>