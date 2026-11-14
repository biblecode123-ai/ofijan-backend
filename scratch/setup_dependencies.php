<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

// Create dummy data
$courseId = DB::table('courses')->insertGetId(['name' => 'Dummy Course', 'department_id' => 1, 'created_at' => now(), 'updated_at' => now()]);
$chapterId = DB::table('chapters')->insertGetId(['course_id' => $courseId, 'name' => 'Dummy Chapter', 'created_at' => now(), 'updated_at' => now()]);
$topicId = DB::table('topics')->insertGetId(['chapter_id' => $chapterId, 'course_id' => $courseId, 'topic_name' => 'Dummy Topic', 'created_at' => now(), 'updated_at' => now()]);
$catId = DB::table('exam_categories')->insertGetId(['name' => 'Dummy Cat', 'created_at' => now(), 'updated_at' => now()]);
$userId = DB::table('users')->insertGetId(['name' => 'Dummy User', 'email' => 'dummy@example.com', 'password' => 'password', 'created_at' => now(), 'updated_at' => now()]);

echo "Setup complete: TopicID: $topicId, ExamCatID: $catId, UserID: $userId\n";
