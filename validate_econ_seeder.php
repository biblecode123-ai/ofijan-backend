<?php
$baseDir = __DIR__ . '/rawdata';
$files = [
    'econ_exam_seeder.sql',
    'econ_batch1.sql',
    'econ_batch2.sql',
    'econ_batch3.sql',
    'econ_batch5.sql',
    'econ_batch6.sql',
    'econ_batch7.sql',
    'econ_batch8.sql',
    'econ_batch9.sql'
];

echo "=== ECONOMICS EXIT EXAM 2018 SEEDER VALIDATION ===\n\n";

$totalQuestions = 0;
$totalOptions = 0;
$errors = [];
$topicCounts = [];

foreach ($files as $file) {
    $path = "$baseDir/$file";
    if (!file_exists($path)) {
        echo "WARNING: File missing: $file\n";
        continue;
    }
    $content = file_get_contents($path);
    
    // Extract question blocks
    $questionBlocks = preg_split('/(?=INSERT INTO questions)/', $content);
    
    foreach ($questionBlocks as $block) {
        if (strpos($block, 'INSERT INTO questions') === false) continue;
        
        // Extract question number from comment if present
        $qNum = 'unknown';
        if (preg_match('/-- Question (\d+)/', $block, $qm)) {
            $qNum = (int)$m[1];
        }
        
        // Extract topic
        $topic = 'Unknown';
        if (preg_match("/topic_id.*?Limit\s+1\)/", $block, $tm)) {
            // Try to get topic name
            if (preg_match("/WHERE topic_name = '([^']+)'/", $block, $tn)) {
                $topic = $tn[1];
            }
        } elseif (preg_match("/INSERT INTO topics.*?VALUES\s*\([^)]+\)/", $block, $tm)) {
            if (preg_match("/'([^']+)'\s*,\s*NOW/", $tm[0], $tn)) {
                $topic = $tn[1];
            }
        }
        
        // Count options
        preg_match_all('/\(\s*@question_id,\s*\'[a-d]\',\s*\'[^\']*\'\s*,\s*(\d)\s*\)/', $block, $optMatches);
        $optCount = count($optMatches[1]);
        $correctCount = count(array_filter($optMatches[1], fn($v)=>$v==1));
        
        $totalQuestions++;
        $totalOptions += $optCount;
        if (!isset($topicCounts[$topic])) $topicCounts[$topic] = 0;
        $topicCounts[$topic]++;
        
        if ($optCount != 4) {
            $errors[] = "Question #$totalQuestions has $optCount options (expected 4)";
        }
        if ($correctCount != 1) {
            $errors[] = "Question #$totalQuestions has $correctCount correct answers (expected 1)";
        }
    }
}

echo "Total questions: $totalQuestions\n";
echo "Total option entries: $totalOptions\n\n";

echo "=== TOPIC DISTRIBUTION ===\n";
foreach ($topicCounts as $topic => $count) {
    echo "  $topic: $count questions\n";
}

if (count($errors) == 0) {
    echo "\n✓ All questions have exactly 4 options with 1 correct answer.\n";
} else {
    echo "\n✗ Issues found:\n";
    foreach ($errors as $e) {
        echo "  - $e\n";
    }
}
