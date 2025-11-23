<?php
// For security, you may want to restrict this to localhost only
if ($_SERVER['REMOTE_ADDR'] !== '127.0.0.1' && $_SERVER['REMOTE_ADDR'] !== '::1') {
    die("Access denied");
}

// Change "admin123" to whatever password you want to hash
$plain = "admin";
$hash = password_hash($plain, PASSWORD_DEFAULT);
echo $hash;
?>