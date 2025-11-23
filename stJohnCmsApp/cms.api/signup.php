<?php
include("db_connect.php");

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

// Disable public account creation - only admin/secretary can create accounts
http_response_code(403);
echo json_encode(["status" => "error", "message" => "Account creation is disabled. Please contact administrator."]);
exit;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $firstName = trim($_POST['firstName'] ?? '');
    $lastName = trim($_POST['lastName'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $contactNumber = trim($_POST['contactNumber'] ?? '');
    $password = $_POST['password'] ?? '';
    $emergencyContactName = trim($_POST['emergencyContactName'] ?? '');
    $emergencyContactNumber = trim($_POST['emergencyContactNumber'] ?? '');
    $role = "Client";

    if (empty($firstName) || empty($lastName) || empty($email) || empty($contactNumber) || empty($password) || empty($emergencyContactName) || empty($emergencyContactNumber)) {
        http_response_code(400);
        echo json_encode(["status" => "error", "message" => "All fields are required"]);
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        http_response_code(400);
        echo json_encode(["status" => "error", "message" => "Invalid email format"]);
        exit;
    }

    if (strlen($password) < 8) {
        http_response_code(400);
        echo json_encode(["status" => "error", "message" => "Password must be at least 8 characters long"]);
        exit;
    }

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $checkEmailStmt = $conn->prepare("SELECT userId FROM user WHERE email = ?");
    $checkEmailStmt->bind_param("s", $email);
    $checkEmailStmt->execute();
    $result = $checkEmailStmt->get_result();

    if ($result->num_rows > 0) {
        http_response_code(409);
        echo json_encode(["status" => "error", "message" => "Email address already exists"]);
        $checkEmailStmt->close();
        exit;
    }
    $checkEmailStmt->close();

    $insertStmt = $conn->prepare("INSERT INTO user (firstName, lastName, email, contactNumber, password, role, status, emergencyContactName, emergencyContactNumber) VALUES (?, ?, ?, ?, ?, ?, 'Active', ?, ?)");
    $insertStmt->bind_param("ssssssss", $firstName, $lastName, $email, $contactNumber, $hashedPassword, $role, $emergencyContactName, $emergencyContactNumber);

    if ($insertStmt->execute()) {
        http_response_code(201);
        echo json_encode(["status" => "success", "message" => "Account created successfully! You will be redirected to the login page."]);
    } else {
        http_response_code(500);
        echo json_encode(["status" => "error", "message" => "Registration failed. Please try again."]);
    }

    $insertStmt->close();
} else {
    http_response_code(405);
    echo json_encode(["status" => "error", "message" => "Method not allowed"]);
}

$conn->close();
?>