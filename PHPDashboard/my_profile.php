<?php
require_once 'config.php';
requireLogin();

$user = getCurrentUser();

// Handle Basic Info Update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_basic'])) {
    $full_name = trim($_POST['full_name'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $errors = [];
    if ($full_name === '' || $username === '') {
        $errors[] = 'Full name and username are required.';
    }
    // Check if username is taken by another user
    $stmt = $conn->prepare('SELECT id FROM users WHERE username = ? AND id != ?');
    $stmt->bind_param('si', $username, $user['id']);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
        $errors[] = 'Username is already taken.';
    }
    $stmt->close();
    if (empty($errors)) {
        $stmt = $conn->prepare('UPDATE users SET full_name = ?, username = ? WHERE id = ?');
        $stmt->bind_param('ssi', $full_name, $username, $user['id']);
        $stmt->execute();
        $stmt->close();
        // Update session username if needed
        $_SESSION['username'] = $username;
        // Refresh user data
        $user = getCurrentUser();
        $success_basic = 'Profile updated successfully!';
    }
}

// Handle Password Change
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_password'])) {
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $errors = [];
    if ($new_password === '' || $confirm_password === '') {
        $errors[] = 'Both password fields are required.';
    } elseif ($new_password !== $confirm_password) {
        $errors[] = 'Passwords do not match.';
    } elseif (strlen($new_password) < 6) {
        $errors[] = 'Password must be at least 6 characters.';
    }
    if (empty($errors)) {
        $hashed = password_hash($new_password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare('UPDATE users SET password = ? WHERE id = ?');
        $stmt->bind_param('si', $hashed, $user['id']);
        $stmt->execute();
        $stmt->close();
        $success_password = 'Password changed successfully!';
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - School Store</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .profile-close-btn {
            position: absolute;
            top: 18px;
            right: 24px;
            background: none;
            border: none;
            font-size: 1.7rem;
            color: #bbb;
            cursor: pointer;
            z-index: 10;
            transition: color 0.2s;
        }

        .profile-close-btn:hover {
            color: #e74c3c;
        }

        .profile-main {
            max-width: 1400px;
            margin: 3rem auto;
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 4px 24px rgba(0, 0, 0, 0.10);
            padding: 3.5rem 3.5rem 2.5rem 3.5rem;
        }

        .profile-header {
            display: flex;
            flex-direction: column;
            align-items: center;
            margin-bottom: 2.5rem;
        }

        .profile-avatar {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: #eaeaea;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.2rem;
            font-size: 3.5rem;
            color: #bbb;
            overflow: hidden;
            position: relative;
        }

        .profile-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 50%;
        }

        .change-photo-form {
            display: flex;
            flex-direction: column;
            align-items: center;
            margin-bottom: 1.2rem;
        }

        .change-photo-form input[type="file"] {
            margin-bottom: 0.5rem;
        }

        .change-photo-form button {
            background: var(--primary-color);
            color: #fff;
            border: none;
            border-radius: 6px;
            padding: 0.4rem 1.2rem;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            margin-top: 0.2rem;
        }

        .change-photo-form button:hover {
            background: var(--primary-dark);
        }

        .profile-header h2 {
            font-size: 2.1rem;
            font-weight: 700;
            margin: 0;
        }

        .profile-header .username {
            color: #888;
            font-size: 1.1rem;
            margin-bottom: 0.5rem;
        }

        .profile-columns {
            display: flex;
            gap: 3.5rem;
            flex-wrap: wrap;
            justify-content: center;
        }

        .profile-section {
            background: #f8f9fa;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
            padding: 2.5rem 2.5rem 2rem 2.5rem;
            min-width: 380px;
            flex: 1 1 420px;
            max-width: 520px;
        }

        .profile-section h3 {
            font-size: 1.2rem;
            font-weight: 700;
            margin-bottom: 1.2rem;
            color: var(--primary-color);
        }

        .profile-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 1.5rem;
        }

        .profile-table td {
            padding: 0.7rem 0.5rem;
            border-bottom: 1px solid #e0e0e0;
            font-size: 1.05rem;
        }

        .profile-table td:first-child {
            font-weight: 600;
            color: #444;
            width: 120px;
        }

        .profile-form label {
            font-weight: 600;
            margin-bottom: 0.3rem;
            display: block;
        }

        .profile-form input[type="email"],
        .profile-form input[type="password"],
        .profile-form input[type="text"] {
            width: 100%;
            padding: 0.5rem 0.7rem;
            border-radius: 6px;
            border: 1px solid #ccc;
            margin-bottom: 1.1rem;
            font-size: 1rem;
        }

        .profile-form button {
            background: var(--primary-color);
            color: #fff;
            border: none;
            border-radius: 6px;
            padding: 0.6rem 1.5rem;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            margin-top: 0.5rem;
        }

        .profile-form button:hover {
            background: var(--primary-dark);
        }
    </style>
</head>

<body>
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-brand">
                <h1>My Profile</h1>
            </div>
        </div>
    </nav>
    <div class="profile-main" style="position:relative;">
        <button class="profile-close-btn" title="Close" onclick="window.location.href='index.php'">&times;</button>
        <div class="profile-header">
            <div class="profile-avatar">
                <svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" fill="#bbb" viewBox="0 0 24 24">
                    <circle cx="12" cy="8" r="5" />
                    <path d="M12 14c-5.523 0-10 2.239-10 5v3h20v-3c0-2.761-4.477-5-10-5z" />
                </svg>
            </div>
            <h2><?php echo htmlspecialchars($user['full_name']); ?></h2>
            <div class="username"><?php echo htmlspecialchars($user['username']); ?></div>
        </div>
        <div class="profile-columns">
            <div class="profile-section">
                <h3>Basic Information</h3>
                <?php if (!empty($errors) && isset($_POST['save_basic'])): ?>
                    <div style="color:#e74c3c; margin-bottom:1rem; font-weight:600;">
                        <?php foreach ($errors as $err)
                            echo htmlspecialchars($err) . '<br>'; ?>
                    </div>
                <?php endif; ?>
                <?php if (!empty($success_basic)): ?>
                    <div id="success-basic" style="color:#27ae60; margin-bottom:1rem; font-weight:600;">
                        <?php echo htmlspecialchars($success_basic); ?>
                    </div>
                <?php endif; ?>
                <form class="profile-form" method="post" action="#">
                    <table class="profile-table">
                        <tr>
                            <td><label for="full_name">Full Name</label></td>
                            <td><input type="text" id="full_name" name="full_name"
                                    value="<?php echo htmlspecialchars($user['full_name']); ?>" required></td>
                        </tr>
                        <tr>
                            <td><label for="username">Username</label></td>
                            <td><input type="text" id="username" name="username"
                                    value="<?php echo htmlspecialchars($user['username']); ?>" required></td>
                        </tr>
                    </table>
                    <button type="submit" name="save_basic">Save Changes</button>
                </form>
            </div>
            <div class="profile-section">
                <h3>Change Password</h3>
                <?php if (!empty($errors) && isset($_POST['change_password'])): ?>
                    <div style="color:#e74c3c; margin-bottom:1rem; font-weight:600;">
                        <?php foreach ($errors as $err)
                            echo htmlspecialchars($err) . '<br>'; ?>
                    </div>
                <?php endif; ?>
                <?php if (!empty($success_password)): ?>
                    <div id="success-password" style="color:#27ae60; margin-bottom:1rem; font-weight:600;">
                        <?php echo htmlspecialchars($success_password); ?>
                    </div>
                <?php endif; ?>
                <form class="profile-form" method="post" action="#">
                    <table class="profile-table">
                        <tr>
                            <td><label for="new_password">New Password</label></td>
                            <td style="position:relative;">
                                <span style="position:relative; display:block;">
                                    <input type="password" id="new_password" name="new_password"
                                        placeholder="Enter new password"
                                        style="padding-right:2.2rem; width:100%; box-sizing:border-box;">
                                    <button type="button" onclick="togglePassword('new_password', this)" tabindex="-1"
                                        style="position:absolute; right:8px; top:32%; transform:translateY(-50%); background:none; border:none; cursor:pointer; padding:0; margin:0; display:flex; align-items:center; height:100%;">
                                        <svg id="eye_new_password" xmlns="http://www.w3.org/2000/svg" width="20"
                                            height="20" fill="#888" viewBox="0 0 24 24">
                                            <path
                                                d="M12 5c-7 0-11 7-11 7s4 7 11 7 11-7 11-7-4-7-11-7zm0 12c-2.761 0-5-2.239-5-5s2.239-5 5-5 5 2.239 5 5-2.239 5-5 5zm0-8c-1.654 0-3 1.346-3 3s1.346 3 3 3 3-1.346 3-3-1.346-3-3-3z" />
                                        </svg>
                                    </button>
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <td><label for="confirm_password">Confirm Password</label></td>
                            <td style="position:relative;">
                                <span style="position:relative; display:block;">
                                    <input type="password" id="confirm_password" name="confirm_password"
                                        placeholder="Confirm new password"
                                        style="padding-right:2.2rem; width:100%; box-sizing:border-box;">
                                    <button type="button" onclick="togglePassword('confirm_password', this)"
                                        tabindex="-1"
                                        style="position:absolute; right:8px; top:32%; transform:translateY(-50%); background:none; border:none; cursor:pointer; padding:0; margin:0; display:flex; align-items:center; height:100%;">
                                        <svg id="eye_confirm_password" xmlns="http://www.w3.org/2000/svg" width="20"
                                            height="20" fill="#888" viewBox="0 0 24 24">
                                            <path
                                                d="M12 5c-7 0-11 7-11 7s4 7 11 7 11-7 11-7-4-7-11-7zm0 12c-2.761 0-5-2.239-5-5s2.239-5 5-5 5 2.239 5 5-2.239 5-5 5zm0-8c-1.654 0-3 1.346-3 3s1.346 3 3 3 3-1.346 3-3-1.346-3-3-3z" />
                                        </svg>
                                    </button>
                                </span>
                            </td>
                        </tr>
                    </table>
                    <button type="submit" name="change_password">Change Password</button>
                </form>
            </div>
        </div>
</body>

</html>
<script>
    // Auto-hide success messages after 2 seconds
    setTimeout(function () {
        var sb = document.getElementById('success-basic');
        if (sb) sb.style.display = 'none';
        var sp = document.getElementById('success-password');
        if (sp) sp.style.display = 'none';
    }, 2000);
    // Toggle password visibility
    function togglePassword(fieldId, btn) {
        var input = document.getElementById(fieldId);
        if (!input) return;
        if (input.type === 'password') {
            input.type = 'text';
            btn.querySelector('svg').style.fill = '#4a90e2';
        } else {
            input.type = 'password';
            btn.querySelector('svg').style.fill = '#888';
        }
    }
</script>