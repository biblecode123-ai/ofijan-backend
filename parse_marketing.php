<?php
$content = file_get_contents('C:\Users\PC\Documents\ofijan-backend\rawdata\marketing_exam_seeder.sql');

// Split by INSERT INTO questions to get each question block
$blocks = preg_split('/(?=INSERT INTO questions)/', $content);
echo "Total blocks after split: " . count($blocks) . "\n";

$questionStats = [];
$qNum = 0;
$totalOpts = 0;
$totalCorr = 0;

foreach ($blocks as $block) {
    if (strpos($block, 'INSERT INTO questions') === false) continue;
    $qNum++;
    
    // Count option tuples: find all occurrences of ) VALUES ( @q_id... and extract the digit at the end
    // The pattern is: ( @q_id, 'label', 'text', digit )
    preg_match_all('/\(\s*@q_id,\s*\'[a-d]\',\s*\'[^\']*\'\s*,\s*\d+\s*\)/', $block, $tupleMatches);
    $optCount = count($tupleMatches[0]);
    
    // Count correct ones
    preg_match_all('/\(\s*@q_id,\s*\'[a-d]\',\s*\'[^\']*\'\s*,\s*1\s*\)/', $block, $correctMatches);
    $correctCount = count($correctMatches[0]);
    
    $totalOpts += $optCount;
    $totalCorr += $correctCount;
    $questionStats[$qNum] = ['options'=>$optCount, 'correct'=>$correctCount];
}

echo "Total questions parsed: $qNum\n";
echo "Total options: $totalOpts\n";
echo "Total correct: $totalCorr\n\n";

$issues = [];
foreach ($questionStats as $num => $s) {
    if ($s['options'] != 4) $issues[] = "Q$num has {$s['options']} options";
    if ($s['correct'] != 1) $issues[] = "Q$num has {$s['correct']} correct answers";
}

if (count($issues) == 0 && $qNum == 100) {
    echo "✓ All 100 questions: 4 options, 1 correct each.\n";
} else {
    echo "✗ Issues:\n";
    foreach ($issues as $i) echo "  - $i\n";
    if ($qNum != 100) echo "  - Question count: $qNum (expected 100)\n";
}

// Show summary
echo "\n=== SUMMARY (first 20) ===\n";
$i=0;
foreach ($questionStats as $num => $s) {
    $st = ($s['options']==4 && $s['correct']==1) ? 'OK' : 'BAD';
    printf("Q%3d: opts=%d, corr=%d [%s]\n", $num, $s['options'], $s['correct'], $st);
    if (++$i >= 20) break;
}
if (count($questionStats) > 20) echo "... and " . (count($questionStats)-20) . " more\n";

// Check missing IDs
$ids = array_keys($questionStats);
sort($ids);
$missing = array_diff(range(1,100), $ids);
$extra = array_diff($ids, range(1,100));
if ($missing) echo "\nMissing IDs: " . implode(', ', $missing) . "\n";
if ($extra) echo "Extra IDs: " . implode(', ', $extra) . "\n";
