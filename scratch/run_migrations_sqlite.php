<?php

/**
 * Diagnostic (scratch): run each migration file individually against an
 * in-memory SQLite database and report the first migration that fails.
 * Used to enumerate SQLite-incompatible migrations (dropForeign is not
 * supported by Laravel 9's SQLite grammar).
 */

putenv('DB_CONNECTION=sqlite');
putenv('DB_DATABASE=:memory:');

require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

config(['database.default' => 'sqlite']);
config(['database.connections.sqlite.database' => ':memory:']);

$migrator = $app['migrator'];
$migrator->setConnection('sqlite');
$repository = $migrator->getRepository();
if (! $repository->repositoryExists()) {
    $repository->createRepository();
}

$files = glob(__DIR__ . '/../database/migrations/*.php');
sort($files);

$ok = 0;
$failures = [];
foreach ($files as $file) {
    $name = basename($file);
    try {
        $migrator->run([$file]);
        $ok++;
    } catch (\Throwable $e) {
        $failures[] = "FAIL {$name}: " . $e->getMessage();
    }
}

echo "Migrations that ran cleanly: {$ok}\n";
echo "Failures: " . count($failures) . "\n";
foreach ($failures as $failure) {
    echo $failure . "\n";
}
