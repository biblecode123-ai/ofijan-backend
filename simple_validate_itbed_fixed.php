<?php
$output = __DIR__ . '/rawdata/IT-bed-exitexam-2018-FIXED.sql';
$content = file_get_contents($output);

// Count question blocks (lines starting with INSERT INTO questions)
$lines = explode("\n", $content);
$qCount = 0;
$optBlockCount = 0;
foreach ($lines as $line) {
    if (strpos($line, 'INSERT INTO questions (id, exam_id, topic_id, question_text, explanation, answer, question_type, points)') !== false) $qCount++;
    if (strpos($line, 'INSERT INTO question_options (question_id, option_label, option_text, is_correct)') !== false) $optBlockCount++;
}

// Count option tuples: each line like `(@question_id, 'a', 'text', 0),`
$tupleCount = 0;
foreach ($lines as $line) {
    if (preg_match('/^\(@question_id,\s*\'[a-d]\',\s*\'/', trim($line))) {
        $tupleCount++;
    }
}

// Count correct: lines where the trailing number before ) is 1
$correctCount = 0;
foreach ($lines as $line) {
    if (preg_match('/^\(@question_id,\s*\'[a-d]\',\s*\'[^\']*\'\s*,\s*1\s*\)/', trim($line))) {
        $correctCount++;
    }
}

echo "IT Bed Exit Exam 2018 - Fixed File Stats:\n";
echo "  Question INSERTs: $qCount\n";
echo "  Option block INSERTs: $optBlockCount\n";
echo "  Option tuple lines: $tupleCount\n";
echo "  Correct=1 tuples: $correctCount\n";

if ($qCount == 100 && $optBlockCount == 100 && $tupleCount == 400 && $correctCount == 100) {
    echo "\n✅ SEEDER IS PERFECT: 100 questions, 400 options, 100 correct.\n";
} else {
    echo "\n❌ Issues remain.\n";
}
