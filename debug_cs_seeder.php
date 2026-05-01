<?php
$content = file_get_contents('C:\Users\PC\Documents\ofijan-backend\rawdata\cs_exam_seeder.sql');

// Split into question blocks by INSERT INTO questions
$questionBlocks = preg_split('/(?=INSERT INTO questions)/', $content);
echo "Total blocks: " . count($questionBlocks) . "\n";

$questionStats = [];
$qnum = 0;
foreach ($questionBlocks as $block) {
    if (strpos($block, 'INSERT INTO questions') === false) continue;
    $qnum++;
    
    // Count option rows for this question
    preg_match_all('/\(\s*@question_id,\s*\'[a-d]\',\s*\'(?:[^\\\\]|\\\'|\\\\)*\'\s*,\s*(\d)\s*\)/', $block, $optMatches);
    // Simpler: just count 0 or 1 at the end of each INSERT question_options line
    preg_match_all('/is_correct\s*\)\s*VALUES\s*\([^)]+,\s*(\d)\s*\)/', $block, $valMatches);
    $opts = count($valMatches[1]);
    $correct = 0;
    if ($opts > 0) {
        $correct = count(array_filter($valMatches[1], fn($v)=>$v==1));
    }
    
    $questionStats[$qnum] = ['options'=>$opts, 'correct'=>$correct];
    
    if ($qnum <= 3) {
        echo "Q$qnum: opts=$opts, correct=$correct\n";
        if (count($valMatches[1]) > 0) {
            echo "  values: " . implode(', ', $valMatches[1]) . "\n";
        }
    }
}

echo "\nTotal questions processed: $qnum\n";

// Summary
$less4 = $more4 = $noCorrect = [];
foreach ($questionStats as $num => $stats) {
    if ($stats['options'] != 4) {
        if ($stats['options'] < 4) $less4[$num] = $stats['options'];
        else $more4[$num] = $stats['options'];
    }
    if ($stats['correct'] != 1) $noCorrect[$num] = $stats['correct'];
}

echo "Questions with exactly 4 options: " . (count($questionStats) - count($less4) - count($more4)) . "\n";
echo "Questions with < 4 options: " . count($less4) . "\n";
echo "Questions with > 4 options: " . count($more4) . "\n";
echo "Questions with !=1 correct: " . count($noCorrect) . "\n";

if (count($noCorrect) > 0 && count($noCorrect) < 20) {
    echo "Wrong correct count (sample): ";
    $i = 0;
    foreach ($noCorrect as $q => $cnt) {
        echo "Q$q($cnt) ";
        if (++$i >= 20) break;
    }
    echo "\n";
}
