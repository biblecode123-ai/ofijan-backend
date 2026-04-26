<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\File;

function check_path($filename) {
    $path = database_path("sql_splits/{$filename}");
    echo "Checking in sql_splits: {$path}\n";
    if (File::exists($path)) {
        echo "FOUND in sql_splits\n";
        return;
    }

    $path = base_path($filename);
    echo "Checking in root: {$path}\n";
    if (File::exists($path)) {
        echo "FOUND in root\n";
        return;
    }

    echo "NOT FOUND\n";
}

check_path('ofijancom_meeas.sql');
check_path('users.sql');
