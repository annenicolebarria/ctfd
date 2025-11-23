<?php
require_once 'db.php'; // include your PDO connection

header('Content-Type: text/event-stream');
header('Cache-Control: no-cache');
header('Connection: keep-alive');

// 🕒 allow the script to run forever
set_time_limit(0);
ignore_user_abort(true);

// 🧹 disable output buffering so SSE sends instantly
while (ob_get_level() > 0)
    ob_end_flush();
ob_implicit_flush(true);

$lastUpdate = 0;
$pingCount = 0;

// 🟢 confirm SSE connection
echo "event: connected\ndata: ok\n\n";
@ob_flush();
@flush();

error_log("✅ order_stream.php connected at " . date("H:i:s"));

while (true) {
    try {
        // 🔍 check the latest update time from orders table
        $stmt = $pdo->query("SELECT UNIX_TIMESTAMP(MAX(updated_at)) AS latest FROM orders");
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        $latest = (int) $row['latest'];

        // 🚀 if there's a new update, notify all connected clients
        if ($latest > $lastUpdate) {
            $lastUpdate = $latest;
            echo "data: update\n\n";
            error_log("🔔 Order update detected at " . date('H:i:s'));
            @ob_flush();
            @flush();
        }

        // 💓 send keep-alive ping every ~5 minutes
        $pingCount++;
        if ($pingCount >= 5) { // (5 × 60s = ~5 minutes)
            echo "event: ping\ndata: still-alive\n\n";
            @ob_flush();
            @flush();
            $pingCount = 0;
        }

        sleep(60); // ⚠️ ULTRA REDUCED: check every 60 seconds (was 15 seconds) to prevent query limit

        // ❌ stop loop cleanly if browser disconnects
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