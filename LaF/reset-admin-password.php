<?php
require_once 'config/database.php';

$database = new Database();
$conn = $database->getConnection();

$password = 'password123';
$hash = password_hash($password, PASSWORD_DEFAULT);

$sql = "UPDATE users SET password = :password WHERE email = 'admin@plmun.edu.ph'";
$stmt = $conn->prepare($sql);
$stmt->execute([':password' => $hash]);

echo "Admin password has been reset to: password123\n";
echo "Password hash: $hash\n";
echo "Rows affected: " . $stmt->rowCount() . "\n";
?>