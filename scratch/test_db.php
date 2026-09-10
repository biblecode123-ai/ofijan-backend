<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

echo "Exam categories:\n";
$cats = DB::table('exam_categories')->select('id', 'name', 'slug')->get();
foreach ($cats as $c) {
    echo "  ID: {$c->id}, Name: {$c->name}, Slug: {$c->slug}\n";
}

echo "\nDepartments with Computer Science:\n";
$depts = DB::table('departments')->where('name', 'like', '%Computer%')->select('id', 'name', 'college_id', 'exam_category_id')->get();
foreach ($depts as $d) {
    echo "  ID: {$d->id}, Name: {$d->name}, College: {$d->college_id}, ExamCat: {$d->exam_category_id}\n";
}

echo "\nExams with Computer Science:\n";
$exams = DB::table('exams')->where('exam_title', 'like', '%Computer Science%')->select('id', 'exam_title', 'category_id', 'department_id')->get();
foreach ($exams as $e) {
    echo "  ID: {$e->id}, Title: {$e->exam_title}, Cat: {$e->category_id}, Dept: {$e->department_id}\n";
}

echo "\nMax Exam ID:\n";
$maxId = DB::table('exams')->max('id');
echo "  Max ID: {$maxId}\n";
