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

$burialId = isset($data['burialId']) ? intval($data['burialId']) : 0;
$exhumationDate = isset($data['exhumationDate']) ? trim($data['exhumationDate']) : '';
$notes = isset($data['notes']) ? trim($data['notes']) : '';

// Validation
if (!$burialId || !$exhumationDate) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Missing required fields']);
    exit;
}

try {
    $conn->begin_transaction();

    // Update burial status to Exhumed
    $stmt = $conn->prepare("UPDATE burials SET status = 'Exhumed', updatedAt = NOW() WHERE burialId = ?");
    $stmt->bind_param("i", $burialId);
    $stmt->execute();

    if ($stmt->affected_rows === 0) {
        throw new Exception('Burial record not found');
    }
    $stmt->close();

    // Get lot info to update lot status
    $stmt = $conn->prepare("SELECT area, block, rowNumber, lotNumber, lotId FROM burials WHERE burialId = ?");
    $stmt->bind_param("i", $burialId);
    $stmt->execute();
    $result = $stmt->get_result();
    $burial = $result->fetch_assoc();
    $stmt->close();

    if ($burial && $burial['lotId']) {
        // Update lot status to "Reserved" (Yellow) after exhumation - body has been removed/exhumed
        $updateLot = $conn->prepare("UPDATE lots SET status = 'Reserved', updatedAt = NOW() WHERE lotId = ?");
        $updateLot->bind_param("i", $burial['lotId']);
        $updateLot->execute();
        $updateLot->close();
        
        // Also update reservation status back to Reserved if it was Occupied
        $updateReservation = $conn->prepare("UPDATE reservations SET status = 'Reserved', updatedAt = NOW() WHERE lotId = ? AND status = 'Occupied'");
        $updateReservation->bind_param("i", $burial['lotId']);
        $updateReservation->execute();
        $updateReservation->close();
    }

    // Log activity
    logActivity('BURIAL', [
        'type' => 'Exhumation',
        'burial_id' => $burialId,
        'exhumation_date' => $exhumationDate,
        'notes' => $notes
    ]);

    $conn->commit();

    echo json_encode([
        'status' => 'success',
        'message' => 'Exhumation processed successfully'
    ]);

} catch (Exception $e) {
    $conn->rollback();
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}

$conn->close();
?>

