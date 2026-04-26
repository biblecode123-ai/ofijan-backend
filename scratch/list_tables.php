<?php
$c = file_get_contents('ofijancom_meeas.sql');
preg_match_all('/CREATE TABLE `?(\w+)`?\s*\(/i', $c, $matches);
$tables = $matches[1];
echo "Found " . count($tables) . " tables:\n";
foreach($tables as $table) {
    echo "- $table\n";
}
