<?php
// Start output buffering to catch any errors/warnings
ob_start();

// Enable error reporting for debugging (remove in production)
error_reporting(E_ALL);
ini_set('display_errors', 0); // Don't display errors, only log them
ini_set('log_errors', 1);

// Custom error handler to log errors
set_error_handler(function($severity, $message, $file, $line) {
    error_log("PHP Error [$severity]: $message in $file on line $line");
    return false; // Let PHP handle the error normally
});

register_shutdown_function(function() {
    $error = error_get_last();
    if ($error !== NULL && in_array($error['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR])) {
        ob_clean();
        error_log("Fatal Error: {$error['message']} in {$error['file']} on line {$error['line']}");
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

session_start();
header('Content-Type: application/json');

try {
    require_once __DIR__ . '/db_connect.php';
    require_once __DIR__ . '/auth_helper.php';
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => 'Failed to load required files: ' . $e->getMessage()
    ]);
    exit;
}

// Check authentication first
if (!isAuthenticated()) {
    http_response_code(401);
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized. Please log in.']);
    exit;
}

// Only admin can access
if (!hasRole('Admin')) {
    http_response_code(403);
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized. Only admin can access.']);
    exit;
}

try {
    // Check if database connection exists
    if (!isset($conn) || !$conn) {
        throw new Exception('Database connection not available');
    }
    
    // Check if lot_types table exists
    $checkTable = $conn->query("SHOW TABLES LIKE 'lot_types'");
    if (!$checkTable || $checkTable->num_rows === 0) {
        throw new Exception('lot_types table does not exist');
    }
    
    // Get all lot types with monthly payment
    // Check which columns exist in the table
    $checkColumns = $conn->query("SHOW COLUMNS FROM lot_types");
    $columns = [];
    while ($col = $checkColumns->fetch_assoc()) {
        $columns[] = $col['Field'];
    }
    
    // Build SELECT query based on available columns
    $selectFields = ['lotTypeId', 'typeName', 'price'];
    if (in_array('monthlyPayment', $columns)) {
        $selectFields[] = 'COALESCE(monthlyPayment, 0) AS monthlyPayment';
    } else {
        $selectFields[] = '0 AS monthlyPayment';
    }
    if (in_array('paymentMonths', $columns)) {
        $selectFields[] = 'COALESCE(paymentMonths, 50) AS paymentMonths';
    } else {
        $selectFields[] = '50 AS paymentMonths';
    }
    if (in_array('description', $columns)) {
        $selectFields[] = 'COALESCE(description, \'\') AS description';
    } else {
        $selectFields[] = '\'\' AS description';
    }
    if (in_array('createdAt', $columns)) {
        $selectFields[] = 'createdAt';
    }
    if (in_array('updatedAt', $columns)) {
        $selectFields[] = 'updatedAt';
    }
    
    $sql = "SELECT " . implode(', ', $selectFields) . " FROM lot_types ORDER BY lotTypeId ASC";
    
    $result = $conn->query($sql);
    
    if (!$result) {
        throw new Exception('Database query failed: ' . $conn->error);
    }
    
    $lotTypes = [];
    while ($row = $result->fetch_assoc()) {
        $lotType = [
            'lotTypeId' => intval($row['lotTypeId']),
            'typeName' => $row['typeName'],
            'price' => floatval($row['price']),
            'monthlyPayment' => floatval($row['monthlyPayment'] ?? 0),
            'paymentMonths' => intval($row['paymentMonths'] ?? 50),
            'description' => $row['description'] ?? ''
        ];
        
        // Only add date fields if they exist
        if (isset($row['createdAt'])) {
            $lotType['createdAt'] = $row['createdAt'];
        }
        if (isset($row['updatedAt'])) {
            $lotType['updatedAt'] = $row['updatedAt'];
        }
        
        $lotTypes[] = $lotType;
    }
    
    // Clean any output before sending JSON
    ob_clean();
    echo json_encode([
        'status' => 'success',
        'data' => $lotTypes
    ]);
    ob_end_flush();
    exit;
    
} catch (Exception $e) {
    ob_clean();
    http_response_code(500);
    error_log('getLotTypes.php error: ' . $e->getMessage());
    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage()
    ]);
    ob_end_flush();
    exit;
} catch (Error $e) {
    ob_clean();
    http_response_code(500);
    error_log('getLotTypes.php fatal error: ' . $e->getMessage());
    echo json_encode([
        'status' => 'error',
        'message' => 'Fatal error: ' . $e->getMessage()
    ]);
    ob_end_flush();
    exit;
}

// Clean up
ob_clean();
if (isset($conn) && $conn) {
    $conn->close();
}
ob_end_flush();
?>

