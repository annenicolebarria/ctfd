<?php
session_start();
include("../phpscripts/database-connection.php");
include("../phpscripts/check-login.php");
$user_data = check_login($con);
$userName = $user_data['f_name'] . " " . $user_data['l_name'];
$userEmail = $user_data['email'];
?>

<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>QuickServe</title>
  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  <!-- DatTables -->
  <link rel="stylesheet" href="https://cdn.datatables.net/2.3.4/css/dataTables.dataTables.css" />
  <link rel="stylesheet" href="../assets/css/styles.css">
</head>

<body>
  <main class="secAdmin">
    <aside class="secAdmin__sidebar">
      <div class="secAdmin__brand">
        <img src="../assets/images/logo.png" alt="STI Logo" class="secAdmin__logo">
      </div>
      <h2 class="secAdmin__title">Admin Panel</h2>
      <nav class="secAdmin__menu">
        <a href="dashboard" class="secAdmin__menuItem">
          <i class="fa-solid fa-table-cells-large secAdmin__icon secAdmin__icon--teal"></i>
          <span>Dashboard</span>
        </a>
        <a href="employees" class="secAdmin__menuItem is-active">
          <i class="fa-solid fa-user-circle secAdmin__icon secAdmin__icon--teal"></i>
          <span>Employee Accounts</span>
        </a>
        <a href="history" class="secAdmin__menuItem">
          <i class="fa-solid fa-clock-rotate-left secAdmin__icon secAdmin__icon--blue"></i>
          <span>Ticket History</span>
        </a>
        <a href="archives" class="secAdmin__menuItem">
          <i class="fa-solid fa-box-archive secAdmin__icon secAdmin__icon--blue"></i>
          <span>Archive Accounts</span>
        </a>
      </nav>
      <div class="secAdmin__spacer"></div>
      <button type="button" class="btn btn-info secAdmin__profile" data-name="<?php echo $userName; ?>"
        data-email="<?php echo $userEmail; ?>">
        <i class="fa-solid fa-user secAdmin__icon text-dark"></i>
        <span>Profile</span>
      </button>
      <a href="../phpscripts/logout" class="btn btn-danger secAdmin__logout">
        <i class="fa-solid fa-right-from-bracket"></i>
        <span>Logout</span>
      </a>
    </aside>
    <section class="secAdmin__container">
      <div class="d-flex align-items-center justify-content-between">
        <h2 class="secAdmin__pageTitle">STI Employees</h2>
        <button type="button" class="btn btn-primary d-flex align-items-center gap-2" data-bs-toggle="modal"
          data-bs-target="#modalAddEmployee">
          <i class="fa-solid fa-plus"></i>
          <span>Add New Employee</span>
        </button>
      </div>
      <div class="secAdmin__table">
        <table id="employeesTable" class="display" style="width: 100%;">
          <thead>
            <tr>
              <th>Username</th>
              <th>Position</th>
              <th>Email</th>
              <th>First Name</th>
              <th>Last Name</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody></tbody>
        </table>
      </div>
    </section>
  </main>
  <?php include("../includes/modal-changePassword.php"); ?>
  <!-- Modal Add Employee -->
  <div class="modal fade" id="modalAddEmployee" tabindex="-1" aria-labelledby="modalAddEmployee" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header border-0">
          <h1 class="modal-title fs-5">Add STI Employee</h1>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="row mb-3">
            <div class="col">
              <div class="form-floating">
                <input type="text" class="form-control" id="fName" placeholder="First Name" autocomplete="off">
                <label for="fName">First Name</label>
              </div>
            </div>
          </div>
          <div class="row mb-3">
            <div class="col">
              <div class="form-floating">
                <input type="text" class="form-control" id="lName" placeholder="Last Name" autocomplete="off">
                <label for="lName">Last Name</label>
              </div>
            </div>
          </div>
          <div class="row mb-3">
            <div class="col">
              <div class="form-floating">
                <input type="email" class="form-control" id="email" placeholder="name@example.com" autocomplete="off">
                <label for="email">Email address</label>
              </div>
            </div>
          </div>
          <div class="row mb-3">
            <div class="col">
              <div class="form-floating">
                <input type="text" class="form-control" id="username" placeholder="Username" autocomplete="off">
                <label for="username">Username</label>
              </div>
            </div>
          </div>
          <div class="row mb-3">
            <div class="col">
              <div class="form-floating">
                <input type="text" class="form-control" id="position" placeholder="Position" autocomplete="off">
                <label for="position">Position</label>
              </div>
            </div>
          </div>
          <div class="row mb-3">
            <div class="col">
              <div class="form-floating">
                <input type="password" class="form-control" id="password" placeholder="Password">
                <label for="password">Password</label>
              </div>
            </div>
          </div>
          <div class="row mb-3">
            <div class="col">
              <div class="secRegistration__button">
                <button class="btn btn-primary btn-add-employee w-100 mb-3" type="button">Add Employee</button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- Modal Edit Employee -->
  <div class="modal fade" id="modalEditEmployee" tabindex="-1" aria-labelledby="modalEditEmployee" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header border-0">
          <h1 class="modal-title fs-5">Edit Employee</h1>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="row mb-3">
            <div class="col">
              <div class="form-floating">
                <input type="text" class="form-control form-fName" placeholder="First Name" autocomplete="off">
                <label for="fName">First Name</label>
              </div>
            </div>
          </div>
          <div class="row mb-3">
            <div class="col">
              <div class="form-floating">
                <input type="text" class="form-control form-lName" placeholder="Last Name" autocomplete="off">
                <label for="lName">Last Name</label>
              </div>
            </div>
          </div>
          <div class="row mb-3">
            <div class="col">
              <div class="form-floating">
                <input type="email" class="form-control form-email" placeholder="name@example.com" autocomplete="off">
                <label for="email">Email address</label>
              </div>
            </div>
          </div>
          <div class="row mb-3">
            <div class="col">
              <div class="form-floating">
                <input type="text" class="form-control form-username" placeholder="Username" autocomplete="off">
                <label for="username">Username</label>
              </div>
            </div>
          </div>
          <div class="row mb-3">
            <div class="col">
              <div class="form-floating">
                <input type="text" class="form-control form-position" placeholder="Position" autocomplete="off">
                <label for="position">Position</label>
              </div>
            </div>
          </div>
          <div class="row mb-3">
            <div class="col">
              <div class="form-floating">
                <input type="password" class="form-control form-password" placeholder="Password">
                <label for="password">Password</label>
              </div>
            </div>
          </div>
          <div class="row mb-3">
            <div class="col">
              <div class="secRegistration__button">
                <button class="btn btn-primary btn-update-employee w-100 mb-3" type="button">Update Information</button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- Modal Edit Confirmation -->
  <div class="modal fade" id="modalEditConfirmation" tabindex="-1" aria-labelledby="modalEditConfirmation"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header border-0">
          <h1 class="modal-title fs-5">Confirm Action</h1>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="row mb-3">
            <div class="col">
              Are you sure you want to update the information of employee <span class="employee-username"></span>?
            </div>
          </div>
          <div class="d-flex align-items-center justify-content-center gap-2">
            <button type="button" class="btn btn-success btn-sm w-25 btn-yes">Yes</button>
            <button type="button" class="btn btn-secondary btn-sm w-25" data-bs-dismiss="modal"
              aria-label="Close">No</button>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- Modal Delete Confirmation -->
  <div class="modal fade" id="modalDeleteConfirmation" tabindex="-1" aria-labelledby="modalDeleteConfirmation"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header border-0">
          <h1 class="modal-title fs-5">Confirm Action</h1>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="row mb-3">
            <div class="col">
              Are you sure you want to delete employee <span class="employee-username"></span> permanently?
            </div>
          </div>
          <div class="d-flex align-items-center justify-content-center gap-2">
            <button type="button" class="btn btn-success btn-sm w-25 btn-yes">Yes</button>
            <button type="button" class="btn btn-secondary btn-sm w-25" data-bs-dismiss="modal"
              aria-label="Close">No</button>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- JQuery -->
  <script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4="
    crossorigin="anonymous"></script>
  <!-- Bootstrap -->
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
    integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
    crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js"
    integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y"
    crossorigin="anonymous"></script>
  <!-- DataTables -->
  <script src="https://cdn.datatables.net/2.3.4/js/dataTables.js"></script>
  <!-- FontAwesome -->
  <script src="https://kit.fontawesome.com/26afe9fd6c.js" crossorigin="anonymous"></script>
  <script src="../assets/js/admin/employees.js"></script>
  <script src="../assets/js/admin/profile.js"></script>
</body>

</html>