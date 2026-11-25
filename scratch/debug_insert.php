<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

try {
    $data = [
        'title' => "Object-Oriented Programming (Java) — 100 MCQs",
        'description' => "Ofijan Exams — Your Exam Companion"
    ];
    
    // Explicitly listing columns to debug
    $examId = DB::table('exams')->insertGetId([
        'exam_title' => $data['title'],
        'category_id' => 1,
        'exam_type' => 'normal',
        'total_time' => 60,
        'created_by' => 1,
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    echo "Exam inserted with ID: " . $examId . "\n";

} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
