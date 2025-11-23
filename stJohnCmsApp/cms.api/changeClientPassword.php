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
    
    $currentPassword = $data['currentPassword'] ?? '';
    $newPassword = $data['newPassword'] ?? '';
    $confirmPassword = $data['confirmPassword'] ?? '';
    
    // Validate required fields
    if (empty($currentPassword) || empty($newPassword) || empty($confirmPassword)) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'All password fields are required.']);
        exit;
    }
    
    // Validate password match
    if ($newPassword !== $confirmPassword) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'New password and confirm password do not match.']);
        exit;
    }
    
    // Validate password length
    if (strlen($newPassword) < 6) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'New password must be at least 6 characters long.']);
        exit;
    }
    
    // Get current password from database
    $getUser = $conn->prepare("SELECT password FROM user WHERE userId = ?");
    $getUser->bind_param("i", $userId);
    $getUser->execute();
    $userResult = $getUser->get_result();
    
    if ($userResult->num_rows === 0) {
        $getUser->close();
        http_response_code(404);
        echo json_encode(['status' => 'error', 'message' => 'User not found.']);
        exit;
    }
    
    $user = $userResult->fetch_assoc();
    $getUser->close();
    
    // Verify current password
    if (!password_verify($currentPassword, $user['password'])) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'Current password is incorrect.']);
        exit;
    }
    
    // Check if new password is same as current
    if (password_verify($newPassword, $user['password'])) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'New password must be different from current password.']);
        exit;
    }
    
    // Hash new password
    $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
    
    // Update password
    $updateStmt = $conn->prepare("UPDATE user SET password = ?, updatedAt = NOW() WHERE userId = ?");
    $updateStmt->bind_param("si", $hashedPassword, $userId);
    
    if ($updateStmt->execute()) {
        echo json_encode([
            'status' => 'success',
            'message' => 'Password changed successfully.'
        ]);
    } else {
        throw new Exception('Failed to update password: ' . $updateStmt->error);
    }
    
    $updateStmt->close();
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}

$conn->close();
?>

