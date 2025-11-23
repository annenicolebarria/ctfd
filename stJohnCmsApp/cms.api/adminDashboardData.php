<?php
session_start();
require_once "db_connect.php";
require_once "auth_helper.php";

// Enable CORS for cross-origin requests
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

// Check authentication
if (!isAuthenticated()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Authentication required']);
    exit;
}

// Check if user has admin or secretary role
if (!isAdminOrSecretary()) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Access denied. Admin or Secretary role required.']);
    exit;
}

try {
    // Fetch financial data
    $financialData = getFinancialData($conn);
    
    // Fetch lot statistics
    $lotStats = getLotStatistics($conn);
    
    // Combine all data
    $response = [
        'success' => true,
        'data' => [
            'financial' => $financialData,
            'lotStats' => $lotStats
        ]
    ];
    
    echo json_encode($response);
    
} catch (Exception $e) {
    error_log("Dashboard data error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Error fetching dashboard data: ' . $e->getMessage()
    ]);
}

function getFinancialData($conn) {
    // Get this week's earnings (confirmed payments from Monday to Sunday of current week)
    $today = date('Y-m-d');
    $dayOfWeek = date('w'); // 0 = Sunday, 1 = Monday, ..., 6 = Saturday
    $daysFromMonday = ($dayOfWeek == 0) ? 6 : ($dayOfWeek - 1); // Convert Sunday to last day of week
    
    $thisWeekStart = date('Y-m-d', strtotime("-$daysFromMonday days"));
    $thisWeekEnd = date('Y-m-d', strtotime("+$daysFromMonday days"));
    
    $sql = "SELECT 
                SUM(amount) as weeklyEarning,
                COUNT(*) as weeklyPayments
            FROM payments 
            WHERE status = 'Confirmed' 
            AND DATE(datePaid) >= ? 
            AND DATE(datePaid) <= ?";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $thisWeekStart, $today);
    $stmt->execute();
    $result = $stmt->get_result();
    $thisWeek = $result->fetch_assoc();
    
    // Get last week's earnings
    $lastWeekStart = date('Y-m-d', strtotime("-$daysFromMonday days -7 days"));
    $lastWeekEnd = date('Y-m-d', strtotime("-$daysFromMonday days -1 days"));
    
    $sql = "SELECT 
                SUM(amount) as lastWeekEarning,
                COUNT(*) as lastWeekPayments
            FROM payments 
            WHERE status = 'Confirmed' 
            AND DATE(datePaid) >= ? 
            AND DATE(datePaid) <= ?";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $lastWeekStart, $lastWeekEnd);
    $stmt->execute();
    $result = $stmt->get_result();
    $lastWeek = $result->fetch_assoc();
    
    // Get outstanding balances (pending payments)
    $sql = "SELECT 
                SUM(amount) as outstandingAmount,
                COUNT(*) as outstandingCount
            FROM payments 
            WHERE status IN ('Pending', 'Deferred')";
    
    $result = $conn->query($sql);
    $outstanding = $result->fetch_assoc();
    
    return [
        'weeklyEarning' => $thisWeek['weeklyEarning'] ?? 0,
        'weeklyPayments' => $thisWeek['weeklyPayments'] ?? 0,
        'lastWeekEarning' => $lastWeek['lastWeekEarning'] ?? 0,
        'lastWeekPayments' => $lastWeek['lastWeekPayments'] ?? 0,
        'outstandingBalances' => $outstanding['outstandingAmount'] ?? 0,
        'outstandingCount' => $outstanding['outstandingCount'] ?? 0
    ];
}

function getLotStatistics($conn) {
    // Get total lots
    $sql = "SELECT COUNT(*) as totalLots FROM lots";
    $result = $conn->query($sql);
    $totalLots = $result->fetch_assoc()['totalLots'];
    
    // Get reserved lots (active reservations, excluding cancelled/rejected/archived/deleted)
    $sql = "SELECT COUNT(DISTINCT r.lotId) as reservedLots 
            FROM reservations r
            WHERE LOWER(TRIM(r.status)) NOT IN ('cancelled', 'archived', 'deleted', 'rejected')
            AND (r.status IS NOT NULL AND r.status != '')";
    $result = $conn->query($sql);
    $reservedLots = $result->fetch_assoc()['reservedLots'];
    
    // Get occupied lots (lots with active burials - not exhumed)
    $sql = "SELECT COUNT(DISTINCT b.lotId) as occupiedLots 
            FROM burials b
            WHERE b.status NOT IN ('Exhumed', 'Archived', 'Deleted')
            AND b.deceasedName IS NOT NULL";
    $result = $conn->query($sql);
    $occupiedLots = $result->fetch_assoc()['occupiedLots'];
    
    // Calculate available lots (total - reserved - occupied)
    $availableLots = max(0, $totalLots - $reservedLots - $occupiedLots);
    
    return [
        'totalLots' => $totalLots,
        'availableLots' => $availableLots,
        'reservedLots' => $reservedLots,
        'occupiedLots' => $occupiedLots
    ];
}

$conn->close();
?>
