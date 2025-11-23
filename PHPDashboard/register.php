<?php
require_once 'config.php';

$error = '';
$success = '';

// Handle registration
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register'])) {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $full_name = trim($_POST['full_name']);

    // Validation
    if (empty($username) || empty($email) || empty($password) || empty($full_name)) {
        $error = "Please fill in all fields.";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters long.";
    } else {
        // Check if username or email already exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $error = "Username or email already exists.";
        } else {
            // Insert new user
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (username, email, password, full_name) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $username, $email, $hashed_password, $full_name);

            if ($stmt->execute()) {
                $success = "Registration successful! You can now login.";
            } else {
                $error = "Registration failed. Please try again.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - School Dashboard</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
</head>

<body>
    <div class="auth-container">
        <div class="auth-box">
            <h1>School Dashboard</h1>
            <h2>Register</h2>


            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <!-- Registration Success Modal -->
            <div id="successModal" class="modal" style="display:none;">
                <div class="modal-content">
                    <h3>Registration Completed!</h3>
                    <p class="centered-message">You can now log in to your account.</p>
                </div>
            </div>

            <?php if ($success): ?>
                <script>
                    window.addEventListener('DOMContentLoaded', function () {
                        var modal = document.getElementById('successModal');
                        modal.style.display = 'flex';
                        setTimeout(function () {
                            modal.style.display = 'none';
                            window.location.href = 'login.php';
                        }, 1800);
                    });
                </script>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label for="full_name">Full Name</label>
                    <input type="text" id="full_name" name="full_name" required>
                </div>

                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" required>
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" required>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <div style="position:relative;">
                        <input type="password" id="password" name="password" required minlength="6"
                            style="padding-right:2.2rem;">
                        <span class="toggle-password" toggle="#password"
                            style="position:absolute;top:50%;right:0.7rem;transform:translateY(-50%);cursor:pointer;">
                            <i class="fa-solid fa-eye"></i>
                        </span>
                    </div>

                    <div class="form-group">
                        <label for="confirm_password">Confirm Password</label>
                        <div style="position:relative;">
                            <input type="password" id="confirm_password" name="confirm_password" required
                                style="padding-right:2.2rem;">
                            <span class="toggle-password" toggle="#confirm_password"
                                style="position:absolute;top:50%;right:0.7rem;transform:translateY(-50%);cursor:pointer;">
                                <i class="fa-solid fa-eye"></i>
                            </span>
                        </div>

                        <button type="submit" name="register" class="btn btn-primary">Register</button>
            </form>
            <script>
                document.querySelectorAll('.toggle-password').forEach(function (el) {
                    el.addEventListener('click', function () {
                        var input = document.querySelector(this.getAttribute('toggle'));
                        if (input.type === 'password') {
                            input.type = 'text';
                            this.querySelector('i').classList.remove('fa-eye');
                            this.querySelector('i').classList.add('fa-eye-slash');
                        } else {
                            input.type = 'password';
                            this.querySelector('i').classList.remove('fa-eye-slash');
                            this.querySelector('i').classList.add('fa-eye');
                        }
                    });
                });
            </script>

            <p class="auth-link">Already have an account? <a href="login.php">Login here</a></p>
        </div>
    </div>

    <style>
        .modal {
            position: fixed;
            z-index: 9999;
            left: 50%;
            top: 50%;
            transform: translate(-50%, -50%);
            background: rgba(44, 62, 80, 0.45);
            pointer-events: all;
            width: 100vw;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .modal-content {
            background: #fff;
            padding: 2rem 2.5rem;
            border-radius: 16px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.18);
            text-align: center;
            min-width: 260px;
            max-width: 90vw;
            margin: 0 auto;
        }

        .modal-content {
            background: #fff;
            padding: 2rem 2.5rem;
            border-radius: 16px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.18);
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .centered-message {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            height: 100%;
            margin: 0;
        }