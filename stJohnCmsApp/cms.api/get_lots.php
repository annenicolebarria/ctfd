<?php
//get_lots.php - Corrected to include the datePending column
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

require "db_connect.php"; // Ensure this connects to your database
require "auth_helper.php"; // Use auth helper for consistent session handling

// Allow public access for map display (optional - for public map view)
if (isset($_GET['public']) && $_GET['public'] == '1') {
    // For public access, set a temporary session
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    $_SESSION['user_id'] = 1;
    $_SESSION['is_authenticated'] = true;
    $_SESSION['role'] = 'Public';
}

// ✅ Check user session using auth helper
if (!isAuthenticated()) {
    http_response_code(401);
    echo json_encode([
        "success" => false, 
        "message" => "User not logged in. Please log in to access lot data."
    ]);
    exit;
}

$search = isset($_GET['search']) ? trim($_GET['search']) : "";
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$limit = isset($_GET['limit']) ? intval($_GET['limit']) : 6000;
$offset = ($page - 1) * $limit;

// Build WHERE clause
$where = "";
$params = [];
$types = "";

if (!empty($search)) {
    // Search includes client name (ownerName) from reservations and deceased name from burials
    $where = "WHERE (l.lotId LIKE ? OR l.block LIKE ? OR l.area LIKE ? OR l.lotNumber LIKE ? OR l.status LIKE ? OR r.clientName LIKE ? OR b.deceasedName LIKE ?)";
    $searchTerm = "%" . $search . "%";
    $params = [$searchTerm, $searchTerm, $searchTerm, $searchTerm, $searchTerm, $searchTerm, $searchTerm];
    $types = "sssssss";  // ALL LIKE queries MUST be strings

}

// --- Total rows for pagination ---
// Need to include LEFT JOIN for clientName search and deceasedName from burials
$totalSql = "SELECT COUNT(DISTINCT l.lotId) as total 
    FROM lots l
    LEFT JOIN (
        SELECT r1.*
        FROM reservations r1
        JOIN (
            SELECT 
                lotId,
                MAX(createdAt) AS maxCreated
            FROM reservations
            WHERE (LOWER(TRIM(status)) NOT IN (
                'cancelled',
                'archived',
                'deleted',
                'rejected'
            )
            OR status IS NULL
            OR status = '')
            GROUP BY lotId
        ) latest
          ON latest.lotId = r1.lotId
         AND latest.maxCreated = r1.createdAt
        WHERE LOWER(TRIM(r1.status)) NOT IN ('cancelled', 'archived', 'deleted', 'rejected')
    ) r ON r.lotId = l.lotId
    LEFT JOIN (
        SELECT b1.lotId, b1.deceasedName
        FROM burials b1
        JOIN (
            SELECT lotId, MAX(burialDate) AS maxBurialDate
            FROM burials
            WHERE status NOT IN ('Exhumed', 'Archived', 'Deleted')
            GROUP BY lotId
        ) latest_burial
        ON latest_burial.lotId = b1.lotId 
        AND latest_burial.maxBurialDate = b1.burialDate
        WHERE b1.status NOT IN ('Exhumed', 'Archived', 'Deleted')
    ) b ON b.lotId = l.lotId
    $where";
$stmt = $conn->prepare($totalSql);
if (!empty($where)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$totalResult = $stmt->get_result();
$totalRows = $totalResult->fetch_assoc()['total'] ?? 0;
$totalPages = ceil($totalRows / $limit);
$stmt->close();

// Don't filter by status in WHERE clause - let frontend normalizeStatus handle it
// This ensures all lots are loaded and can be normalized to Available/Reserved/Occupied
if (empty($where)) {
    $where = "WHERE 1=1"; // Show all lots, frontend will normalize statuses
}
// Note: If search is used, WHERE already has proper aliases (l. and r.)

/**
 * Latest ACTIVE reservation per lot:
 *  - hindi kasama cancelled / archived / deleted / rejected
 *  - gagamitin natin para sa ownerName
 *  - Explicitly include Reserved, Occupied, Active, On Process, Paid, etc.
 *  - Include deceased name from burials table
 */
$sql = "
    SELECT 
        l.lotId,
        COALESCE(r.userId, l.userId) AS userId,  -- Use reservation userId if available, otherwise lot userId
        l.area,
        l.`block`,
        l.rowNumber,
        l.lotNumber,
        l.`type`,
        l.lotTypeId,
        l.buryDepth,
        -- Use reservation status if exists, otherwise use lot status
        COALESCE(
            CASE 
                WHEN b.deceasedName IS NOT NULL THEN 'Occupied'
                WHEN r.reservationId IS NOT NULL AND r.status IS NOT NULL THEN r.status
                ELSE l.status
            END,
            l.status
        ) AS status,
        l.datePending,
        l.geo,
        l.createdAt,
        l.updatedAt,
        r.clientName AS ownerName,
        r.userId AS reservationUserId,  -- Also include reservation userId separately
        r.status AS reservationStatus,  -- Include reservation status separately for debugging
        r.lotTypeId AS reservationLotTypeId,  -- Include reservation lotTypeId to get price
        b.deceasedName,
        COALESCE(lt.price, 0) AS totalPrice  -- Purchased price from lot_types
    FROM lots l
    LEFT JOIN (
        SELECT r1.*
        FROM reservations r1
        JOIN (
            SELECT 
                lotId,
                MAX(createdAt) AS maxCreated
            FROM reservations
            WHERE (LOWER(TRIM(status)) NOT IN (
                'cancelled',
                'archived',
                'deleted',
                'rejected'
            )
            OR status IS NULL
            OR status = '')
            GROUP BY lotId
        ) latest
          ON latest.lotId = r1.lotId
         AND latest.maxCreated = r1.createdAt
        WHERE LOWER(TRIM(r1.status)) NOT IN ('cancelled', 'archived', 'deleted', 'rejected')
    ) r ON r.lotId = l.lotId
    LEFT JOIN (
        SELECT b1.lotId, b1.deceasedName
        FROM burials b1
        JOIN (
            SELECT lotId, MAX(burialDate) AS maxBurialDate
            FROM burials
            WHERE status NOT IN ('Exhumed', 'Archived', 'Deleted')
            GROUP BY lotId
        ) latest_burial
        ON latest_burial.lotId = b1.lotId 
        AND latest_burial.maxBurialDate = b1.burialDate
        WHERE b1.status NOT IN ('Exhumed', 'Archived', 'Deleted')
    ) b ON b.lotId = l.lotId
    LEFT JOIN lot_types lt ON COALESCE(r.lotTypeId, l.lotTypeId) = lt.lotTypeId
    $where
    ORDER BY l.createdAt DESC
    LIMIT ? OFFSET ?
";


$stmt = $conn->prepare($sql);

if (!empty($where)) {
    // Need to merge $params with $limit and $offset
    $params[] = $limit;
    $params[] = $offset;
    // Append "ii" for the two integer parameters ($limit, $offset)
    $stmt->bind_param($types . "ii", ...$params);
} else {
    $stmt->bind_param("ii", $limit, $offset);
}

$stmt->execute();
$result = $stmt->get_result();

$lots = [];
while ($row = $result->fetch_assoc()) {
    $lots[] = $row;
}

$stmt->close();
$conn->close();

echo json_encode([
    "success" => true,
    "data" => $lots,
    "page" => $page,
    "totalPages" => $totalPages,
    "totalRows" => $totalRows
]);
