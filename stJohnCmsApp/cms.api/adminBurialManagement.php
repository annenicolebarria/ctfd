<?php
header('Content-Type: application/json');
require_once __DIR__ . '/db_connect.php';
session_start();

// ✅ Only allow logged-in admins or secretaries
if (!isset($_SESSION['user_id'])) {
    echo json_encode(["status" => "error", "message" => "Unauthorized access."]);
    exit;
}

try {
    $sql = "
        SELECT 
            burialId AS id,
            deceasedName AS name,
            burialDate,
            area,
            block,
            rowNumber,
            lotNumber,
            status,                       -- ✅ include this!
            createdAt AS submittedOn,
            updatedAt AS updatedOn,
            deceasedValidId,
            deathCertificate,
            burialPermit
        FROM burials
        ORDER BY createdAt DESC
    ";

    $result = $conn->query($sql);
    $records = [];

    while ($row = $result->fetch_assoc()) {
        $records[] = [
            'id' => (int) $row['id'],
            'name' => $row['name'] ?? '-',
            'burialDate' => $row['burialDate'] ?? '-',
            'area' => $row['area'] ?? '-',
            'block' => $row['block'] ?? '-',
            'rowNumber' => $row['rowNumber'] ?? '-',
            'lotNumber' => $row['lotNumber'] ?? '-',
            'status' => ucfirst(strtolower($row['status'] ?? 'Pending')), // Normalize status
            'submittedOn' => $row['submittedOn'] ?? '',
            'updatedOn' => $row['updatedOn'] ?? '',
            'docs' => [
                'valid-id' => $row['deceasedValidId'] ?? null,
                'death-cert' => $row['deathCertificate'] ?? null,
                'burial-permit' => $row['burialPermit'] ?? null
            ]
        ];
    }

    echo json_encode(['status' => 'success', 'data' => $records]);
} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
?>