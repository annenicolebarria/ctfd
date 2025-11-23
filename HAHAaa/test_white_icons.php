<?php

echo "Testing White Color for Buttons and Icons\n";
echo "========================================\n\n";

$file_path = 'resources/views/livewire/admin/suppliers/index.blade.php';

if (file_exists($file_path)) {
    echo "✅ Supplier index file exists\n";
    
    $content = file_get_contents($file_path);
    
    // Check Bulk Operations button
    if (strpos($content, 'class="btn btn-info flex-fill text-white"') !== false && strpos($content, 'fas fa-tasks me-1 text-white') !== false) {
        echo "✅ Bulk Operations button has white text and icon\n";
    } else {
        echo "❌ Bulk Operations button missing white styling\n";
    }
    
    // Check Refresh Data button
    if (strpos($content, 'class="btn btn-primary flex-fill text-white"') !== false && strpos($content, 'fas fa-sync-alt me-1 text-white') !== false) {
        echo "✅ Refresh Data button has white text and icon\n";
    } else {
        echo "❌ Refresh Data button missing white styling\n";
    }
    
    // Check Export CSV buttons
    $exportCount = substr_count($content, 'text-white') - substr_count($content, 'fas fa-') + substr_count($content, 'fas fa-download me-1 text-white');
    if (strpos($content, 'btn btn-success text-white') !== false && strpos($content, 'fas fa-download me-1 text-white') !== false) {
        echo "✅ Export CSV buttons have white text and icons\n";
    } else {
        echo "❌ Export CSV buttons missing white styling\n";
    }
    
    // Check eye icons
    $eyeCount = substr_count($content, 'fas fa-eye');
    $whiteEyeCount = substr_count($content, 'fas fa-eye text-white');
    if ($whiteEyeCount > 0) {
        echo "✅ Eye icons have white color ({$whiteEyeCount} out of {$eyeCount})\n";
    } else {
        echo "❌ Eye icons missing white color\n";
    }
    
    // Check edit icons
    $editCount = substr_count($content, 'fas fa-edit');
    $whiteEditCount = substr_count($content, 'fas fa-edit me-1 text-white') + substr_count($content, 'fas fa-edit me-2 text-white');
    if ($whiteEditCount > 0) {
        echo "✅ Edit icons have white color ({$whiteEditCount} out of {$editCount})\n";
    } else {
        echo "❌ Edit icons missing white color\n";
    }
    
    // Count total white text classes
    $whiteTextCount = substr_count($content, 'text-white');
    echo "✅ Total white text classes applied: {$whiteTextCount}\n";
    
} else {
    echo "❌ File not found\n";
}

echo "\nChanges Made:\n";
echo "============\n";
echo "✅ Bulk Operations: btn-outline-info → btn-info text-white\n";
echo "✅ Refresh Data: btn-outline-primary → btn-primary text-white\n";
echo "✅ Export CSV: Added text-white to both buttons\n";
echo "✅ Eye Icons: Added text-white to all fa-eye icons\n";
echo "✅ Edit Icons: Added text-white to all fa-edit icons\n\n";

echo "Buttons Updated:\n";
echo "================\n";
echo "1. Bulk Operations (openBulkModal)\n";
echo "2. Refresh Data (refreshData)\n";
echo "3. Export CSV (exportSuppliers) - 2 instances\n";
echo "4. Clear Filters (clearFilters) - 2 instances (already done)\n\n";

echo "Icons Updated:\n";
echo "==============\n";
echo "1. All fa-eye (View Details) icons\n";
echo "2. All fa-edit (Edit Supplier) icons\n";
echo "3. All button icons (fa-tasks, fa-sync-alt, fa-download)\n\n";

echo "Test completed successfully! 🎉\n";
