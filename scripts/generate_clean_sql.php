<?php
// This script generates CLEANED SQL files from the raw splits.
// It applies HTML stripping, number removal, dummy filtering, and relation fixing.

$outputDir = 'database/sql_splits/clean';
if (!is_dir($outputDir)) mkdir($outputDir, 0755, true);

function cleanText($text) {
    if ($text === null || $text === '') return $text;
    if (str_starts_with($text, 'eyJpdiI6')) return $text; // Skip encrypted
    $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $text = str_replace(['&nbsp;', "\xc2\xa0"], ' ', $text);
    $text = strip_tags($text);
    $text = preg_replace('/<[^>]*>/', '', $text);
    $text = preg_replace('/^\s*[\.]?\s*\d+[\s\.\)]+\s*/', '', $text);
    return trim($text);
}

// 1. Load Valid IDs for relations
$validExams = [];
if (file_exists('database/sql_splits/exams.sql')) {
    preg_match_all('/^\((\d+),/m', file_get_contents('database/sql_splits/exams.sql'), $m);
    $validExams = array_flip($m[1]);
}

$validUsers = [];
if (file_exists('database/sql_splits/users.sql')) {
    preg_match_all('/^\((\d+),/m', file_get_contents('database/sql_splits/users.sql'), $m);
    $validUsers = array_flip($m[1]);
}

// 2. Clean Questions
echo "Cleaning questions...\n";
$qIn = fopen('database/sql_splits/questions.sql', 'r');
$qOut = fopen("$outputDir/questions.sql", 'w');
$questionsWithTopics = [];

while ($line = fgets($qIn)) {
    if (str_starts_with($line, 'INSERT INTO')) {
        fwrite($qOut, $line);
        continue;
    }
    // Simple parser for the specific format
    if (preg_match('/^\((\d+),\s*(\d+),\s*(\d+),\s*(\d+),\s*\'(.*?)\',/s', $line, $m)) {
        $id = $m[1];
        $examId = $m[2];
        $topicId = $m[4];
        $text = $m[5];
        
        $clean = cleanText($text);
        if (empty($clean)) continue;

        // Verify exam relation
        if (!isset($validExams[$examId])) $examId = 1;

        $newLine = preg_replace('/^\((\d+),\s*\d+,\s*(\d+),\s*\d+,/', "($1, $examId, $m[3], $topicId,", $line);
        $newLine = str_replace("'".addslashes($text)."'", "'".addslashes($clean)."'", $newLine);
        
        fwrite($qOut, $newLine);
        $questionsWithTopics[$topicId] = true;
    } else {
        fwrite($qOut, $line);
    }
}
fclose($qIn); fclose($qOut);

// 3. Clean Options (Filter Dummies)
echo "Cleaning options...\n";
$oIn = fopen('database/sql_splits/question_options.sql', 'r');
$oOut = fopen("$outputDir/question_options.sql", 'w');
while ($line = fgets($oIn)) {
    if (str_starts_with($line, 'INSERT INTO')) {
        fwrite($oOut, $line);
        continue;
    }
    if (preg_match('/^Option [A-Z] for question \d+$/', $line) || str_contains($line, 'Option A for question')) {
        continue;
    }
    fwrite($oOut, $line);
}
fclose($oIn); fclose($oOut);

// 4. Clean Topics (Only those with questions)
echo "Cleaning topics...\n";
$tIn = fopen('database/sql_splits/topics.sql', 'r');
$tOut = fopen("$outputDir/topics.sql", 'w');
while ($line = fgets($tIn)) {
    if (str_starts_with($line, 'INSERT INTO')) {
        fwrite($tOut, $line);
        continue;
    }
    if (preg_match('/^\((\d+),/', $line, $m)) {
        if (isset($questionsWithTopics[$m[1]]) || $m[1] <= 5) { // Keep fallback topics
            fwrite($tOut, $line);
        }
    } else {
        fwrite($tOut, $line);
    }
}
fclose($tIn); fclose($tOut);

echo "Done! Cleaned files are in $outputDir\n";
