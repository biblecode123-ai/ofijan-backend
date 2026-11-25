<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

// Create a dummy topic to allow inserting questions
$topicId = DB::table('topics')->insertGetId([
    'name' => 'Default Topic',
    'chapter_id' => 1, // You might need to create a chapter first
    'created_at' => now(),
    'updated_at' => now(),
]);

echo "Created topic with ID: $topicId\n";
