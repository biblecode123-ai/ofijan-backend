<?php
$f = fopen('ofijancom_meeas.sql', 'r');
$tableRows = [];
$currentTable = null;

while (($l = fgets($f)) !== false) {
    if (preg_match('/INSERT INTO `(\w+)`/', $l, $m)) {
        $currentTable = $m[1];
        if (!isset($tableRows[$currentTable])) $tableRows[$currentTable] = 0;
    }
    
    if ($currentTable) {
        // Count occurrences of "),(" or " VALUES ("
        $tableRows[$currentTable] += substr_count($l, '),(');
        $tableRows[$currentTable] += substr_count($l, ' VALUES (');
        // Handle last row in statement
        if (str_contains($l, ');')) {
            $currentTable = null;
        }
    }
}

arsort($tableRows);
foreach ($tableRows as $table => $count) {
    echo "{$table}: {$count}\n";
}
