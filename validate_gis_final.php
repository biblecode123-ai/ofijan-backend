<?php
$baseDir = __DIR__ . '/rawdata';
// Exclude batch11
$files = [
    'gis_exam_seeder.sql',
    'gis_batch2.sql',
    'gis_batch4.sql',
    'gis_batch5.sql',
    'gis_batch6.sql',
    'gis_batch7.sql',
    'gis_batch8.sql',
    'gis_batch9.sql',
    'gis_batch10.sql'
];

echo "=== GIS EXIT EXAM 2018 (WITHOUT BATCH11) VALIDATION ===\n\n";

$totalQuestions = 0;
$questionStats = [];

foreach ($files as $file) {
    $path = "$baseDir/$file";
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
        $questionStats[$qNum] = ['options'=>$opts, 'correct'=>$correct];
    }
}

ksort($questionStats);

echo "Total questions (after removing batch11): " . count($questionStats) . "\n";
$totalOpts = array_sum(array_column($questionStats, 'options'));
$totalCorr = array_sum(array_column($questionStats, 'correct'));
echo "Total option tuples: $totalOpts\n";
echo "Total correct markers: $totalCorr\n\n";

$issues = [];
foreach ($questionStats as $num => $s) {
    if ($s['options'] != 4) $issues[] = "Q$num has {$s['options']} options";
    if ($s['correct'] != 1) $issues[] = "Q$num has {$s['correct']} correct answers";
}

if (count($issues) == 0 && count($questionStats) == 100) {
    echo "✓ All 100 questions have exactly 4 options and 1 correct answer.\n";
    echo "✓ GIS Exit Exam 2018 is COMPLETE and VALID.\n";
    echo "\nACTION: Delete gis_batch11.sql (contains Q101–Q110 which are extra).\n";
} else {
    echo "✗ ISSUES:\n";
    foreach ($issues as $i) echo "  - $i\n";
    if (count($questionStats) != 100) echo "  - Total: " . count($questionStats) . " (expected 100)\n";
}
