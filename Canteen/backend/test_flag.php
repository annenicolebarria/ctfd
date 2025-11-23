<?php
header("Content-Type: text/plain");

$flagFile = __DIR__ . '/order_update_flag.txt';

echo "🔍 PHP will try to write to:\n$flagFile\n\n";

$result = @file_put_contents($flagFile, time());

if ($result !== false) {
    echo "✅ SUCCESS — Wrote timestamp to order_update_flag.txt\n";
    echo "📁 Actual location: " . realpath($flagFile) . "\n";
} else {
    echo "❌ FAIL — Could not write the file!\n";
    echo "🧾 Check if this folder is writable:\n" . realpath(__DIR__) . "\n\n";

    echo "🔧 Try this fix:\n";
    echo "1. Right-click on backend folder\n";
    echo "2. Properties → Security → Edit\n";
    echo "3. Select 'Users' and 'SYSTEM'\n";
    echo "4. Check 'Allow → Full Control'\n";
    echo "5. Click Apply and OK\n";
}
?>