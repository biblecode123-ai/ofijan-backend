<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
use Illuminate\Support\Facades\DB;

$deptId = DB::table('departments')->where('name', 'Law')->value('id');
echo 'Actual Law Dept ID: ' . $deptId . PHP_EOL;

// Update the exam to use the correct ID
DB::table('exams')->where('id', 10020)->update(['department_id' => $deptId]);
echo 'Fixed Exam 10020 Dept ID to ' . $deptId . PHP_EOL;
