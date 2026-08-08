<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

try {
    DB::statement('SET FOREIGN_KEY_CHECKS=0');
    foreach (['quiz_engine_answers','quiz_engine_attempts','quiz_engine_quizzes'] as $t) {
        DB::statement('DROP TABLE IF EXISTS '.$t);
    }
    DB::statement('SET FOREIGN_KEY_CHECKS=1');
    echo 'DROPPED OK'.PHP_EOL;
} catch (Throwable $e) {
    echo 'ERR: '.$e->getMessage().PHP_EOL;
}