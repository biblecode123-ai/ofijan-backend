<?php
$baseDir = __DIR__ . '/rawdata';
$files = [
    'gis_exam_seeder.sql',
    'gis_batch2.sql',
    'gis_batch4.sql',
    'gis_batch5.sql',
    'gis_batch6.sql',
    'gis_batch7.sql',
    'gis_batch8.sql',
    'gis_batch9.sql',
    'gis_batch10.sql',
    'gis_batch11.sql'
];

echo "=== GIS EXIT EXAM 2018 VALIDATION ===\n\n";

$totalQuestions = 0;
$questionStats = [];

foreach ($files as $file) {
    $path = "$baseDir/$file";
    if (!file_exists($path)) {
        echo "Missing: $file\n";
        continue;
    }
    $content = file_get_contents($path);
    
    // Split by question blocks
    $blocks = preg_split('/(?=-- Question )/', $content);
    
    foreach ($blocks as $block) {
        if (strpos($block, 'INSERT INTO questions') === false) continue;
        
        if (!preg_match('/-- Question (\d+)/', $block, $qm)) continue;
        $qNum = (int)$qm[1];
        
        // Count option tuples: look for pattern ( @q_id, 'label', 'text', digit )
        // Count by occurrences of '(@q_id, '
        $opts = substr_count($block, '(@q_id, ');
        
        // Count correct: find tuples ending with , 1)
        preg_match_all('/\(\s*@q_id,\s*\'[a-d]\',\s*\'[^\']*\'\s*,\s*1\s*\)/', $block, $correctMatches);
        $correct = count($correctMatches[0]);
        
        $totalQuestions++;
        $questionStats[$qNum] = [
            'file' => $file,
            'options' => $opts,
            'correct' => $correct
        ];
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
    if ($s['options'] != 4) {
        $issues[] = "Q$num has {$s['options']} options (expected 4) [{$s['file']}]";
    }
    if ($s['correct'] != 1) {
        $issues[] = "Q$num has {$s['correct']} correct answers (expected 1) [{$s['file']}]";
    }
}

if (count($issues) == 0 && count($questionStats) == 100) {
    echo "✓ All 100 questions have exactly 4 options and 1 correct answer.\n";
    echo "✓ GIS Exit Exam 2018 seeder is COMPLETE and VALID.\n";
} else {
    echo "✗ ISSUES FOUND:\n";
    foreach ($issues as $i) echo "  - $i\n";
    if (count($questionStats) != 100) {
        echo "  - Total questions: " . count($questionStats) . " (expected 100)\n";
    }
}

echo "\n=== PER-QUESTION SUMMARY (first 30) ===\n";
$i = 0;
foreach ($questionStats as $num => $s) {
    $status = ($s['options']==4 && $s['correct']==1) ? 'OK' : 'BAD';
    printf("Q%3d: opts=%d, corr=%d [%s]\n", $num, $s['options'], $s['correct'], $status);
    if (++$i >= 30) break;
}
if (count($questionStats) > 30) {
    echo "... and " . (count($questionStats)-30) . " more questions\n";
}
