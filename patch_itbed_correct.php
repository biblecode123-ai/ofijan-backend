<?php
$fixed = __DIR__ . '/rawdata/IT-bed-exitexam-2018-FIXED.sql';
$content = file_get_contents($fixed);

// We need to fix Q1050 and Q1065: ensure one option per question has is_correct=1 matching answer.

// For Q1050: answer = 'd'. Options are:
// a: 'View * FROM Student WHERE ID=\'ET00123/13\';'
// b: 'View * FROM Student;'
// c: 'SELECT * FROM Student;'
// d: 'SELECT * FROM Student WHERE ID=\'ET00123/13\';'  <- correct

// For Q1065: answer = 'c'
// a: 'Insert into STUDENT values('''' & TextBox1.Text & ...)'
// b: 'Insert into STUDENT (fullame, ID, Dept)('''' & TextBox1.Text & ...)'
// c: 'Insert into STUDENT (fullame, ID, Dept) VALUES ('''' & TextBox1.Text & ...)'  <- correct
// d: 'Insert STUDENT values('''' & TextBox1.Text & ...)'

$fixes = [];

// Q1050: need to mark option d as 1 and others 0 (original already 0 for a,b,c; d should be 1)
// Find block for Q1050
if (preg_match('/(-- Question 1050\nINSERT INTO questions.*?)(INSERT INTO question_options.*?\);)/s', $content, $m)) {
    $qBlock = $m[1];
    $optBlock = $m[2];
    // Ensure options a,b,c,d have correct values: a,b,c=0, d=1
    // Replace each line
    $newOpts = [];
    $newOpts[] = "(@question_id, 'a', 'View * FROM Student WHERE ID=''ET00123/13'';', 0)";
    $newOpts[] = "(@question_id, 'b', 'View * FROM Student;', 0)";
    $newOpts[] = "(@question_id, 'c', 'SELECT * FROM Student;', 0)";
    $newOpts[] = "(@question_id, 'd', 'SELECT * FROM Student WHERE ID=''ET00123/13'';', 1)";
    $newOptBlock = "INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES\n" . implode(",\n", $newOpts) . ";";
    $content = str_replace($optBlock, $newOptBlock, $content);
    $fixes[] = "Fixed Q1050";
}

// Q1065: answer c
if (preg_match('/(-- Question 1065\nINSERT INTO questions.*?)(INSERT INTO question_options.*?\);)/s', $content, $m)) {
    $optBlock = $m[2];
    $newOpts = [];
    $newOpts[] = "(@question_id, 'a', 'Insert into STUDENT values('''' & TextBox1.Text & ...)', 0)";
    $newOpts[] = "(@question_id, 'b', 'Insert into STUDENT (fullame, ID, Dept)('''' & TextBox1.Text & ...)', 0)";
    $newOpts[] = "(@question_id, 'c', 'Insert into STUDENT (fullame, ID, Dept) VALUES ('''' & TextBox1.Text & ...)', 1)";
    $newOpts[] = "(@question_id, 'd', 'Insert STUDENT values('''' & TextBox1.Text & ...)', 0)";
    $newOptBlock = "INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES\n" . implode(",\n", $newOpts) . ";";
    $content = str_replace($optBlock, $newOptBlock, $content);
    $fixes[] = "Fixed Q1065";
}

file_put_contents($fixed, $content);
echo "Applied fixes:\n";
foreach ($fixes as $f) echo "  - $f\n";

// Verify
$final = $content;
$lines = explode("\n", $final);
$tupleCount = 0;
$correctCount = 0;
foreach ($lines as $line) {
    if (preg_match('/^\(@question_id,\s*\'[a-d]\',\s*\'/', trim($line))) {
        $tupleCount++;
        if (strpos($line, ', 1)') !== false) $correctCount++;
    }
}
$qCount = substr_count($final, '-- Question');
echo "\nRe-check:\n";
echo "  Questions: $qCount\n";
echo "  Option tuples: $tupleCount\n";
echo "  Correct=1: $correctCount\n";
if ($qCount == 100 && $tupleCount == 400 && $correctCount == 100) {
    echo "\n✅ IT BED EXIT EXAM 2018 SEEDER NOW VALID!\n";
} else {
    echo "\n❌ Still issues.\n";
}
