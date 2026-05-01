<?php
$file = __DIR__ . '/rawdata/marketing_exam_seeder_FIXED2.sql';
$content = file_get_contents($file);

$blocks = preg_split('/(?=INSERT INTO questions)/', $content);
echo "Total blocks: " . count($blocks) . "\n";

$questionStats = [];
$qNum = 0;
$zeroCorrect = [];

foreach ($blocks as $block) {
    if (strpos($block, 'INSERT INTO questions') === false) continue;
    $qNum++;
    
    // Get answer
    if (!preg_match("/'([a-d])'\s*,\s*'multiple_choice'/", $block, $am)) {
        $answer = '?';
    } else {
        $answer = $am[1];
    }
    
    // Count correct within this block
    preg_match_all('/is_correct\)\s*VALUES\s*\([^)]*,\s*\'[a-d]\',\s*\'[^\']*\'\s*,\s*1\s*\)/', $block, $c);
    $correctCount = count($c[0]);
    
    $questionStats[$qNum] = ['answer'=>$answer, 'correct'=>$correctCount];
    if ($correctCount != 1) {
        $zeroCorrect[] = $qNum;
    }
}

echo "Questions: " . count($questionStats) . "\n";
echo "Zero-correct questions: " . count($zeroCorrect) . "\n";
echo "IDs with 0 correct: " . implode(', ', $zeroCorrect) . "\n";

// Show details for first few
foreach ($zeroCorrect as $id) {
    $stats = $questionStats[$id];
    echo "Q$id: answer={$stats['answer']}, correct={$stats['correct']}\n";
}
