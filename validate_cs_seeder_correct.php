<?php
$content = file_get_contents('C:\Users\PC\Documents\ofijan-backend\rawdata\cs_exam_seeder.sql');

// Split into question blocks
$blocks = preg_split('/(?=INSERT INTO questions)/', $content);
$questionStats = [];
$qnum = 0;
$totalOpts = 0;

foreach ($blocks as $block) {
    if (strpos($block, 'INSERT INTO questions') === false) continue;
    $qnum++;
    
    // Count option INSERT lines
    $opts = substr_count($block, 'INSERT INTO question_options');
    
    // Count correct answers by capturing the final digit in each INSERT question_options VALUES
    // Pattern: ( @question_id, 'a', 'text', X ) where X is is_correct
    preg_match_all('/INSERT INTO question_options\s*\([^)]+\)\s*VALUES\s*\([^,]+,\s*\'[a-d]\'\s*,\s*\'[^\']*\'\s*,\s*(\d)\s*\)/', $block, $matches);
    $correct = 0;
    if (count($matches[1]) > 0) {
        $correct = count(array_filter($matches[1], fn($v) => $v == 1));
    }
    
    $questionStats[$qnum] = ['options' => $opts, 'correct' => $correct];
    $totalOpts += $opts;
}

echo "Computer Science Exit Exam 2018 Validation:\n";
echo "==========================================\n";
echo "Total questions: $qnum\n";
echo "Total option rows: $totalOpts\n";
echo "Average options per question: " . ($qnum > 0 ? round($totalOpts/$qnum, 2) : 0) . "\n\n";

$less4 = $more4 = $noCorrect = [];
foreach ($questionStats as $num => $stats) {
    if ($stats['options'] != 4) {
        if ($stats['options'] < 4) $less4[$num] = $stats['options'];
        else $more4[$num] = $stats['options'];
    }
    if ($stats['correct'] != 1) $noCorrect[$num] = $stats['correct'];
}

echo "=== SUMMARY ===\n";
echo "Questions with exactly 4 options: " . (count($questionStats) - count($less4) - count($more4)) . "\n";
echo "Questions with < 4 options: " . count($less4) . "\n";
echo "Questions with > 4 options: " . count($more4) . "\n";
echo "Questions with !=1 correct answer: " . count($noCorrect) . "\n";

if (count($less4) > 0) {
    echo "\n<4 options IDs: " . implode(', ', array_keys($less4)) . "\n";
}
if (count($more4) > 0) {
    echo "\n>4 options IDs: " . implode(', ', array_keys($more4)) . "\n";
}
if (count($noCorrect) > 0) {
    echo "\nIncorrect correct count IDs: " . implode(', ', array_keys($noCorrect)) . "\n";
}

if (count($less4) == 0 && count($more4) == 0 && count($noCorrect) == 0) {
    echo "\n✓ All questions have exactly 4 options with exactly 1 correct answer.\n";
} else {
    echo "\n✗ Issues found. See above.\n";
}
