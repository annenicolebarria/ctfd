<?php
session_start();
header('Content-Type: application/json');
require_once __DIR__ . '/db_connect.php';
require_once __DIR__ . '/auth_helper.php';

// Check authentication - clients can only access their own reservations
if (!isAuthenticated()) {
    http_response_code(401);
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized. Please log in.']);
    exit;
}

$userId = getCurrentUserId();

try {
    // Get all active reservations with payment information for this client only
    $sql = "
        SELECT 
            r.reservationId,
            r.userId,
            r.clientName,
            r.contactNumber,
            r.address,
            r.area,
            r.block,
            r.rowNumber,
            r.lotNumber,
            r.reservationDate,
            r.status AS reservationStatus,
            lt.typeName AS lotType,
            lt.price AS totalPrice,
            COALESCE(r.monthlyPayment, lt.monthlyPayment, 0) AS monthlyPayment,
            COALESCE(lt.paymentMonths, 50) AS paymentMonths,
            u.email,
            u.firstName,
            u.lastName,
            -- Calculate total paid
            COALESCE((
                SELECT SUM(p.amount) 
                FROM payments p 
                WHERE p.reservationId = r.reservationId 
                AND p.status IN ('Confirmed', 'Paid', 'Partially Paid', 'Completed')
            ), 0) AS totalPaid,
            -- Calculate pending payments
            COALESCE((
                SELECT SUM(p.amount) 
                FROM payments p 
                WHERE p.reservationId = r.reservationId 
                AND p.status IN ('Pending', 'Deferred')
            ), 0) AS pendingAmount,
            -- Get last payment date
            (
                SELECT MAX(p.datePaid) 
                FROM payments p 
                WHERE p.reservationId = r.reservationId 
                AND p.status IN ('Confirmed', 'Paid', 'Partially Paid', 'Completed')
            ) AS lastPaymentDate
        FROM reservations r
        LEFT JOIN lot_types lt ON r.lotTypeId = lt.lotTypeId
        LEFT JOIN user u ON r.userId = u.userId
        WHERE r.userId = ? 
        AND r.status IN ('Reserved', 'On Process', 'Reserved Slot', 'Paid', 'Occupied')
        ORDER BY r.reservationDate DESC, r.reservationId DESC
    ";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $receivables = [];
    $totalOutstanding = 0;
    $totalPending = 0;
    $totalPaid = 0;
    $totalPenalty = 0;
    
    $now = new DateTime();
    
    while ($row = $result->fetch_assoc()) {
        $totalPrice = floatval($row['totalPrice']);
        $totalPaidAmount = floatval($row['totalPaid']);
        $pendingAmount = floatval($row['pendingAmount'] ?? 0);
        $outstanding = max(0, $totalPrice - $totalPaidAmount);
        
        // Calculate months since reservation
        $reservationDate = new DateTime($row['reservationDate'] ?: date('Y-m-d'));
        $monthsSinceReservation = ($now->diff($reservationDate)->days) / 30;
        
        // Get payment months from lot type (default 50 if not set)
        $paymentMonths = intval($row['paymentMonths'] ?? 50);
        
        // Calculate months late (beyond paymentMonths)
        $monthsLate = max(0, $monthsSinceReservation - $paymentMonths);
        
        // Calculate interest: 24% annual = 2% monthly (0.02)
        // Interest = remaining balance * (0.02 * monthsLate)
        $interest = 0;
        if ($monthsLate > 0 && $outstanding > 0) {
            $monthlyInterestRate = 0.02; // 24% annual / 12 months = 2% monthly
            $interest = $outstanding * $monthlyInterestRate * $monthsLate;
        }
        
        $totalWithPenalty = $outstanding + $interest;
        
        $receivable = [
            'reservationId' => $row['reservationId'],
            'lotDisplay' => "Area {$row['area']}, Block {$row['block']}, Row {$row['rowNumber']}, Lot {$row['lotNumber']}",
            'lotType' => $row['lotType'],
            'totalPrice' => $totalPrice,
            'monthlyPayment' => floatval($row['monthlyPayment']),
            'totalPaid' => $totalPaidAmount,
            'pendingAmount' => $pendingAmount,
            'outstanding' => $outstanding,
            'penalty' => $interest, // Keep 'penalty' key for backward compatibility
            'interest' => $interest,
            'totalWithPenalty' => $totalWithPenalty,
            'paymentMonths' => $paymentMonths,
            'reservationDate' => $row['reservationDate'],
            'lastPaymentDate' => $row['lastPaymentDate'],
            'monthsLate' => $monthsLate,
            'status' => $row['reservationStatus']
        ];
        
        $receivables[] = $receivable;
        $totalOutstanding += $totalWithPenalty;
        $totalPending += $pendingAmount;
        $totalPaid += $totalPaidAmount;
        $totalPenalty += $interest; // FIX: Use $interest instead of undefined $penalty
    }
    
    $stmt->close();
    
    // Calculate summary statistics
    $summary = [
        'totalAccounts' => count($receivables),
        'totalOutstanding' => $totalOutstanding,
        'totalPending' => $totalPending,
        'totalPaid' => $totalPaid,
        'totalPenalty' => $totalPenalty, // Keep for backward compatibility
        'totalInterest' => $totalPenalty,
        'totalLotPrice' => array_sum(array_column($receivables, 'totalPrice'))
    ];
    
    echo json_encode([
        'status' => 'success',
        'data' => $receivables,
        'summary' => $summary
    ]);
    
} catch (Exception $e) {
    http_response_code(500);
    error_log("Error in getClientAccountsReceivable.php: " . $e->getMessage() . "\nStack trace: " . $e->getTraceAsString());
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
} catch (Error $e) {
    http_response_code(500);
    error_log("Fatal error in getClientAccountsReceivable.php: " . $e->getMessage() . "\nStack trace: " . $e->getTraceAsString());
    echo json_encode(['status' => 'error', 'message' => 'Server error. Please try again.']);
}

$conn->close();
?>

