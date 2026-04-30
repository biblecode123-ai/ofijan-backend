<?php

$sqlFile = __DIR__ . '/ofijancom_meeas.sql';
$handle = fopen($sqlFile, 'r');
for ($i = 0; $i < 5000; $i++) {
    $line = fgets($handle);
    if (strpos($line, 'INSERT INTO') !== false) {
        echo "LINE $i: " . trim($line) . "\n";
        if (preg_match('/INSERT INTO `?(\w+)`?\s*\(/i', trim($line), $matches)) {
            echo "MATCHED TABLE: " . $matches[1] . "\n";
        }
    }
}
fclose($handle);
