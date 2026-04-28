<?php
$optionsFile = 'database/sql_splits/question_options.sql';
if (!file_exists($optionsFile)) {
    die("File not found");
}

$content = file_get_contents($optionsFile);
preg_match_all('/^\((\d+),\s*(\d+),/m', $content, $matches);

$ids = $matches[1];
$questionIds = $matches[2];

echo "Total Option rows: " . count($ids) . "\n";
echo "Unique Option IDs: " . count(array_unique($ids)) . "\n";
echo "Unique Question IDs in Options: " . count(array_unique($questionIds)) . "\n";

$counts = array_count_values($questionIds);
arsort($counts);
echo "Questions with most options (top 5):\n";
foreach (array_slice($counts, 0, 5, true) as $qid => $count) {
    echo "Question $qid: $count options\n";
}
