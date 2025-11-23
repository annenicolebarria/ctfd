<?php
header('Content-Type: application/json');

// enable error output (temporary para makita error kung meron)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/db_connect.php';

// get fields
$name = isset($_POST['user_name']) ? trim($_POST['user_name']) : '';
$email = isset($_POST['user_email']) ? trim($_POST['user_email']) : '';
$message = isset($_POST['user_message']) ? trim($_POST['user_message']) : '';

if ($name === '' || $email === '' || $message === '') {
    echo json_encode(['success' => false, 'error' => 'Missing fields']);
    exit;
}

// Start transaction
$conn->begin_transaction();

try {
    // 1. Insert into contact_messages table
    $stmt = $conn->prepare("
        INSERT INTO contact_messages (user_name, user_email, user_message)
        VALUES (?, ?, ?)
    ");
    
    if (!$stmt) {
        throw new Exception("Error preparing contact_messages statement: " . $conn->error);
    }
    
    $stmt->bind_param("sss", $name, $email, $message);
    
    if (!$stmt->execute()) {
        throw new Exception("Error inserting contact_messages: " . $stmt->error);
    }
    
    $contactMessageId = $conn->insert_id;
    $stmt->close();
    
    // 2. Insert into appointments table as email message
    // Check if appointments table has the required columns
    $checkColumns = $conn->query("SHOW COLUMNS FROM appointments LIKE 'clientEmail'");
    $hasClientEmail = $checkColumns && $checkColumns->num_rows > 0;
    
    // Get today's date and current time as default
    $today = date('Y-m-d');
    $currentTime = date('H:i:s');
    
    if ($hasClientEmail) {
        // If appointments table has clientEmail column
        $stmt2 = $conn->prepare("
            INSERT INTO appointments (
                clientName, clientEmail, clientAddress, clientContactNumber,
                dateRequested, time, purpose, status, createdAt
            ) VALUES (?, ?, ?, ?, ?, ?, ?, 'pending', NOW())
        ");
        
        $address = ''; // No address from contact form
        $phone = ''; // No phone from contact form
        $purpose = "Email Message: " . substr($message, 0, 100); // First 100 chars as purpose
        
        if (!$stmt2) {
            throw new Exception("Error preparing appointments statement: " . $conn->error);
        }
        
        $stmt2->bind_param("sssssss", $name, $email, $address, $phone, $today, $currentTime, $purpose);
    } else {
        // If appointments table doesn't have clientEmail column (fallback)
        $stmt2 = $conn->prepare("
            INSERT INTO appointments (
                clientName, clientAddress, clientContactNumber,
                dateRequested, time, purpose, status, createdAt
            ) VALUES (?, ?, ?, ?, ?, ?, 'pending', NOW())
        ");
        
        $address = $email; // Use email as address
        $phone = ''; // No phone from contact form
        $purpose = "Email Message: " . substr($message, 0, 100); // First 100 chars as purpose
        
        if (!$stmt2) {
            throw new Exception("Error preparing appointments statement: " . $conn->error);
        }
        
        $stmt2->bind_param("ssssss", $name, $address, $phone, $today, $currentTime, $purpose);
    }
    
    if (!$stmt2->execute()) {
        throw new Exception("Error inserting appointments: " . $stmt2->error);
    }
    
    $appointmentId = $conn->insert_id;
    $stmt2->close();
    
    // Commit transaction
    $conn->commit();
    
    echo json_encode(['success' => true, 'contactMessageId' => $contactMessageId, 'appointmentId' => $appointmentId]);
    
} catch (Exception $e) {
    // Rollback on error
    $conn->rollback();
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}

$conn->close();
