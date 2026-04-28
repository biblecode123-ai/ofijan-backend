<?php
$file = 'database/seeders/Academic/QuestionSeeder.php';
$content = file_get_contents($file);

// Fix the specific broken string: ''Ben'' should become \'Ben\'
// This appears inside a single-quoted PHP string in the seeder data
$content = str_replace("''Ben''", "'Ben'", $content);

// Also check for any other instances of doubled single quotes that should be escaped
// Common patterns:  ''something''  inside array data rows
if (preg_match_all("/\[''([^'']+)''\]/", $content, $matches)) {
    foreach ($matches[0] as $fullMatch) {
        $inner = $matches[1][0] ?? '';
        $replacement = "\\'" . $inner . "\\'";
        $content = str_replace($fullMatch, $replacement, $content);
    }
}

file_put_contents($file, $content);
echo "Fixed quote issues in QuestionSeeder.php\n";
