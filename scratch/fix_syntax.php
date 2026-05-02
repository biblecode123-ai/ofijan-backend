<?php

$filePath = 'database/seeders/Refactored/QuestionsSeeder.php';
$content = file_get_contents($filePath);

// Find any occurrence of a backslash followed by zero or more spaces and a single quote,
// that is causing a syntax error because it escapes the closing quote.
// Examples:
// 'question_text' => 'addis tyake?\ \',   'question_type'
// We can use a regex to fix strings that end in a literal backslash.
// Since we know the fields are question_text, answer, explanation:
// We look for: 'field' => 'some text\', 'next_field' =>

$lines = explode("\n", $content);
$modified = false;

foreach ($lines as &$line) {
    if (strpos($line, "=> '") !== false) {
        // Fix trailing backslash right before the closing quote
        // E.g. \',  or \ \',
        if (preg_match('/\\\\+\s*\\\\*\',/', $line)) {
            // Remove the backslashes before the closing quote
            $line = preg_replace('/\\\\+(\s*\\\\)*\',/', "',", $line);
            $modified = true;
        }
    }
}

if ($modified) {
    file_put_contents($filePath, implode("\n", $lines));
    echo "Fixed trailing backslashes in QuestionsSeeder.php\n";
} else {
    echo "No trailing backslashes found.\n";
}
