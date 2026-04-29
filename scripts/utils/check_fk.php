<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

// Check if the foreign key constraint exists
try {
    $result = DB::select("
        SELECT CONSTRAINT_NAME 
        FROM information_schema.KEY_COLUMN_USAGE 
        WHERE TABLE_SCHEMA = DATABASE() 
        AND TABLE_NAME = 'telegram_scholarship_notifications' 
        AND COLUMN_NAME = 'scholarship_type_id'
        AND REFERENCED_TABLE_NAME IS NOT NULL
    ");
    
    echo "Foreign key constraints on scholarship_type_id:\n";
    print_r($result);
} catch (\Exception $e) {
    echo "Error checking foreign key: " . $e->getMessage() . "\n";
}

// Also check the actual table structure
try {
    $result = DB::select("SHOW CREATE TABLE telegram_scholarship_notifications");
    echo "\nTable structure:\n";
    print_r($result);
} catch (\Exception $e) {
    echo "Error getting table structure: " . $e->getMessage() . "\n";
}