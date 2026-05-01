<?php
$optionsFile = __DIR__ . '/database/seeders/Refactored/QuestionsOptionsSeeder.php';
$content = file_get_contents($optionsFile);

echo "=== TOTAL FILE SIZE ===\n";
echo "File size (bytes): " . strlen($content) . "\n";

// Count option entries in the full file
preg_match_all("/\['id'\s*=>\s*\d+\s*,\s*'question_id'\s*=>\s*\d+/", $content, $matches);
$totalOptions = count($matches[0]);
echo "Total option entries found: $totalOptions\n";

// Extract all question_ids and count
preg_match_all("/'question_id'\s*=>\s*(\d+)/", $content, $qMatches);
$questionIds = $qMatches[1];
echo "Total question_id references: " . count($questionIds) . "\n";

$counts = array_count_values($questionIds);
$less4 = $exactly4 = $more4 = [];
foreach ($counts as $qid => $cnt) {
    if ($cnt < 4) $less4[$qid] = $cnt;
    elseif ($cnt > 4) $more4[$qid] = $cnt;
    else $exactly4[$qid] = $cnt;
}

echo "\n=== RESULTS ===\n";
echo "Questions with exactly 4 options: " . count($exactly4) . "\n";
echo "Questions with < 4 options: " . count($less4) . "\n";
echo "Questions with > 4 options: " . count($more4) . "\n";

if (count($more4) > 0) {
    ksort($more4);
    echo "\n--- Questions with > 4 options ---\n";
    foreach ($more4 as $qid => $cnt) {
        echo "  Q$qid has $cnt options\n";
    }
}

if (count($less4) > 0) {
    ksort($less4);
    echo "\n--- First 30 Questions with < 4 options ---\n";
    $i = 0;
    foreach ($less4 as $qid => $cnt) {
        echo "  Q$qid has $cnt options\n";
        $i++;
        if ($i >= 30) break;
    }
    echo "  ... and " . (count($less4) - 30) . " more\n";
}
