<?php
$baseDir = __DIR__ . '/rawdata';
$files = [
    'management_exam_seeder.sql',
    'management_batch2.sql',
    'management_batch3.sql',
    'management_batch4.sql',
    'management_batch5.sql',
    'management_batch6.sql',
    'management_batch7.sql',
    'management_batch8.sql',
    'management_batch9.sql',
    'management_batch10.sql'
];

echo "=== MANAGEMENT EXIT EXAM 2018 VALIDATION ===\n\n";

$totalQuestions = 0;
$questionStats = [];

foreach ($files as $file) {
    $path = "$baseDir/$file";
    if (!file_exists($path)) {
        echo "Missing: $file\n";
        continue;
    }
    $content = file_get_contents($path);
    
    $blocks = preg_split('/(?=-- Question )/', $content);
    
    foreach ($blocks as $block) {
        if (strpos($block, 'INSERT INTO questions') === false) continue;
        
        if (!preg_match('/-- Question (\d+)/', $block, $qm)) continue;
        $qNum = (int)$qm[1];
        
        $opts = substr_count($block, '(@q_id, ');
        preg_match_all('/\(\s*@q_id,\s*\'[a-d]\',\s*\'[^\']*\'\s*,\s*1\s*\)/', $block, $c);
        $correct = count($c[0]);
        
        $totalQuestions++;
        $questionStats[$qNum] = ['file'=>$file, 'options'=>$opts, 'correct'=>$correct];
    }
}

ksort($questionStats);

echo "Total unique questions: " . count($questionStats) . "\n";
$totalOpts = array_sum(array_column($questionStats, 'options'));
$totalCorr = array_sum(array_column($questionStats, 'correct'));
echo "Total option tuples: $totalOpts\n";
echo "Total correct markers: $totalCorr\n\n";

$issues = [];
foreach ($questionStats as $num => $s) {
    if ($s['options'] != 4) $issues[] = "Q$num has {$s['options']} options [{$s['file']}]";
    if ($s['correct'] != 1) $issues[] = "Q$num has {$s['correct']} correct [{$s['file']}]";
}

if (count($issues) == 0 && count($questionStats) == 100) {
    echo "✓ All 100 questions have exactly 4 options and 1 correct answer.\n";
    echo "✓ Management Exit Exam 2018 is COMPLETE and VALID.\n";
} else {
    echo "✗ ISSUES FOUND:\n";
    foreach ($issues as $i) echo "  - $i\n";
    if (count($questionStats) != 100) echo "  - Total questions: " . count($questionStats) . " (expected 100)\n";
}

// Show IDs present
$ids = array_keys($questionStats);
sort($ids);
$missing = array_diff(range(1,100), $ids);
$extra = array_diff($ids, range(1,100));
if ($missing) echo "\nMissing Q IDs: " . implode(', ', $missing) . "\n";
if ($extra) echo "Extra Q IDs: " . implode(', ', $extra) . "\n";

echo "\n=== PER-QUESTION SUMMARY (first 30) ===\n";
$i = 0;
foreach ($questionStats as $num => $s) {
    $status = ($s['options']==4 && $s['correct']==1) ? 'OK' : 'BAD';
    printf("Q%3d: opts=%d, corr=%d [%s] %s\n", $num, $s['options'], $s['correct'], $status, $s['file']);
    if (++$i >= 30) break;
}
if (count($questionStats) > 30) echo "... and " . (count($questionStats)-30) . " more\n";
