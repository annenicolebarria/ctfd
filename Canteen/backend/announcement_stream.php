<?php
// === backend/announcement_stream.php ===
// Realtime update feed for announcements (Server-Sent Events)

header('Content-Type: text/event-stream');
header('Cache-Control: no-cache');
header('Connection: keep-alive');

require_once 'db.php'; // Use your PDO file
set_time_limit(0);
ignore_user_abort(true);

// Loop to keep connection alive
while (true) {
    try {
        $stmt = $pdo->query("SELECT UNIX_TIMESTAMP(MAX(created_at)) AS latest FROM announcements");
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        $latest = (int) $row['latest'];

        // Get the last timestamp stored in memory (per connection)
        if (!isset($last_update))
            $last_update = 0;

        if ($latest > $last_update) {
            $last_update = $latest;
            echo "data: update\n\n";
            ob_flush();
            flush();
        }

        // Wait before next check - ⚠️ ULTRA REDUCED frequency to prevent query limit
        sleep(60); // was 15 seconds, now 60 seconds (1 minute)

        // Stop if user closed the connection
        if (connection_aborted())
            break;
    } catch (Exception $e) {
        echo "event: error\n";
        echo "data: " . $e->getMessage() . "\n\n";
        ob_flush();
        flush();
        break;
    }
}
