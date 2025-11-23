<?php
// FILE: /cms.api/clientMaintenanceRequest.php
require_once "db_connect.php";
session_start();
// Enable CORS for cross-origin requests
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["success" => false, "message" => "User not logged in"]);
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $reservationId = $_POST['reservationId'] ?? null;
    $serviceType = $_POST['serviceType'] ?? null;
    $notes = $_POST['notes'] ?? "";
    $userId = $_SESSION['user_id'];

    if (empty($reservationId) || empty($serviceType)) {
        echo json_encode(["success" => false, "message" => "Missing required fields"]);
        exit;
    }

    // ✅ Step 1: Fetch the lotId and lot details directly from the reservation first
    $reservationQuery = $conn->prepare("SELECT lotId, area, block, rowNumber, lotNumber FROM reservations WHERE reservationId = ?");
    $reservationQuery->bind_param("i", $reservationId);
    $reservationQuery->execute();
    $reservationResult = $reservationQuery->get_result();

    if ($reservationResult->num_rows === 0) {
        echo json_encode(["success" => false, "message" => "Invalid reservation ID — no reservation found."]);
        exit;
    }

    $reservationRow = $reservationResult->fetch_assoc();
    $lotId = $reservationRow['lotId'];
    $area = $reservationRow['area'];
    $block = $reservationRow['block'];
    $rowNumber = $reservationRow['rowNumber'];
    $lotNumber = $reservationRow['lotNumber'];
    $reservationQuery->close();
    
    if (!$lotId) {
        echo json_encode(["success" => false, "message" => "Lot ID not found for this reservation."]);
        exit;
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
        echo json_encode([
            "success" => false, 
            "message" => "This lot has reached the limit of 3 maintenance requests per week. Please try again next week."
        ]);
        exit;
    }

    // ✅ Step 2: Insert the maintenance request with full details
    $sql = "INSERT INTO maintenancerequest 
            (userId, reservationId, lotId, area, block, rowNumber, lotNumber, serviceType, requestedDate, notes, status)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW(), ?, 'Pending')";

    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        echo json_encode(["success" => false, "message" => "SQL Prepare Failed: " . $conn->error]);
        exit;
    }

    $stmt->bind_param("iiississs", 
        $userId, 
        $reservationId, 
        $lotId, 
        $area, 
        $block, 
        $rowNumber, 
        $lotNumber, 
        $serviceType, 
        $notes
    );

    if ($stmt->execute()) {
        echo json_encode(["success" => true, "message" => "Maintenance request submitted successfully."]);
    } else {
        echo json_encode(["success" => false, "message" => "Submission Failed (DB Error): " . $stmt->error]);
    }

    $stmt->close();
}

$conn->close();
?>
