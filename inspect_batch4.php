<?php
$content = file_get_contents('C:\Users\PC\Documents\ofijan-backend\rawdata\econ_batch4.sql');

// Split into question blocks
$blocks = preg_split('/(?=-- Question )/', $content);
$qNum = 0;

foreach ($blocks as $block) {
    if (strpos($block, 'INSERT INTO questions') === false) continue;
    $qNum++;
    
    // Count option tuples
    preg_match_all('/\(\s*@q_id,\s*\'[a-d]\',\s*\'[^\']*\'\s*,\s*\d+\s*\)/', $block, $opts);
    $optCount = count($opts[0]);
    
    // Count correct
    preg_match_all('/\(\s*@q_id,\s*\'[a-d]\',\s*\'[^\']*\'\s*,\s*1\s*\)/', $block, $cOpts);
    $correctCount = count($cOpts[0]);
    
    $status = ($optCount == 4 && $correctCount == 1) ? 'OK' : 'ISSUE';
    echo "Q$qNum: options=$optCount, correct=$correctCount [$status]\n";
    
    if ($optCount != 4 || $correctCount != 1) {
        // Show the question block lines
        $lines = explode("\n", $block);
        foreach ($lines as $line) {
            if (strpos($line, 'INSERT INTO question_options') !== false || strpos($line, '-- Question') !== false) {
                echo "  " . trim($line) . "\n";
            }
        }
        echo "\n";
    }
}
