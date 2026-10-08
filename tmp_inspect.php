<?php
$c = file_get_contents(__DIR__ . '/generate_exam_seeders.php');
$lines = explode("\n", $c);
echo "PHP version: " . phpversion() . "\n";
echo "Total lines: " . count($lines) . "\n";
for ($i = 0; $i < 12; $i++) {
    $l = $lines[$i];
    echo "Line " . ($i + 1) . " len=" . strlen($l) . " :: " . $l . "\n";
}
echo "---- Line 6 hex: " . bin2hex($lines[5]) . "\n";
echo "---- Line 7 hex: " . bin2hex($lines[6]) . "\n";
echo "---- Line 8 hex: " . bin2hex($lines[7]) . "\n";
echo "---- Line 9 hex: " . bin2hex($lines[8]) . "\n";

// Check the DATA; closer
$lastIdx = count($lines) - 1;
foreach (range(max(0, $lastIdx - 5), $lastIdx) as $i) {
    echo "Line " . ($i + 1) . " :: " . $lines[$i] . "\n";
}
