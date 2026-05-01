<?php
/**
 * Analyze question-option counts and fix to exactly 4 options per question
 */

$questionsFile = __DIR__ . '/database/seeders/Refactored/QuestionsSeeder.php';
$optionsFile = __DIR__ . '/database/seeders/Refactored/QuestionsOptionsSeeder.php';

echo "=== ANALYZING QUESTION OPTION COUNTS ===\n\n";

// Extract all question IDs from QuestionsSeeder (including placeholders)
$qContent = file_get_contents($questionsFile);
preg_match_all("/'id'\s*=>\s*(\d+)/", $qContent, $qMatches);
$questionIds = array_unique($qMatches[1]);
echo "Total questions seeded: " . count($questionIds) . "\n";

// Extract all option entries with their question_id
$oContent = file_get_contents($optionsFile);
preg_match_all("/\['id' => (\d+), 'question_id' => (\d+),.*?\]/", $oContent, $oMatches, PREG_SET_ORDER);

echo "Total option entries: " . count($oMatches) . "\n";

// Count options per question
$counts = [];
$optionDetails = []; // question_id => array of option data
foreach ($oMatches as $match) {
    $optId = (int)$match[1];
    $qId = (int)$match[2];
    if (!isset($counts[$qId])) {
        $counts[$qId] = 0;
        $optionDetails[$qId] = [];
    }
    $counts[$qId]++;
    $optionDetails[$qId][] = $optId;
}

// Find questions with != 4 options
$less4 = [];
$exactly4 = [];
$more4 = [];

foreach ($questionIds as $qId) {
    $cnt = $counts[$qId] ?? 0;
    if ($cnt < 4) {
        $less4[$qId] = $cnt;
    } elseif ($cnt > 4) {
        $more4[$qId] = $cnt;
    } else {
        $exactly4[$qId] = $cnt;
    }
}

// Also check questions referenced in options but NOT in QuestionsSeeder (orphans/orphans handled by seedPart48)
// We added placeholders for those in seedPart48
echo "\n=== SUMMARY ===\n";
echo "Questions with exactly 4 options: " . count($exactly4) . "\n";
echo "Questions with < 4 options: " . count($less4) . "\n";
echo "Questions with > 4 options: " . count($more4) . "\n";

if (count($less4) > 0) {
    echo "\n--- Questions with < 4 options (first 20) ---\n";
    $i = 0;
    foreach ($less4 as $qid => $cnt) {
        echo "  Q$qid has $cnt options\n";
        $i++;
        if ($i >= 20) break;
    }
}

if (count($more4) > 0) {
    echo "\n--- Questions with > 4 options (first 20) ---\n";
    $i = 0;
    foreach ($more4 as $qid => $cnt) {
        echo "  Q$qid has $cnt options\n";
        $i++;
        if ($i >= 20) break;
    }
}

// Now propose fixes
echo "\n=== FIX PLAN ===\n";
echo "For questions with < 4 options: we will add dummy options\n";
echo "For questions with > 4 options: we will remove excess options (keep first 4)\n";

// Build fix data for questions < 4
$fixesNeeded = false;
foreach ($less4 as $qid => $cnt) {
    $needed = 4 - $cnt;
    echo "  Q$qid needs $needed more option(s)\n";
    $fixesNeeded = true;
}

// Build fix data for questions > 4
foreach ($more4 as $qid => $cnt) {
    $excess = $cnt - 4;
    echo "  Q$qid needs $excess option(s) removed (IDs: " . implode(', ', array_slice($optionDetails[$qid], 4)) . ")\n";
    $fixesNeeded = true;
}

echo "\nProceed with fixes? (check output above)\n";
