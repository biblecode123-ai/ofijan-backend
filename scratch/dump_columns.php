<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

// This will show us the REAL structure of the table the application is actually using.
$columns = DB::select("DESCRIBE questions");
foreach ($columns as $column) {
    echo "'" . $column->Field . "' => 'test',\n";
}
