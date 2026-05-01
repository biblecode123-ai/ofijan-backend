<?php
$file = __DIR__ . '/rawdata/IT-bed-exitexam 2018.txt';
$content = file_get_contents($file);

// Count questions
preg_match_all('/INSERT INTO questions \(id, exam_id, topic_id, question_text, answer, explanation, question_type, points\) VALUES/', $content, $qMatches);
$questionCount = count($qMatches[0]);

// Count option rows (each block has 4 options per question)
preg_match_all('/INSERT INTO question_options \(question_id, option_label, option_text, is_correct\) VALUES/', $content, $oMatches);
$optionCount = count($oMatches[0]);

// Count correct answers (is_correct = 1)
preg_match_all('/,\s*1\s*\)/', $content, $cMatches);
$correctCount = count($cMatches[0]);

// Extract topic IDs used
preg_match_all('/topic_id,\s*(\d+)/', $content, $topicMatches);
$topics = array_unique($topicMatches[1]);

echo "IT Bed Exit Exam 2018 Analysis:\n";
echo "  Questions: $questionCount\n";
echo "  Option rows: $optionCount\n";
echo "  Correct answers: $correctCount\n";
echo "  Unique topic IDs: " . implode(', ', $topics) . "\n";
echo "  Avg options per question: " . ($questionCount > 0 ? ($optionCount/$questionCount) : 0) . "\n";

// Validate: each question should have exactly 4 options
if ($optionCount == $questionCount * 4 && $correctCount == $questionCount) {
    echo "\n✓ Seeder looks valid: 4 options per question, 1 correct each.\n";
} else {
    echo "\n✗ Issues detected.\n";
}
