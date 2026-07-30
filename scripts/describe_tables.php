<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
use Illuminate\Support\Facades\DB;

$tables = ['questions', 'question_options', 'exams', 'exam_questions'];

foreach ($tables as $table) {
    echo "--- Table: $table ---\n";
    $columns = DB::select("DESCRIBE $table");
    foreach ($columns as $column) {
        echo "{$column->Field} ({$column->Type})\n";
    }
    echo "\n";
}
