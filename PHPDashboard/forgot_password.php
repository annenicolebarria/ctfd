<?php
require_once 'config.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    if (empty($email)) {
        $error = 'Please enter your email address.';
    } else {
        $stmt = $conn->prepare('SELECT id FROM users WHERE email = ?');
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            $token = bin2hex(random_bytes(32));
            $expires = date('Y-m-d H:i:s', strtotime('+1 hour'));
            $stmt = $conn->prepare('INSERT INTO password_resets (user_id, token, expires_at) VALUES (?, ?, ?)');
            $stmt->bind_param('iss', $user['id'], $token, $expires);
            $stmt->execute();
            // Send email using Gmail SMTP
            require_once 'send_gmail.php';
            $reset_link = 'http://' . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']) . '/reset_password.php?token=' . $token;
            $subject = 'Password Reset Request';
            $message = "Click the following link to reset your password: $reset_link\nThis link will expire in 1 hour.";
            if (send_gmail($email, $subject, $message)) {
                $success = 'A password reset link has been sent to your email.';
            } else {
                $error = 'Failed to send email. Please try again later.';
            }
        } else {
            $error = 'No account found with that email address.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <div class="auth-container">
        <div class="auth-box">
            <h2>Forgot Password</h2>
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            <?php if ($success): ?>
                <div class="alert alert-success" id="success-message"><?php echo htmlspecialchars($success); ?></div>
                <script>
                    setTimeout(function () {
                        var msg = document.getElementById('success-message');
                        if (msg) { msg.style.display = 'none'; }
                        window.location.href = 'login.php';
                    }, 2000);
                </script>
            <?php endif; ?>
            <form method="POST" action="">
                <div class="form-group">
                    <label for="email">Enter your email address</label>
                    <input type="email" id="email" name="email" required>
                </div>
                <button type="submit" class="btn btn-primary">Send Reset Link</button>
            </form>
            <p class="auth-link"><a href="login.php">Back to Login</a></p>
        </div>
    </div>
</body>

</html>