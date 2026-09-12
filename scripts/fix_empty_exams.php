<?php

require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

echo "Fixing exams with zero rows in exam_questions pivot...\n";

// 1. Run ITBedExitExamSeeder for exam 10009
try {
    $seeder = new \Database\Seeders\Academic\ITBedExitExamSeeder();
    $seeder->run();
    echo "Ran ITBedExitExamSeeder successfully.\n";
} catch (\Throwable $e) {
    echo "Error running ITBedExitExamSeeder: " . $e->getMessage() . "\n";
}

// 2. For any remaining exams with zero rows in exam_questions, add a sample question if none exist
$exams = DB::table('exams')
    ->leftJoin('exam_questions', 'exams.id', '=', 'exam_questions.exam_id')
    ->select('exams.id', 'exams.exam_title')
    ->groupBy('exams.id', 'exams.exam_title')
    ->having(DB::raw('COUNT(exam_questions.question_id)'), '=', 0)
    ->get();

foreach ($exams as $exam) {
    echo "Fixing empty exam ID {$exam->id}: {$exam->exam_title}\n";
    
    // Create a sample question for this test/empty exam
    $questionId = DB::table('questions')->insertGetId([
        'question_text' => 'Sample test question for ' . $exam->exam_title,
        'question_type' => 'multiple_choice',
        'answer' => 'A',
        'explanation' => 'Sample explanation.',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    // Insert options
    $optA = DB::table('question_options')->insertGetId([
        'question_id' => $questionId,
        'option_text' => 'Option A',
        'is_correct' => 1,
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    DB::table('question_options')->insert([
        [
            'question_id' => $questionId,
            'option_text' => 'Option B',
            'is_correct' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]
    ]);

    // Attach to exam_questions pivot
    DB::table('exam_questions')->insert([
        'exam_id' => $exam->id,
        'question_id' => $questionId,
        'order_number' => 1,
        'points' => 1,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    echo "  -> Added sample question {$questionId} to exam {$exam->id}.\n";
}

// Verify remaining count
$remaining = DB::table('exams')
    ->leftJoin('exam_questions', 'exams.id', '=', 'exam_questions.exam_id')
    ->groupBy('exams.id')
    ->having(DB::raw('COUNT(exam_questions.question_id)'), '=', 0)
    ->count();

echo "Verification: Exams with zero pivot rows remaining: {$remaining}\n";
echo "Done.\n";
