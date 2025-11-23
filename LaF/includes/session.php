<?php
/**
 * Session Management
 * PLMUN Intelligent Lost and Found Platform
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/config.php';

// Session timeout check
if (isset($_SESSION['LAST_ACTIVITY']) && (time() - $_SESSION['LAST_ACTIVITY'] > SESSION_TIMEOUT)) {
    session_unset();
    session_destroy();
    header("Location: " . SITE_URL . "login.php?timeout=1");
    exit();
}

$_SESSION['LAST_ACTIVITY'] = time();

// Check if user is logged in
function isLoggedIn()
{
    return isset($_SESSION['user_id']) && isset($_SESSION['email']);
}

// Check if user has specific role
function hasRole($role)
{
    if (!isLoggedIn()) {
        return false;
    }

    if (is_array($role)) {
        return in_array($_SESSION['role'], $role);
    }

    return $_SESSION['role'] === $role;
}

// Require login - redirect if not authenticated
function requireLogin()
{
    if (!isLoggedIn()) {
        header("Location: " . SITE_URL . "login.php");
        exit();
    }
}

// Require specific role
function requireRole($role)
{
    requireLogin();

    if (!hasRole($role)) {
        header("Location: " . SITE_URL . "unauthorized.php");
        exit();
    }
}

// Get current user ID
function getCurrentUserId()
{
    return $_SESSION['user_id'] ?? null;
}

// Get current user info
function getCurrentUser()
{
    return [
        'user_id' => $_SESSION['user_id'] ?? null,
        'email' => $_SESSION['email'] ?? null,
        'first_name' => $_SESSION['first_name'] ?? null,
        'last_name' => $_SESSION['last_name'] ?? null,
        'role' => $_SESSION['role'] ?? null,
        'profile_image' => $_SESSION['profile_image'] ?? null
    ];
}

// Set user session after login
function setUserSession($user)
{
    $_SESSION['user_id'] = $user['user_id'];
    $_SESSION['email'] = $user['email'];
    $_SESSION['first_name'] = $user['first_name'];
    $_SESSION['last_name'] = $user['last_name'];
    $_SESSION['role'] = $user['role'];
    $_SESSION['profile_image'] = $user['profile_image'];
    $_SESSION['LAST_ACTIVITY'] = time();
}

// Clear session on logout
function clearSession()
{
    session_unset();
    session_destroy();
}
?>