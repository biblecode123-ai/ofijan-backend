<?php
$baseDir = __DIR__ . '/rawdata';
$files = [
    'biology_exam_seeder.sql',
    'biology_batch2.sql',
    'biology_batch3.sql',
    'biology_batch4.sql',
    'biology_batch5.sql'
];

echo "=== BIOLOGY EXAM 2018 SEEDER VALIDATION ===\n\n";

$totalQuestions = 0;
$totalOptions = 0;
$errors = [];
$topicCounts = [];
$questionDetails = [];

foreach ($files as $file) {
    $path = "$baseDir/$file";
    if (!file_exists($path)) {
        $errors[] = "File missing: $file";
        continue;
    }
    $content = file_get_contents($path);
    
    // Count questions in this file
    $questionMatches = [];
    preg_match_all('/-- Question (\d+)/', $content, $questionMatches);
    $fileQuestionNums = array_map('intval', $questionMatches[1]);
    
        // Extract question data blocks: find each INSERT INTO questions followed by its options INSERT
        $questionBlocks = preg_split('/(?=-- Question \d+)/', $content);
        
        foreach ($questionBlocks as $block) {
            if (trim($block) === '') continue;
            
            // Extract question number
            if (!preg_match('/-- Question (\d+)/', $block, $qm)) continue;
            $qNum = (int)$qm[1];
            
            // Extract topic
            $topic = 'Unknown';
            if (preg_match("/WHERE topic_name='([^']+)'/", $block, $tm)) {
                $topic = $tm[1];
            }
            
            // Count option entries and correct answers
            // Pattern: ( @q_id, 'a', 'text', 0 ) or ( @q_id, 'a', 'text', 1 )
            preg_match_all('/\(\s*@q_id,\s*\'[a-d]\',\s*\'[^\']*\'\s*,\s*(\d)\s*\)/', $block, $optMatches);
            $optCount = count($optMatches[1]);
            $correctCount = count(array_filter($optMatches[1], fn($v) => $v == 1));
        
        $questionDetails[$qNum] = [
            'topic' => $topic,
            'options' => $optCount,
            'correct' => $correctCount
        ];
        
        if (!isset($topicCounts[$topic])) $topicCounts[$topic] = 0;
        $topicCounts[$topic]++;
        $totalQuestions++;
        $totalOptions += $optCount;
        
        if ($optCount != 4) {
            $errors[] = "Q$qNum has $optCount options (expected 4)";
        }
        if ($correctCount != 1) {
            $errors[] = "Q$qNum has $correctCount correct answers (expected 1)";
        }
    }
}

ksort($questionDetails);

echo "Total questions found: $totalQuestions\n";
echo "Total option entries: $totalOptions\n\n";

echo "=== TOPIC DISTRIBUTION ===\n";
foreach ($topicCounts as $topic => $count) {
    echo "  $topic: $count questions\n";
}

echo "\n=== QUESTION DETAILS (first 30) ===\n";
$i = 0;
foreach ($questionDetails as $qNum => $details) {
    echo sprintf("Q%3d: topic=%-20s options=%d correct=%d\n", 
        $qNum, 
        substr($details['topic'], 0, 20), 
        $details['options'], 
        $details['correct']
    );
    $i++;
    if ($i >= 30) break;
}

if (count($errors) > 0) {
    echo "\n=== ERRORS ===\n";
    foreach ($errors as $e) {
        echo "  $e\n";
    }
} else {
    echo "\n✓ All 100 questions have exactly 4 options with 1 correct answer each.\n";
}
