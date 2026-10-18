<?php

require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Department;
use App\Models\Exam;
use App\Models\Question;
use App\Models\User;

echo 'users='       . User::count()
    . ' exams='      . Exam::count()
    . ' questions='  . Question::count()
    . ' depts='      . Department::count() . PHP_EOL;

foreach (User::orderBy('id')->get(['id','email','name','role']) as $u) {
    echo json_encode($u) . PHP_EOL;
}