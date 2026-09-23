<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
use Illuminate\Support\Facades\DB;

$exams = DB::table('exams')->get(['id', 'exam_title', 'academic_year']);
foreach ($exams as $exam) {
    if (preg_match('/\d{4}/', $exam->exam_title, $matches)) {
        echo $exam->id . ': ' . $exam->exam_title . ' -> Found year: ' . $matches[0] . PHP_EOL;
    }
}
