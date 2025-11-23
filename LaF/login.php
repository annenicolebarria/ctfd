<?php
require_once 'config/config.php';
require_once 'config/database.php';
require_once 'includes/session.php';
require_once 'includes/functions.php';

// Redirect if already logged in
if (isLoggedIn()) {
    $role = $_SESSION['role'];
    if ($role === 'admin') {
        redirect(SITE_URL . 'admin/dashboard.php');
    } else {
        redirect(SITE_URL . 'user/dashboard.php');
    }
}

$error = '';
$success = '';

// Check for timeout parameter
if (isset($_GET['timeout']) && $_GET['timeout'] == 1) {
    $error = 'Your session has expired. Please login again.';
}

// Check for logout parameter
if (isset($_GET['logout']) && $_GET['logout'] == 1) {
    $success = 'You have been successfully logged out.';
}

// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitizeInput($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $error = 'Please enter both email and password';
    } else {
        $database = new Database();
        $conn = $database->getConnection();

        try {
            $sql = "SELECT * FROM users WHERE email = :email AND is_active = 1";
            $stmt = $conn->prepare($sql);
            $stmt->execute([':email' => $email]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user && password_verify($password, $user['password'])) {
                // Set session variables
                $_SESSION['user_id'] = $user['user_id'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['full_name'] = $user['first_name'] . ' ' . $user['last_name'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['last_activity'] = time();

                // Update last login (no last_login column, skip this)
                // $updateSql = "UPDATE users SET last_login = NOW() WHERE user_id = :id";
                // $updateStmt = $conn->prepare($updateSql);
                // $updateStmt->execute([':id' => $user['user_id']]);

                // Log audit
                logAudit($conn, $user['user_id'], 'login', 'users', $user['user_id'], 'User logged in successfully');

                // Redirect based on role
                if ($user['role'] === 'admin') {
                    redirect(SITE_URL . 'admin/dashboard.php');
                } else {
                    redirect(SITE_URL . 'user/dashboard.php');
                }
            } else {
                $error = 'Invalid email or password';

                // Log failed attempt if user exists
                if ($user) {
                    logAudit($conn, $user['user_id'], 'login_failed', 'users', $user['user_id'], 'Failed login attempt');
                }
            }
        } catch (PDOException $e) {
            $error = 'An error occurred. Please try again.';
            error_log("Login error: " . $e->getMessage());
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
        }

        .page-wrapper {
            width: 100%;
            max-width: 500px;
        }

        .login-container {
            max-width: 500px;
            margin: 0 auto;
        }

        .back-home {
            text-align: center;
            margin-bottom: 30px;
        }

        .back-home a {
            color: white;
            text-decoration: none;
            font-size: 16px;
            transition: all 0.3s;
        }

        .back-home a:hover {
            color: #10b981;
        }

        .login-card {
            background: white;
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        .login-card h2 {
            color: #1e3a8a;
            font-weight: 700;
            font-size: 2rem;
            margin-bottom: 30px;
            text-align: center;
        }

        .login-tabs {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-bottom: 30px;
        }

        .tab-btn {
            padding: 15px 40px;
            border: 2px solid #e5e7eb;
            background: white;
            border-radius: 10px;
            font-weight: 600;
            font-size: 15px;
            cursor: pointer;
            transition: all 0.3s;
            color: #6b7280;
        }

        .tab-btn:hover {
            border-color: #3b82f6;
            color: #3b82f6;
        }

        .tab-btn.active {
            background: #1e3a8a;
            color: white;
            border-color: #1e3a8a;
        }

        .tab-btn.admin.active {
            background: #dc2626;
            border-color: #dc2626;
        }

        .tab-content {
            display: none;
        }

        .tab-content.active {
            display: block;
        }

        .form-group label {
            font-weight: 600;
            color: #374151;
            margin-bottom: 8px;
        }

        .form-control {
            border-radius: 8px;
            padding: 12px 15px;
            border: 1px solid #d1d5db;
            font-size: 15px;
        }

        .form-control:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .btn-login {
            background-color: #1e3a8a;
            color: white;
            padding: 12px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 16px;
            border: none;
            width: 100%;
            transition: all 0.3s;
        }

        .btn-login:hover {
            background-color: #1e40af;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(30, 58, 138, 0.4);
        }

        .btn-login.admin-btn {
            background-color: #dc2626;
        }

        .btn-login.admin-btn:hover {
            background-color: #b91c1c;
            box-shadow: 0 4px 12px rgba(220, 38, 38, 0.4);
        }

        .forgot-link {
            text-align: center;
            margin-top: 15px;
        }

        .forgot-link a {
            color: #3b82f6;
            text-decoration: none;
        }

        .forgot-link a:hover {
            text-decoration: underline;
        }

        .alert {
            border-radius: 8px;
            padding: 12px 15px;
            margin-bottom: 20px;
        }
    </style>
</head>

<body>

    <div class="page-wrapper">
        <div class="back-home">
            <a href="index.php"><i class="fas fa-arrow-left"></i> Back to Home</a>
        </div>

        <div class="login-container">

            <div class="login-card">
                <h2>Login</h2>

                <!-- Tabs -->
                <div class="login-tabs">
                    <button class="tab-btn active" onclick="switchTab('student')">
                        <i class="fas fa-user-graduate"></i> Student/Faculty
                    </button>
                    <button class="tab-btn admin" onclick="switchTab('admin')">
                        <i class="fas fa-user-shield"></i> Admin
                    </button>
                </div>

                <?php if ($error): ?>
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                    </div>
                <?php endif; ?>

                <?php if ($success): ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i> <?php echo $success; ?>
                    </div>
                <?php endif; ?>

                <!-- Student/Faculty Form -->
                <div id="student-form" class="tab-content active">
                    <form method="POST" action="">
                        <div class="form-group">
                            <label><i class="fas fa-envelope"></i> University Email</label>
                            <input type="email" class="form-control" name="email" placeholder="your.email@plmun.edu.ph"
                                required>
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-lock"></i> Password</label>
                            <input type="password" class="form-control" name="password"
                                placeholder="Enter your password" required>
                        </div>
                        <button type="submit" class="btn btn-login">
                            <i class="fas fa-sign-in-alt"></i> Login
                        </button>
                        <div class="forgot-link">
                            <a href="#">Forgot password?</a>
                        </div>
                    </form>
                </div>

                <!-- Admin Form -->
                <div id="admin-form" class="tab-content">
                    <form method="POST" action="">
                        <input type="hidden" name="admin_login" value="1">
                        <div class="form-group">
                            <label><i class="fas fa-envelope"></i> Admin Email</label>
                            <input type="email" class="form-control" name="email" placeholder="admin@plmun.edu.ph"
                                required>
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-lock"></i> Password</label>
                            <input type="password" class="form-control" name="password"
                                placeholder="Enter admin password" required>
                        </div>
                        <button type="submit" class="btn btn-login admin-btn">
                            <i class="fas fa-sign-in-alt"></i> Admin Login
                        </button>
                        <div class="forgot-link">
                            <a href="#">Forgot password?</a>
                        </div>
                    </form>
                </div>

            </div>

        </div> <!-- close page-wrapper -->

    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function switchTab(tab) {
            // Remove active class from all tabs
            document.querySelectorAll('.tab-btn').forEach(btn => {
                btn.classList.remove('active');
            });

            // Hide all tab contents
            document.querySelectorAll('.tab-content').forEach(content => {
                content.classList.remove('active');
            });

            // Activate selected tab
            if (tab === 'student') {
                document.querySelector('.tab-btn:not(.admin)').classList.add('active');
                document.getElementById('student-form').classList.add('active');
            } else {
                document.querySelector('.tab-btn.admin').classList.add('active');
                document.getElementById('admin-form').classList.add('active');
            }
        }
    </script>
</body>

</html>