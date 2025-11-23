<?php
header("Content-Type: text/event-stream");
header("Cache-Control: no-cache");
header("Connection: keep-alive");

$flagFile = __DIR__ . "/order_update_flag.txt";

while (true) {
    clearstatcache();
    if (file_exists($flagFile)) {
        // send update signal to frontend
        echo "data: update\n\n";
        ob_flush();
        flush();
        // delete file so next event triggers only once
        unlink($flagFile);
    }
    sleep(60); // ⚠️ ULTRA REDUCED: check every 60 seconds (was 15 seconds) to prevent query limit
}
