<?php
$content = file_get_contents('C:\Users\PC\Documents\ofijan-backend\rawdata\marketing_exam_seeder.sql');

// Split into question blocks by INSERT INTO questions
$blocks = preg_split('/(?=INSERT INTO questions)/', $content);

echo "=== MARKETING EXIT EXAM 2018 VALIDATION ===\n\n";

$questionStats = [];
$qNum = 0;

foreach ($blocks as $block) {
    if (strpos($block, 'INSERT INTO questions') === false) continue;
    $qNum++;
    
    // Count option rows: each option line has pattern:
    // INSERT INTO question_options ... VALUES ( @question_id, 'a', 'text', digit )
    preg_match_all('/\(\s*@question_id,\s*\'[a-d]\',\s*\'[^\']*\'\s*,\s*\d+\s*\)/', $block, $tupleMatches);
    $optCount = count($tupleMatches[0]);
    
    // Count correct ones
    preg_match_all('/\(\s*@question_id,\s*\'[a-d]\',\s*\'[^\']*\'\s*,\s*1\s*\)/', $block, $correctMatches);
    $correctCount = count($correctMatches[0]);
    
    $questionStats[$qNum] = ['options'=>$optCount, 'correct'=>$correctCount];
}

ksort($questionStats);

echo "Total questions: " . count($questionStats) . "\n";
$totalOpts = array_sum(array_column($questionStats, 'options'));
$totalCorr = array_sum(array_column($questionStats, 'correct'));
echo "Total options: $totalOpts\n";
echo "Total correct: $totalCorr\n\n";

$issues = [];
foreach ($questionStats as $num => $s) {
    if ($s['options'] != 4) $issues[] = "Q$num has {$s['options']} options";
    if ($s['correct'] != 1) $issues[] = "Q$num has {$s['correct']} correct answers";
}

if (count($issues) == 0 && count($questionStats) == 100) {
    echo "✓ All 100 questions have exactly 4 options and 1 correct answer.\n";
    echo "✓ Marketing Exit Exam 2018 is COMPLETE and VALID.\n";
} else {
    echo "✗ ISSUES:\n";
    foreach ($issues as $i) echo "  - $i\n";
    if (count($questionStats) != 100) echo "  - Total: " . count($questionStats) . " (expected 100)\n";
}

// Show first 30
echo "\n=== FIRST 30 QUESTIONS ===\n";
$i = 0;
foreach ($questionStats as $num => $s) {
    $status = ($s['options']==4 && $s['correct']==1) ? 'OK' : 'BAD';
    printf("Q%3d: opts=%d, corr=%d [%s]\n", $num, $s['options'], $s['correct'], $status);
    if (++$i >= 30) break;
}

// Missing IDs
$ids = array_keys($questionStats);
sort($ids);
$missing = array_diff(range(1,100), $ids);
$extra = array_diff($ids, range(1,100));
if ($missing) echo "\nMissing IDs: " . implode(', ', $missing) . "\n";
if ($extra) echo "Extra IDs: " . implode(', ', $extra) . "\n";
