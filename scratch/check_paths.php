<?php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$filename = 'ofijancom_meeas.sql';
$path = base_path("database/sql_splits/{$filename}");
$rootPath = base_path($filename);

echo "Base Path: " . base_path() . "\n";
echo "Fragment Path: $path (Exists: " . (file_exists($path) ? 'Yes' : 'No') . ")\n";
echo "Root Path: $rootPath (Exists: " . (file_exists($rootPath) ? 'Yes' : 'No') . ")\n";
