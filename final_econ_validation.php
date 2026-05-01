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

echo "=== ECONOMICS EXIT EXAM 2018 FINAL VALIDATION ===\n\n";

$totalQuestions = 0;
$questionStats = [];

foreach ($files as $file) {
    $path = "$baseDir/$file";
    $content = file_get_contents($path);
    
    // Split by question blocks - each starts with -- Question N
    $blocks = preg_split('/(?=-- Question )/', $content);
    
    foreach ($blocks as $block) {
        if (strpos($block, 'INSERT INTO questions') === false) continue;
        
        // Extract question number
        if (!preg_match('/-- Question (\d+)/', $block, $qm)) continue;
        $qNum = (int)$qm[1];
        
        // Count option tuples: each option is a tuple (@q_id, 'x', 'text', N)
        // This may appear on same line or multiple lines. Just count occurrences of the pattern:
        // '(' then '@q_id' then stuff then a digit then ')' at the end of a tuple
        preg_match_all('/\(\s*@q_id,\s*\'[a-d]\',\s*\'[^\']*\'\s*,\s*\d+\s*\)/', $block, $tuples);
        $optCount = count($tuples[0]);
        
        // Count correct ones (where the final digit is 1)
        preg_match_all('/\(\s*@q_id,\s*\'[a-d]\',\s*\'[^\']*\'\s*,\s*1\s*\)/', $block, $correct);
        $correctCount = count($correct[0]);
        
        $totalQuestions++;
        $questionStats[$qNum] = [
            'file' => $file,
            'options' => $optCount,
            'correct' => $correctCount
        ];
    }
}

ksort($questionStats);

echo "Total unique questions: " . count($questionStats) . "\n";
$totalOpts = array_sum(array_column($questionStats, 'options'));
$totalCorrect = array_sum(array_column($questionStats, 'correct'));
echo "Total option tuples: $totalOpts\n";
echo "Total correct markers: $totalCorrect\n\n";

$issues = [];
foreach ($questionStats as $num => $stat) {
    if ($stat['options'] != 4) {
        $issues[] = "Q$num has {$stat['options']} options (expected 4) [{$stat['file']}]";
    }
    if ($stat['correct'] != 1) {
        $issues[] = "Q$num has {$stat['correct']} correct answers (expected 1) [{$stat['file']}]";
    }
}

if (count($issues) == 0 && count($questionStats) == 100) {
    echo "✓ All 100 questions have exactly 4 options and 1 correct answer.\n";
    echo "✓ Economics Exit Exam 2018 seeder is COMPLETE and VALID.\n";
} else {
    echo "✗ Issues found:\n";
    foreach ($issues as $issue) {
        echo "  - $issue\n";
    }
    if (count($questionStats) != 100) {
        echo "  - Total questions: " . count($questionStats) . " (expected 100)\n";
    }
}

echo "\n=== PER-QUESTION SUMMARY (all 100) ===\n";
foreach ($questionStats as $num => $stat) {
    $status = ($stat['options'] == 4 && $stat['correct'] == 1) ? 'OK' : 'BAD';
    printf("Q%3d: options=%d, correct=%d [%s]\n", $num, $stat['options'], $stat['correct'], $status);
}
