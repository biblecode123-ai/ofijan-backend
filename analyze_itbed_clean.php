<?php
$file = __DIR__ . '/rawdata/IT-bed-exitexam 2018.txt';
$content = file_get_contents($file);

// Count question records (each starts with INSERT INTO questions ... VALUES (id, exam_id...))
preg_match_all('/INSERT INTO questions \(id, exam_id, topic_id, question_text, answer, explanation, question_type, points\) VALUES/', $content, $qMatches);
$totalQuestions = count($qMatches[0]);

// Get all question IDs
preg_match_all('/\((\d+),\s*10,\s*\d+,/', $content, $idMatches);
$ids = array_unique($idMatches[1]);
sort($ids);

// Count all option tuples: (qid, 'label', 'text', digit)
preg_match_all('/\(\d+,\s*\'[a-d]\',\s*\'[^\']*\'\s*,\s*\d+\s*\)/', $content, $tMatches);
$totalTuples = count($tMatches[0]);

// Count correct answers (ending with , 1))
preg_match_all('/\(\d+,\s*\'[a-d]\',\s*\'[^\']*\'\s*,\s*1\s*\)/', $content, $cMatches);
$totalCorrect = count($cMatches[0]);

echo "IT Bed Exit Exam 2018 - Analysis:\n";
echo "  Questions: $totalQuestions (range " . min($ids) . "-" . max($ids) . ")\n";
echo "  Option tuples: $totalTuples\n";
echo "  Correct answers: $totalCorrect\n";
echo "  Expected tuples: " . ($totalQuestions*4) . "\n";
echo "  Expected correct: $totalQuestions\n";

if ($totalQuestions == 100 && $totalTuples == 400 && $totalCorrect == 100) {
    echo "\n✓ Seeder is COMPLETE and VALID.\n";
} else {
    echo "\n✗ Issues detected:\n";
    if ($totalQuestions != 100) {
        $need = 100 - $totalQuestions;
        echo "  - Question count is $totalQuestions, need 100 ($need more needed)\n";
    }
    if ($totalTuples != $totalQuestions*4) {
        $missing = ($totalQuestions*4) - $totalTuples;
        echo "  - Option tuples missing: $missing\n";
    }
    if ($totalCorrect != $totalQuestions) {
        $missingCorr = $totalQuestions - $totalCorrect;
        echo "  - Correct answer markers missing: $missingCorr\n";
    }
}
