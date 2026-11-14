<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

$tables = ['exams', 'questions', 'question_options', 'topics', 'chapters', 'users', 'exam_categories'];

foreach ($tables as $table) {
    echo "Table: $table\n";
    try {
        $columns = DB::select("DESCRIBE $table");
        foreach ($columns as $column) {
            echo "  " . $column->Field . "\n";
        }
    } catch (\Exception $e) {
        echo "  Error: " . $e->getMessage() . "\n";
    }
}
