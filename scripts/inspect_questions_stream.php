<?php
$handle = fopen('ofijan (2).sql', 'r');
$found = false;
$printed = 0;

while (($line = fgets($handle)) !== false) {
    if (str_contains($line, 'INSERT INTO `questions`')) {
        $found = true;
    }
    if ($found) {
        echo $line;
        $printed++;
        if ($printed >= 6) break; // print header + 5 rows
    }
}
fclose($handle);
