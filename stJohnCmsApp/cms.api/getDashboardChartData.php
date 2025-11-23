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
    $chartType = $_GET['type'] ?? 'weekly';
    
    if ($chartType === 'weekly') {
        // Get weekly earnings for last 6 weeks
        $weeklyData = getWeeklyEarnings($conn);
        echo json_encode([
            'success' => true,
            'type' => 'weekly',
            'labels' => $weeklyData['labels'],
            'data' => $weeklyData['amounts']
        ]);
    } elseif ($chartType === 'monthly') {
        // Get monthly reservations for last 6 months
        $monthlyData = getMonthlyReservations($conn);
        echo json_encode([
            'success' => true,
            'type' => 'monthly',
            'labels' => $monthlyData['labels'],
            'data' => $monthlyData['counts']
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid chart type']);
    }
    
} catch (Exception $e) {
    error_log("Dashboard chart data error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Error fetching chart data: ' . $e->getMessage()
    ]);
}

function getWeeklyEarnings($conn) {
    $labels = [];
    $amounts = [];
    $today = date('Y-m-d');
    $dayOfWeek = date('w'); // 0 = Sunday, 1 = Monday, ..., 6 = Saturday
    $daysFromMonday = ($dayOfWeek == 0) ? 6 : ($dayOfWeek - 1);
    
    // Get last 6 weeks
    for ($i = 5; $i >= 0; $i--) {
        // Calculate week start (Monday) and end (Sunday)
        $weekStartDaysAgo = $daysFromMonday + ($i * 7);
        $weekStart = date('Y-m-d', strtotime("-$weekStartDaysAgo days"));
        
        if ($i === 0) {
            // Current week ends today
            $weekEnd = $today;
        } else {
            // Previous weeks end on Sunday (6 days after Monday)
            $weekEnd = date('Y-m-d', strtotime("-$weekStartDaysAgo days +6 days"));
        }
        
        // Format label
        $weekStartFormatted = date('M d', strtotime($weekStart));
        $weekEndFormatted = date('M d', strtotime($weekEnd));
        $labels[] = "Week " . (6 - $i) . "\n($weekStartFormatted - $weekEndFormatted)";
        
        // Get earnings for this week
        $sql = "SELECT 
                    COALESCE(SUM(amount), 0) as total
                FROM payments 
                WHERE status = 'Confirmed' 
                AND DATE(datePaid) >= ? 
                AND DATE(datePaid) <= ?";
        
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $weekStart, $weekEnd);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $amounts[] = floatval($row['total'] ?? 0);
        $stmt->close();
    }
    
    return [
        'labels' => $labels,
        'amounts' => $amounts
    ];
}

function getMonthlyReservations($conn) {
    $labels = [];
    $counts = [];
    
    // Get last 6 months
    for ($i = 5; $i >= 0; $i--) {
        // Calculate month start and end
        $monthStart = date('Y-m-01', strtotime("-$i months"));
        $monthEnd = date('Y-m-t', strtotime("-$i months")); // Last day of month
        
        // Format label
        $labels[] = date('M Y', strtotime("-$i months"));
        
        // Get reservations for this month (exclude cancelled/rejected/archived/deleted)
        $sql = "SELECT COUNT(*) as total
                FROM reservations
                WHERE DATE(createdAt) >= ? 
                AND DATE(createdAt) <= ?
                AND (LOWER(TRIM(status)) NOT IN ('cancelled', 'archived', 'deleted', 'rejected')
                     OR status IS NULL
                     OR status = '')";
        
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $monthStart, $monthEnd);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $counts[] = intval($row['total'] ?? 0);
        $stmt->close();
    }
    
    return [
        'labels' => $labels,
        'counts' => $counts
    ];
}

$conn->close();
?>

