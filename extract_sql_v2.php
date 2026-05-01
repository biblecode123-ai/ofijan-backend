<?php
// Read the original seeder file
$content = file_get_contents('database/seeders/Refactored/AfaanOromoExit2018Seeder_original.php');

// Find the position of "$sql = '"
$pos = strpos($content, "\$sql = '");
if ($pos === false) {
    die("Could not find '\$sql = '\'' pattern\n");
}

// Move to the start of the actual SQL (after "$sql = '")
$sqlStart = $pos + 8;

// Find the closing "';" that ends the SQL string
// We need to find the one that comes after the SQL content, accounting for escaped quotes
$pos2 = strpos($content, "';", $sqlStart);
if ($pos2 === false) {
    die("Could not find closing '\\'';'\n");
}

// Extract the SQL string
$sql = substr($content, $sqlStart, $pos2 - $sqlStart);

// Clean up any escaped single quotes if needed (but they should be fine in SQL)
// The SQL should be pure with \' for SQL string literals

file_put_contents('database/seeders/Refactored/AfaanOromoExit2018Data.sql', $sql);
echo "Extracted SQL successfully. Length: " . strlen($sql) . " chars\n";

// Verify it looks like SQL
$first100 = substr($sql, 0, 100);
echo "First 100 chars: $first100\n";
