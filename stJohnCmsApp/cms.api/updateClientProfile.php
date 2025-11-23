<?php
session_start();
header('Content-Type: application/json');
require_once __DIR__ . '/db_connect.php';
require_once __DIR__ . '/auth_helper.php';

// Check authentication
if (!isAuthenticated()) {
    http_response_code(401);
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized. Please log in.']);
    exit;
}

$userId = getCurrentUserId();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Method not allowed.']);
    exit;
}

try {
    $data = json_decode(file_get_contents('php://input'), true);
    
    $firstName = trim($data['firstName'] ?? '');
    $lastName = trim($data['lastName'] ?? '');
    $email = trim($data['email'] ?? '');
    $contactNumber = trim($data['contactNumber'] ?? '');
    
    // Validate required fields
    if (empty($firstName) || empty($lastName) || empty($email)) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'First name, last name, and email are required.']);
        exit;
    }
    
    // Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'Invalid email format.']);
        exit;
    }
    
    // Check if email is already taken by another user
    $checkEmail = $conn->prepare("SELECT userId FROM user WHERE email = ? AND userId != ?");
    $checkEmail->bind_param("si", $email, $userId);
    $checkEmail->execute();
    $emailResult = $checkEmail->get_result();
    
    if ($emailResult->num_rows > 0) {
        $checkEmail->close();
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'Email is already taken by another account.']);
        exit;
    }
    $checkEmail->close();
    
    // Update user profile
    $sql = "UPDATE user 
            SET firstName = ?, 
                lastName = ?, 
                email = ?, 
                contactNumber = ?,
                updatedAt = NOW()
            WHERE userId = ?";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssi", $firstName, $lastName, $email, $contactNumber, $userId);
    
    if ($stmt->execute()) {
        // Update session fullName if it exists
        if (isset($_SESSION['fullName'])) {
            $_SESSION['fullName'] = $firstName . ' ' . $lastName;
        }
        
        echo json_encode([
            'status' => 'success',
            'message' => 'Profile updated successfully.',
            'data' => [
                'firstName' => $firstName,
                'lastName' => $lastName,
                'email' => $email,
                'contactNumber' => $contactNumber
            ]
        ]);
    } else {
        throw new Exception('Failed to update profile: ' . $stmt->error);
    }
    
    $stmt->close();
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}

$conn->close();
?>

