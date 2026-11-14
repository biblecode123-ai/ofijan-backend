<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

// This will show us the EXACT SQL query and binding count
$query = "insert into `questions` (`exam_id`, `topic_id`, `question_text`, `question_image`, `question_type`, `created_by`, `approved`, `explanation`, `answer`, `order_number`, `points`, `created_at`, `updated_at`) values (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
$bindings = [10865, null, 'Which statement best describes object-oriented programming?', null, 'multiple_choice', 1, 1, 'explanation text', 'B', 0, 1, '2026-10-10 12:22:26', '2026-10-10 12:22:26'];

try {
    DB::statement($query, $bindings);
    echo "Success!\n";
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
