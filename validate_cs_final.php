<?php
$content = file_get_contents('C:\Users\PC\Documents\ofijan-backend\rawdata\cs_exam_seeder.sql');

// Split by INSERT INTO questions to get each question block
$blocks = preg_split('/(?=INSERT INTO questions)/', $content);
$questionStats = [];
$qnum = 0;
$totalOpts = 0;

foreach ($blocks as $block) {
    if (strpos($block, 'INSERT INTO questions') === false) continue;
    $qnum++;
    
    // Count option INSERT lines (each is one option)
    $opts = substr_count($block, 'INSERT INTO question_options');
    
    // Extract correct flag from the trailing number in VALUES (..., X)
    // Pattern: ) VALUES ( ..., X ) where X is 0 or 1
    preg_match_all('/VALUES\s*\([^)]+,\s*(\d)\s*\)/', $block, $vals);
    $correct = 0;
    if (count($vals[1]) > 0) {
        $correct = count(array_filter($vals[1], fn($v) => $v == 1));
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

// Show first few questions as sample
echo "\n=== SAMPLE (first 10) ===\n";
for ($i = 1; $i <= min(10, count($questionStats)); $i++) {
    $s = $questionStats[$i];
    $status = ($s['options'] == 4 && $s['correct'] == 1) ? 'OK' : 'ISSUE';
    echo " Q$i: options={$s['options']}, correct={$s['correct']} [$status]\n";
}

echo "\n";
