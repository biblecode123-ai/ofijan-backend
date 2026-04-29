<?php
$sqlPath = 'ofijancom_meeas.sql';
if (!file_exists($sqlPath)) {
    echo "SQL file not found!\n";
    exit(1);
}
$handle = fopen($sqlPath, 'r');
$count = 0;
while (($line = fgets($handle)) !== false) {
    if (stripos($line, "INSERT INTO `users`") !== false) {
        // Count occurrences of "(" which usually denote a row start in this file's format
        $count += substr_count($line, "(");
        // Note: this is a rough estimate if there are many rows per INSERT
    }
}
fclose($handle);
echo "Estimated users in SQL: $count\n";
