<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo 'DB=' . config('database.connections.mysql.database') . PHP_EOL;
echo 'Tables=' . Illuminate\Support\Facades\DB::table('migrations')->count() . PHP_EOL;
echo 'Schema tables=' . count(Illuminate\Support\Facades\DB::select('SELECT table_name FROM information_schema.tables WHERE table_schema = ?', [config('database.connections.mysql.database')])) . PHP_EOL;