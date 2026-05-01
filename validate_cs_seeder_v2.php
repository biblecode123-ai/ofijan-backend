<?php
$content = file_get_contents('C:\Users\PC\Documents\ofijan-backend\rawdata\cs_exam_seeder.sql');

// Count INSERT INTO questions
preg_match_all('/INSERT INTO questions \(/', $content, $qInserts);
$questionCount = count($qInserts[0]);

// Count total option rows
preg_match_all('/\(\s*@question_id,\s*\'[a-d]\',\s*\'[^\']*\'\s*,\s*\d\s*\)/', $content, $optRows);
$totalOpts = count($optRows[0]);

echo "CS Exit Exam 2018:\n";
echo "  Questions (INSERT INTO questions): $questionCount\n";
echo "  Total option rows: $totalOpts\n";
echo "  Average options per question: " . ($questionCount > 0 ? round($totalOpts/$questionCount, 2) : 0) . "\n";

// Now check per-question option count by splitting on each INSERT INTO questions
$questionBlocks = preg_split('/(?=INSERT INTO questions)/', $content);
$questionStats = [];
$qnum = 0;
foreach ($questionBlocks as $block) {
    if (strpos($block, 'INSERT INTO questions') === false) continue;
    $opts = preg_match_all('/\(\s*@question_id,\s*\'[a-d]\',\s*\'[^\']*\'\s*,\s*\d\s*\)/', $block, $or);
    $correct = count(array_filter($or[1] ?? [], fn($v)=>$v==1));
    $qnum++;
    $questionStats[$qnum] = ['options'=>$opts, 'correct'=>$correct];
}

$less4 = $more4 = $noCorrect = [];
foreach ($questionStats as $num => $stats) {
    if ($stats['options'] != 4) {
        if ($stats['options'] < 4) $less4[$num] = $stats['options'];
        else $more4[$num] = $stats['options'];
    }
    if ($stats['correct'] != 1) $noCorrect[$num] = $stats['correct'];
}

echo "\n=== RESULTS ===\n";
echo "Questions with exactly 4 options: " . (count($questionStats) - count($less4) - count($more4)) . "\n";
echo "Questions with < 4 options: " . count($less4) . "\n";
echo "Questions with > 4 options: " . count($more4) . "\n";
echo "Questions with !=1 correct: " . count($noCorrect) . "\n";

if (count($less4) > 0) {
    echo "\n<4 options: ";
    $i = 0;
    foreach ($less4 as $q => $cnt) {
        echo "Q$q($cnt) ";
        if (++$i >= 20) break;
    }
    echo "\n";
}
if (count($more4) > 0) {
    echo "\n>4 options: ";
    foreach ($more4 as $q => $cnt) echo "Q$q($cnt) ";
    echo "\n";
}
if (count($noCorrect) > 0) {
    echo "\nWrong correct count: ";
    foreach ($noCorrect as $q => $cnt) echo "Q$q($cnt) ";
    echo "\n";
}

// Check if all options have exactly one correct answer
echo "\n=== SAMPLE QUESTION BREAKDOWN ===\n";
for ($i=1; $i<=min(5, count($questionStats)); $i++) {
    $s = $questionStats[$i];
    echo " Q$i: {$s['options']} options, {$s['correct']} correct\n";
}
echo "\n";
