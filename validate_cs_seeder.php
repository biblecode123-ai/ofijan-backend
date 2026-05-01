<?php
$content = file_get_contents('C:\Users\PC\Documents\ofijan-backend\rawdata\cs_exam_seeder.sql');
$qCount = preg_match_all('/-- Question (\d+)/', $content, $qm);
$optBlocks = preg_match_all('/INSERT INTO question_options/', $content, $om);

// Count individual option rows
preg_match_all('/\(\s*@question_id,\s*\'[a-d]\',\s*\'[^\']*\'\s*,\s*(\d)\s*\)/', $content, $optRows);
$totalOpts = count($optRows[0]);

echo "CS Exit Exam 2018 Seeder Analysis:\n";
echo "================================\n";
echo "Question blocks found: $qCount\n";
echo "Option INSERT statements: $optBlocks\n";
echo "Total individual option rows: $totalOpts\n";
echo "Avg options per question: " . ($qCount > 0 ? round($totalOpts/$qCount, 2) : 0) . "\n";

// Now check per-question option counts
preg_match_all('/-- Question (\d+)([\s\S]*?)(?=-- Question \d+|$)/', $content, $qBlocks, PREG_SET_ORDER);
$questionStats = [];
foreach ($qBlocks as $block) {
    if (!preg_match('/-- Question (\d+)/', $block[0], $qm2)) continue;
    $num = (int)$qm2[1];
    $opts = preg_match_all('/\(\s*@question_id,\s*\'[a-d]\',\s*\'[^\']*\'\s*,\s*(\d)\s*\)/', $block[0], $or);
    $correct = count(array_filter($or[1], fn($v)=>$v==1));
    $questionStats[$num] = ['options'=>$opts, 'correct'=>$correct];
}

// Find issues
$issues = [];
foreach ($questionStats as $num => $stats) {
    if ($stats['options'] != 4) $issues[] = "Q$num has {$stats['options']} options";
    if ($stats['correct'] != 1) $issues[] = "Q$num has {$stats['correct']} correct answers";
}

echo "\n=== ISSUES ===\n";
if (count($issues) == 0) {
    echo "✓ All questions have 4 options with 1 correct answer.\n";
} else {
    foreach ($issues as $issue) {
        echo "  $issue\n";
    }
}
