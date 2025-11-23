<?php
require_once __DIR__ . '/config/database.php';

$database = new Database();
$conn = $database->getConnection();

// Faculty account details
$email = 'faculty@plmun.edu.ph';
$password = 'faculty123';
$firstName = 'Faculty';
$lastName = 'User';
$role = 'faculty';
$contactNumber = '09123456789';
$department = 'Computer Science';

try {
    // Check if account already exists
    $checkSql = "SELECT user_id FROM users WHERE email = :email";
    $checkStmt = $conn->prepare($checkSql);
    $checkStmt->execute([':email' => $email]);

    if ($checkStmt->fetch()) {
        echo "Faculty account already exists!\n";
        echo "Email: $email\n";
        echo "Password: $password\n";
    } else {
        // Hash password
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // Insert faculty user
        $sql = "INSERT INTO users (first_name, last_name, email, contact_number, department, role, password, is_active) 
                VALUES (:first_name, :last_name, :email, :contact_number, :department, :role, :password, 1)";

        $stmt = $conn->prepare($sql);
        $stmt->execute([
            ':first_name' => $firstName,
            ':last_name' => $lastName,
            ':email' => $email,
            ':contact_number' => $contactNumber,
            ':department' => $department,
            ':role' => $role,
            ':password' => $hashedPassword
        ]);

        echo "Faculty account created successfully!\n";
        echo "Email: $email\n";
        echo "Password: $password\n";
        echo "Role: $role\n";
    }
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>