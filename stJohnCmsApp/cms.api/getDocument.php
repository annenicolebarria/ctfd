<?php
// getDocument.php
session_start();
require_once "db_connect.php";
require_once "auth_helper.php";

// --- Configuration and Headers ---
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

// === Helper: Safe logger ===
function logError($message)
{
    $logDir = __DIR__ . '/logs';
    if (!is_dir($logDir)) {
        if (!mkdir($logDir, 0777, true) && !is_dir($logDir)) {
            error_log("Failed to create log directory: $logDir. Message: $message");
            return;
        }
    }
    $logFile = $logDir . '/document_errors.log';
    $timestamp = date("Y-m-d H:i:s");
    file_put_contents($logFile, "[$timestamp] $message\n", FILE_APPEND);
}

// Initialize parameters
$userId = getCurrentUserId();
$recordId = isset($_GET['id']) ? intval($_GET['id']) : 0;
$docType = $_GET['doc'] ?? null;

// === 1. Authentication check (Basic) ===
if (!isAuthenticated()) {
    http_response_code(401);
    logError("Unauthorized access attempt for $docType.");
    header("Content-Type: application/json");
    echo json_encode(["status" => "error", "message" => "Error: User not logged in."]);
    exit;
}

// === 2. Validate parameters ===
if (!$docType) {
    http_response_code(400);
    logError("Missing document type parameter.");
    header("Content-Type: application/json");
    echo json_encode(["status" => "error", "message" => "Error: Missing document type parameter."]);
    exit;
}

// === 3. Allowed document fields ===
$allowedDocs = [
    "deceasedValidId" => ["col" => "deceasedValidId", "table" => "burials"],
    "deathCertificate" => ["col" => "deathCertificate", "table" => "burials"],
    "burialPermit" => ["col" => "burialPermit", "table" => "burials"],

    "client_id" => ["col" => "clientValidId", "table" => "reservations"],
    "payment" => ["col" => "document", "table" => "payments"],

    // Aliases
    "valid_id" => ["col" => "deceasedValidId", "table" => "burials"],
    "death_cert" => ["col" => "deathCertificate", "table" => "burials"],
    "burial_permit" => ["col" => "burialPermit", "table" => "burials"],
    "client-id" => ["col" => "clientValidId", "table" => "reservations"],
    "death-cert" => ["col" => "deathCertificate", "table" => "burials"],
    "burial-permit" => ["col" => "burialPermit", "table" => "burials"],
    "valid-id" => ["col" => "deceasedValidId", "table" => "burials"]
];

if (!array_key_exists($docType, $allowedDocs)) {
    http_response_code(400);
    logError("Invalid document type requested: $docType by user $userId");
    header("Content-Type: application/json");
    echo json_encode(["status" => "error", "message" => "Error: Invalid document type."]);
    exit;
}

$docInfo = $allowedDocs[$docType];
$column = $docInfo['col'];
$table = $docInfo['table'];

// === 4. Determine ID Field ===
$idField = "reservationId";
if ($table === 'burials' && isAdminOrSecretary()) {
    $idField = "burialId";
}

// === 5. Payment Docs: Allow clients to access their own, admins can access all ===
// This is handled in the query below - clients will only see their own payments
// === 6. Fetch file path ===
$filePath = null;

if (isAdminOrSecretary()) {
    // ✅ Admin or Secretary: fetch directly by burialId or reservationId
    $stmt = $conn->prepare("SELECT $column FROM $table WHERE $idField = ? LIMIT 1");
    $stmt->bind_param("i", $recordId);
} else {
    // ✅ Client side access
    if ($table === 'burials') {
        // Clients view using burialId — ensure they own the linked reservation
        $stmt = $conn->prepare("
            SELECT b.$column 
            FROM burials b 
            JOIN reservations r ON b.reservationId = r.reservationId 
            WHERE b.burialId = ? AND r.userId = ? 
            LIMIT 1
        ");
        $stmt->bind_param("ii", $recordId, $userId);
    } elseif ($table === 'reservations') {
        // For reservation docs
        $stmt = $conn->prepare("SELECT $column FROM $table WHERE $idField = ? AND userId = ? LIMIT 1");
        $stmt->bind_param("ii", $recordId, $userId);
    } elseif ($table === 'payments') {
        // For payment docs - clients can access their own, admins can access all
        if (isAdminOrSecretary()) {
            $stmt = $conn->prepare("SELECT $column FROM $table WHERE paymentId = ? LIMIT 1");
            $stmt->bind_param("i", $recordId);
        } else {
            $stmt = $conn->prepare("SELECT $column FROM $table WHERE paymentId = ? AND userId = ? LIMIT 1");
            $stmt->bind_param("ii", $recordId, $userId);
        }
    } else {
        // Block any other table access
        http_response_code(403);
        logError("Forbidden document access for $table by user $userId.");
        header("Content-Type: application/json");
        echo json_encode(["status" => "error", "message" => "Error: Forbidden."]);
        exit;
    }
}

$stmt->execute();
$stmt->bind_result($filePath);
$stmt->fetch();
$stmt->close();
// === 7. File path validation and search ===
if (!$filePath) {
    http_response_code(404);
    logError("No file path found for user $userId, ID $recordId, doc $docType");
    header("Content-Type: application/json");
    echo json_encode(["status" => "error", "message" => "File not found or access denied."]);
    exit;
}

// Normalize path
$filePath = trim(str_replace(["\\", "//"], "/", $filePath));
$scriptDir = __DIR__; // C:\xampp\htdocs\stJohnCmsApp\cms.api
$uploadsDir = $scriptDir . DIRECTORY_SEPARATOR . 'uploads';

// ✅ Determine the exact subfolder (ex: burials/filename.png)
$fileName = basename($filePath);
$subPath = dirname($filePath); // ex: burials or uploads/valid_ids

// Remove 'uploads/' prefix if present in filePath to avoid double prefix
$relativePath = $filePath;
if (str_starts_with($filePath, 'uploads/')) {
    $relativePath = substr($filePath, 8); // Remove 'uploads/' prefix (8 chars)
}

// Build possible paths where the file may exist
$possiblePaths = [
    // Try with uploads/ prefix (if stored with full path)
    $scriptDir . DIRECTORY_SEPARATOR . $filePath,                            // cms.api/uploads/valid_ids/file.png
    // Try relative to uploads directory (most common)
    $uploadsDir . DIRECTORY_SEPARATOR . $relativePath,                       // cms.api/uploads/valid_ids/file.png
    // Try subfolder structure
    $uploadsDir . DIRECTORY_SEPARATOR . $subPath . DIRECTORY_SEPARATOR . $fileName, // cms.api/uploads/valid_ids/file.png
    // Try just filename in uploads
    $uploadsDir . DIRECTORY_SEPARATOR . $fileName,                           // cms.api/uploads/file.png
    // Try reservations/uploads/client_ids/ (for uploadClientId.php)
    $scriptDir . DIRECTORY_SEPARATOR . 'reservations' . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'client_ids' . DIRECTORY_SEPARATOR . $fileName,
    // Try parent directory uploads
    dirname($scriptDir) . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . $relativePath,
    dirname($scriptDir) . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . $fileName
];

$foundPath = null;
foreach ($possiblePaths as $path) {
    if (file_exists($path) && is_readable($path)) {
        $foundPath = $path;
        break;
    }
}

if ($foundPath === null) {
    http_response_code(404);
    logError("File missing for $docType. Checked: " . implode(" | ", $possiblePaths));
    header("Content-Type: application/json");
    echo json_encode(["status" => "error", "message" => "File missing from server storage."]);
    exit;
}

$fullPath = $foundPath;


// === 8. Serve the file ===
$mime = mime_content_type($fullPath);
if ($mime === false || $mime === 'application/octet-stream' || $mime === 'text/plain') {
    $ext = strtolower(pathinfo($fullPath, PATHINFO_EXTENSION));
    switch ($ext) {
        case "pdf":
            $mime = "application/pdf";
            break;
        case "jpg":
        case "jpeg":
            $mime = "image/jpeg";
            break;
        case "png":
            $mime = "image/png";
            break;
        case "gif":
            $mime = "image/gif";
            break;
        case "bmp":
            $mime = "image/bmp";
            break;
        case "webp":
            $mime = "image/webp";
            break;
        default:
            $mime = "application/octet-stream";
            break;
    }
}

$disposition = (str_starts_with($mime, 'image/') || $mime === 'application/pdf') ? "inline" : "attachment";

header("Content-Type: $mime");
header("Content-Disposition: $disposition; filename=\"" . basename($fullPath) . "\"");
header("Content-Length: " . filesize($fullPath));

if (ob_get_level()) {
    ob_clean();
}
flush();
readfile($fullPath);
exit;
?>