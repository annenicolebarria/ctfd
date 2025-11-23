<?php
$flagFile = __DIR__ . '/order_update_flag.txt';
echo "Trying to write to: " . realpath(__DIR__) . "<br>";

if (file_put_contents($flagFile, time())) {
    echo "✅ Successfully wrote to: " . realpath($flagFile);
} else {
    echo "❌ Failed to write flag file. Check folder permissions.";
}
?>