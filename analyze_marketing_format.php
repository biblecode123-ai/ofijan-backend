<?php
$content = file_get_contents('C:\Users\PC\Documents\ofijan-backend\rawdata\marketing_exam_seeder.sql');

// Split into question blocks
$blocks = preg_split('/(?=INSERT INTO questions)/', $content);

echo "=== MARKETING SEEDER STRUCTURE ANALYSIS ===\n\n";

$singleOption = 0;  // Only 1 INSERT INTO question_options line
$multiOption = 0;   // Multiple separate INSERT lines
$unknown = 0;

foreach ($blocks as $block) {
    if (strpos($block, 'INSERT INTO questions') === false) continue;
    
    $count = substr_count($block, 'INSERT INTO question_options');
    if ($count == 1) $singleOption++;
    elseif ($count > 1) $multiOption++;
    else $unknown++;
}

echo "Questions with 1 option INSERT line: $singleOption\n";
echo "Questions with >1 option INSERT lines: $multiOption\n";
echo "Questions with 0 option INSERT lines: $unknown\n";
echo "\nThis indicates most ($singleOption) have all 4 options crammed into one row.\n";
