<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$options = DB::table('question_options')->where('question_id', 1)->get();
echo json_encode($options, JSON_PRETTY_PRINT);
