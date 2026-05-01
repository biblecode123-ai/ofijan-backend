<?php
$questionsFile = __DIR__ . '/database/seeders/Refactored/QuestionsSeeder.php';
$optionsFile = __DIR__ . '/database/seeders/Refactored/QuestionsOptionsSeeder.php';

// Get all question IDs that we expect
preg_match_all("/'id'\s*=>\s*(\d+)/", file_get_contents($questionsFile), $qMatches);
$expectedQuestions = array_unique($qMatches[1]);
echo "Expected questions: " . count($expectedQuestions) . "\n";

// Count 'question_id' => X occurrences in options file
preg_match_all("/'question_id'\s*=>\s*(\d+)/", file_get_contents($optionsFile), $oMatches);
$questionRefs = array_map('intval', $oMatches[1]);
$counts = array_count_values($questionRefs);

// Find which questions have < 4
$less4 = [];
foreach ($expectedQuestions as $qid) {
    $cnt = $counts[$qid] ?? 0;
    if ($cnt < 4) {
        $less4[$qid] = $cnt;
    }
}

ksort($less4);
echo "Questions with < 4 options: " . count($less4) . "\n\n";
echo "ID, CurrentCount\n";
foreach ($less4 as $qid => $cnt) {
    echo "$qid,$cnt\n";
}

// Also verify > 4
$more4 = [];
foreach ($counts as $qid => $cnt) {
    if ($cnt > 4) {
        $more4[$qid] = $cnt;
    }
}
echo "\nQuestions with > 4 options: " . count($more4) . "\n";
foreach ($more4 as $qid => $cnt) {
    echo "Q$qid has $cnt options\n";
}
