<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
header('Content-Type: application/json');
require_once __DIR__ . '/db_connect.php';
require_once __DIR__ . '/auth_helper.php';

// Only admin and secretary can access
if (!isAdminOrSecretary()) {
    http_response_code(403);
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit;
}

try {
    // Get all active reservations with payment information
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
            r.clientValidId,
            lt.typeName AS lotType,
            lt.price AS totalPrice,
            COALESCE(r.monthlyPayment, lt.monthlyPayment, 0) AS monthlyPayment,
            COALESCE(lt.paymentMonths, 50) AS paymentMonths,
            u.email,
            u.firstName,
            u.lastName,
            -- Latest payment metadata
            (
                SELECT CASE WHEN p.paymentMethodId = 1 THEN 'GCash' WHEN p.paymentMethodId = 2 THEN 'Bank Transfer' WHEN p.paymentMethodId = 3 THEN 'Cash' ELSE 'N/A' END
                FROM payments p
                WHERE p.reservationId = r.reservationId
                ORDER BY COALESCE(p.createdAt, p.datePaid, p.paymentId) DESC LIMIT 1
            ) AS lastPaymentMethod,
            (
                SELECT p.reference FROM payments p WHERE p.reservationId = r.reservationId ORDER BY COALESCE(p.createdAt, p.datePaid, p.paymentId) DESC LIMIT 1
            ) AS lastPaymentReference,
            (
                SELECT p.status FROM payments p WHERE p.reservationId = r.reservationId ORDER BY COALESCE(p.createdAt, p.datePaid, p.paymentId) DESC LIMIT 1
            ) AS lastPaymentStatus,
            -- Calculate total paid
            COALESCE((
                SELECT SUM(p.amount) 
                FROM payments p 
                WHERE p.reservationId = r.reservationId 
                AND p.status IN ('Confirmed', 'Paid', 'Partially Paid', 'Completed')
            ), 0) AS totalPaid,
            -- Count payments for this reservation (so we can show fully-paid reservations with payments)
            (
                SELECT COUNT(1)
                FROM payments p2
                WHERE p2.reservationId = r.reservationId
            ) AS paymentCount,
            -- Get last payment date
            (
                SELECT MAX(p.datePaid) 
                FROM payments p 
                WHERE p.reservationId = r.reservationId 
                AND p.status IN ('Confirmed', 'Paid', 'Partially Paid', 'Completed')
            ) AS lastPaymentDate,
            -- First/initial payment (down payment) amount
            (
                SELECT p.amount
                FROM payments p
                WHERE p.reservationId = r.reservationId
                AND p.status IN ('Confirmed', 'Paid', 'Partially Paid', 'Completed')
                ORDER BY COALESCE(p.createdAt, p.datePaid, p.paymentId) ASC
                LIMIT 1
            ) AS downPayment,
            -- Get next due date (based on last payment or reservation date)
            NULL AS nextDueDate
        FROM reservations r
        LEFT JOIN lot_types lt ON r.lotTypeId = lt.lotTypeId
        LEFT JOIN user u ON r.userId = u.userId
        WHERE r.status IN ('Reserved', 'On Process', 'Reserved Slot', 'Paid')
        ORDER BY r.reservationDate DESC, r.reservationId DESC
    ";

    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $result = $stmt->get_result();

    $receivables = [];
    $totalOutstanding = 0;
    $totalOverdue = 0;
    $agingBuckets = [
        'current' => 0,      // 0-30 days
        'days30' => 0,       // 31-60 days
        'days60' => 0,       // 61-90 days
        'days90' => 0        // 90+ days
    ];

    $now = new DateTime();

    while ($row = $result->fetch_assoc()) {
        $totalPrice = floatval($row['totalPrice']);
        $totalPaid = floatval($row['totalPaid']);
        $outstanding = max(0, $totalPrice - $totalPaid);

        // Skip fully paid reservations only when there are NO payments recorded for it.
        // This ensures walk-in payments (which may fully settle the amount at creation)
        // still appear in Accounts Receivable for auditing/visibility.
        $paymentCount = intval($row['paymentCount'] ?? 0);
        if ($outstanding <= 0 && $paymentCount === 0) {
            continue; // Skip fully paid with no payments
        }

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

        // Determine next due date
        $nextDue = null;
        if ($row['lastPaymentDate']) {
            // Estimate next due (30 days from last payment)
            $lastPayment = new DateTime($row['lastPaymentDate']);
            $lastPayment->modify('+30 days');
            $nextDue = $lastPayment->format('Y-m-d');
        } else {
            // If no payments yet, use reservation date + 30 days
            $resDate = new DateTime($row['reservationDate']);
            $resDate->modify('+30 days');
            $nextDue = $resDate->format('Y-m-d');
        }

        // Calculate days overdue
        $daysOverdue = 0;
        if ($nextDue) {
            $dueDate = new DateTime($nextDue);
            if ($dueDate < $now) {
                $daysOverdue = $now->diff($dueDate)->days;
            }
        }

        // Categorize into aging buckets
        $agingCategory = 'current';
        if ($daysOverdue > 90) {
            $agingCategory = 'days90';
        } elseif ($daysOverdue > 60) {
            $agingCategory = 'days60';
        } elseif ($daysOverdue > 30) {
            $agingCategory = 'days30';
        }

        $receivable = [
            'reservationId' => $row['reservationId'],
            'userId' => $row['userId'],
            'clientName' => $row['clientName'],
            'contactNumber' => $row['contactNumber'],
            'address' => $row['address'],
            'email' => $row['email'],
            'lotDisplay' => "Area {$row['area']}, Block {$row['block']}, Row {$row['rowNumber']}, Lot {$row['lotNumber']}",
            'lotType' => $row['lotType'],
            'totalPrice' => $totalPrice,
            'monthlyPayment' => floatval($row['monthlyPayment']),
            'totalPaid' => $totalPaid,
            'downPayment' => floatval($row['downPayment'] ?? 0),
            'outstanding' => $outstanding,
            'penalty' => $interest, // Keep 'penalty' key for backward compatibility
            'interest' => $interest,
            'totalWithPenalty' => $totalWithPenalty,
            'paymentMonths' => $paymentMonths,
            'reservationDate' => $row['reservationDate'],
            'lastPaymentDate' => $row['lastPaymentDate'],
            'lastPaymentMethod' => $row['lastPaymentMethod'] ?? null,
            'lastPaymentReference' => $row['lastPaymentReference'] ?? null,
            'lastPaymentStatus' => $row['lastPaymentStatus'] ?? null,
            'nextDueDate' => $nextDue,
            'daysOverdue' => $daysOverdue,
            'monthsLate' => $monthsLate,
            'agingCategory' => $agingCategory,
            'status' => $row['reservationStatus'],
            'clientValidId' => $row['clientValidId']
        ];

        $receivables[] = $receivable;
        $totalOutstanding += $totalWithPenalty;

        if ($daysOverdue > 0) {
            $totalOverdue += $totalWithPenalty;
        }

        // Update aging buckets
        $agingBuckets[$agingCategory] += $totalWithPenalty;
    }

    $stmt->close();

    // Calculate summary statistics
    $summary = [
        'totalAccounts' => count($receivables),
        'totalOutstanding' => $totalOutstanding,
        'totalOverdue' => $totalOverdue,
        'totalCurrent' => $totalOutstanding - $totalOverdue,
        'agingBuckets' => $agingBuckets
    ];

    echo json_encode([
        'status' => 'success',
        'data' => $receivables,
        'summary' => $summary
    ]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}

$conn->close();
?>