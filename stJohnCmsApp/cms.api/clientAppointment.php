<?php
// clientAppointment.php

// Suppress error output for clean JSON responses
ini_set('display_errors', 0);
ini_set('display_startup_errors', 0);
error_reporting(E_ALL);

// Set headers
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

// Database Connection
try {
    require_once "db_connect.php";
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => "Database connection failed: " . $e->getMessage()]);
    exit;
}

// =========================================================================
// POST: Save New Appointment
// =========================================================================
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $conn->begin_transaction();
    try {
        $data = json_decode(file_get_contents("php://input"), true);
        
        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new Exception("Invalid JSON data provided.");
        }

        // Extract and validate required fields
        $required_fields = ["user_name", "user_email", "user_address", "user_phone", "appointment_date", "appointment_time", "appointment_purpose"];
        foreach ($required_fields as $field) {
            if (empty($data[$field])) {
                throw new Exception("Missing required field: " . $field);
            }
        }

        $clientName = $data["user_name"];
        $clientEmail = $data["user_email"];
        $clientAddress = $data["user_address"];
        $clientContactNumber = $data["user_phone"];
        $dateRequested = $data["appointment_date"];
        $time = $data["appointment_time"];
        $purpose = $data["appointment_purpose"];

        // === SERVER-SIDE VALIDATION ===
        
        // 1. Validate date is not in the past
        $today = new DateTime();
        $today->setTime(0, 0, 0); // Set time to midnight for accurate date comparison
        $requestedDate = new DateTime($dateRequested);
        if ($requestedDate < $today) {
            throw new Exception("Appointments cannot be scheduled for a past date.");
        }
        
        // 2. Validate time is within 7 AM and 4 PM
        $time_obj = new DateTime($time);
        $start_time = new DateTime('07:00');
        $end_time = new DateTime('16:00');
        if ($time_obj < $start_time || $time_obj > $end_time) {
            throw new Exception("Appointment time must be between 7:00 AM and 4:00 PM.");
        }
        
        // 3. Validate 2-hour interval
        $stmt = $conn->prepare("SELECT time FROM appointments WHERE dateRequested = ?");
        if (!$stmt) throw new Exception("Prepare failed (check existing): " . $conn->error);
        
        $stmt->bind_param("s", $dateRequested);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $new_time_seconds = strtotime($time);
        $two_hours_seconds = 2 * 60 * 60;

        while ($row = $result->fetch_assoc()) {
            $existing_time_seconds = strtotime($row['time']);
            if (abs($new_time_seconds - $existing_time_seconds) < $two_hours_seconds) {
                throw new Exception("This time slot is unavailable. It is within 2 hours of another scheduled appointment.");
            }
        }
        $stmt->close();
        
        // If all validations pass, insert the new appointment
        $stmt = $conn->prepare("
            INSERT INTO appointments (
                clientName, clientEmail, clientAddress, clientContactNumber, 
                dateRequested, time, purpose, status 
            ) VALUES (?, ?, ?, ?, ?, ?, ?, 'scheduled')
        ");
        if (!$stmt) throw new Exception("Prepare failed (insert): " . $conn->error);
        
        $stmt->bind_param("sssssss", 
            $clientName, 
            $clientEmail, 
            $clientAddress,
            $clientContactNumber, 
            $dateRequested, 
            $time, 
            $purpose
        );

        if ($stmt->execute()) {
            $conn->commit();
            echo json_encode(["status" => "success", "message" => "Appointment request submitted successfully."]);
        } else {
            throw new Exception("Database insert failed: " . $stmt->error);
        }

    } catch (Exception $e) {
        $conn->rollback();
        http_response_code(400); // Bad Request for validation errors
        echo json_encode(["status" => "error", "message" => $e->getMessage()]);
    } finally {
        if (isset($stmt)) $stmt->close();
        if (isset($conn)) $conn->close();
    }
    exit;
}

// =========================================================================
// GET: Fetch All Appointments
// =========================================================================
if ($_SERVER["REQUEST_METHOD"] === "GET") {
    try {
        $result = $conn->query("
            SELECT 
                appointmentId AS id, 
                clientName AS client, 
                dateRequested AS date, 
                TIME_FORMAT(time, '%H:%i') AS time, -- Format time to HH:MM
                purpose AS notes,
                status
            FROM appointments
            ORDER BY date, time
        ");
            
        if (!$result) {
            throw new Exception("Query failed: " . $conn->error);
        }
        
        $rows = [];
        while ($row = $result->fetch_assoc()) {
            $rows[] = $row;
        }
        
        echo json_encode($rows);
        
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(["status" => "error", "message" => $e->getMessage()]);
    } finally {
        if (isset($conn)) $conn->close();
    }
    exit;
}