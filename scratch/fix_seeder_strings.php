<?php

$filePath = 'database/seeders/Refactored/QuestionsSeeder.php';
$content = file_get_contents($filePath);

// The core issue: some string values in the PHP file contain a trailing backslash
// right before the closing quote, e.g. 'some text\ \'
// This escapes the quote and causes a PHP parse error.
//
// Strategy: Do a global search-and-replace using a regex that finds the VALUE part
// of question_text, answer, and explanation fields in the PHP array literals,
// then cleans the value properly.
//
// The pattern in the file looks like:
//   'question_text' => 'VALUE',
//   'question_text' => 'VALUE',   'next_key'
//
// We'll use a regex that matches the field key => 'VALUE' pattern
// and within the VALUE, we'll strip HTML and fix backslash issues.

// This pattern matches string values using the PHP single-quoted string rules,
// including escaped quotes like \'
// The key insight: we need to find values that end in \' which would be a problem.

// First, let's do a simple fix: find all occurrences where a string value
// for question_text/answer/explanation ends in one or more backslashes followed by the closing quote.
// Pattern: (backslash+ whitespace* '), where the ' should actually close the string.

// We'll approach this differently: scan line by line and for lines with these fields,
// use a careful unquoting process.

$lines = explode("\n", $content);
$fixedCount = 0;

foreach ($lines as $lineNum => &$line) {
    // Only process lines that contain these field names
    if (!preg_match("/'(question_text|answer|explanation)'\s*=>/", $line)) {
        continue;
    }

    // Use a callback to find and fix each field value on this line
    $line = preg_replace_callback(
        // Match 'question_text' (or answer/explanation) => 'VALUE'
        // where VALUE is a single-quoted PHP string (handling \' escapes inside)
        "/'(question_text|answer|explanation)'\s*=>\s*'((?:[^'\\\\]|\\\\.)*)'/",
        function ($matches) use (&$fixedCount) {
            $key = $matches[1];
            $rawValue = $matches[2]; // This is the raw content between the quotes (with escape sequences)

            // Interpret the escape sequences so we get the real string value
            // In PHP single-quoted strings, only \' and \\ are escape sequences
            $realValue = str_replace(["\\'", "\\\\"], ["'", "\\"], $rawValue);

            // Strip HTML tags
            $realValue = strip_tags($realValue);

            // Decode HTML entities
            $realValue = html_entity_decode($realValue, ENT_QUOTES | ENT_HTML5, 'UTF-8');

            // Clean up whitespace
            $realValue = str_replace(["\r\n", "\n", "\r", "\t"], " ", $realValue);
            $realValue = preg_replace('/\s+/', ' ', $realValue);
            $realValue = trim($realValue);

            // Re-escape for single-quoted PHP string
            $escaped = str_replace(["\\", "'"], ["\\\\", "\\'"], $realValue);

            $fixedCount++;
            return "'{$key}' => '{$escaped}'";
        },
        $line
    );
}

file_put_contents($filePath, implode("\n", $lines));
echo "Done! Fixed $fixedCount string values.\n";
