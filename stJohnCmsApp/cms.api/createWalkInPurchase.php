<?php
session_start();
header('Content-Type: application/json');
require_once __DIR__ . '/db_connect.php';
require_once __DIR__ . '/auth_helper.php';

if (!isAdminOrSecretary()) {
    http_response_code(403);
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit;
}

try {
    $conn->begin_transaction();

    // 1. Get form data
    $lotId = intval($_POST['lotId'] ?? 0);
    $lotTypeId = intval($_POST['lotTypeId'] ?? 1);
    $burialDepth = trim($_POST['burialDepth'] ?? '6ft');
    $block = trim($_POST['block'] ?? '');
    $area = trim($_POST['area'] ?? '');
    $rowNumber = trim($_POST['rowNumber'] ?? '');
    $lotNumber = trim($_POST['lotNumber'] ?? '');
    
    $accountType = trim($_POST['accountType'] ?? 'existing');
    $existingUserId = !empty($_POST['existingUserId']) ? intval($_POST['existingUserId']) : null;
    
    // New account fields
    $newClientFirstName = trim($_POST['newClientFirstName'] ?? '');
    $newClientLastName = trim($_POST['newClientLastName'] ?? '');
    $newClientEmail = trim($_POST['newClientEmail'] ?? '');
    $newClientRole = trim($_POST['newClientRole'] ?? 'Client');
    $newClientStatus = trim($_POST['newClientStatus'] ?? 'Active');
    $newClientPassword = trim($_POST['newClientPassword'] ?? '');
    
    $clientName = trim($_POST['clientName'] ?? '');
    $contact = trim($_POST['contact'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $notes = trim($_POST['notes'] ?? '');
    
    $paymentMethod = trim($_POST['paymentMethod'] ?? '');
    $paymentAmount = floatval($_POST['paymentAmount'] ?? 0);
    $remarks = trim($_POST['remarks'] ?? '');

    // Validation
    if (!$lotId || !$clientName || !$contact || !$paymentMethod || $paymentAmount <= 0) {
        throw new Exception('Missing required fields');
    }

    // 2. Handle account creation if new client
    $userId = $existingUserId;
    if ($accountType === 'new' && !empty($newClientEmail)) {
        // Validate new account fields
        if (empty($newClientFirstName) || empty($newClientLastName) || empty($newClientEmail) || empty($newClientPassword)) {
            throw new Exception('Missing required account fields. Please fill in First Name, Last Name, Email, and Password.');
        }
        
        // Check if email already exists
        $checkEmail = $conn->prepare("SELECT userId FROM user WHERE email = ?");
        $checkEmail->bind_param("s", $newClientEmail);
        $checkEmail->execute();
        $existing = $checkEmail->get_result()->fetch_assoc();
        $checkEmail->close();

        if ($existing) {
            $userId = $existing['userId'];
        } else {
            // Create new user account with provided password
            $hashedPassword = password_hash($newClientPassword, PASSWORD_DEFAULT);
            
            $createUser = $conn->prepare("
                INSERT INTO user (firstName, lastName, email, contactNumber, password, role, status, createdAt)
                VALUES (?, ?, ?, ?, ?, ?, ?, NOW())
            ");
            
            $createUser->bind_param("sssssss", 
                $newClientFirstName, 
                $newClientLastName, 
                $newClientEmail, 
                $contact, 
                $hashedPassword,
                $newClientRole,
                $newClientStatus
            );
            
            if (!$createUser->execute()) {
                throw new Exception("Failed to create user account: " . $createUser->error);
            }
            
            $userId = $conn->insert_id;
            $createUser->close();
        }
    }

    if (!$userId) {
        throw new Exception('User ID is required');
    }

    // 3. Handle file uploads
    $uploadDir = __DIR__ . '/uploads/';
    if (!is_dir($uploadDir . 'valid_ids/')) mkdir($uploadDir . 'valid_ids/', 0777, true);
    if (!is_dir($uploadDir . 'payments/')) mkdir($uploadDir . 'payments/', 0777, true);

    $clientValidId = null;
    if (!empty($_FILES['validId']['name'])) {
        $validIdPath = 'uploads/valid_ids/' . time() . '_' . basename($_FILES['validId']['name']);
        move_uploaded_file($_FILES['validId']['tmp_name'], __DIR__ . '/' . $validIdPath);
        $clientValidId = $validIdPath;
    }

    $paymentProof = null;
    if (!empty($_FILES['paymentProof']['name'])) {
        $proofPath = 'uploads/payments/' . time() . '_' . basename($_FILES['paymentProof']['name']);
        move_uploaded_file($_FILES['paymentProof']['tmp_name'], __DIR__ . '/' . $proofPath);
        $paymentProof = $proofPath;
    }

    // 4. Get lot type monthly payment
    $getLotType = $conn->prepare("SELECT monthlyPayment FROM lot_types WHERE lotTypeId = ?");
    $getLotType->bind_param("i", $lotTypeId);
    $getLotType->execute();
    $lotTypeData = $getLotType->get_result()->fetch_assoc();
    $getLotType->close();
    $monthlyPayment = floatval($lotTypeData['monthlyPayment'] ?? 0);

    // Validate payment amount is at least monthly minimum
    if ($paymentAmount < $monthlyPayment) {
        throw new Exception("Payment amount must be at least ₱" . number_format($monthlyPayment, 2) . " (monthly payment)");
    }

    // 5. Create reservation
    $reservationDate = date('Y-m-d');
    $status = 'Reserved'; // Direct purchase, so status is Reserved (will turn yellow on map)
    
    // Store monthlyPayment at creation time to preserve contract terms
    // Check if monthlyPayment column exists
    $checkMonthlyPaymentColumn = $conn->query("SHOW COLUMNS FROM reservations LIKE 'monthlyPayment'");
    $hasMonthlyPaymentColumn = $checkMonthlyPaymentColumn && $checkMonthlyPaymentColumn->num_rows > 0;
    
    if ($hasMonthlyPaymentColumn) {
        $createReservation = $conn->prepare("
            INSERT INTO reservations (
                userId, lotId, clientName, address, contactNumber, clientValidId,
                reservationDate, area, block, rowNumber, lotNumber, burialDepth,
                notes, status, createdAt, lotTypeId, monthlyPayment
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), ?, ?)
        ");
        
        $createReservation->bind_param(
            "iissssssssssssid",
            $userId, $lotId, $clientName, $address, $contact, $clientValidId,
            $reservationDate, $area, $block, $rowNumber, $lotNumber, $burialDepth,
            $notes, $status, $lotTypeId, $monthlyPayment
        );
    } else {
        // Fallback: Insert without monthlyPayment if column doesn't exist
        $createReservation = $conn->prepare("
            INSERT INTO reservations (
                userId, lotId, clientName, address, contactNumber, clientValidId,
                reservationDate, area, block, rowNumber, lotNumber, burialDepth,
                notes, status, createdAt, lotTypeId
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), ?)
        ");
        
        $createReservation->bind_param(
            "iissssssssssssi",
            $userId, $lotId, $clientName, $address, $contact, $clientValidId,
            $reservationDate, $area, $block, $rowNumber, $lotNumber, $burialDepth,
            $notes, $status, $lotTypeId
        );
    }
    
    $createReservation->execute();
    $reservationId = $conn->insert_id;
    $createReservation->close();

    // 6. Update lot status to Reserved
    $updateLot = $conn->prepare("UPDATE lots SET status = 'Reserved', userId = ?, updatedAt = NOW() WHERE lotId = ?");
    $updateLot->bind_param("ii", $userId, $lotId);
    $updateLot->execute();
    $updateLot->close();

    // 7. Create payment record with lotId (check if column exists)
    $checkColumn = $conn->query("SHOW COLUMNS FROM payments LIKE 'lotId'");
    $hasLotIdColumn = $checkColumn && $checkColumn->num_rows > 0;
    
    $methodMap = ['GCash' => 1, 'Bank Transfer' => 2, 'Cash' => 3];
    $paymentMethodId = $methodMap[$paymentMethod] ?? 3;
    $currentMonth = date('F Y');
    $datePaid = date('Y-m-d H:i:s');

    if ($hasLotIdColumn) {
        $createPayment = $conn->prepare("
            INSERT INTO payments (
                reservationId, lotId, userId, clientName, paymentMethodId, month, amount,
                datePaid, reference, document, status, createdAt
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Confirmed', NOW())
        ");
        
        $createPayment->bind_param(
            "iiisisssss",
            $reservationId, $lotId, $userId, $clientName, $paymentMethodId, $currentMonth,
            $paymentAmount, $datePaid, $remarks, $paymentProof
        );
    } else {
        // Fallback: Insert without lotId if column doesn't exist
        $createPayment = $conn->prepare("
            INSERT INTO payments (
                reservationId, userId, clientName, paymentMethodId, month, amount,
                datePaid, reference, document, status, createdAt
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'Confirmed', NOW())
        ");
        
        $createPayment->bind_param(
            "iisisssss",
            $reservationId, $userId, $clientName, $paymentMethodId, $currentMonth,
            $paymentAmount, $datePaid, $remarks, $paymentProof
        );
    }
    
    $createPayment->execute();
    $paymentId = $conn->insert_id;
    $createPayment->close();

    // 7a. Create accounts receivable record (only if table exists)
    $checkTable = $conn->query("SHOW TABLES LIKE 'accounts_receivable'");
    if ($checkTable && $checkTable->num_rows > 0) {
        $createAR = $conn->prepare("
            INSERT INTO accounts_receivable (reservationId, lotId, userId, paymentId, amount, paymentDate, status, createdAt, updatedAt)
            VALUES (?, ?, ?, ?, ?, NOW(), 'Confirmed', NOW(), NOW())
        ");
        $createAR->bind_param("iiiid", $reservationId, $lotId, $userId, $paymentId, $paymentAmount);
        $createAR->execute();
        $createAR->close();
    }

    // 8. Issue contract automatically
    $contractNumber = 'CTR-' . date('Y') . '-' . str_pad($reservationId, 6, '0', STR_PAD_LEFT);
    $issuedBy = $_SESSION['user_id'];
    
    $issueContract = $conn->prepare("
        INSERT INTO contracts (reservationId, contractNumber, issuedBy, issuedDate, status, createdAt)
        VALUES (?, ?, ?, NOW(), 'Active', NOW())
    ");
    
    $issueContract->bind_param("isi", $reservationId, $contractNumber, $issuedBy);
    $issueContract->execute();
    $issueContract->close();

    $conn->commit();

    // Log activity
    logActivity('WALK_IN_PURCHASE', [
        'type' => 'Walk-in Purchase',
        'reservation_id' => $reservationId,
        'lot_id' => $lotId,
        'client_name' => $clientName,
        'contract_number' => $contractNumber
    ]);

    echo json_encode([
        'status' => 'success',
        'message' => 'Walk-in purchase completed successfully!',
        'reservationId' => $reservationId,
        'lotId' => $lotId, // Include lotId so frontend can update the specific lot
        'contractNumber' => $contractNumber,
        'userId' => $userId
    ]);

} catch (Exception $e) {
    $conn->rollback();
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
?>

