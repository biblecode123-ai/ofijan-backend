<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

// Need valid chapter, course, and topic to satisfy FK
$courseId = DB::table('courses')->insertGetId(['course_name' => 'Dummy Course', 'created_at' => now(), 'updated_at' => now()]);
$chapterId = DB::table('chapters')->insertGetId(['course_id' => $courseId, 'name' => 'Dummy Chapter', 'created_at' => now(), 'updated_at' => now()]);
$topicId = DB::table('topics')->insertGetId(['chapter_id' => $chapterId, 'course_id' => $courseId, 'topic_name' => 'Dummy Topic', 'created_at' => now(), 'updated_at' => now()]);

echo "Topic ID: $topicId\n";
