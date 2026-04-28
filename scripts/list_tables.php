<?php
$handle = fopen('ofijan (2).sql', 'r');
$tables = [];
while (($line = fgets($handle)) !== false) {
    if (preg_match('/^CREATE TABLE `(\w+)`/', $line, $m)) {
        $tables[] = $m[1];
    }
}
fclose($handle);
echo "Tables in ofijan (2).sql:\n";
echo implode("\n", array_unique($tables)) . "\n";
