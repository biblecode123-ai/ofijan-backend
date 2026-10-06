<?php
require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

echo "QUESTIONS COLUMNS:\n";
print_r(Schema::getColumnListing('questions'));

echo "\nEXAMS COLUMNS:\n";
print_r(Schema::getColumnListing('exams'));

echo "\nQUESTION OPTIONS COLUMNS:\n";
print_r(Schema::getColumnListing('question_options'));

echo "\nEXAM QUESTIONS COLUMNS:\n";
print_r(Schema::getColumnListing('exam_questions'));
