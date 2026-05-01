<?php
$content = file_get_contents('database/seeders/Refactored/AfaanOromoExit2018Seeder_original.php');
echo "File length: " . strlen($content) . "\n";

// Find occurrences of '$sql ='
$pos = 0;
while (($pos = strpos($content, '$sql =', $pos)) !== false) {
    $context = substr($content, $pos, 100);
    echo "Found at $pos: $context\n";
    $pos += 10;
}
