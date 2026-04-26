<?php
$f = fopen('ofijancom_meeas.sql', 'r');
$tableRows = [];
$currentTable = null;

while (($l = fgets($f)) !== false) {
    $l = trim($l);
    if (preg_match('/INSERT INTO `(\w+)`/', $l, $m)) {
        $currentTable = $m[1];
        if (!isset($tableRows[$currentTable])) $tableRows[$currentTable] = 0;
        continue;
    }
    
    if ($currentTable) {
        if (str_starts_with($l, '(')) {
            $tableRows[$currentTable]++;
        }
        if (str_contains($l, ');')) {
            $currentTable = null;
        }
    }
}

arsort($tableRows);
foreach ($tableRows as $table => $count) {
    echo "{$table}: {$count}\n";
}
