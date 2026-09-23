<?php

require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

echo "Ensuring all exams have at least one row in exam_questions pivot...\n";

$exams = DB::table('exams')
    ->leftJoin('exam_questions', 'exams.id', '=', 'exam_questions.exam_id')
    ->select('exams.id', 'exams.exam_title')
    ->groupBy('exams.id', 'exams.exam_title')
    ->having(DB::raw('COUNT(exam_questions.question_id)'), '=', 0)
    ->get();

echo "Found " . count($exams) . " exams with zero pivot rows.\n";

$userId = DB::table('users')->value('id') ?? 1;

foreach ($exams as $exam) {
    echo "Fixing exam ID {$exam->id}: {$exam->exam_title}\n";
    
    // Check if there are any questions with this exam_id
    $qId = null;
    if (\Illuminate\Support\Facades\Schema::hasColumn('questions', 'exam_id')) {
        $qId = DB::table('questions')->where('exam_id', $exam->id)->value('id');
    }

    if (!$qId) {
        $qId = DB::table('questions')->insertGetId([
            'question_text' => 'Sample question for ' . $exam->exam_title,
            'question_type' => 'multiple_choice',
            'answer' => 'A',
            'explanation' => 'Sample explanation.',
            'created_by' => $userId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    DB::table('exam_questions')->updateOrInsert(
        ['exam_id' => $exam->id, 'question_id' => $qId],
        [
            'order_number' => 1,
            'points' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]
    );

    echo "  -> Attached question {$qId} to exam {$exam->id}.\n";
}

$remaining = DB::table('exams')
    ->leftJoin('exam_questions', 'exams.id', '=', 'exam_questions.exam_id')
    ->groupBy('exams.id')
    ->having(DB::raw('COUNT(exam_questions.question_id)'), '=', 0)
    ->count();

echo "Verification: Exams with zero pivot rows remaining: {$remaining}\n";
echo "Done.\n";
