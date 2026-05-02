<?php

use Illuminate\Support\Facades\DB;
use App\Models\Question;
use App\Models\Exam;

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "--- Database Question Sync Analysis ---\n";

$totalQuestions = DB::table('questions')->count();
$totalExamQuestions = DB::table('exam_questions')->count();

echo "Total questions in 'questions' table: $totalQuestions\n";
echo "Total entries in 'exam_questions' pivot table: $totalExamQuestions\n";

$questionsWithExamId = DB::table('questions')->whereNotNull('exam_id')->count();
echo "Questions with legacy 'exam_id' populated: $questionsWithExamId\n";

$orphanedQuestions = DB::table('questions')
    ->whereNotNull('exam_id')
    ->whereNotExists(function ($query) {
        $query->select(DB::raw(1))
            ->from('exam_questions')
            ->whereRaw('exam_questions.question_id = questions.id');
    })
    ->count();

echo "Questions with 'exam_id' but NO entry in 'exam_questions' (orphaned): $orphanedQuestions\n";

echo "\n--- Top 10 Exams with 0 Questions (in pivot table) ---\n";
$examsWithNoQuestions = DB::table('exams')
    ->leftJoin('exam_questions', 'exams.id', '=', 'exam_questions.exam_id')
    ->whereNull('exam_questions.exam_id')
    ->select('exams.id', 'exams.exam_title')
    ->limit(10)
    ->get();

foreach ($examsWithNoQuestions as $exam) {
    $legacyCount = DB::table('questions')->where('exam_id', $exam->id)->count();
    echo "ID: {$exam->id} | Title: {$exam->exam_title} | Legacy Questions: $legacyCount\n";
}

echo "\n--------------------------------------\n";
