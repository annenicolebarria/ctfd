<?php
require_once __DIR__ . '/config/database.php';

$database = new Database();
$conn = $database->getConnection();

$error = '';
$success = '';
$showModal = false;
$modalMsg = '';
$modalType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstName = trim($_POST['first_name'] ?? '');
    $lastName = trim($_POST['last_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $studentId = trim($_POST['student_id'] ?? '');
    $contactNumber = trim($_POST['contact_number'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$firstName || !$lastName || !$email || !$studentId || !$contactNumber || !$password) {
        $error = 'All fields are required.';
        $showModal = true;
        $modalMsg = $error;
        $modalType = 'danger';
    } else {
        // Check if email or student ID already exists
        $checkSql = "SELECT user_id FROM users WHERE email = :email OR student_id = :student_id";
        $checkStmt = $conn->prepare($checkSql);
        $checkStmt->execute([':email' => $email, ':student_id' => $studentId]);
        if ($checkStmt->fetch()) {
            $error = 'A user with this email or student ID already exists.';
            $showModal = true;
            $modalMsg = $error;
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
            $success = 'Student account created successfully!';
            $showModal = true;
            $modalMsg = $success;
            $modalType = 'success';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Student Account</title>
    <link rel="stylesheet" href="assets/css/custom.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0"><i class="fas fa-user-plus"></i> Create Student Account</h4>
                    </div>
                    <div class="card-body">
                        <!-- Modal Popup for Success/Error -->
                        <?php if ($showModal): ?>
                        <div class="modal fade" id="msgModal" tabindex="-1" role="dialog" aria-labelledby="msgModalLabel" aria-hidden="true">
                          <div class="modal-dialog modal-dialog-centered" role="document">
                            <div class="modal-content">
                              <div class="modal-header bg-<?php echo $modalType; ?> text-white">
                                <h5 class="modal-title" id="msgModalLabel">
                                  <?php if ($modalType === 'success'): ?>
                                    <i class="fas fa-check-circle"></i> Success
                                  <?php else: ?>
                                    <i class="fas fa-exclamation-circle"></i> Error
                                  <?php endif; ?>
                                </h5>
                                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                                  <span aria-hidden="true">&times;</span>
                                </button>
                              </div>
                              <div class="modal-body text-center">
                                <?php echo $modalMsg; ?>
                              </div>
                              <div class="modal-footer">
                                <button type="button" class="btn btn-<?php echo $modalType; ?>" data-dismiss="modal">OK</button>
                              </div>
                            </div>
                          </div>
                        </div>
                        <script>
                        $(document).ready(function() {
                            $('#msgModal').modal('show');
                        });
                        </script>
                        <?php endif; ?>
                        <form method="POST" action="">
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
                            <button type="submit" class="btn btn-success btn-block">Create Account</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
