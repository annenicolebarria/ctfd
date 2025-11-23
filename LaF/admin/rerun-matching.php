<?php
// Admin script to re-run matching for all unmatched lost and found items
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/ai-matching.php';

$database = new Database();
$conn = $database->getConnection();

$lostItems = $conn->query("SELECT item_id FROM lost_items WHERE status IN ('pending','available')")->fetchAll(PDO::FETCH_ASSOC);
$foundItems = $conn->query("SELECT item_id FROM found_items WHERE status IN ('pending','available')")->fetchAll(PDO::FETCH_ASSOC);

$lostMatched = 0;
$foundMatched = 0;

foreach ($lostItems as $item) {
    $matches = findMatches($conn, $item['item_id'], 'lost');
    if (count($matches) > 0) $lostMatched++;
}
foreach ($foundItems as $item) {
    $matches = findMatches($conn, $item['item_id'], 'found');
    if (count($matches) > 0) $foundMatched++;
}

echo "Matching complete!\n";
echo "Lost items with new matches: $lostMatched\n";
echo "Found items with new matches: $foundMatched\n";
?>
