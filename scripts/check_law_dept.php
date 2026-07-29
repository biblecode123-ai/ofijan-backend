<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
use Illuminate\Support\Facades\DB;

$dept = DB::table('departments')->where('name', 'Law')->first();
echo 'Law Dept ID: ' . ($dept ? $dept->id : 'NOT FOUND') . PHP_EOL;

$exam = DB::table('exams')->where('id', 10020)->first();
echo 'Exam 10020 Dept ID: ' . ($exam ? $exam->department_id : 'NOT FOUND') . PHP_EOL;
