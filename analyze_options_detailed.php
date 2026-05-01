<?php
$questionsFile = __DIR__ . '/database/seeders/Refactored/QuestionsSeeder.php';
$optionsFile = __DIR__ . '/database/seeders/Refactored/QuestionsOptionsSeeder.php';

// Extract all option entries: id, question_id, option_text, is_correct
preg_match_all(
    "/\['id'\s*=>\s*(\d+)\s*,\s*'question_id'\s*=>\s*(\d+)\s*,\s*'option_text'\s*=>\s*'([^']*)'\s*,\s*is_correct'\s*=>\s*(\d+)/",
    file_get_contents($optionsFile),
    $matches,
    PREG_SET_ORDER
);

echo "Total option entries: " . count($matches) . "\n";

// Group by question_id
$questionOptions = [];
foreach ($matches as $m) {
    $optId = (int)$m[1];
    $qId = (int)$m[2];
    $optText = $m[3];
    $isCorrect = (int)$m[4];
    $questionOptions[$qId][] = [
        'id' => $optId,
        'text' => $optText,
        'correct' => $isCorrect
    ];
}

// Find questions with < 4 options
$less4 = [];
foreach ($questionOptions as $qId => $opts) {
    if (count($opts) < 4) {
        $less4[$qId] = $opts;
    }
}

echo "Questions with < 4 options: " . count($less4) . "\n\n";

// Report details
foreach ($less4 as $qId => $opts) {
    $cnt = count($opts);
    $hasCorrect = 0;
    foreach ($opts as $o) if ($o['correct']==1) $hasCorrect=1;
    echo "Q$qId: has $cnt options, correct_answer_present=" . ($hasCorrect ? 'YES' : 'NO') . "\n";
}

// Also get the next available option ID (max + 1)
$allOptionIds = array_column($matches, 1);
$maxOptId = $allOptionIds ? max($allOptionIds) : 55100;
$nextOptId = $maxOptId + 1;
echo "\nNext available option ID: $nextOptId\n";

// Build fix suggestions
echo "\n=== FIX PLAN ===\n";
foreach ($less4 as $qId => $opts) {
    $needed = 4 - count($opts);
    // Determine if we need to create a correct answer
    $hasCorrect = false;
    foreach ($opts as $o) {
        if ($o['correct'] == 1) { $hasCorrect = true; break; }
    }
    $newOpts = [];
    for ($i=0; $i<$needed; $i++) {
        $newOpts[] = [
            'id' => $nextOptId++,
            'text' => 'Option ' . chr(65+count($opts)+$i), // A, B, C, D style
            'correct' => $hasCorrect ? 0 : ($i==0 ? 1 : 0) // if no correct yet, make first added one correct
        ];
    }
    echo "Q$qId: add $needed option(s): " . json_encode($newOpts) . "\n";
}
