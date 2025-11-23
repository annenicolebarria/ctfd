<?php
require_once 'config/database.php';

$database = new Database();
$conn = $database->getConnection();

// Create test student account
$email = 'student@student.plmun.edu.ph';
$password = 'student123';
$hash = password_hash($password, PASSWORD_DEFAULT);

$sql = "INSERT INTO users (email, password, first_name, last_name, role, student_id, contact_number, is_active) 
        VALUES (:email, :password, 'Test', 'Student', 'student', '2021-12345', '09123456789', 1)
        ON DUPLICATE KEY UPDATE password = :password";
$stmt = $conn->prepare($sql);
$stmt->execute([':email' => $email, ':password' => $hash]);

echo "Test student account created!\n";
echo "Email: student@student.plmun.edu.ph\n";
echo "Password: student123\n";
?>