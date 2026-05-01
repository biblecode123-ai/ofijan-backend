<?php
$questionsFile = __DIR__ . '/database/seeders/Refactored/QuestionsSeeder.php';
$optionsFile = __DIR__ . '/database/seeders/Refactored/QuestionsOptionsSeeder.php';

echo "=== QUESTION OPTION ANALYSIS ===\n\n";

// Extract all question IDs from QuestionsSeeder (including placeholders)
$qContent = file_get_contents($questionsFile);
preg_match_all("/'id'\s*=>\s*(\d+)/", $qContent, $qMatches);
$questionIds = array_unique($qMatches[1]);
echo "Total questions seeded: " . count($questionIds) . "\n";

// Extract all option entries
$oContent = file_get_contents($optionsFile);
preg_match_all("/\['id' => (\d+), 'question_id' => (\d+),.*?\]/", $oContent, $oMatches, PREG_SET_ORDER);
echo "Total option entries: " . count($oMatches) . "\n";

// Count options per question
$counts = [];
foreach ($oMatches as $match) {
    $qId = (int)$match[2];
    $counts[$qId] = ($counts[$qId] ?? 0) + 1;
}

// Categorize
$less4 = $exactly4 = $more4 = [];
foreach ($questionIds as $qId) {
    $cnt = $counts[$qId] ?? 0;
    if ($cnt < 4) $less4[$qId] = $cnt;
    elseif ($cnt > 4) $more4[$qId] = $cnt;
    else $exactly4[$qId] = $cnt;
}

echo "\n=== SUMMARY ===\n";
echo "Questions with exactly 4 options: " . count($exactly4) . "\n";
echo "Questions with < 4 options: " . count($less4) . "\n";
echo "Questions with > 4 options: " . count($more4) . "\n";

if (count($more4) > 0) {
    echo "\n--- Questions with > 4 options ---\n";
    foreach ($more4 as $qid => $cnt) {
        echo "  Q$qid has $cnt options\n";
    }
}

echo "\n=== FIX STRATEGY ===\n";
echo "Plan: For <4, add dummy options (A, B, C, D). For >4, keep first 4 and delete rest.\n";
echo "\nTotal questions to fix (add options): " . count($less4) . "\n";
echo "Total questions to fix (remove excess): " . count($more4) . "\n";
