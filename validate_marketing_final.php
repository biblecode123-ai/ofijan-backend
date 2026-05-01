<?php
$content = file_get_contents('C:\Users\PC\Documents\ofijan-backend\rawdata\marketing_exam_seeder.sql');

// Split by question blocks
$blocks = preg_split('/(?=-- Question )/', $content);

echo "=== MARKETING EXIT EXAM 2018 VALIDATION ===\n\n";
echo "Total blocks found: " . count($blocks) . "\n";

$questionStats = [];
$qNum = 0;
$errors = [];

foreach ($blocks as $block) {
    if (strpos($block, 'INSERT INTO questions') === false) continue;
    
    if (!preg_match('/-- Question (\d+)/', $block, $qm)) {
        $qNum++;
        $num = $qNum;
    } else {
        $num = (int)$qm[1];
    }
    
    // Count option tuples
    $opts = substr_count($block, '(@q_id, ');
    
    // Count correct ones
    preg_match_all('/\(\s*@q_id,\s*\'[a-d]\',\s*\'[^\']*\'\s*,\s*1\s*\)/', $block, $c);
    $correct = count($c[0]);
    
    // Also check if options are on separate lines
    if ($opts == 0) {
        // Try alternative: count INSERT INTO question_options lines
        $opts = substr_count($block, 'INSERT INTO question_options');
        // But these are multi-line blocks; need to count actual option rows
        // Count lines like "(@q_id, 'a', 'text', 0/1);"
        preg_match_all('/\(\s*@q_id,\s*\'[a-d]\',\s*\'[^\']*\'\s*,\s*\d+\s*\)/', $block, $rows);
        $opts = count($rows[0]);
        preg_match_all('/\(\s*@q_id,\s*\'[a-d]\',\s*\'[^\']*\'\s*,\s*1\s*\)/', $block, $c2);
        $correct = count($c2[0]);
    }
    
    $questionStats[$num] = ['options'=>$opts, 'correct'=>$correct];
}

ksort($questionStats);

$totalQ = count($questionStats);
$totalOpts = array_sum(array_column($questionStats, 'options'));
$totalCorr = array_sum(array_column($questionStats, 'correct'));

echo "Total questions: $totalQ\n";
echo "Total option tuples: $totalOpts\n";
echo "Total correct markers: $totalCorr\n\n";

$issues = [];
foreach ($questionStats as $num => $s) {
    if ($s['options'] != 4) $issues[] = "Q$num has {$s['options']} options";
    if ($s['correct'] != 1) $issues[] = "Q$num has {$s['correct']} correct answers";
}

if (count($issues) == 0 && $totalQ == 100) {
    echo "✓ Marketing Exit Exam 2018: All 100 questions have 4 options and 1 correct.\n";
} else {
    echo "✗ ISSUES:\n";
    foreach ($issues as $i) echo "  - $i\n";
    if ($totalQ != 100) echo "  - Total questions: $totalQ (expected 100)\n";
}

// Show detailed for up to 50
echo "\n=== DETAILED (first 50) ===\n";
$i = 0;
foreach ($questionStats as $num => $s) {
    $status = ($s['options']==4 && $s['correct']==1) ? 'OK' : 'BAD';
    printf("Q%3d: opts=%d, corr=%d [%s]\n", $num, $s['options'], $s['correct'], $status);
    if (++$i >= 50) break;
}
if (count($questionStats) > 50) echo "... and " . (count($questionStats)-50) . " more\n";

// List all IDs
$ids = array_keys($questionStats);
sort($ids);
$missing = array_diff(range(1,100), $ids);
$extra = array_diff($ids, range(1,100));
if ($missing) echo "\nMissing IDs: " . implode(', ', $missing) . "\n";
if ($extra) echo "Extra IDs: " . implode(', ', $extra) . "\n";
