<?php
$content = file_get_contents('database/seeders/Refactored/AfaanOromoExit2018Seeder_original.php');

// Find the start of $sql string
$startMarker = '$sql = \'';
$startPos = strpos($content, $startMarker);
if ($startPos === false) {
    die("Start marker not found\n");
}
$startPos += strlen($startMarker);

// Find the end marker which is "';" after the SQL content
// The end occurs before DB::unprepared, but there could be intermediate "';"? Only one closing.
$endMarker = "';";
$endPos = strpos($content, $endMarker, $startPos);
if ($endPos === false) {
    die("End marker not found\n");
}

$sql = substr($content, $startPos, $endPos - $startPos);
file_put_contents('database/seeders/Refactored/AfaanOromoExit2018Data.sql', $sql);
echo "Extracted SQL length: " . strlen($sql) . " chars\n";
echo "First 100: " . substr($sql, 0, 100) . "\n";
echo "Last 100: " . substr($sql, -100) . "\n";
