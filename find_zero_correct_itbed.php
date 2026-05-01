<?php
$output = __DIR__ . '/rawdata/IT-bed-exitexam-2018-FIXED.sql';
$content = file_get_contents($output);

// Extract all question IDs and their option blocks
preg_match_all('/-- Question (\d+)\s*\nINSERT INTO questions.*?VALUES.*?\((\d+),.*?\n.*?\nINSERT INTO question_options.*?VALUES\s*\n(.*?);/s', $content, $matches, PREG_SET_ORDER);

// Actually simpler: for each question block find all option lines and correct count
$blocks = preg_split('/(?=-- Question )/', $content);
$bad = [];
$qNum = 0;

foreach ($blocks as $block) {
    if (strpos($block, 'INSERT INTO questions') === false) continue;
    $qNum++;
    // Extract question id
    if (!preg_match('/\((\d+), 10,/', $block, $idm)) continue;
    $qid = $idm[1];
    
    // Count correct option lines
    preg_match_all('/^\(@question_id,\s*\'[a-d]\',\s*\'[^\']*\'\s*,\s*1\s*\)/m', $block, $c);
    $correct = count($c[0]);
    if ($correct != 1) {
        $bad[$qid] = $correct;
    }
}

echo "Questions with wrong correct count: " . count($bad) . "\n";
foreach ($bad as $id => $cnt) {
    echo "  Q$id: correct count = $cnt\n";
}
echo "\nIf zero, these need fixing.\n";
