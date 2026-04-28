<?php
$lines = file('database/seeders/Academic/QuestionSeeder.php');
$start = 8861;
$end   = 8865;
for ($i = $start - 1; $i < $end; $i++) {
    $line = $lines[$i];
    $hex = implode(' ', array_map(fn($c) => sprintf("%02X", ord($c)), str_split($line)));
    echo "Line " . ($i+1) . ": " . $hex . "\n";
}