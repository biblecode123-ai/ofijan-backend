<?php
$file = __DIR__ . '/rawdata/IT-bed-exitexam 2018.txt';
$content = file_get_contents($file);

// Count individual questions (by id values in questions)
preg_match_all('/\((\d+),\s*10,\s*\d+,\s*\'[^\']*\',\s*\'[a-d]\',\s*\'[^\']*\',\s*\'multiple_choice\',\s*\d+\)/', $content, $qMatches);
$questionCount = count($qMatches[0]);

// Count option tuples: each tuple is like (qid, 'label', 'text', is_correct)
preg_match_all('/\(\d+,\s*\'[a-d]\',\s*\'[^\']*\'\s*,\s*\d+\s*\)/', $content, $optMatches);
$optionCount = count($optMatches[0]);

// Count correct answers (is_correct = 1)
preg_match_all('/\(\d+,\s*\'[a-d]\',\s*\'[^\']*\'\s*,\s*1\s*\)/', $content, $cMatches);
$correctCount = count($cMatches[0]);

// Extract all question IDs to confirm they are sequential 1001...
$questionIds = $qMatches[1];
sort($questionIds);
$totalIds = count($questionIds);

echo "IT Bed Exit Exam 2018 (Corrected Analysis):\n";
echo "  Question count: $totalIds\n";
echo "  Questions range: " . min($questionIds) . " - " . max($questionIds) . "\n";
echo "  Option tuples: $optionCount\n";
echo "  Correct answers: $correctCount\n";

if ($totalIds > 0 && $optionCount == $totalIds * 4 && $correctCount == $totalIds) {
    echo "\n✓ Valid seeder: exactly 4 options and 1 correct per question.\n";
} else {
    echo "\n✗ Issues:\n";
    if ($optionCount != $totalIds * 4) echo "  - Option count mismatch (expected " . ($totalIds*4) . ")\n";
    if ($correctCount != $totalIds) echo "  - Correct count mismatch (expected $totalIds)\n";
}
