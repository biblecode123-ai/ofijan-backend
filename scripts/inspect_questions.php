<?php
$lines = file('ofijan (2).sql', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
foreach ($lines as $i => $line) {
    if (str_contains($line, 'INSERT INTO `questions`')) {
        for ($j = $i; $j < min($i + 6, count($lines)); $j++) {
            echo $lines[$j] . PHP_EOL;
        }
        break;
    }
}
