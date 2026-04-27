<?php
$f = fopen('ofijancom_meeas.sql', 'r');
$tableRows = [];
$currentTable = null;

while (($l = fgets($f)) !== false) {
    $l = trim($l);
    if (preg_match('/INSERT INTO `([^`]*)`/', $l, $m)) {
        $currentTable = $m[1];
        if (!isset($tableRows[$currentTable])) $tableRows[$currentTable] = 0;
        
        // Check if there are values on the same line
        if (preg_match('/VALUES\s*(.*)/i', $l, $vm)) {
             $tableRows[$currentTable] += substr_count($vm[1], '),(') + (str_contains($vm[1], '(') ? 1 : 0);
        }
        continue;
    }
    
    if ($currentTable) {
        if (str_starts_with($l, '(')) {
            $tableRows[$currentTable] += substr_count($l, '),(') + 1;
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
