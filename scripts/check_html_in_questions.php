<?php
$search = strtolower('ofijan');
$handle = fopen('ofijan (2).sql', 'r');
$found = 0;

while (($line = fgets($handle)) !== false) {
    if (str_contains($line, 'INSERT INTO `questions`')) {
        // Check if this INSERT contains any HTML tags
        if (preg_match('/<[^>]+>/', $line)) {
            echo "Found HTML in line: " . substr($line, 0, 200) . "...\n";
            $found++;
            if ($found >= 3) break;
        }
    }
}
fclose($handle);

if ($found === 0) {
    echo "No HTML tags found in questions INSERT statements (checked first pass).\n";
}
