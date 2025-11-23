<?php
session_start();
header('Content-Type: application/json');
require_once __DIR__ . '/db_connect.php';
require_once __DIR__ . '/auth_helper.php';

// Check authentication - clients can only access their own reservation
if (!isAuthenticated()) {
    http_response_code(401);
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized. Please log in.']);
    exit;
}

$reservationId = isset($_GET['reservationId']) ? intval($_GET['reservationId']) : 0;

if ($reservationId <= 0) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Invalid reservation ID']);
    exit;
}

$userId = getCurrentUserId();

try {
    // Get reservation details with total price - only if it belongs to the user
    // Use stored monthlyPayment from reservation if available, otherwise fallback to lot_types
    $sql = "
        SELECT 
            r.reservationId,
            r.userId,
            r.reservationDate,
            r.status,
            lt.price AS totalPrice,
            COALESCE(r.monthlyPayment, lt.monthlyPayment, 0) AS monthlyPayment,
            COALESCE(lt.paymentMonths, 50) AS paymentMonths
        FROM reservations r
        LEFT JOIN lot_types lt ON r.lotTypeId = lt.lotTypeId
        WHERE r.reservationId = ? AND r.userId = ?
    ";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $reservationId, $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        http_response_code(404);
        echo json_encode(['status' => 'error', 'message' => 'Reservation not found or you do not have access']);
        exit;
    }
    
    $reservation = $result->fetch_assoc();
    $totalPrice = floatval($reservation['totalPrice']);
    $reservationDate = $reservation['reservationDate'];
    
    // Calculate total paid (only confirmed/paid payments)
    $sql_payments = "
        SELECT 
            SUM(p.amount) AS totalPaid,
            MAX(p.datePaid) AS lastPaymentDate
        FROM payments p
        WHERE p.reservationId = ?
        AND p.status IN ('Confirmed', 'Paid', 'Partially Paid', 'Completed')
    ";
    
    $stmt_payments = $conn->prepare($sql_payments);
    $stmt_payments->bind_param("i", $reservationId);
    $stmt_payments->execute();
    $result_payments = $stmt_payments->get_result();
    $payment_row = $result_payments->fetch_assoc();
    $totalPaid = floatval($payment_row['totalPaid'] ?? 0);
    $lastPaymentDate = $payment_row['lastPaymentDate'] ?? null;
    
    // Calculate remaining balance
    $remainingBalance = max(0, $totalPrice - $totalPaid);
    
    // Get payment months from lot type (default 50 if not set)
    $paymentMonths = intval($reservation['paymentMonths'] ?? 50);
    
    // Calculate interest: 24% annual = 2% monthly (0.02)
    $interest = 0;
    $now = new DateTime();
    $resDate = new DateTime($reservationDate ?: date('Y-m-d'));
    $monthsSinceReservation = ($now->diff($resDate)->days) / 30;
    $monthsLate = max(0, $monthsSinceReservation - $paymentMonths);
    
    if ($monthsLate > 0 && $remainingBalance > 0) {
        // Monthly interest rate: 24% annual / 12 = 2% = 0.02
        $monthlyInterestRate = 0.02;
        $interest = $remainingBalance * $monthlyInterestRate * $monthsLate;
    }
    
    $totalWithPenalty = $remainingBalance + $interest;
    
    echo json_encode([
        'status' => 'success',
        'data' => [
            'reservationId' => $reservationId,
            'totalPrice' => $totalPrice,
            'totalPaid' => $totalPaid,
            'remainingBalance' => $remainingBalance,
            'penalty' => $interest, // Keep 'penalty' key for backward compatibility
            'interest' => $interest,
            'totalWithPenalty' => $totalWithPenalty,
            'monthsLate' => $monthsLate,
            'hasPenalty' => $interest > 0,
            'paymentMonths' => $paymentMonths,
            'lastPaymentDate' => $lastPaymentDate
        ]
    ]);
    
    $stmt->close();
    $stmt_payments->close();
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}

$conn->close();
?>

