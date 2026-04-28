<?php
$lines = file('database/seeders/Academic/QuestionSeeder.php');
$start = 8850;
$end   = 8870;
$balance = 0;
for ($i = $start - 1; $i < $end; $i++) {
    $line = $lines[$i];
    $lineNum = $i + 1;
    // Count single quotes and double quotes
    $single = substr_count($line, "'");
    $double = substr_count($line, '"');
    $backslash = substr_count($line, '\\');
    echo sprintf("%4d: s=%d d=%d bs=%d | %s", $lineNum, $single, $double, $backslash, substr($line, 0, 120) . "\n");
}
