<?php
require_once 'config.php';

// Set these to your desired admin username and new password
$username = 'admin';
$new_password = 'admin';

// Hash the new password
$hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

// Update the password for the admin user
$stmt = $conn->prepare("UPDATE users SET password = ? WHERE username = ?");
$stmt->bind_param('ss', $hashed_password, $username);
if ($stmt->execute()) {
    echo "Admin password reset successful.";
} else {
    echo "Failed to reset admin password.";
}
?>