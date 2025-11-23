<?php
// Start output buffering first to catch any output
ob_start();

error_reporting(E_ALL);
ini_set('display_errors', 0); // Don't output errors to response, only log
ini_set('log_errors', 1);

// Log all errors to file
function logPaymentError($message) {
    $logFile = __DIR__ . '/logs/payment_errors.log';
    $logDir = dirname($logFile);
    if (!is_dir($logDir)) {
        mkdir($logDir, 0777, true);
    }
    $timestamp = date('Y-m-d H:i:s');
    file_put_contents($logFile, "[$timestamp] $message\n", FILE_APPEND);
}

// Global error handler to catch fatal errors
set_error_handler(function($severity, $message, $file, $line) {
    logPaymentError("PHP Error [$severity]: $message in $file on line $line");
    return false; // Let PHP handle the error normally
});

register_shutdown_function(function() {
    $error = error_get_last();
    if ($error !== NULL && in_array($error['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR])) {
        ob_clean();
        logPaymentError("Fatal Error: {$error['message']} in {$error['file']} on line {$error['line']}");
        http_response_code(500);
        header('Content-Type: application/json');
        echo json_encode([
            'status' => 'error', 
            'message' => 'Fatal error occurred: ' . $error['message'] . ' (Line ' . $error['line'] . ')'
        ]);
        ob_end_flush();
        exit;
    }
});

try {
    session_start();
    
    header('Content-Type: application/json');
    
    require_once __DIR__ . '/db_connect.php';
    require_once __DIR__ . '/auth_helper.php';
    
    // Check if database connection is available
    if (!isset($conn) || !$conn) {
        throw new Exception('Database connection not available');
    }
} catch (Exception $e) {
    ob_clean();
    logPaymentError("Initialization error: " . $e->getMessage() . "\nStack trace: " . $e->getTraceAsString());
    http_response_code(500);
    header('Content-Type: application/json');
    echo json_encode(['status' => 'error', 'message' => 'Initialization failed: ' . $e->getMessage()]);
    ob_end_flush();
    exit;
} catch (Error $e) {
    ob_clean();
    logPaymentError("Fatal initialization error: " . $e->getMessage() . "\nStack trace: " . $e->getTraceAsString());
    http_response_code(500);
    header('Content-Type: application/json');
    echo json_encode(['status' => 'error', 'message' => 'Initialization failed: ' . $e->getMessage()]);
    ob_end_flush();
    exit;
}

// Authentication check - only admin and secretary can process walk-in payments
if (!isAdminOrSecretary()) {
    ob_clean();
    logPaymentError("Unauthorized access attempt by user ID: " . (getCurrentUserId() ?? 'null'));
    http_response_code(403);
    header('Content-Type: application/json');
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized. Only admin and secretary can process payments.']);
    ob_end_flush();
    exit;
}

// Get the admin/secretary making the payment (for audit purposes)
$issuedBy = getCurrentUserId() ?? 0;

// Get POST data - CRITICAL: Use correct field names from FormData
$reservationId = isset($_POST['reservation_id']) ? intval($_POST['reservation_id']) : 0;
$payment_method = isset($_POST['payment_method']) ? trim($_POST['payment_method']) : '';
// FIX: Ensure amount is correctly parsed from POST data (not from total price)
$amount = isset($_POST['amount']) ? floatval($_POST['amount']) : 0;
$reference_no = isset($_POST['reference_no']) ? trim($_POST['reference_no']) : '';
$notes = isset($_POST['notes']) ? trim($_POST['notes']) : '';
$status = 'Confirmed';

// Debug: Log the received amount to verify it's correct
error_log("Walk-in Payment - Received amount: " . $amount . " for reservation: " . $reservationId);

// Validate amount is greater than 0
if ($amount <= 0) {
    ob_clean();
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Invalid payment amount. Amount must be greater than 0.']);
    ob_end_flush();
    exit;
}

// Get client name, lotId, and userId from reservation
$client_name = '';
$lotId = 0;
$reservationUserId = 0;
if ($reservationId > 0) {
    try {
        $stmt = $conn->prepare("SELECT clientName, lotId, userId FROM reservations WHERE reservationId = ?");
        if ($stmt) {
            $stmt->bind_param("i", $reservationId);
            $stmt->execute();
            $result = $stmt->get_result();
            if ($row = $result->fetch_assoc()) {
                $client_name = $row['clientName'];
                $lotId = (int)$row['lotId'];
                $reservationUserId = (int)$row['userId'];
            }
            $stmt->close();
        }
    } catch (Exception $e) {
        error_log("Error fetching reservation: " . $e->getMessage());
        ob_clean();
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => 'Error fetching reservation: ' . $e->getMessage()]);
        ob_end_flush();
        exit;
    }
}

// Validate reservation ID
if ($reservationId <= 0) {
    ob_clean();
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Please select a valid lot/reservation.']);
    ob_end_flush();
    exit;
}

// Validate required fields
if (empty($payment_method) || $amount <= 0 || empty($reference_no)) {
    ob_clean();
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Missing required fields.']);
    ob_end_flush();
    exit;
}

// Map payment method to ID
$method_map = [
    'GCash' => 1,
    'Bank Transfer' => 2,
    'Cash (on site)' => 3
];
$paymentMethodId = $method_map[$payment_method] ?? 3;

// File upload
$proof_path = null;
if (!empty($_FILES['payment_proof']['name'])) {
    try {
        $uploadDir = __DIR__ . '/uploads/payments/';
        if (!is_dir($uploadDir)) {
            if (!mkdir($uploadDir, 0777, true)) {
                throw new Exception('Failed to create upload directory');
            }
        }
        $proof_path = 'uploads/payments/' . time() . '_' . basename($_FILES['payment_proof']['name']);
        if (!move_uploaded_file($_FILES['payment_proof']['tmp_name'], __DIR__ . '/' . $proof_path)) {
            throw new Exception('Failed to move uploaded file');
        }
    } catch (Exception $e) {
        error_log("Error uploading file: " . $e->getMessage());
        ob_clean();
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => 'Error uploading file: ' . $e->getMessage()]);
        ob_end_flush();
        exit;
    }
}

// Dates
$currentMonth = date('F Y');
$datePaid = date('Y-m-d H:i:s');

// Check if lotId column exists in payments table
$hasLotIdColumn = false;
try {
    $checkColumn = $conn->query("SHOW COLUMNS FROM payments LIKE 'lotId'");
    $hasLotIdColumn = $checkColumn && $checkColumn->num_rows > 0;
} catch (Exception $e) {
    error_log("Error checking lotId column: " . $e->getMessage());
    $hasLotIdColumn = false;
}

// Use reservation userId (client) for payment record, not the admin making the payment
$paymentUserId = $reservationUserId > 0 ? $reservationUserId : $issuedBy;

// Insert payment with reservation ID and lotId (if column exists)
// FIX: Ensure we're using the actual payment amount, not the total price
$stmt = null;
$error_message = '';

// Debug: Log the amount before inserting
error_log("Walk-in Payment - Inserting amount: " . $amount . " for reservation: " . $reservationId);

if ($hasLotIdColumn) {
    $query = "
    INSERT INTO payments (reservationId, lotId, userId, clientName, paymentMethodId, month, amount, datePaid, reference, document, status, createdAt)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())
    ";
    $stmt = $conn->prepare($query);
    if (!$stmt) {
        $error_message = 'Prepare failed: ' . $conn->error;
    } else {
        // Format: i=int, s=string, d=double/float
        // reservationId=i, lotId=i, userId=i, clientName=s, paymentMethodId=i, month=s, amount=d, datePaid=s, reference=s, document=s, status=s
        $stmt->bind_param("iiisisdssss", $reservationId, $lotId, $paymentUserId, $client_name, $paymentMethodId, $currentMonth, $amount, $datePaid, $reference_no, $proof_path, $status);
    }
} else {
    // Fallback: Insert without lotId if column doesn't exist
    $query = "
    INSERT INTO payments (reservationId, userId, clientName, paymentMethodId, month, amount, datePaid, reference, document, status, createdAt)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())
    ";
    $stmt = $conn->prepare($query);
    if (!$stmt) {
        $error_message = 'Prepare failed: ' . $conn->error;
    } else {
        // Format: i=int, s=string, d=double/float
        // reservationId=i, userId=i, clientName=s, paymentMethodId=i, month=s, amount=d, datePaid=s, reference=s, document=s, status=s
        $stmt->bind_param("iisisdssss", $reservationId, $paymentUserId, $client_name, $paymentMethodId, $currentMonth, $amount, $datePaid, $reference_no, $proof_path, $status);
    }
}

if ($error_message) {
    ob_clean();
    logPaymentError("Prepare statement failed: " . $error_message);
    http_response_code(500);
    header('Content-Type: application/json');
    echo json_encode(['status' => 'error', 'message' => $error_message]);
    ob_end_flush();
    exit;
}

// Execute the statement
$executeSuccess = false;
try {
    if (!$stmt) {
        throw new Exception('Statement is null');
    }
    $executeSuccess = $stmt->execute();
    if (!$executeSuccess) {
        throw new Exception($stmt->error ?? 'Execute failed');
    }
} catch (Exception $e) {
    ob_clean();
    logPaymentError("Execute failed: " . $e->getMessage());
    http_response_code(500);
    header('Content-Type: application/json');
    echo json_encode(['status' => 'error', 'message' => 'SQL Error: ' . $e->getMessage()]);
    if ($stmt) $stmt->close();
    ob_end_flush();
    exit;
}

if ($executeSuccess) {
    $paymentId = $stmt->insert_id;
    $stmt->close();

    // ✅ Create or update accounts receivable record (only if table exists)
    $checkTable = $conn->query("SHOW TABLES LIKE 'accounts_receivable'");
    if ($checkTable && $checkTable->num_rows > 0 && $lotId > 0 && $reservationUserId > 0) {
        try {
            // Check if accounts_receivable record already exists for this reservation
            $checkAr = $conn->prepare("SELECT arId FROM accounts_receivable WHERE reservationId = ? AND lotId = ? LIMIT 1");
            $checkAr->bind_param("ii", $reservationId, $lotId);
            $checkAr->execute();
            $existingAr = $checkAr->get_result()->fetch_assoc();
            $checkAr->close();
            
            if ($existingAr) {
                // Update existing record - add payment amount
                $updateAr = $conn->prepare("
                    UPDATE accounts_receivable 
                    SET paymentId = ?, 
                        amount = amount + ?, 
                        paymentDate = NOW(), 
                        status = ?, 
                        updatedAt = NOW()
                    WHERE reservationId = ? AND lotId = ?
                ");
                if ($updateAr) {
                    $updateAr->bind_param("iidsii", $paymentId, $amount, $status, $reservationId, $lotId);
                    if (!$updateAr->execute()) {
                        error_log("Failed to update accounts_receivable: " . $updateAr->error);
                    }
                    $updateAr->close();
                }
            } else {
                // Create new accounts_receivable record
                $arStmt = $conn->prepare("
                    INSERT INTO accounts_receivable (reservationId, lotId, userId, paymentId, amount, paymentDate, status, createdAt, updatedAt)
                    VALUES (?, ?, ?, ?, ?, NOW(), ?, NOW(), NOW())
                ");
                if ($arStmt) {
                    $arStmt->bind_param("iiiids", $reservationId, $lotId, $reservationUserId, $paymentId, $amount, $status);
                    if (!$arStmt->execute()) {
                        // Log error but don't fail the payment
                        error_log("Failed to create accounts_receivable: " . $arStmt->error);
                    }
                    $arStmt->close();
                }
            }
        } catch (Exception $e) {
            // Log error but don't fail the payment
            error_log("Exception creating/updating accounts_receivable: " . $e->getMessage());
        }
    }

    // ✅ Log audit (wrap in try-catch to not break response)
    try {
        if (function_exists('logActivity')) {
            logActivity('PAYMENT', [
                'type' => 'Walk-in Payment',
                'payment_id' => $paymentId,
                'client_name' => $client_name,
                'amount' => $amount,
                'method' => $payment_method,
                'reference' => $reference_no
            ]);
        }
    } catch (Exception $e) {
        error_log("Failed to log activity: " . $e->getMessage());
    }

    // ✅ Add to payment history (only if table exists)
    try {
        $checkHistoryTable = $conn->query("SHOW TABLES LIKE 'payment_history'");
        if ($checkHistoryTable && $checkHistoryTable->num_rows > 0) {
            $history = $conn->prepare("INSERT INTO payment_history (paymentId, action, actionDate, remarks)
                                       VALUES (?, 'Created', ?, 'Walk-in payment recorded')");
            if ($history) {
                $history->bind_param("is", $paymentId, $datePaid);
                $history->execute();
                $history->close();
            }
        }
    } catch (Exception $e) {
        error_log("Failed to add payment history: " . $e->getMessage());
    }

    // Clear any output buffer and send JSON
    ob_clean();
    echo json_encode([
        'status' => 'success', 
        'message' => 'Walk-in payment saved and logged successfully.',
        'paymentId' => $paymentId
    ]);
} else {
    ob_clean();
    $error_msg = 'Unknown error';
    if ($stmt) {
        $error_msg = $stmt->error ?? 'Unknown error';
        logPaymentError("SQL Execute Error: " . $error_msg);
        $stmt->close();
    } else {
        $error_msg = 'Statement preparation failed';
        logPaymentError("Statement preparation failed");
    }
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'SQL Error: ' . $error_msg]);
    ob_end_flush();
    exit;
}

// End output buffering and flush
ob_end_flush();
?>