<?php
$file = __DIR__ . '/rawdata/IT-bed-exitexam 2018.txt';
$content = file_get_contents($file);

// Get all question IDs from the questions table inserts
preg_match_all('/\((\d+),\s*10,\s*\d+,\s*\'[^\']*\',\s*\'[a-d]\',\s*\'[^\']*\',\s*\'multiple_choice\',\s*\d+\)/', $content, $qMatches);
$questionIds = $qMatches[1];
$totalQuestions = count($questionIds);

echo "Total questions: $totalQuestions\n";

// Count option tuples per question
$optionCounts = [];
foreach ($questionIds as $qid) {
    // Count tuples for this specific question_id
    $pattern = '/\((' . $qid . '),\s*\'[a-d]\',\s*\'[^\']*\'\s*,\s*\d+\s*\)/';
    preg_match_all($pattern, $content, $matches);
    $optionCounts[$qid] = count($matches[0]);
}

// Count total tuples
$totalTuples = array_sum($optionCounts);

// Count correct answers overall
preg_match_all('/\(\d+,\s*\'[a-d]\',\s*\'[^\']*\'\s*,\s*1\s*\)/', $content, $cMatches);
$totalCorrect = count($cMatches[0]);

echo "Total option tuples: $totalTuples\n";
echo "Total correct answers: $totalCorrect\n";
echo "Expected tuples: " . ($totalQuestions * 4) . "\n\n";

// Find questions with insufficient options or missing correct
$less4 = [];
$noCorrect = [];
foreach ($optionCounts as $qid => $count) {
    if ($count < 4) {
        $less4[$qid] = $count;
    }
}
// Need to count correct per question
foreach ($questionIds as $qid) {
    $pattern = '/\((' . $qid . '),\s*\'[a-d]\',\s*\'[^\']*\'\s*,\s*1\s*\)/';
    preg_match_all($pattern, $content, $c);
    $cCount = count($c[0]);
    if ($cCount != 1) {
        if (!isset($noCorrect[$qid])) $noCorrect[$qid] = 0;
        $noCorrect[$qid] = $cCount;
    }
}

echo "Questions with <4 options: " . count($less4) . "\n";
if (count($less4) > 0) {
    echo "  IDs: " . implode(', ', array_keys($less4)) . "\n";
    echo "  Counts: " . implode(', ', $less4) . "\n";
}
echo "\nQuestions with !=1 correct: " . count($noCorrect) . "\n";
if (count($noCorrect) > 0) {
    echo "  IDs: " . implode(', ', array_keys($noCorrect)) . "\n";
    echo "  Counts: " . implode(', ', $noCorrect) . "\n";
}
