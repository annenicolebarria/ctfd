<?php
require_once 'db_connect.php';
require_once 'auth_helper.php';

session_start();
$_SESSION['user_id'] = 1;
$_SESSION['is_authenticated'] = true;
$_SESSION['role'] = 'Admin';
$_SESSION['name'] = 'System Admin';

// Try logging a test entry
logActivity('TEST_LOG', ['test' => 'This is a manual log entry']);

echo "✅ LogActivity test executed. Check phpMyAdmin > audit_logs table.";
?>