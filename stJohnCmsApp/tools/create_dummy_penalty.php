<?php
// create_dummy_penalty.php
// Usage: open in browser or run via CLI
// Example: http://localhost/stJohnCmsApp/tools/create_dummy_penalty.php?lotId=14368&userId=1&monthsAgo=60&paidAmount=40000

require_once __DIR__ . '/../cms.api/db_connect.php';
header('Content-Type: application/json');

$lotId = isset($_GET['lotId']) ? intval($_GET['lotId']) : 0;
$userId = isset($_GET['userId']) ? intval($_GET['userId']) : 1;
$monthsAgo = isset($_GET['monthsAgo']) ? intval($_GET['monthsAgo']) : 60;
$paidAmount = isset($_GET['paidAmount']) ? floatval($_GET['paidAmount']) : 40000.0;
$clientName = $_GET['clientName'] ?? 'DUMMY PENALTY TEST';
$contact = $_GET['contact'] ?? '09171234567';

if (!$lotId) {
    echo json_encode(['status' => 'error', 'message' => 'Provide lotId as query param. See file for usage.']);
    exit;
}

try {
    $conn->begin_transaction();

    // Find lotTypeId from lots
    $stmt = $conn->prepare("SELECT lotTypeId, area, block, rowNumber, lotNumber FROM lots WHERE lotId = ? LIMIT 1");
    $stmt->bind_param('i', $lotId);
    $stmt->execute();
    $lot = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$lot) {
        throw new Exception('Lot not found for lotId=' . $lotId);
    }
    $lotTypeId = intval($lot['lotTypeId']);
    $area = $lot['area'] ?: 'N/A';
    $block = $lot['block'] ?: 'N/A';
    $rowNumber = $lot['rowNumber'] ?: 'N/A';
    $lotNumber = $lot['lotNumber'] ?: 'N/A';

    // Insert reservation with past reservationDate
    $reservationDate = (new DateTime())->modify("-{$monthsAgo} months")->format('Y-m-d');

    $insert = $conn->prepare("INSERT INTO reservations (userId, lotId, clientName, address, contactNumber, clientValidId, reservationDate, area, block, rowNumber, lotNumber, burialDepth, notes, status, createdAt, lotTypeId) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Reserved', NOW(), ?)");
    $clientValidId = 'N/A';
    $burialDepth = '4ft';
    $notes = 'Dummy reservation for penalty testing';
    // declare variables for bind_param (cannot pass expressions directly)
    $address = 'N/A';
    // types: userId(i), lotId(i), clientName(s), address(s), contactNumber(s), clientValidId(s), reservationDate(s), area(s), block(s), rowNumber(s), lotNumber(s), burialDepth(s), notes(s), lotTypeId(i)
    $insert->bind_param('iisssssssssssi', $userId, $lotId, $clientName, $address, $contact, $clientValidId, $reservationDate, $area, $block, $rowNumber, $lotNumber, $burialDepth, $notes, $lotTypeId);

    if (!$insert->execute()) {
        throw new Exception('Failed to insert reservation: ' . $insert->error);
    }
    $reservationId = $conn->insert_id;
    $insert->close();

    // Update lot
    $u = $conn->prepare("UPDATE lots SET status = 'Reserved', userId = ?, updatedAt = NOW() WHERE lotId = ?");
    $u->bind_param('ii', $userId, $lotId);
    if (!$u->execute()) {
        throw new Exception('Failed to update lot: ' . $u->error);
    }
    $u->close();

    // Insert payment (partial) - status Confirmed so it is counted
    $paymentStmt = $conn->prepare("INSERT INTO payments (reservationId, lotId, userId, clientName, paymentMethodId, month, amount, reference, document, status, createdAt) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'Confirmed', NOW())");
    $monthNow = (new DateTime())->format('F Y');
    $paymentMethodId = 3; // cash
    $reference = 'DUMMY-PEN-' . time();
    $document = '';
    // types: reservationId(i), lotId(i), userId(i), clientName(s), paymentMethodId(i), month(s), amount(d), reference(s), document(s)
    $paymentStmt->bind_param('iiisisdss', $reservationId, $lotId, $userId, $clientName, $paymentMethodId, $monthNow, $paidAmount, $reference, $document);
    if (!$paymentStmt->execute()) {
        throw new Exception('Failed to insert payment: ' . $paymentStmt->error);
    }
    $paymentId = $conn->insert_id;
    $paymentStmt->close();

    $conn->commit();

    // Compute expected interest using same formula as getAccountsReceivable
    // Get lot price
    $p = $conn->prepare("SELECT price, paymentMonths FROM lot_types WHERE lotTypeId = ? LIMIT 1");
    $p->bind_param('i', $lotTypeId);
    $p->execute();
    $lt = $p->get_result()->fetch_assoc();
    $p->close();
    $price = floatval($lt['price'] ?? 0);
    $paymentMonths = intval($lt['paymentMonths'] ?? 50);

    $outstanding = max(0, $price - $paidAmount);
    $now = new DateTime();
    $resDate = new DateTime($reservationDate);
    $monthsSinceReservation = ($now->diff($resDate)->days) / 30;
    $monthsLate = max(0, $monthsSinceReservation - $paymentMonths);
    $interest = 0;
    if ($monthsLate > 0 && $outstanding > 0) {
        $monthlyInterestRate = 0.02; // matches existing logic
        $interest = $outstanding * $monthlyInterestRate * $monthsLate;
    }

    echo json_encode([
        'status' => 'success',
        'reservationId' => $reservationId,
        'paymentId' => $paymentId,
        'lotId' => $lotId,
        'lotTypeId' => $lotTypeId,
        'price' => $price,
        'paidAmount' => $paidAmount,
        'outstanding' => $outstanding,
        'monthsSinceReservation' => round($monthsSinceReservation, 2),
        'paymentMonths' => $paymentMonths,
        'monthsLate' => round($monthsLate, 2),
        'expectedInterest' => round($interest, 2),
        'note' => 'Open Accounts Receivable page to verify penalty appears for this reservation.'
    ]);

} catch (Exception $e) {
    $conn->rollback();
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}

$conn->close();
?>