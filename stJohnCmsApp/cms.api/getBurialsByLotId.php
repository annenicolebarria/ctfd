<?php
session_start();
header('Content-Type: application/json');
require_once __DIR__ . '/db_connect.php';
require_once __DIR__ . '/auth_helper.php';

// Allow clients to access their own burial info, admin/secretary can access all
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit;
}

$userId = $_SESSION['user_id'];
$role = getCurrentUserRole();

$lotId = isset($_GET['lotId']) ? intval($_GET['lotId']) : 0;
$reservationId = isset($_GET['reservationId']) ? intval($_GET['reservationId']) : 0;

if (!$lotId && !$reservationId) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Missing lot ID or reservation ID']);
    exit;
}

try {
    if ($lotId > 0) {
        // If client, only show burials for their own lots
        if ($role === 'Client') {
            $sql = "
                SELECT b.burialId, b.deceasedName, b.burialDate, b.status
                FROM burials b
                INNER JOIN lots l ON b.lotId = l.lotId
                WHERE b.lotId = ? 
                AND l.userId = ?
                AND b.status NOT IN ('Exhumed', 'Archived', 'Deleted')
                ORDER BY b.burialDate DESC
            ";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ii", $lotId, $userId);
        } else {
            $sql = "
                SELECT burialId, deceasedName, burialDate, status
                FROM burials
                WHERE lotId = ? AND status NOT IN ('Exhumed', 'Archived', 'Deleted')
                ORDER BY burialDate DESC
            ";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $lotId);
        }
    } else {
        // Get lotId from reservation
        if ($role === 'Client') {
            $getLot = $conn->prepare("SELECT lotId FROM reservations WHERE reservationId = ? AND userId = ?");
            $getLot->bind_param("ii", $reservationId, $userId);
        } else {
            $getLot = $conn->prepare("SELECT lotId FROM reservations WHERE reservationId = ?");
            $getLot->bind_param("i", $reservationId);
        }
        $getLot->execute();
        $lotResult = $getLot->get_result();
        $reservation = $lotResult->fetch_assoc();
        $getLot->close();

        if (!$reservation || !$reservation['lotId']) {
            throw new Exception('Reservation or lot not found');
        }

        $lotId = $reservation['lotId'];
        // If client, only show burials for their own lots
        if ($role === 'Client') {
            $sql = "
                SELECT b.burialId, b.deceasedName, b.burialDate, b.status
                FROM burials b
                INNER JOIN lots l ON b.lotId = l.lotId
                WHERE b.lotId = ? 
                AND l.userId = ?
                AND b.status NOT IN ('Exhumed', 'Archived', 'Deleted')
                ORDER BY b.burialDate DESC
            ";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ii", $lotId, $userId);
        } else {
            $sql = "
                SELECT burialId, deceasedName, burialDate, status
                FROM burials
                WHERE lotId = ? AND status NOT IN ('Exhumed', 'Archived', 'Deleted')
                ORDER BY burialDate DESC
            ";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $lotId);
        }
    }

    $stmt->execute();
    $result = $stmt->get_result();
    
    $burials = [];
    while ($row = $result->fetch_assoc()) {
        $burials[] = [
            'burialId' => $row['burialId'],
            'deceasedName' => $row['deceasedName'],
            'burialDate' => $row['burialDate'],
            'status' => $row['status']
        ];
    }
    $stmt->close();
    
    echo json_encode([
        'status' => 'success', 
        'data' => $burials
    ]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}

$conn->close();
?>

