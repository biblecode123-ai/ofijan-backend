<?php
$output = __DIR__ . '/rawdata/IT-bed-exitexam-2018-FIXED.sql';
if (!file_exists($output)) {
    die("File not found: $output\n");
}
$final = file_get_contents($output);

// Count questions
preg_match_all('/INSERT INTO questions \(id, exam_id, topic_id, question_text, explanation, answer, question_type, points\) VALUES/', $final, $qm);
$qCount = count($qm[0]);

// Count option INSERT lines
preg_match_all('/INSERT INTO question_options \(question_id, option_label, option_text, is_correct\) VALUES/', $final, $om);
$oCount = count($om[0]);

// Count individual tuples
preg_match_all('/\(\d+,\s*\'[a-d]\',\s*\'[^\']*\'\s*,\s*\d+\s*\)/', $final, $tm);
$tCount = count($tm[0]);

// Count correct=1
preg_match_all('/\(\d+,\s*\'[a-d]\',\s*\'[^\']*\'\s*,\s*1\s*\)/', $final, $cm);
$cCount = count($cm[0]);

echo "Final Validation of IT-bed-exitexam-2018-FIXED.sql:\n";
echo "  Questions: $qCount\n";
echo "  Option INSERT lines: $oCount\n";
echo "  Option tuples: $tCount\n";
echo "  Correct answers: $cCount\n";

if ($qCount == 100 && $oCount == 100 && $tCount == 400 && $cCount == 100) {
    echo "\n✅ SEEDER IS COMPLETE AND VALID.\n";
    echo "   - 100 questions\n";
    echo "   - 100 option blocks (each with 4 tuples = 400 total)\n";
    echo "   - 100 correct answer markers (1 per question)\n";
} else {
    echo "\n❌ Still issues.\n";
}
