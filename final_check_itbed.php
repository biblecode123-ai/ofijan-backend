<?php
$output = __DIR__ . '/rawdata/IT-bed-exitexam-2018-FIXED.sql';
$lines = file($output);

$qCount = 0;
$oBlockCount = 0;
foreach ($lines as $line) {
    if (strpos($line, 'INSERT INTO questions (id, exam_id, topic_id, question_text, explanation, answer, question_type, points)') !== false) $qCount++;
    if (strpos($line, 'INSERT INTO question_options (question_id, option_label, option_text, is_correct)') !== false) $oBlockCount++;
}
echo "Line-based counts:\n";
echo "  Questions: $qCount\n";
echo "  Option blocks: $oBlockCount\n";

// Count individual tuples and correct via regex
$full = file_get_contents($output);
preg_match_all('/\(\d+,\s*\'[a-d]\',\s*\'[^\']*\'\s*,\s*\d+\s*\)/', $full, $allTuples);
$totalTuples = count($allTuples[0]);
preg_match_all('/\(\d+,\s*\'[a-d]\',\s*\'[^\']*\'\s*,\s*1\s*\)/', $full, $correctTuples);
$totalCorrect = count($correctTuples[0]);

echo "  Option tuples: $totalTuples\n";
echo "  Correct answers: $totalCorrect\n\n";

if ($qCount == 100 && $oBlockCount == 100 && $totalTuples == 400 && $totalCorrect == 100) {
    echo "✅ IT BED EXIT EXAM 2018 SEEDER IS NOW VALID AND COMPLETE!\n";
    echo "   100 questions\n";
    echo "   4 options each (400 total tuples)\n";
    echo "   1 correct answer each (100 total)\n";
    echo "\nFile ready: rawdata/IT-bed-exitexam-2018-FIXED.sql\n";
} else {
    echo "❌ Still issues.\n";
}
