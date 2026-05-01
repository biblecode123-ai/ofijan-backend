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
    
    // Extract question text and the answer key (the letter) to verify which option should be correct
    if (preg_match("/question_text',\s*'([^']*)'/", $block, $m)) {
        $qtext = $m[1];
        echo "Q: " . substr($qtext, 0, 100) . "...\n";
    }
    
    // Count correct answers by looking for is_correct = 1 in the block
    $correctCount = substr_count($block, " is_correct => 1");
    $optionCount = substr_count($block, "INSERT INTO question_options");
    echo "Total options: $optionCount\n";
    echo "Correct count (is_correct => 1): $correctCount\n";
    
    // Show each option line with its correctness
    $lines = explode("\n", $block);
    $optIdx = 0;
    foreach ($lines as $line) {
        if (strpos($line, 'INSERT INTO question_options') !== false) {
            $isCorrect = strpos($line, " is_correct => 1") !== false ? 1 : 0;
            // get option label
            if (preg_match("/option_label',\s*'([a-d])'/", $line, $lm)) {
                $label = $lm[1];
            } else {
                $label = chr(97+$optIdx);
            }
            echo "  $label => $isCorrect\n";
            $optIdx++;
        }
    }
    echo "\n";
}