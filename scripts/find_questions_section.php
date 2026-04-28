<?php
$handle = fopen('ofijan (2).sql', 'r');
$lineNum = 0;
$inQuestions = false;

while (($line = fgets($handle)) !== false) {
    $lineNum++;
    
    // Detect table structure start
    if (str_contains($line, 'CREATE TABLE `questions`')) {
        echo "Found questions table definition at line $lineNum\n";
        // Print next few lines to see structure
        for ($i = 0; $i < 10; $i++) {
            $next = fgets($handle);
            echo $next;
            $lineNum++;
        }
        break;
    }
}
fclose($handle);

echo "\n\nNow searching for INSERT:\n";
$handle = fopen('ofijan (2).sql', 'r');
$foundInsert = 0;
while (($line = fgets($handle)) !== false) {
    if (str_starts_with(trim($line), 'INSERT INTO `questions`')) {
        echo "Line " . ftell($handle) . ": " . substr($line, 0, 150) . "\n";
        $foundInsert++;
        if ($foundInsert >= 2) break;
    }
}
fclose($handle);
