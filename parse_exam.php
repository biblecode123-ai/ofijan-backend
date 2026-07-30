<?php
$file = 'C:/Users/PC/Documents/ofijan-backend/database/data/chemical_exam.txt';
$content = file_get_contents($file);
$lines = explode("\n", $content);

$questions = [];
$currentQuestion = null;
$currentOptions = [];

foreach ($lines as $line) {
    $line = trim($line);
    if (empty($line)) continue;

    if (preg_match('/^[A-Z].*\?$/', $line) || preg_match('/^[A-Z].*\.$/', $line) || preg_match('/^[A-Z].*\:$/', $line)) {
        if ($currentQuestion) {
            $questions[] = ['text' => $currentQuestion, 'options' => $currentOptions];
        }
        $currentQuestion = $line;
        $currentOptions = [];
    } elseif ($currentQuestion && preg_match('/^[a-zA-Z\s\(\)].+$/', $line)) {
        $currentOptions[] = $line;
    }
}
if ($currentQuestion) {
    $questions[] = ['text' => $currentQuestion, 'options' => $currentOptions];
}

echo json_encode($questions, JSON_PRETTY_PRINT);
