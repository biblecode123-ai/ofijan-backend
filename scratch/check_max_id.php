<?php
require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;

$maxId = DB::table('exams')->max('id');
echo "MAX EXAM ID: {$maxId}\n";

$existing2017 = DB::table('exams')->where('exam_title', 'like', '%2017%')->get();
echo "\n2017 EXAMS:\n";
foreach ($existing2017 as $e) {
    echo "ID: {$e->id}, Title: {$e->exam_title}, Dept: {$e->department_id}\n";
}
