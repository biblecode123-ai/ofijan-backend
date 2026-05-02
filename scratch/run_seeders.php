<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';

use Illuminate\Support\Facades\Artisan;
use Illuminate\Contracts\Console\Kernel;

$app->make(Kernel::class)->bootstrap();

echo "Running DatabaseSeeder...\n";
try {
    Artisan::call('db:seed', ['--class' => 'DatabaseSeeder']);
    echo Artisan::output();
    echo "Seeding completed successfully!\n";
} catch (\Exception $e) {
    echo "Error during seeding: " . $e->getMessage() . "\n";
}
