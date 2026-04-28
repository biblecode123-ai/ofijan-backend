<?php
$handle = fopen('ofijan (2)_cleaned.sql', 'r');
$found = 0;

while (($line = fgets($handle)) !== false) {
    if (str_contains($line, 'INSERT INTO `questions`')) {
        for ($i = 0; $i < 7; $i++) {
            echo fgets($handle);
        }
        $found++;
        if ($found >= 2) break;
    }
}
fclose($handle);
