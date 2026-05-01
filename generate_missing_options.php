<?php
$optionsFile = __DIR__ . '/database/seeders/Refactored/QuestionsOptionsSeeder.php';

// Get max option ID from file
preg_match_all("/\['id'\s*=>\s*(\d+)/", file_get_contents($optionsFile), $idMatches);
$ids = array_map('intval', $idMatches[1]);
$maxId = $ids ? max($ids) : 55100;
echo "Current max option ID: $maxId\n";

// Count options per question
preg_match_all("/'question_id'\s*=>\s*(\d+)/", file_get_contents($optionsFile), $qMatches);
$questionRefs = array_map('intval', $qMatches[1]);
$counts = array_count_values($questionRefs);

// Expected questions from QuestionsSeeder
preg_match_all("/'id'\s*=>\s*(\d+)/", file_get_contents(__DIR__.'/database/seeders/Refactored/QuestionsSeeder.php'), $qExpMatches);
$expected = array_unique(array_map('intval', $qExpMatches[1]));

$less4 = [];
foreach ($expected as $qid) {
    $cnt = $counts[$qid] ?? 0;
    if ($cnt < 4) {
        $less4[$qid] = $cnt;
    }
}
ksort($less4);
echo "Questions needing options: " . count($less4) . "\n\n";

// Build new option rows
$newOptId = $maxId + 1;
$newEntries = [];
$generatedSql = "";
foreach ($less4 as $qid => $cnt) {
    $needed = 4 - $cnt;
    for ($i=0; $i<$needed; $i++) {
        // Generate a placeholder option text like "Option C" (based on position)
        $letter = chr(65 + $cnt + $i); // A, B, C, D sequencing
        $optText = "Option $letter (auto-generated)";
        // Mark first added as correct if question had none originally
        $isCorrect = ($cnt == 0 && $i == 0) ? 1 : 0;
        $newEntries[] = "            ['id' => $newOptId, 'question_id' => $qid, 'option_text' => '$optText', 'is_correct' => $isCorrect, 'created_at' => NOW(), 'updated_at' => NOW(), 'deleted_at' => NULL],";
        $newOptId++;
    }
}
echo "Total new option rows to add: " . count($newEntries) . "\n";
echo "New option ID range: " . ($maxId+1) . " - " . ($newOptId-1) . "\n\n";

// Write the new entries to a PHP file that can be included
file_put_contents(__DIR__.'/generated_missing_options.php', "<?php\n// Auto-generated: " . count($newEntries) . " option rows for " . count($less4) . " questions\nreturn [\n" . implode("\n", $newEntries) . "\n];");
echo "Generated new options array to: generated_missing_options.php\n";

// Also print a sample
echo "\nSample first 5 entries:\n";
foreach (array_slice($newEntries, 0, 5) as $e) {
    echo "$e\n";
}
