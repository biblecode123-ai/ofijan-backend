<?php
$c = file_get_contents(__DIR__ . '/generate_exam_seeders.php');
$lines = explode("\n", $c);
// Find the DATA; closer
for ($i = 0; $i < count($lines); $i++) {
    if (trim($lines[$i]) === 'DATA;') {
        echo "Closer at line " . ($i + 1) . " hex: " . bin2hex($lines[$i]) . "\n";
        echo "Context: " . $lines[$i] . "\n";
    }
}
// Show lines 1075-1082
for ($i = 1074; $i < 1082; $i++) {
    echo "Line " . ($i + 1) . " hex: " . bin2hex($lines[$i]) . " :: " . $lines[$i] . "\n";
}
