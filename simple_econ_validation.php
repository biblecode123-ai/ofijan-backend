<?php
$baseDir = __DIR__ . '/rawdata';
$files = [
    'econ_exam_seeder.sql',
    'econ_batch1.sql',
    'econ_batch2.sql',
    'econ_batch3.sql',
    'econ_batch4.sql',
    'econ_batch5.sql',
    'econ_batch6.sql',
    'econ_batch7.sql',
    'econ_batch8.sql',
    'econ_batch9.sql'
];

echo "=== ECONOMICS EXIT EXAM 2018 VALIDATION (Simple Count) ===\n\n";

$totalQ = 0;
$totalOpts = 0;
$totalCorrect = 0;
$questionStats = [];

foreach ($files as $file) {
    $path = "$baseDir/$file";
    $content = file_get_contents($path);
    
    // Split by question blocks (comment line)
    $blocks = preg_split('/(?=-- Question )/', $content);
    
    foreach ($blocks as $block) {
        if (strpos($block, 'INSERT INTO questions') === false) continue;
        
        if (!preg_match('/-- Question (\d+)/', $block, $qm)) continue;
        $qNum = (int)$qm[1];
        
        // Count each option tuple by counting occurrences of '(@q_id, '
        $opts = substr_count($block, '(@q_id, ');
        
        // Count correct ones: look for '), 1)' pattern inside tuples
        // Actually the is_correct value is the number before the closing parenthesis
        preg_match_all('/\(\s*@q_id,\s*\'[a-d]\',\s*\'[^\']*\'\s*,\s*1\s*\)/', $block, $correctMatches);
        $correct = count($correctMatches[0]);
        
        $totalQ++;
        $totalOpts += $opts;
        $totalCorrect += $correct;
        $questionStats[$qNum] = ['options'=>$opts, 'correct'=>$correct];
    }
}

ksort($questionStats);

echo "Total questions: $totalQ\n";
echo "Total option tuples: $totalOpts\n";
echo "Total correct=1 markers: $totalCorrect\n\n";

$issues = [];
foreach ($questionStats as $num => $s) {
    if ($s['options'] != 4) $issues[] = "Q$num has {$s['options']} options";
    if ($s['correct'] != 1) $issues[] = "Q$num has {$s['correct']} correct answers";
}

if (count($issues) == 0 && $totalQ == 100) {
    echo "✓ All 100 questions have exactly 4 options and 1 correct answer.\n";
    echo "✓ Economics Exit Exam 2018 is COMPLETE and VALID.\n";
} else {
    echo "✗ Issues:\n";
    foreach ($issues as $i) echo "  - $i\n";
    if ($totalQ != 100) echo "  - Total questions: $totalQ (expected 100)\n";
}

// Show all for verification
echo "\n=== FULL LIST ===\n";
foreach ($questionStats as $num => $s) {
    $status = ($s['options']==4 && $s['correct']==1) ? 'OK' : 'BAD';
    printf("Q%3d: opts=%d, corr=%d [%s]\n", $num, $s['options'], $s['correct'], $status);
}
