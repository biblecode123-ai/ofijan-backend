<?php
$sqlPath = 'ofijan (2)_cleaned.sql';
$handle = fopen($sqlPath, 'r');
$count = 0;
$inUsers = false;
while (($line = fgets($handle)) !== false) {
    if (stripos($line, "INSERT INTO `users`") !== false) {
        $inUsers = true;
        $count += substr_count($line, "(");
        continue;
    }
    if ($inUsers) {
        if (trim($line) === "" || stripos($line, "INSERT INTO") !== false) {
            $inUsers = false;
        } else {
            $count += substr_count($line, "(");
        }
    }
}
fclose($handle);
echo "Total users in SQL: $count\n";
