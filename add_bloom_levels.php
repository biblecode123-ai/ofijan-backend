<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

// Bloom level inference rules for English questions
function inferBloomLevel(string $text): string
{
    $text = strtolower(trim($text));
    
    // evaluate — judgment, best, most appropriate
    if (preg_match('/\b(best|most appropriate|most important|which.*should|evaluate|judge|assess|recommend)\b/i', $text)) {
        return 'evaluate';
    }
    
    // analyze — compare, contrast, difference, relationship, analyze
    if (preg_match('/\b(compare|contrast|difference|relationship|analyze|analyse|why is.*different|what is the relationship|which.*not.*like)\b/i', $text)) {
        return 'analyze';
    }
    
    // apply — how would, which would you, if.*then, scenario
    if (preg_match('/\b(how would|which would you|what should|if .* then|scenario|applied|situation|case)\b/i', $text)) {
        return 'apply';
    }
    
    // understand — explain, why, how does, describe, meaning
    if (preg_match('/\b(explain|why|how does|how do|describe|meaning|purpose|reason|definition|what does.*mean)\b/i', $text)) {
        return 'understand';
    }
    
    // remember — what is, which, name, list, define, identify
    if (preg_match('/\b(what is|what are|which|name|list|define|identify|who|when|where)\b/i', $text)) {
        return 'remember';
    }
    
    // Default: apply (practical knowledge)
    return 'apply';
}

// Get all questions without bloom_level
$questions = DB::table('questions')
    ->whereNull('bloom_level')
    ->select('id', 'question_text', 'topic_id')
    ->get();

$topicBloomDefaults = [
    'Gibire-Geb' => 'understand',       // civic/ethics — understanding values
    'Amharic' => 'understand',          // language — comprehension
    'Mathematics' => 'apply',           // math — application
    'Mathematics (Natural)' => 'apply', // math — application
    'Environmental Science' => 'apply', // science — application
    'Biology' => 'remember',            // biology — recall
    'English' => 'understand',          // language — comprehension
    'Marketing and Sales Management' => 'analyze', // business — analysis
];

$updated = 0;
$byLevel = ['remember' => 0, 'understand' => 0, 'apply' => 0, 'analyze' => 0, 'evaluate' => 0, 'create' => 0];

foreach ($questions as $q) {
    $topicName = '';
    if ($q->topic_id) {
        $topic = DB::table('topics')->where('id', $q->topic_id)->first();
        $topicName = $topic ? $topic->topic_name : '';
    }
    
    $text = $q->question_text ?? '';
    
    // For English text, use pattern matching
    if (preg_match('/^[a-zA-Z0-9\s\?\!\.\,\;\:\-\(\)\"\']+$/', $text)) {
        $bloom = inferBloomLevel($text);
    } else {
        // For non-English text, use topic-based default
        $bloom = $topicBloomDefaults[$topicName] ?? 'apply';
    }
    
    DB::table('questions')->where('id', $q->id)->update(['bloom_level' => $bloom]);
    $byLevel[$bloom]++;
    $updated++;
}

echo "Updated {$updated} questions with bloom_level:" . PHP_EOL;
foreach ($byLevel as $level => $count) {
    if ($count > 0) echo "  {$level}: {$count}" . PHP_EOL;
}
