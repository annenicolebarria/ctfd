<?php
// Database configuration - InfinityFree Hosting
$host = 'sql302.infinityfree.com';
$dbname = 'if0_40435585_canteen_db';
$username = 'if0_40435585';
$password = ''; // ⚠️ Fill in your vPanel password here

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>