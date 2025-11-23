<?php
// Start output buffering to catch any errors/warnings
ob_start();

session_start();
header('Content-Type: application/json');

try {
    require_once __DIR__ . '/db_connect.php';
    require_once __DIR__ . '/auth_helper.php';
} catch (Exception $e) {
    ob_clean();
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => 'Failed to load required files: ' . $e->getMessage()
    ]);
    ob_end_flush();
    exit;
}

// Check authentication first
if (!isAuthenticated()) {
    ob_clean();
    http_response_code(401);
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized. Please log in.']);
    ob_end_flush();
    exit;
}

// Only admin can update
if (!hasRole('Admin')) {
    ob_clean();
    http_response_code(403);
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized. Only admin can update.']);
    ob_end_flush();
    exit;
}

// Only POST method allowed
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    ob_clean();
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Method not allowed']);
    ob_end_flush();
    exit;
}

try {
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input) {
        throw new Exception('Invalid JSON input');
    }
    
    $lotTypeId = isset($input['lotTypeId']) ? intval($input['lotTypeId']) : 0;
    $monthlyPayment = isset($input['monthlyPayment']) ? floatval($input['monthlyPayment']) : null;
    $price = isset($input['price']) ? floatval($input['price']) : null;
    $typeName = isset($input['typeName']) ? trim($input['typeName']) : null;
    $description = isset($input['description']) ? trim($input['description']) : null;
    $paymentMonths = isset($input['paymentMonths']) ? intval($input['paymentMonths']) : null;
    
    if ($lotTypeId <= 0) {
        throw new Exception('Invalid lot type ID');
    }
    
    // Check if lot type exists
    $checkStmt = $conn->prepare("SELECT lotTypeId FROM lot_types WHERE lotTypeId = ?");
    $checkStmt->bind_param("i", $lotTypeId);
    $checkStmt->execute();
    $exists = $checkStmt->get_result()->fetch_assoc();
    $checkStmt->close();
    
    if (!$exists) {
        throw new Exception('Lot type not found');
    }
    
    // Build update query dynamically based on provided fields
    $updates = [];
    $params = [];
    $types = '';
    
    if ($monthlyPayment !== null) {
        if ($monthlyPayment < 0) {
            throw new Exception('Monthly payment cannot be negative');
        }
        $updates[] = "monthlyPayment = ?";
        $params[] = $monthlyPayment;
        $types .= 'd';
    }
    
    if ($price !== null) {
        if ($price < 0) {
            throw new Exception('Price cannot be negative');
        }
        $updates[] = "price = ?";
        $params[] = $price;
        $types .= 'd';
    }
    
    if ($typeName !== null) {
        if (empty($typeName)) {
            throw new Exception('Type name cannot be empty');
        }
        $updates[] = "typeName = ?";
        $params[] = $typeName;
        $types .= 's';
    }
    
    if ($description !== null) {
        $updates[] = "description = ?";
        $params[] = $description;
        $types .= 's';
    }
    
    if ($paymentMonths !== null) {
        if ($paymentMonths < 1) {
            throw new Exception('Payment months must be at least 1');
        }
        $updates[] = "paymentMonths = ?";
        $params[] = $paymentMonths;
        $types .= 'i';
    }
    
    if (empty($updates)) {
        throw new Exception('No fields to update');
    }
    
    // Check if updatedAt column exists before trying to update it
    $checkColumns = $conn->query("SHOW COLUMNS FROM lot_types LIKE 'updatedAt'");
    if ($checkColumns && $checkColumns->num_rows > 0) {
        $updates[] = "updatedAt = NOW()";
    }
    
    $types .= 'i'; // for lotTypeId parameter
    $params[] = $lotTypeId;
    
    $sql = "UPDATE lot_types SET " . implode(', ', $updates) . " WHERE lotTypeId = ?";
    
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        throw new Exception('Prepare failed: ' . $conn->error);
    }
    
    $stmt->bind_param($types, ...$params);
    
    if (!$stmt->execute()) {
        throw new Exception('Update failed: ' . $stmt->error);
    }
    
    $stmt->close();
    
    // Log activity (logActivity is defined in auth_helper.php which is already required)
    if (function_exists('logActivity')) {
        try {
            $changes = [];
            if ($monthlyPayment !== null) $changes['monthlyPayment'] = $monthlyPayment;
            if ($price !== null) $changes['price'] = $price;
            if ($typeName !== null) $changes['typeName'] = $typeName;
            if ($paymentMonths !== null) $changes['paymentMonths'] = $paymentMonths;
            
            logActivity('LOT_TYPE_UPDATE', [
                'type' => 'Update Lot Type',
                'lot_type_id' => $lotTypeId,
                'changes' => $changes,
                'updated_by' => getCurrentUserId()
            ]);
        } catch (Exception $logError) {
            // Log error but don't fail the update
            error_log('Failed to log activity: ' . $logError->getMessage());
        }
    }
    
    ob_clean();
    echo json_encode([
        'status' => 'success',
        'message' => 'Lot type updated successfully',
        'lotTypeId' => $lotTypeId
    ]);
    ob_end_flush();
    exit;
    
} catch (Exception $e) {
    ob_clean();
    http_response_code(500);
    error_log('updateLotType.php error: ' . $e->getMessage());
    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage()
    ]);
    ob_end_flush();
    exit;
} catch (Error $e) {
    ob_clean();
    http_response_code(500);
    error_log('updateLotType.php fatal error: ' . $e->getMessage());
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

