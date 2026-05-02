<?php

$filePath = 'database/seeders/Refactored/QuestionsSeeder.php';
$content = file_get_contents($filePath);

// We want to remove HTML tags and literal \r\n
// A simple way is to use preg_replace on the values of question_text, answer, explanation.
// But a global strip_tags could be easier if we don't have code containing < or >.
// Let's be safe and target the string literals.

$lines = explode("\n", $content);
$modified = false;

foreach ($lines as &$line) {
    // If line has question_text, answer, explanation
    if (preg_match('/\'(question_text|answer|explanation)\'\s*=>\s*\'(.*?)\'/i', $line)) {
        // Use a callback to replace the string part
        $line = preg_replace_callback('/\'(question_text|answer|explanation)\'\s*=>\s*\'(.*?)\'/i', function ($matches) {
            $key = $matches[1];
            $value = $matches[2];
            
            // Clean value:
            // 1. Remove literal \r\n, \r, \n, \t
            $value = str_replace(['\r\n', '\n', '\r', '\t'], ' ', $value);
            
            // 2. We need to unescape the literal to strip tags, then re-escape
            // The string is inside single quotes, so \' might be escaped.
            // strip_tags doesn't care about escaping much, but let's just run it
            $value = strip_tags($value);
            
            // 3. Remove non-breaking spaces and extra spaces
            $value = str_replace('&nbsp;', ' ', $value);
            $value = preg_replace('/\s+/', ' ', $value);
            $value = trim($value);
            
            return "'$key' => '$value'";
        }, $line);
        $modified = true;
    }
}

if ($modified) {
    file_put_contents($filePath, implode("\n", $lines));
    echo "QuestionsSeeder.php cleaned successfully.\n";
} else {
    echo "No modifications needed.\n";
}

