<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;
use App\Models\Exam;
use App\Models\Question;
use App\Models\QuestionOption;

echo "Users: " . User::count() . "\n";
echo "Exams: " . Exam::count() . "\n";
echo "Questions: " . Question::count() . "\n";
echo "Options: " . QuestionOption::count() . "\n";
echo "Exit Exams: " . Exam::whereHas('category', fn($q) => $q->where('slug', 'exit-exam'))->count() . "\n";
echo "Students: " . User::whereHas('role', fn($q) => $q->where('slug', 'student'))->count() . "\n";
