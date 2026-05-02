<?php

// Manually boot Laravel and run the seeder
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Database\Seeders\Academic\ExitExamsSeeder;
use Illuminate\Support\Facades\Artisan;

echo "Starting ExitExamsSeeder...\n";

try {
    $seeder = new ExitExamsSeeder();
    // Inject a command object so the seeder can output info/error
    $seeder->setCommand(new class {
        public function info($msg) { echo "INFO: $msg\n"; }
        public function warn($msg) { echo "WARN: $msg\n"; }
        public function error($msg) { echo "ERROR: $msg\n"; }
    });
    $seeder->run();
    echo "Seeder completed successfully!\n";
} catch (\Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
    echo $e->getTraceAsString() . "\n";
}
