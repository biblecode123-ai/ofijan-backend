<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
use Illuminate\Support\Facades\DB;

$exams = DB::table('exams')->get(['id', 'exam_title', 'academic_year']);
foreach ($exams as $exam) {
    if (empty($exam->academic_year)) {
        echo $exam->id . ': ' . $exam->exam_title . ' -> Academic Year is EMPTY' . PHP_EOL;
    }
}
