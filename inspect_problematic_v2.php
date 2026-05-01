<?php
$content = file_get_contents('C:\Users\PC\Documents\ofijan-backend\rawdata\cs_exam_seeder.sql');
$blocks = preg_split('/(?=INSERT INTO questions)/', $content);
$problematic = [4, 8, 14, 29, 31, 40, 52, 53, 60, 68, 78];

$qnum = 0;
foreach ($blocks as $block) {
    if (strpos($block, 'INSERT INTO questions') === false) continue;
    $qnum++;
    if (!in_array($qnum, $problematic)) continue;
    
    echo "=== QUESTION $qnum ===\n";
    
    // Extract question text
    if (preg_match("/question_text',\s*'([^']*)'/", $block, $m)) {
        $qtext = $m[1];
        echo "Q: " . substr($qtext, 0, 120) . "...\n";
    }
    
    // Find all INSERT INTO question_options lines and extract is_correct
    preg_match_all('/INSERT INTO question_options [^)]+\)/', $block, $lines);
    $idx = 0;
    $labels = ['a','b','c','d'];
    foreach ($lines[0] as $line) {
        if (preg_match('/\(\s*@question_id,\s*\'([a-d])\',\s*\'[^\']*\'\s*,\s*(\d)\s*\)/', $line, $m)) {
            $label = $m[1];
            $correct = $m[2];
            echo "  $label => is_correct = $correct\n";
        } else {
            echo "  [line $idx did not match]\n";
        }
        $idx++;
    }
    echo "\n";
}