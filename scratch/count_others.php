<?php
$sqlPath = 'ofijan (2)_cleaned.sql';
$tables = ['exams', 'question_options'];
$counts = array_fill_keys($tables, 0);
$handle = fopen($sqlPath, 'r');
$currentTable = null;

while (($line = fgets($handle)) !== false) {
    foreach ($tables as $table) {
        if (stripos($line, "INSERT INTO `$table`") !== false) {
            $currentTable = $table;
            $counts[$table] += substr_count($line, "(");
            goto next_line;
        }
    }
    if ($currentTable) {
        if (trim($line) === "" || stripos($line, "INSERT INTO") !== false) {
            $currentTable = null;
        } else {
            $counts[$currentTable] += substr_count($line, "(");
        }
    }
    next_line:
}
fclose($handle);
foreach ($counts as $t => $c) echo "$t: $c\n";
