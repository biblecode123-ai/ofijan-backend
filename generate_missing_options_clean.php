<?php
$questionsFile = __DIR__ . '/database/seeders/Refactored/QuestionsSeeder.php';
$optionsFile = __DIR__ . '/database/seeders/Refactored/QuestionsOptionsSeeder.php';

// Get max option ID from existing options
preg_match_all("/\['id'\s*=>\s*(\d+)/", file_get_contents($optionsFile), $idMatches);
$ids = array_map('intval', $idMatches[1]);
$maxId = $ids ? max($ids) : 55100;
$nextOptId = $maxId + 1;

// Count options per question
preg_match_all("/'question_id'\s*=>\s*(\d+)/", file_get_contents($optionsFile), $qMatches);
$questionRefs = array_map('intval', $qMatches[1]);
$counts = array_count_values($questionRefs);

// Expected questions
preg_match_all("/'id'\s*=>\s*(\d+)/", file_get_contents($questionsFile), $qExpMatches);
$expected = array_unique(array_map('intval', $qExpMatches[1]));

$less4 = [];
foreach ($expected as $qid) {
    $cnt = $counts[$qid] ?? 0;
    if ($cnt < 4) {
        $less4[$qid] = $cnt;
    }
}
ksort($less4);

// Generate new entries
$newEntries = [];
foreach ($less4 as $qid => $cnt) {
    $needed = 4 - $cnt;
    $hasCorrect = false;
    // Check if question already has a correct option among existing options
    // Extract existing option correctness for this question
    preg_match_all("/'question_id'\s*=>\s*$qid,\s*'option_text'\s*=>\s*'[^']*',\s*'is_correct'\s*=>\s*1/", file_get_contents($optionsFile), $cMatches);
    if (count($cMatches[0]) > 0) $hasCorrect = true;
    
    for ($i=0; $i<$needed; $i++) {
        $letterIdx = $cnt + $i; // 0=A, 1=B, ...
        $letter = chr(65 + $letterIdx);
        $optText = "Option $letter (auto-generated)";
        $isCorrect = (!$hasCorrect && $i == 0) ? 1 : 0;
        $newEntries[] = "            ['id' => $nextOptId, 'question_id' => $qid, 'option_text' => '$optText', 'is_correct' => $isCorrect, 'deleted_at' => NULL],";
        $nextOptId++;
    }
}

// Write PHP code to be inserted
$code = "<?php\n// Auto-generated: " . count($newEntries) . " option rows for " . count($less4) . " questions\nreturn [\n" . implode("\n", $newEntries) . "\n];\n";
file_put_contents(__DIR__.'/generated_missing_options_clean.php', $code);
echo "Generated " . count($newEntries) . " entries for " . count($less4) . " questions.\n";
echo "New option IDs: " . ($maxId+1) . " - " . ($nextOptId-1) . "\n";

// Show sample
echo "\nSample entries:\n";
foreach (array_slice($newEntries, 0, 5) as $e) {
    echo "$e\n";
}
