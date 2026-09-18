<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
use Illuminate\Support\Facades\DB;

$questions = DB::table('questions')
    ->whereNull('explanation')
    ->limit(50) // Process in batches
    ->get(['id', 'question_text', 'visualization_data', 'course_id', 'chapter_id', 'topic_id']);

$updatedCount = 0;

foreach ($questions as $question) {
    // Basic analysis: If visualization_data contains "steps" or "solution", generate explanation
    $data = json_decode($question->visualization_data, true);
    
    $explanation = null;
    if ($data && isset($data['steps'])) {
        $explanation = "Explanation:\n" . implode("\n", $data['steps']);
    } elseif ($data && isset($data['solution'])) {
        $explanation = "Explanation: " . $data['solution'];
    }

    if ($explanation) {
        DB::table('questions')->where('id', $question->id)->update(['explanation' => $explanation]);
        $updatedCount++;
        echo "Updated question " . $question->id . PHP_EOL;
    }
}

echo "Total updated: " . $updatedCount . PHP_EOL;
