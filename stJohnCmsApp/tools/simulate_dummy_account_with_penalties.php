<?php
// simulate_dummy_account_with_penalties.php
// Usage (browser):
// http://localhost/stJohnCmsApp/tools/simulate_dummy_account_with_penalties.php?email=test@example.com&lotIds=10008,10058,10057&monthsAgo=120&paidAmount=10000

require_once __DIR__ . '/../cms.api/db_connect.php';
header('Content-Type: application/json');

// params
$email = $_GET['email'] ?? null;
$lotIdsParam = $_GET['lotIds'] ?? null; // comma separated
$monthsAgo = isset($_GET['monthsAgo']) ? intval($_GET['monthsAgo']) : 120;
$paidAmount = isset($_GET['paidAmount']) ? floatval($_GET['paidAmount']) : 10000.00;
$firstName = $_GET['firstName'] ?? 'DUMMY';
$lastName = $_GET['lastName'] ?? 'PENALTY';
$countWanted = isset($_GET['count']) ? intval($_GET['count']) : 3;

if (!$email) {
    // generate unique email
    $email = 'dummy_sim_' . time() . '@example.com';
}

try {
    $conn->begin_transaction();

    // create user if not exists (client role)
    $stmt = $conn->prepare("SELECT userId FROM user WHERE email = ? LIMIT 1");
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $res = $stmt->get_result();
    $existingUser = $res->fetch_assoc();
    $stmt->close();

    if ($existingUser) {
        $userId = intval($existingUser['userId']);
    } else {
        $passwordHash = password_hash('Password123!', PASSWORD_BCRYPT);
        $insertUser = $conn->prepare("INSERT INTO user (firstName, lastName, email, contactNumber, password, role, status, emergencyContactName, emergencyContactNumber, createdAt) VALUES (?, ?, ?, ?, ?, 'Client', 'Active', '', '', NOW())");
        $contact = '';
        $insertUser->bind_param('sssss', $firstName, $lastName, $email, $contact, $passwordHash);
        if (!$insertUser->execute()) {
            throw new Exception('Failed to create user: ' . $insertUser->error);
        }
        $userId = $conn->insert_id;
        $insertUser->close();
    }

    // Prepare lot list
    $lotIds = [];
    if ($lotIdsParam) {
        $parts = array_map('trim', explode(',', $lotIdsParam));
        foreach ($parts as $p) {
            if (is_numeric($p))
                $lotIds[] = intval($p);
        }
    }

    // If not enough lotIds provided, pick available lots to reach countWanted
    if (count($lotIds) < $countWanted) {
        $need = $countWanted - count($lotIds);
        $placeholders = str_repeat('?,', $need);
        // fetch available lots excluding ones already requested
        $query = "SELECT lotId FROM lots WHERE status = 'Available'";
        if (count($lotIds) > 0) {
            $in = implode(',', array_fill(0, count($lotIds), '?'));
            $query .= " AND lotId NOT IN ($in)";
        }
        $query .= " LIMIT $need";
        $types = '';
        $params = [];
        foreach ($lotIds as $id) {
            $types .= 'i';
            $params[] = $id;
        }
        $stmt = $conn->prepare($query);
        if ($stmt) {
            if (count($params) > 0) {
                $stmt->bind_param($types, ...$params);
            }
            $stmt->execute();
            $r = $stmt->get_result();
            while ($row = $r->fetch_assoc()) {
                $lotIds[] = intval($row['lotId']);
            }
            $stmt->close();
        }
    }

    if (count($lotIds) === 0) {
        throw new Exception('No lotIds available to create reservations. Provide lotIds or ensure available lots exist.');
    }

    $created = [];

    // Prepare statements for reuse
    $getLot = $conn->prepare("SELECT lotTypeId, area, block, rowNumber, lotNumber FROM lots WHERE lotId = ? LIMIT 1");
    // we'll build reservation INSERTs dynamically (validate lotTypeId first)
    $updateLot = $conn->prepare("UPDATE lots SET status = 'Reserved', userId = ?, updatedAt = NOW() WHERE lotId = ?");
    // we'll insert payments using a safe escaped query (avoids bind_param column-mismatch issues)
    $getLotType = $conn->prepare("SELECT price, paymentMonths FROM lot_types WHERE lotTypeId = ? LIMIT 1");

    foreach ($lotIds as $lotId) {
        // get lot
        $getLot->bind_param('i', $lotId);
        if (!$getLot->execute()) {
            throw new Exception('getLot execute failed: ' . $getLot->error);
        }
        $lot = $getLot->get_result()->fetch_assoc();

        if (!$lot) {
            // skip not found
            continue;
        }
        $lotTypeId = intval($lot['lotTypeId']);
        $area = $lot['area'] ?: 'N/A';
        $block = $lot['block'] ?: 'N/A';
        $rowNumber = $lot['rowNumber'] ?: 'N/A';
        $lotNumber = $lot['lotNumber'] ?: 'N/A';

        // insert reservation
        $clientName = 'DUMMY PENALTY ' . $lotId;
        $address = 'N/A';
        $contactNumber = $_GET['contact'] ?? '';
        $clientValidId = 'N/A';
        $reservationDate = (new DateTime())->modify("-{$monthsAgo} months")->format('Y-m-d');
        $burialDepth = '4ft';
        $notes = 'Simulated dummy reservation for penalty testing';

        // validate lotTypeId exists; if not, use NULL to avoid FK error
        $lotTypeExists = false;
        if ($lotTypeId) {
            $chk = $conn->prepare("SELECT 1 FROM lot_types WHERE lotTypeId = ? LIMIT 1");
            $chk->bind_param('i', $lotTypeId);
            $chk->execute();
            $rchk = $chk->get_result()->fetch_assoc();
            $chk->close();
            $lotTypeExists = (bool) $rchk;
        }

        // build escaped INSERT for reservation
        $escClientName = $conn->real_escape_string($clientName);
        $escAddress = $conn->real_escape_string($address);
        $escContact = $conn->real_escape_string($contactNumber);
        $escClientValidId = $conn->real_escape_string($clientValidId);
        $escReservationDate = $conn->real_escape_string($reservationDate);
        $escArea = $conn->real_escape_string($area);
        $escBlock = $conn->real_escape_string($block);
        $escRow = $conn->real_escape_string($rowNumber);
        $escLotNum = $conn->real_escape_string($lotNumber);
        $escBurialDepth = $conn->real_escape_string($burialDepth);
        $escNotes = $conn->real_escape_string($notes);

        if ($lotTypeExists) {
            $sqlRes = "INSERT INTO reservations (userId, lotId, clientName, address, contactNumber, clientValidId, reservationDate, area, block, rowNumber, lotNumber, burialDepth, notes, status, createdAt, lotTypeId) VALUES (" .
                intval($userId) . ", " . intval($lotId) . ", '" . $escClientName . "', '" . $escAddress . "', '" . $escContact . "', '" . $escClientValidId . "', '" . $escReservationDate . "', '" . $escArea . "', '" . $escBlock . "', '" . $escRow . "', '" . $escLotNum . "', '" . $escBurialDepth . "', '" . $escNotes . "', 'Reserved', NOW(), " . intval($lotTypeId) . ")";
        } else {
            $sqlRes = "INSERT INTO reservations (userId, lotId, clientName, address, contactNumber, clientValidId, reservationDate, area, block, rowNumber, lotNumber, burialDepth, notes, status, createdAt, lotTypeId) VALUES (" .
                intval($userId) . ", " . intval($lotId) . ", '" . $escClientName . "', '" . $escAddress . "', '" . $escContact . "', '" . $escClientValidId . "', '" . $escReservationDate . "', '" . $escArea . "', '" . $escBlock . "', '" . $escRow . "', '" . $escLotNum . "', '" . $escBurialDepth . "', '" . $escNotes . "', 'Reserved', NOW(), NULL)";
        }

        if (!$conn->query($sqlRes)) {
            throw new Exception('insertRes failed: ' . $conn->error . ' SQL: ' . $sqlRes);
        }
        $reservationId = $conn->insert_id;

        // update lot
        $updateLot->bind_param('ii', $userId, $lotId);
        if (!$updateLot->execute()) {
            throw new Exception('updateLot failed: ' . $updateLot->error);
        }

        // get lot_type price and paymentMonths
        $getLotType->bind_param('i', $lotTypeId);
        if (!$getLotType->execute()) {
            throw new Exception('getLotType failed: ' . $getLotType->error);
        }
        $lt = $getLotType->get_result()->fetch_assoc();
        $price = floatval($lt['price'] ?? 0);
        $paymentMonths = intval($lt['paymentMonths'] ?? 50);

        // If lot type missing or price is zero, use a sensible fallback price
        // so the simulation produces an outstanding balance and interest.
        if ($price <= 0) {
            $fallbackPrice = max(120000.00, floatval($paidAmount) * 10);
            $price = $fallbackPrice;
        }

        // decide payment amount
        $paymentAmt = ($price >= 100000) ? 100000.00 : $paidAmount;
        $monthNow = (new DateTime())->format('F Y');
        $reference = 'DUMMY-SIM-' . $lotId . '-' . time();
        $document = '';
        $paymentMethodId = 3;

        // build escaped INSERT for payments
        $escClientName = $conn->real_escape_string($clientName);
        $escMonth = $conn->real_escape_string($monthNow);
        $escReference = $conn->real_escape_string($reference);
        $escDocument = $conn->real_escape_string($document);
        $status = 'Confirmed';
        $sqlPay = "INSERT INTO payments (reservationId, userId, clientName, paymentMethodId, month, amount, reference, document, status, createdAt) VALUES (" .
            intval($reservationId) . ", " . intval($userId) . ", '" . $escClientName . "', " . intval($paymentMethodId) . ", '" . $escMonth . "', " . number_format($paymentAmt, 2, '.', '') . ", '" . $escReference . "', '" . $escDocument . "', '" . $status . "', NOW())";
        if (!$conn->query($sqlPay)) {
            throw new Exception('insertPayment failed: ' . $conn->error . ' SQL: ' . $sqlPay);
        }
        $paymentId = $conn->insert_id;

        // compute expected interest
        $totalPaid = $paymentAmt; // we only created one payment here; if other payments exist server uses SUM, but for simulation this is enough
        $outstanding = max(0, $price - $totalPaid);
        $now = new DateTime();
        $resDate = new DateTime($reservationDate);
        $monthsSinceReservation = ($now->diff($resDate)->days) / 30;
        $monthsLate = max(0, $monthsSinceReservation - $paymentMonths);
        $interest = 0;
        if ($monthsLate > 0 && $outstanding > 0) {
            $monthlyInterestRate = 0.02;
            $interest = $outstanding * $monthlyInterestRate * $monthsLate;
        }

        $created[] = [
            'lotId' => $lotId,
            'reservationId' => $reservationId,
            'paymentId' => $paymentId,
            'price' => $price,
            'paid' => $totalPaid,
            'outstanding' => $outstanding,
            'monthsSinceReservation' => round($monthsSinceReservation, 2),
            'paymentMonths' => $paymentMonths,
            'monthsLate' => round($monthsLate, 2),
            'expectedInterest' => round($interest, 2)
        ];
    }

    // close prepared statements
    $getLot->close();
    $updateLot->close();
    $getLotType->close();

    $conn->commit();

    echo json_encode(['status' => 'success', 'userId' => $userId, 'email' => $email, 'created' => $created]);

} catch (Exception $e) {
    $conn->rollback();
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}

$conn->close();

?>