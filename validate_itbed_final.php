<?php
$file = __DIR__ . '/rawdata/IT-bed-exitexam 2018.txt';
$content = file_get_contents($file);

// Count questions by counting lines that start with INSERT INTO questions (id, exam_id...)
$lines = explode("\n", $content);
$questionLines = 0;
$optionLines = 0;
$correctMarkers = 0;

foreach ($lines as $line) {
    $trim = trim($line);
    if (strpos($trim, 'INSERT INTO questions (id, exam_id, topic_id, question_text, answer, explanation, question_type, points) VALUES') === 0) {
        $questionLines++;
    } elseif (strpos($trim, 'INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES') === 0) {
        $optionLines++;
    }
    // Count correct = 1
    if (preg_match('/\(\d+,\s*\'[a-d]\',\s*\'[^\']*\'\s*,\s*1\s*\)/', $trim)) {
        $correctMarkers++;
    }
}

echo "IT Bed Exit Exam 2018 (Line-based count):\n";
echo "  Question insert lines: $questionLines\n";
echo "  Option insert lines: $optionLines\n";
echo "  Correct=1 markers: $correctMarkers\n";

// But option insert lines may have multiple options per line separated by commas
// So count individual tuples instead
preg_match_all('/\(\d+,\s*\'[a-d]\',\s*\'[^\']*\'\s*,\s*\d+\s*\)/', $content, $allTuples);
$totalTuples = count($allTuples[0]);
preg_match_all('/\(\d+,\s*\'[a-d]\',\s*\'[^\']*\'\s*,\s*1\s*\)/', $content, $correctTuples);
$totalCorrect = count($correctTuples[0]);

// Count questions again by counting each ') VALUES (' pattern for questions
preg_match_all('/\) VALUES \(\d+, 10, \d+, \'[^\']*\', \'[a-d]\', \'[^\']*\', \'multiple_choice\', \d+\)/', $content, $qvals);
$totalQuestions = count($qvals[0]);

echo "\nTuple-based:\n";
echo "  Questions: $totalQuestions\n";
echo "  Option tuples: $totalTuples\n";
echo "  Correct: $totalCorrect\n";
echo "  Expected tuples: " . ($totalQuestions*4) . "\n";

if ($totalTuples == $totalQuestions*4 && $totalCorrect == $totalQuestions) {
    echo "\n✓ IT Bed Exit Exam 2018 seeder is VALID.\n";
} else {
    echo "\n✗ Issues remain.\n";
}
