<?php
// Start session first, before any output
session_start();

// Enable error reporting for debugging but don't show to user
error_reporting(E_ALL);
ini_set('display_errors', 0); 
ini_set('log_errors', 1); // Log errors to a file

// Start output buffering
ob_start();

require_once "db_connect.php";
require_once "auth_helper.php";
require_once "fpdf.php"; // The FPDF library


// Custom PDF Class with Advanced Table Generation for high-density data
class PDF_Report extends FPDF {
    private $reportTitle = 'Report';
    private $dateRange = '';
    private $isReservationReport = false;

    function SetReportMetadata($title, $isReservation = false, $startDate = null, $endDate = null) {
        $this->reportTitle = $title;
        $this->isReservationReport = $isReservation;
        if ($startDate && $endDate) {
            // --- CRITICAL SYNTAX ERROR FIXED HERE ---
            $this->dateRange = "Period: " . date("M j, Y", strtotime($startDate)) . " to " . date("M j, Y", strtotime($endDate));
        } else {
            $this->dateRange = "Generated on: " . date("M j, Y");
        }
    }

    function Header() {
        $this->SetFont('Arial', 'B', 14);
        $this->Cell(0, 8, 'Blessed Saint John Memorial', 0, 1, 'C');
        $this->SetFont('Arial', 'B', 11);
        $this->Cell(0, 8, $this->reportTitle, 0, 1, 'C');
        $this->SetFont('Arial', '', 9);
        $this->Cell(0, 5, $this->dateRange, 0, 1, 'C');
        $this->Ln(4);
    }

    function Footer() {
        $this->SetY(-12);
        $this->SetFont('Arial', 'I', 8);
        $this->Cell(0, 10, 'Page ' . $this->PageNo() . '/{nb}', 0, 0, 'C');
    }

    function FancyTable($header, $data, $widths) {
        $this->SetFillColor(255, 193, 7); $this->SetTextColor(0); $this->SetDrawColor(50, 50, 50); $this->SetLineWidth(.3);
        
        $fontSize = $this->isReservationReport ? 6 : 8;
        $this->SetFont('Arial', 'B', $fontSize);

        for ($i = 0; $i < count($header); $i++) { $this->Cell($widths[$i], 7, $header[$i], 1, 0, 'C', true); }
        $this->Ln();

        $this->SetFillColor(224, 235, 255); $this->SetTextColor(0); $this->SetFont('Arial', '', $fontSize);
        $fill = false;
        foreach ($data as $row) {
            $nb = 0;
            for ($i = 0; $i < count($row); $i++) { $nb = max($nb, $this->NbLines($widths[$i], (string)$row[$i])); }
            $h = ($fontSize == 6 ? 3.5 : 5) * $nb; 
            $this->CheckPageBreak($h);
            for ($i = 0; $i < count($row); $i++) {
                // --- FIX for editor warnings ---
                // Storing the position is essential for table layout.
                $current_x = (float)$this->GetX();
                $current_y = (float)$this->GetY();
                // -----------------------------
                $this->Rect($current_x, $current_y, $widths[$i], $h, 'DF');
                $this->MultiCell($widths[$i], ($fontSize == 6 ? 3.5 : 5), (string)$row[$i], 0, 'L');
                $this->SetXY($current_x + $widths[$i], $current_y);
            }
            $this->Ln($h);
            $fill = !$fill;
            $this->SetFillColor($fill ? 245 : 224, $fill ? 245 : 235, $fill ? 245 : 255);
        }
    }
    
    function CheckPageBreak($h) { if ($this->GetY() + $h > $this->PageBreakTrigger) $this->AddPage($this->CurOrientation, 'Legal'); }
    function NbLines($w, $txt) { $cw = &$this->CurrentFont['cw']; if ($w == 0) $w = $this->w - $this->rMargin - $this->x; $wmax = ($w - 2 * $this->cMargin) * 1000 / $this->FontSize; $s = str_replace("\r", '', $txt); $nb = strlen($s); if ($nb > 0 and $s[$nb - 1] == "\n") $nb--; $sep = -1; $i = 0; $j = 0; $l = 0; $nl = 1; while ($i < $nb) { $c = $s[$i]; if ($c == "\n") { $i++; $sep = -1; $j = $i; $l = 0; $nl++; continue; } if ($c == ' ') $sep = $i; if(isset($cw[$c])){$l += $cw[$c];} if ($l > $wmax) { if ($sep == -1) { if ($i == $j) $i++; } else $i = $sep + 1; $sep = -1; $j = $i; $l = 0; $nl++; } else $i++; } return $nl; }
    function ShowNoDataMessage() { $this->SetFont('Arial', 'I', 12); $this->Cell(0, 20, 'No records found for the selected criteria.', 0, 1, 'C'); }
}


// Main script logic
ob_clean();
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'] ?? '', ['Admin', 'Secretary'])) { http_response_code(403); exit; }
$reportType = $_GET['type'] ?? '';
$startDate = $_GET['start'] ?? '';
$endDate = $_GET['end'] ?? '';
if (empty($reportType)) { http_response_code(400); exit; }

try {
    $pdf = new PDF_Report();
    $header = []; $data = []; $widths = []; $reportTitle = '';

    switch ($reportType) {
        case 'appointment':
            $reportTitle = 'All Appointments Data';
            $reportData = generateGenericReport($conn, "appointments", "appointmentId", $startDate, $endDate);
            $header = ['ID', 'Name', 'Email', 'Address', 'Contact', 'Date Req.', 'Time', 'Purpose', 'Status', 'Created', 'Updated'];
            $widths = [10, 40, 50, 60, 25, 20, 15, 55, 18, 25, 25];
            foreach ($reportData as $row) $data[] = array_values($row);
            $pdf->SetReportMetadata($reportTitle, false, $startDate, $endDate);
            break;
        
        case 'financial':
            $reportTitle = 'All Payments Data';
            $reportData = generateFinancialReport($conn, $startDate, $endDate);
            $header = ['PayID', 'ResID', 'UID', 'MethodID', 'Client', 'Month', 'Amount', 'Date Paid', 'Reference', 'Status', 'Created', 'Updated'];
            $widths = [12, 12, 12, 16, 50, 20, 20, 30, 50, 20, 30, 30];
            foreach ($reportData as $row) $data[] = [$row['paymentId'], $row['reservationId'], $row['userId'], $row['paymentMethodId'], $row['firstName'].' '.$row['lastName'], $row['month'], $row['amount'], $row['datePaid'], $row['reference'], $row['status'], $row['createdAt'], $row['updatedAt']];
            $pdf->SetReportMetadata($reportTitle, false, $startDate, $endDate);
            break;

        case 'reservation':
            $reportTitle = 'All Reservations Data';
            $reportData = generateReservationReport($conn, $startDate, $endDate);
            $header = ['ID','UID','LID','Client','Address','Contact','Client ID','Deceased','Burial Date','Death Cert.','Deceased ID','Permit','Res Date','Area','Block','Row','Lot','Depth','Notes','Status','Created','Updated','LTID'];
            $widths = [  7,  7,  7,     23,       30,       18,         17,         23,           14,           17,             17,        17,        14,      8,      8,      8,    8,      10,      28,      11,      17,         17,       7];
            foreach ($reportData as $row) {
                $row['clientValidId'] = $row['clientValidId'] ? basename($row['clientValidId']) : '';
                $row['deathCertificate'] = $row['deathCertificate'] ? basename($row['deathCertificate']) : '';
                $row['deceasedValidId'] = $row['deceasedValidId'] ? basename($row['deceasedValidId']) : '';
                $row['burialPermit'] = $row['burialPermit'] ? basename($row['burialPermit']) : '';
                $data[] = array_values($row);
            }
            $pdf->SetReportMetadata($reportTitle, true, $startDate, $endDate);
            break;

        case 'maintenance':
            $reportTitle = 'All Maintenance Requests Data';
            $reportData = generateMaintenanceReport($conn, $startDate, $endDate);
            $header = ['ReqID','UID','ResID','LID','Client','Area','Block','Row','Lot','Service','Date Req.','Status','Notes','Created','Updated'];
            $widths = [ 10,  8,  10,   8,    40,      15,    15,    15,   15,     40,        25,       18,     60,       25,       25];
            foreach ($reportData as $row) {
                 $data[] = [$row['requestId'],$row['userId'],$row['reservationId'],$row['lotId'],$row['firstName'].' '.$row['lastName'],$row['area'],$row['block'],$row['rowNumber'],$row['lotNumber'],$row['serviceType'],$row['requestedDate'],$row['status'],$row['notes'],$row['createdAt'],$row['updatedAt']];
            }
            $pdf->SetReportMetadata($reportTitle, false, $startDate, $endDate);
            break;
            
        case 'burial':
            $reportTitle = 'All Burials Data';
            $reportData = generateBurialReport($conn, $startDate, $endDate);
            $header = ['ID','UID','LID','ResID','Client Name','Deceased','Location','Lot Type','Burial Date','Created','Updated'];
            $widths = [ 10, 10, 10,  12,       60,         60,        50,        40,         25,         30,       30];
            foreach ($reportData as $row) $data[] = [$row['burialId'],$row['userId'],$row['lotId'],$row['reservationId'],$row['firstName'].' '.$row['lastName'],$row['deceasedName'],$row['area'].'-'.$row['block'].'-'.$row['lotNumber'],$row['lotType'],$row['burialDate'],$row['createdAt'],$row['updatedAt']];
            $pdf->SetReportMetadata($reportTitle, false, $startDate, $endDate);
            break;

        case 'clients':
            $reportTitle = 'All Registered Clients Data';
            $reportData = generateClientsReport($conn); 
            $header = ['ID','First Name','Last Name','Email','Contact','Role','Status','Last Login','Emergency Name','Emergency Contact','Created','Updated'];
            $widths = [ 10,     30,          30,         55,     25,       18,    18,      28,          35,               28,                 30,       30];
            foreach ($reportData as $row) $data[] = array_values($row);
            $pdf->SetReportMetadata($reportTitle, false);
            break;

        case 'logs':
            $reportTitle = 'System Usage Logs';
            $reportData = generateLogsReport($conn, $startDate, $endDate);
            $header = ['ID','User ID','User Name','Action','Details','Created At'];
            $widths = [ 10,     12,       40,         50,      100,        40];
            foreach ($reportData as $row) $data[] = [$row['id'], $row['user_id'], $row['user_name'] ?: 'Unknown', $row['action'], $row['details'], $row['created_at']];
            $pdf->SetReportMetadata($reportTitle, false, $startDate, $endDate);
            break;

        default: http_response_code(400); exit;
    }
    
    $pdf->AddPage('L', 'Legal');
    $pdf->AliasNbPages();
    
    if (empty($reportData)) {
        $pdf->ShowNoDataMessage();
    } else {
        $pdf->FancyTable($header, $data, $widths);
    }
    
    $pdf->Output('D', strtolower(str_replace(' ', '_', $reportTitle)) . '.pdf');
    ob_end_flush();

} catch (Exception $e) {
    error_log("Report generation error: " . $e->getMessage());
    http_response_code(500);
}


// --- DATA FETCHING FUNCTIONS (SELECTING ALL COLUMNS) ---
function generateGenericReport($conn, $tableName, $primaryKey, $startDate, $endDate) {
    // Special handling for appointments table - only fetch email messages
    if ($tableName === 'appointments') {
        $sql = "SELECT * FROM {$tableName} WHERE purpose LIKE 'Email Message:%' AND DATE(createdAt) BETWEEN ? AND ? ORDER BY {$primaryKey} DESC";
    } else {
        $sql = "SELECT * FROM {$tableName} WHERE DATE(createdAt) BETWEEN ? AND ? ORDER BY {$primaryKey} DESC";
    }
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $startDate, $endDate);
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}
function generateFinancialReport($conn, $startDate, $endDate) {
    $sql = "SELECT p.*, u.firstName, u.lastName 
            FROM payments p 
            LEFT JOIN user u ON p.userId = u.userId 
            WHERE DATE(p.createdAt) BETWEEN ? AND ? 
            ORDER BY p.paymentId DESC";
    $stmt = $conn->prepare($sql); $stmt->bind_param("ss", $startDate, $endDate); $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}
function generateMaintenanceReport($conn, $startDate, $endDate) {
    $sql = "SELECT m.*, u.firstName, u.lastName
            FROM maintenancerequest m
            LEFT JOIN user u ON m.userId = u.userId
            WHERE DATE(m.createdAt) BETWEEN ? AND ? 
            ORDER BY m.requestId DESC";
    $stmt = $conn->prepare($sql); $stmt->bind_param("ss", $startDate, $endDate); $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}
function generateReservationReport($conn, $startDate, $endDate) {
    // Exclude cancelled/rejected/archived/deleted reservations
    $sql = "SELECT * FROM reservations 
            WHERE DATE(createdAt) BETWEEN ? AND ? 
            AND (LOWER(TRIM(status)) NOT IN ('cancelled', 'archived', 'deleted', 'rejected')
                 OR status IS NULL
                 OR status = '')
            ORDER BY reservationId DESC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $startDate, $endDate);
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}
function generateBurialReport($conn, $startDate, $endDate) {
    // Exclude Exhumed/Archived/Deleted burials
    $sql = "SELECT b.*, u.firstName, u.lastName, r.area, r.block, r.lotNumber, lt.typeName as lotType
            FROM burials b 
            LEFT JOIN user u ON b.userId = u.userId 
            LEFT JOIN reservations r ON b.reservationId = r.reservationId
            LEFT JOIN lot_types lt ON r.lotTypeId = lt.lotTypeId
            WHERE DATE(b.createdAt) BETWEEN ? AND ? 
            AND b.status NOT IN ('Exhumed', 'Archived', 'Deleted')
            ORDER BY b.burialId DESC";
    $stmt = $conn->prepare($sql); 
    $stmt->bind_param("ss", $startDate, $endDate); 
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}
function generateClientsReport($conn) {
    $sql = "SELECT userId, firstName, lastName, email, contactNumber, role, status, lastLogin, emergencyContactName, emergencyContactNumber, createdAt, updatedAt 
            FROM user 
            ORDER BY userId DESC";
    $result = $conn->query($sql);
    return $result->fetch_all(MYSQLI_ASSOC);
}
function generateLogsReport($conn, $startDate, $endDate) {
    $sql = "SELECT a.id, a.user_id, CONCAT(u.firstName, ' ', u.lastName) AS user_name, a.action, a.details, a.created_at
            FROM audit_logs a
            LEFT JOIN user u ON a.user_id = u.userId
            WHERE DATE(a.created_at) BETWEEN ? AND ?
            ORDER BY a.id DESC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $startDate, $endDate);
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}
?>