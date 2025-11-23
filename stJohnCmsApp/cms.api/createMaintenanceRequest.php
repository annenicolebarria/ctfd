<?php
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

$data = json_decode(file_get_contents('php://input'), true);

$userId = isset($data['userId']) ? intval($data['userId']) : 0;
$reservationId = isset($data['reservationId']) ? intval($data['reservationId']) : 0;
$serviceType = isset($data['serviceType']) ? trim($data['serviceType']) : '';
$requestedDate = isset($data['requestedDate']) ? trim($data['requestedDate']) : '';
$notes = isset($data['notes']) ? trim($data['notes']) : '';
$area = isset($data['area']) ? trim($data['area']) : '';
$block = isset($data['block']) ? trim($data['block']) : '';
$rowNumber = isset($data['rowNumber']) ? trim($data['rowNumber']) : '';
$lotNumber = isset($data['lotNumber']) ? trim($data['lotNumber']) : '';

// Validation
if (!$userId || !$reservationId || !$serviceType || !$requestedDate) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Missing required fields']);
    exit;
}

try {
    // Get client name and lot details from reservation first
    $stmt = $conn->prepare("SELECT clientName, contactNumber, lotId FROM reservations WHERE reservationId = ?");
    $stmt->bind_param("i", $reservationId);
    $stmt->execute();
    $result = $stmt->get_result();
    $reservation = $result->fetch_assoc();
    $stmt->close();

    if (!$reservation) {
        throw new Exception('Reservation not found');
    }

    $lotId = isset($reservation['lotId']) ? intval($reservation['lotId']) : 0;
    
    if (!$lotId) {
        throw new Exception('Lot ID not found for this reservation');
    }

    // ✅ Check 3x per week per LOT limit (not per user)
    $now = new DateTime();
    $startOfWeek = clone $now;
    $startOfWeek->modify('monday this week')->setTime(0, 0, 0);
    $endOfWeek = clone $startOfWeek;
    $endOfWeek->modify('+6 days')->setTime(23, 59, 59);
    
    $checkLimit = $conn->prepare("
        SELECT COUNT(*) as requestCount 
        FROM maintenancerequest 
        WHERE lotId = ? 
        AND DATE(createdAt) >= ? 
        AND DATE(createdAt) <= ?
        AND status NOT IN ('Cancelled', 'Rejected')
    ");
    $startDateStr = $startOfWeek->format('Y-m-d');
    $endDateStr = $endOfWeek->format('Y-m-d');
    $checkLimit->bind_param("iss", $lotId, $startDateStr, $endDateStr);
    $checkLimit->execute();
    $limitResult = $checkLimit->get_result();
    $limitRow = $limitResult->fetch_assoc();
    $checkLimit->close();
    
    if ($limitRow && intval($limitRow['requestCount']) >= 3) {
        http_response_code(400);
        echo json_encode([
            'status' => 'error', 
            'message' => 'This lot has reached the limit of 3 maintenance requests per week. Please try again next week.'
        ]);
        exit;
    }

    // ✅ For walk-in maintenance from admin, status should be 'Completed' (done immediately)
    // This is admin/secretary creating maintenance request, so it's automatically completed
    $status = 'Completed';

    // Insert maintenance request with lotId and rowNumber for walk-in compatibility
    $stmt = $conn->prepare("
        INSERT INTO maintenancerequest 
        (userId, reservationId, lotId, serviceType, status, requestedDate, notes, area, block, rowNumber, lotNumber, createdAt)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())
    ");
    
    $stmt->bind_param("iiissssssss", 
        $userId, 
        $reservationId,
        $lotId,
        $serviceType,
        $status,  // 'Completed' for walk-in admin maintenance
        $requestedDate, 
        $notes,
        $area,
        $block,
        $rowNumber,
        $lotNumber
    );

    if (!$stmt->execute()) {
        throw new Exception("Failed to create maintenance request: " . $stmt->error);
    }

    $requestId = $conn->insert_id;
    $stmt->close();

    // Log activity
    logActivity('MAINTENANCE', [
        'type' => 'Create Maintenance Request',
        'request_id' => $requestId,
        'service_type' => $serviceType,
        'reservation_id' => $reservationId
    ]);

    echo json_encode([
        'status' => 'success',
        'message' => 'Maintenance request created successfully',
        'requestId' => $requestId
    ]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}

$conn->close();
?>

