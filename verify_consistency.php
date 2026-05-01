<?php
$questionsFile = __DIR__ . '/database/seeders/Refactored/QuestionsSeeder.php';
$optionsFile = __DIR__ . '/database/seeders/Refactored/QuestionsOptionsSeeder.php';

echo "=== VERIFICATION ===\n\n";

// Extract all question IDs from QuestionsSeeder
$qContent = file_get_contents($questionsFile);
preg_match_all("/'id'\s*=>\s*(\d+)/", $qContent, $qMatches);
$questionIds = array_flip(array_unique($qMatches[1]));

echo "Total unique questions: " . count($questionIds) . "\n";

// Extract all question_id references from QuestionsOptionsSeeder
$oContent = file_get_contents($optionsFile);
preg_match_all("/'question_id'\s*=>\s*(\d+)/", $oContent, $oMatches);
$refIds = array_unique($oMatches[1]);

echo "Total option references: " . count($refIds) . "\n";

$missing = 0;
$missingList = [];
foreach ($refIds as $rid) {
    if (!isset($questionIds[$rid])) {
        $missing++;
        $missingList[] = $rid;
    }
}

echo "\nOptions referencing missing questions: $missing\n";
if ($missing > 0) {
    echo "Missing question IDs (first 50): " . implode(', ', array_slice($missingList, 0, 50)) . "\n";
}

// Also check that no question is orphaned (has no options) - that's OK actually
// Check max IDs
$maxQ = max(array_keys($questionIds));
$maxO = max($refIds);
echo "\nMax question ID: $maxQ\n";
echo "Max referenced question_id in options: $maxO\n";

if ($maxO > $maxQ) {
    echo "WARNING: Options reference questions beyond seeded max ID!\n";
} else {
    echo "✓ All referenced question IDs are within seeded range.\n";
}
