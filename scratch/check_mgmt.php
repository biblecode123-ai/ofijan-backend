<?php
require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;

$dept = DB::table('departments')->where('name', 'like', '%Management%')->get();
echo "DEPARTMENTS:\n";
foreach ($dept as $d) {
    echo "ID: {$d->id}, Name: {$d->name}\n";
}

$categories = DB::table('exam_categories')->get();
echo "\nCATEGORIES:\n";
foreach ($categories as $c) {
    echo "ID: {$c->id}, Name: {$c->name}, Slug: {$c->slug}\n";
}

$exams = DB::table('exams')->where('exam_title', 'like', '%Management%')->orWhere('exam_title', 'like', '%Exit%')->get();
echo "\nEXAMS:\n";
foreach ($exams as $e) {
    echo "ID: {$e->id}, Title: {$e->exam_title}, Dept: {$e->department_id}, Cat: {$e->category_id}\n";
}
