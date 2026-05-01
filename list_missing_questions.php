<?php
$questionsFile = __DIR__ . '/database/seeders/Refactored/QuestionsSeeder.php';
$optionsFile = __DIR__ . '/database/seeders/Refactored/QuestionsOptionsSeeder.php';

// Extract all question IDs from QuestionsSeeder
$qContent = file_get_contents($questionsFile);
preg_match_all("/'id'\s*=>\s*(\d+)/", $qContent, $qMatches);
$questionIds = array_flip(array_unique($qMatches[1])); // as set

// Extract all question_id from QuestionsOptionsSeeder
$oContent = file_get_contents($optionsFile);
preg_match_all("/'question_id'\s*=>\s*(\d+)/", $oContent, $oMatches);
$refIds = array_unique($oMatches[1]);

$missing = [];
foreach ($refIds as $rid) {
    if (!isset($questionIds[$rid])) {
        $missing[] = $rid;
    }
}
sort($missing);
echo "Total missing question IDs: " . count($missing) . "\n";
echo "Missing IDs: " . implode(', ', $missing) . "\n";
