<?php

$content = file_get_contents('rawdat/infromation system 2018.txt');
$lines = explode("\n", $content);

foreach ($lines as $idx => $line) {
    $open = substr_count($line, '(');
    $close = substr_count($line, ')');
    if ($open !== $close) {
        echo "Line " . ($idx + 1) . " is unbalanced: " . trim($line) . "\n";
    }
}
