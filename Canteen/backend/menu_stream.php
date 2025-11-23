<?php
require_once 'db.php'; // your PDO connection

header('Content-Type: text/event-stream');
header('Cache-Control: no-cache');
header('Connection: keep-alive');

// ⚙️ Prevent script timeout and keep alive
set_time_limit(0);
ignore_user_abort(true);

// 🧹 Disable buffering for instant delivery
while (ob_get_level() > 0)
    ob_end_flush();
ob_implicit_flush(true);

$last_update = 0;
$pingCounter = 0;

echo "event: connected\ndata: ok\n\n";
@ob_flush();
@flush();

while (true) {
    try {
        // 🧩 Fetch the latest menu change timestamp
        $stmt = $pdo->query("SELECT UNIX_TIMESTAMP(MAX(updated_at)) AS latest FROM menu_items");
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        $latest = (int) $row['latest'];

        // 🚀 Only send update if something new changed
        if ($latest > $last_update) {
            $last_update = $latest;
            echo "data: update\n\n";
            error_log("🍽️ Menu change detected at " . date('H:i:s'));
            @ob_flush();
            @flush();
        }

        // 💓 Send keep-alive ping every ~5 minutes
        $pingCounter++;
        if ($pingCounter >= 5) { // (5 × 60s = ~5 minutes)
            echo "event: ping\ndata: still-alive\n\n";
            @ob_flush();
            @flush();
            $pingCounter = 0;
        }

        sleep(60); // ⚠️ ULTRA REDUCED: check every 60 seconds (was 15 seconds) to prevent query limit

        // 🔌 Exit loop cleanly if browser disconnects
        if (connection_aborted())
            break;

    } catch (Exception $e) {
        echo "event: error\ndata: " . $e->getMessage() . "\n\n";
        @ob_flush();
        @flush();
        break;
    }
}
?>