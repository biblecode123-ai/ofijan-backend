<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

$categories = DB::table('exam_categories')->get();
print_r($categories->toArray());

$users = DB::table('users')->limit(5)->get();
print_r($users->toArray());
