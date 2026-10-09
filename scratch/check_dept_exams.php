<?php
require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;

$exams = DB::table('exams')->where('department_id', 6)->get();
echo "DEPARTMENT 6 EXAMS:\n";
foreach ($exams as $e) {
    $qCount = DB::table('exam_questions')->where('exam_id', $e->id)->count();
    echo "ID: {$e->id}, Title: {$e->exam_title}, Year: {$e->academic_year}, Questions: {$qCount}\n";
}

$dept32Exams = DB::table('exams')->where('department_id', 32)->get();
echo "\nDEPARTMENT 32 EXAMS:\n";
foreach ($dept32Exams as $e) {
    $qCount = DB::table('exam_questions')->where('exam_id', $e->id)->count();
    echo "ID: {$e->id}, Title: {$e->exam_title}, Questions: {$qCount}\n";
}
