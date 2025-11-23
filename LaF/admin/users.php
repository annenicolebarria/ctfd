<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';

requireLogin();
requireRole('admin');

$database = new Database();
$conn = $database->getConnection();
$user = getCurrentUser();

$pageTitle = 'Manage Users';

// Get all users
try {
    $sql = "SELECT * FROM users ORDER BY created_at DESC";
    $stmt = $conn->query($sql);
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $users = [];
    error_log("Error fetching users: " . $e->getMessage());
}

include 'includes/header.php';
?>

<!-- Content Wrapper -->
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1><i class="fas fa-users"></i> Manage Users</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                        <li class="breadcrumb-item active">Manage Users</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header d-flex align-items-center">
                    <h3 class="card-title mb-0">All Users</h3>
                    <div class="ml-auto">
                        <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#createUserModal">
                            <i class="fas fa-user-plus"></i> Create User
                        </button>
                    </div>
                <!-- Create User Modal -->
                <div class="modal fade" id="createUserModal" tabindex="-1" role="dialog" aria-labelledby="createUserModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered" role="document">
                        <div class="modal-content">
                            <form method="POST" action="">
                                <div class="modal-header bg-primary text-white">
                                    <h5 class="modal-title" id="createUserModalLabel"><i class="fas fa-user-plus"></i> Create Student Account</h5>
                                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <div class="form-group">
                                        <label>First Name</label>
                                        <input type="text" name="first_name" class="form-control" required>
                                    </div>
                                    <div class="form-group">
                                        <label>Last Name</label>
                                        <input type="text" name="last_name" class="form-control" required>
                                    </div>
                                    <div class="form-group">
                                        <label>Email</label>
                                        <input type="email" name="email" class="form-control" required>
                                    </div>
                                    <div class="form-group">
                                        <label>Student ID</label>
                                        <input type="text" name="student_id" class="form-control" required>
                                    </div>
                                    <div class="form-group">
                                        <label>Contact Number</label>
                                        <input type="text" name="contact_number" class="form-control" required>
                                    </div>
                                    <div class="form-group">
                                        <label>Password</label>
                                        <input type="password" name="password" class="form-control" required>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                    <button type="submit" class="btn btn-success">Create Account</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <?php
                // Handle create student account form submission from modal
                if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['first_name'], $_POST['last_name'], $_POST['email'], $_POST['student_id'], $_POST['contact_number'], $_POST['password'])) {
                    $firstName = trim($_POST['first_name']);
                    $lastName = trim($_POST['last_name']);
                    $email = trim($_POST['email']);
                    $studentId = trim($_POST['student_id']);
                    $contactNumber = trim($_POST['contact_number']);
                    $password = $_POST['password'];
                    $modalMsg = '';
                    $modalType = '';
                    if (!$firstName || !$lastName || !$email || !$studentId || !$contactNumber || !$password) {
                        $modalMsg = 'All fields are required.';
                        $modalType = 'danger';
                    } else {
                        $checkSql = "SELECT user_id FROM users WHERE email = :email OR student_id = :student_id";
                        $checkStmt = $conn->prepare($checkSql);
                        $checkStmt->execute([':email' => $email, ':student_id' => $studentId]);
                        if ($checkStmt->fetch()) {
                            $modalMsg = 'A user with this email or student ID already exists.';
                            $modalType = 'danger';
                        } else {
                            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                            $sql = "INSERT INTO users (first_name, last_name, email, student_id, contact_number, role, password, is_active) VALUES (:first_name, :last_name, :email, :student_id, :contact_number, 'student', :password, 1)";
                            $stmt = $conn->prepare($sql);
                            $stmt->execute([
                                ':first_name' => $firstName,
                                ':last_name' => $lastName,
                                ':email' => $email,
                                ':student_id' => $studentId,
                                ':contact_number' => $contactNumber,
                                ':password' => $hashedPassword
                            ]);
                            $modalMsg = 'Student account created successfully!';
                            $modalType = 'success';
                        }
                    }
                    echo '<div class="modal fade" id="msgModal" tabindex="-1" role="dialog" aria-labelledby="msgModalLabel" aria-hidden="true">';
                    echo '  <div class="modal-dialog modal-dialog-centered" role="document">';
                    echo '    <div class="modal-content">';
                    echo '      <div class="modal-header bg-' . $modalType . ' text-white">';
                    echo '        <h5 class="modal-title" id="msgModalLabel">';
                    echo $modalType === 'success' ? '<i class="fas fa-check-circle"></i> Success' : '<i class="fas fa-exclamation-circle"></i> Error';
                    echo '        </h5>';
                    echo '        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">';
                    echo '          <span aria-hidden="true">&times;</span>';
                    echo '        </button>';
                    echo '      </div>';
                    echo '      <div class="modal-body text-center">' . $modalMsg . '</div>';
                    echo '      <div class="modal-footer">';
                    echo '        <button type="button" class="btn btn-' . $modalType . '" data-dismiss="modal">OK</button>';
                    echo '      </div>';
                    echo '    </div>';
                    echo '  </div>';
                    echo '</div>';
                    echo '<script>$(document).ready(function() { $("#msgModal").modal("show"); });</script>';
                }
                ?>
                </div>
                <div class="card-body">
                    <table id="usersTable" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Student ID</th>
                                <th>Contact</th>
                                <th>Department</th>
                                <th>Status</th>
                                <th>Registered</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($users as $u): ?>
                                <tr>
                                    <td><?php echo $u['user_id']; ?></td>
                                    <td><?php echo htmlspecialchars($u['first_name'] . ' ' . $u['last_name']); ?></td>
                                    <td><?php echo htmlspecialchars($u['email']); ?></td>
                                    <td>
                                        <span
                                            class="badge badge-<?php echo $u['role'] == 'admin' ? 'danger' : 'primary'; ?>">
                                            <?php echo ucfirst($u['role']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo htmlspecialchars($u['student_id'] ?? 'N/A'); ?></td>
                                    <td><?php echo htmlspecialchars($u['contact_number'] ?? 'N/A'); ?></td>
                                    <td><?php echo htmlspecialchars($u['department'] ?? 'N/A'); ?></td>
                                    <td>
                                        <span class="badge badge-<?php echo $u['is_active'] ? 'success' : 'secondary'; ?>">
                                            <?php echo $u['is_active'] ? 'Active' : 'Inactive'; ?>
                                        </span>
                                    </td>
                                    <td><?php echo date('M d, Y', strtotime($u['created_at'])); ?></td>
                                    <td>
                                        <button class="btn btn-sm btn-info"
                                            onclick="viewUser(<?php echo $u['user_id']; ?>)">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button
                                            class="btn btn-sm btn-<?php echo $u['is_active'] ? 'warning' : 'success'; ?>"
                                            onclick="toggleStatus(<?php echo $u['user_id']; ?>, <?php echo $u['is_active'] ? 0 : 1; ?>)">
                                            <i class="fas fa-<?php echo $u['is_active'] ? 'ban' : 'check'; ?>"></i>
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</div>

<?php include 'includes/footer.php'; ?>

<script>
    $(document).ready(function () {
        $('#usersTable').DataTable({
            "responsive": true,
            "lengthChange": true,
            "autoWidth": false,
            "buttons": ["copy", "csv", "excel", "pdf", "print"]
        }).buttons().container().appendTo('#usersTable_wrapper .col-md-6:eq(0)');
    });

    function viewUser(id) {
        alert('View user details: ' + id);
    }

    function toggleStatus(id, status) {
        const action = status ? 'activate' : 'deactivate';
        if (confirm(`Are you sure you want to ${action} this user?`)) {
            $.ajax({
                url: 'api/toggle-user-status.php',
                type: 'POST',
                data: { id: id, status: status },
                dataType: 'json',
                success: function (response) {
                    if (response.success) {
                        location.reload();
                    } else {
                        alert('Error: ' + response.message);
                    }
                }
            });
        }
    }
</script>