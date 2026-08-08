<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

try {
    $r = DB::select('select 1 as ok');
    echo 'CONNECTED OK: '.json_encode($r).PHP_EOL;
    $tables = DB::select('show tables');
    echo 'TABLE COUNT: '.count($tables).PHP_EOL;
} catch (Throwable $e) {
    echo 'ERR: '.$e->getMessage().PHP_EOL;
}