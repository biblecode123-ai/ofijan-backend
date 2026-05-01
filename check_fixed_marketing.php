<?php
$file = __DIR__ . '/rawdata/marketing_exam_seeder_FIXED.sql';
$content = file_get_contents($file);

$blocks = preg_split('/(?=INSERT INTO questions)/', $content);
echo "Total question blocks: " . count($blocks) . "\n";

$questionStats = [];
$qNum = 0;
foreach ($blocks as $block) {
    if (strpos($block, 'INSERT INTO questions') === false) continue;
    $qNum++;
    
    // Count option INSERT lines
    $optCount = substr_count($block, 'INSERT INTO question_options');
    
    // Count correct ones
    preg_match_all('/is_correct\)\s*VALUES\s*\([^)]*,\s*\'[a-d]\',\s*\'[^\']*\'\s*,\s*1\s*\)/', $block, $c);
    $correct = count($c[0]);
    
    $questionStats[$qNum] = ['opts'=>$optCount, 'corr'=>$correct];
}

ksort($questionStats);
echo "Question stats:\n";
foreach ($questionStats as $num => $s) {
    $st = ($s['opts']==4 && $s['corr']==1) ? 'OK' : 'BAD';
    printf("Q%3d: %d opts, %d corr [%s]\n", $num, $s['opts'], $s['corr'], $st);
}
