<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

echo "Checking if table exists:\n";
$exists = Schema::hasTable('telegram_scholarship_notifications');
var_dump($exists);

if ($exists) {
    echo "Table exists. Getting table information:\n";
    try {
        $columns = DB::getSchemaBuilder()->getColumnListing('telegram_scholarship_notifications');
        echo "Columns: ";
        print_r($columns);
    } catch (\Exception $e) {
        echo "Error getting columns: " . $e->getMessage() . "\n";
    }
} else {
    echo "Table does not exist.\n";
    
    // Let's see what tables DO exist
    echo "Existing tables:\n";
    $tables = DB::select('SHOW TABLES');
    foreach ($tables as $table) {
        foreach ($table as $key => $value) {
            echo $value . "\n";
        }
    }
}