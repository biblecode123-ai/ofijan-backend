<?php
$sqlPath = 'ofijan (2)_cleaned.sql';
$handle = fopen($sqlPath, 'r');
$found = false;
while (($line = fgets($handle)) !== false) {
    if (stripos($line, "INSERT INTO `users`") !== false) {
        $found = true;
        break;
    }
}
fclose($handle);
echo $found ? "Found users table in ofijan (2)_cleaned.sql\n" : "No users table in ofijan (2)_cleaned.sql\n";
