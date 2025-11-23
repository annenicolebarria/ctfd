<?php
header('Content-Type: application/json');
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/db_connect.php';
require_once __DIR__ . '/auth_helper.php';

try {
    // Check for POST method
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        echo json_encode(['status' => 'error', 'message' => 'Invalid request method']);
        exit;
    }

    // Decode JSON input
    $input = json_decode(file_get_contents("php://input"), true);
    if (!$input) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid JSON input']);
        exit;
    }

    // Collect and sanitize input
    $lotId = intval($input['lotId'] ?? 0);
    $clientName = trim($input['clientName'] ?? '');
    $address = trim($input['address'] ?? 'N/A');
    $contactNumber = trim($input['contact'] ?? '');
    $lotTypeId = intval($input['lotTypeId'] ?? 1);
    $burialDepth = trim($input['burialDepth'] ?? '6ft');
    $paymentMethod = trim($input['paymentMethod'] ?? '');
    $amount = floatval($input['amount'] ?? 0);
    $remarks = trim($input['remarks'] ?? '');
    $notes = trim($input['notes'] ?? '');
    
    // Account creation fields
    $accountType = trim($input['accountType'] ?? 'existing');
    $existingUserId = !empty($input['existingUserId']) ? intval($input['existingUserId']) : null;
    $newClientInfo = $input['newClientInfo'] ?? null;

    if (!$lotId || $clientName === '' || $contactNumber === '') {
        echo json_encode(['status' => 'error', 'message' => 'Missing required fields.']);
        exit;
    }

    // Start transaction
    $conn->begin_transaction();

    try {
        // ✅ Handle account creation if new client
        $userId = $existingUserId;
        if ($accountType === 'new' && $newClientInfo) {
            $newFirstName = trim($newClientInfo['firstName'] ?? '');
            $newLastName = trim($newClientInfo['lastName'] ?? '');
            $newEmail = trim($newClientInfo['email'] ?? '');
            $newRole = trim($newClientInfo['role'] ?? 'Client');
            $newStatus = trim($newClientInfo['status'] ?? 'Active');
            $newPassword = trim($newClientInfo['password'] ?? '');

            if (empty($newFirstName) || empty($newLastName) || empty($newEmail) || empty($newPassword)) {
                throw new Exception('Missing required account fields. Please fill in First Name, Last Name, Email, and Password.');
            }

            // Check if email already exists
            $checkEmail = $conn->prepare("SELECT userId FROM user WHERE email = ?");
            $checkEmail->bind_param("s", $newEmail);
            $checkEmail->execute();
            $existing = $checkEmail->get_result()->fetch_assoc();
            $checkEmail->close();

            if ($existing) {
                $userId = $existing['userId'];
            } else {
                // Create new user account
                $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
                
                $createUser = $conn->prepare("
                    INSERT INTO user (firstName, lastName, email, contactNumber, password, role, status, createdAt)
                    VALUES (?, ?, ?, ?, ?, ?, ?, NOW())
                ");
                
                $createUser->bind_param("sssssss", 
                    $newFirstName, 
                    $newLastName, 
                    $newEmail, 
                    $contactNumber, 
                    $hashedPassword,
                    $newRole,
                    $newStatus
                );
                
                if (!$createUser->execute()) {
                    throw new Exception("Failed to create user account: " . $createUser->error);
                }
                
                $userId = $conn->insert_id;
                $createUser->close();
            }
        }

        if (!$userId) {
            throw new Exception('User ID is required. Please select an existing client or create a new account.');
        }

        // ✅ Use session for issuedBy
        session_start();
        $issuedBy = $_SESSION['user_id'] ?? $userId;

        // ✅ Default safe placeholders
        $clientValidId = 'N/A';
        $reservationDate = date('Y-m-d');
        $status = 'Reserved'; // Changed to 'Reserved' so it shows as yellow on map
        $area = 'N/A';
        $block = 'N/A';
        $rowNumber = 'N/A';
        $lotNumber = 'N/A';
        $finalNotes = $notes ?: ($remarks ?: 'Walk-in reservation created by admin.');

        // ✅ Get lot details for reservation
        $getLot = $conn->prepare("SELECT area, block, rowNumber, lotNumber FROM lots WHERE lotId = ?");
        $getLot->bind_param("i", $lotId);
        $getLot->execute();
        $lotData = $getLot->get_result()->fetch_assoc();
        $getLot->close();

        if ($lotData) {
            $area = $lotData['area'] ?? 'N/A';
            $block = $lotData['block'] ?? 'N/A';
            $rowNumber = $lotData['rowNumber'] ?? 'N/A';
            $lotNumber = $lotData['lotNumber'] ?? 'N/A';
        }

        // ✅ Get lot type monthly payment to store at creation time
        $getLotType = $conn->prepare("SELECT monthlyPayment FROM lot_types WHERE lotTypeId = ?");
        $getLotType->bind_param("i", $lotTypeId);
        $getLotType->execute();
        $lotTypeData = $getLotType->get_result()->fetch_assoc();
        $getLotType->close();
        $monthlyPayment = floatval($lotTypeData['monthlyPayment'] ?? 0);
        
        // ✅ Check if monthlyPayment column exists in reservations table
        $checkMonthlyPaymentColumn = $conn->query("SHOW COLUMNS FROM reservations LIKE 'monthlyPayment'");
        $hasMonthlyPaymentColumn = $checkMonthlyPaymentColumn && $checkMonthlyPaymentColumn->num_rows > 0;
        
        // ✅ Create reservation with userId and store monthlyPayment to preserve contract terms
        if ($hasMonthlyPaymentColumn) {
            $stmt = $conn->prepare("
                INSERT INTO reservations (
                    userId, lotId, clientName, address, contactNumber, clientValidId,
                    reservationDate, area, block, rowNumber, lotNumber, burialDepth, 
                    notes, status, createdAt, lotTypeId, monthlyPayment
                ) VALUES (
                    ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), ?, ?
                )
            ");

            $stmt->bind_param(
                "iissssssssssssid",
                $userId,
                $lotId,
                $clientName,
                $address,
                $contactNumber,
                $clientValidId,
                $reservationDate,
                $area,
                $block,
                $rowNumber,
                $lotNumber,
                $burialDepth,
                $finalNotes,
                $status,
                $lotTypeId,
                $monthlyPayment
            );
        } else {
            // Fallback: Insert without monthlyPayment if column doesn't exist
            $stmt = $conn->prepare("
                INSERT INTO reservations (
                    userId, lotId, clientName, address, contactNumber, clientValidId,
                    reservationDate, area, block, rowNumber, lotNumber, burialDepth, 
                    notes, status, createdAt, lotTypeId
                ) VALUES (
                    ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), ?
                )
            ");

            $stmt->bind_param(
                "iissssssssssssi",
                $userId,
                $lotId,
                $clientName,
                $address,
                $contactNumber,
                $clientValidId,
                $reservationDate,
                $area,
                $block,
                $rowNumber,
                $lotNumber,
                $burialDepth,
                $finalNotes,
                $status,
                $lotTypeId
            );
        }

        if (!$stmt->execute()) {
            throw new Exception("Database error: " . $stmt->error);
        }

        $reservationId = $stmt->insert_id;
        $stmt->close();

        // ✅ Mark lot as reserved and set userId
        $updateLot = $conn->prepare("UPDATE lots SET status = 'Reserved', userId = ?, updatedAt = NOW() WHERE lotId = ?");
        $updateLot->bind_param("ii", $userId, $lotId);
        if (!$updateLot->execute()) {
            throw new Exception("Failed to update lot status: " . $updateLot->error);
        }
        $affectedRows = $updateLot->affected_rows;
        $updateLot->close();
        
        // Verify the update was successful
        if ($affectedRows === 0) {
            throw new Exception("Lot update failed: No rows affected. Lot ID $lotId may not exist.");
        }
        
        // Double-check: Verify the lot status was actually updated
        $verifyLot = $conn->prepare("SELECT status, userId FROM lots WHERE lotId = ?");
        $verifyLot->bind_param("i", $lotId);
        $verifyLot->execute();
        $verifyResult = $verifyLot->get_result()->fetch_assoc();
        $verifyLot->close();
        
        if (!$verifyResult || $verifyResult['status'] !== 'Reserved') {
            throw new Exception("Lot status verification failed. Expected 'Reserved', got: " . ($verifyResult['status'] ?? 'NULL'));
        }

        // ✅ Check if lotId column exists in payments table
        $checkColumn = $conn->query("SHOW COLUMNS FROM payments LIKE 'lotId'");
        $hasLotIdColumn = $checkColumn && $checkColumn->num_rows > 0;
        
        // ✅ Insert payment record with or without lotId
        if ($hasLotIdColumn) {
            $paymentStmt = $conn->prepare("
                INSERT INTO payments (
                    reservationId, lotId, userId, clientName, paymentMethodId, month, amount, reference, document, status, createdAt
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'Confirmed', NOW())
            ");
            
            $methodMap = [
                'GCash' => 1,
                'Bank Transfer' => 2,
                'Cash' => 3
            ];
            $paymentMethodId = $methodMap[$paymentMethod] ?? 1;
            $monthNow = date('F Y');
            $emptyDoc = '';

            $paymentStmt->bind_param(
                "iiiisssdss",
                $reservationId,
                $lotId,
                $userId,
                $clientName,
                $paymentMethodId,
                $monthNow,
                $amount,
                $remarks,
                $emptyDoc
            );
        } else {
            // Fallback: Insert without lotId if column doesn't exist
            $paymentStmt = $conn->prepare("
                INSERT INTO payments (
                    reservationId, userId, clientName, paymentMethodId, month, amount, reference, document, status, createdAt
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'Confirmed', NOW())
            ");
            
            $methodMap = [
                'GCash' => 1,
                'Bank Transfer' => 2,
                'Cash' => 3
            ];
            $paymentMethodId = $methodMap[$paymentMethod] ?? 1;
            $monthNow = date('F Y');
            $emptyDoc = '';

            $paymentStmt->bind_param(
                "iisssdsss",
                $reservationId,
                $userId,
                $clientName,
                $paymentMethodId,
                $monthNow,
                $amount,
                $remarks,
                $emptyDoc
            );
        }
        $paymentStmt->execute();
        $paymentId = $conn->insert_id;
        $paymentStmt->close();

        // ✅ Create accounts receivable record (only if table exists)
        $checkTable = $conn->query("SHOW TABLES LIKE 'accounts_receivable'");
        if ($checkTable && $checkTable->num_rows > 0) {
            try {
                $arStmt = $conn->prepare("
                    INSERT INTO accounts_receivable (reservationId, lotId, userId, paymentId, amount, paymentDate, status, createdAt, updatedAt)
                    VALUES (?, ?, ?, ?, ?, NOW(), 'Confirmed', NOW(), NOW())
                ");
                if ($arStmt) {
                    $arStmt->bind_param("iiiid", $reservationId, $lotId, $userId, $paymentId, $amount);
                    if (!$arStmt->execute()) {
                        // Log error but don't fail the transaction
                        error_log("Failed to create accounts_receivable: " . $arStmt->error);
                    }
                    $arStmt->close();
                }
            } catch (Exception $e) {
                // Log error but don't fail the transaction
                error_log("Exception creating accounts_receivable: " . $e->getMessage());
            }
        }

        // ✅ Issue contract automatically
        $contractNumber = 'CTR-' . date('Y') . '-' . str_pad($reservationId, 6, '0', STR_PAD_LEFT);
        
        $issueContract = $conn->prepare("
            INSERT INTO contracts (reservationId, contractNumber, issuedBy, issuedDate, status, createdAt)
            VALUES (?, ?, ?, NOW(), 'Active', NOW())
        ");
        
        $issueContract->bind_param("isi", $reservationId, $contractNumber, $issuedBy);
        if (!$issueContract->execute()) {
            throw new Exception("Failed to create contract: " . $issueContract->error);
        }
        $issueContract->close();

        // Commit transaction
        $conn->commit();

        // Log activity to history
        logActivity('WALK_IN_RESERVATION', [
            'type' => 'Walk-in Reservation',
            'reservation_id' => $reservationId,
            'lot_id' => $lotId,
            'client_name' => $clientName,
            'contract_number' => $contractNumber
        ]);

        echo json_encode([
            'status' => 'success',
            'message' => 'Walk-in reservation created successfully!',
            'reservationId' => $reservationId,
            'lotId' => $lotId, // Include lotId so frontend can update the specific lot
            'userId' => $userId,
            'contractNumber' => $contractNumber
        ]);

    } catch (Exception $e) {
        // Rollback transaction on error
        $conn->rollback();
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }
?>