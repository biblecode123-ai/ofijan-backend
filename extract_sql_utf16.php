<?php
if ($argc < 2) {
    die("Usage: php extract_sql_utf16.php <original_seeder_file> <output_sql_file>\n");
}
$input = $argv[1];
$output = $argv[2] ?? str_replace(['_original.php', '.php'], ['Data.sql', ''], $input);

if (!file_exists($input)) {
    die("File not found: $input\n");
}
$content = file_get_contents($input);
if (substr($content, 0, 2) === "\xFF\xFE") {
    $content = substr($content, 2);
    $content = mb_convert_encoding($content, 'UTF-8', 'UTF-16LE');
} elseif (substr($content, 0, 2) === "\xFE\xFF") {
    $content = substr($content, 2);
    $content = mb_convert_encoding($content, 'UTF-8', 'UTF-16BE');
}
echo "Converted to UTF-8, length: " . strlen($content) . "\n";

$startMarker = '$sql = \'';
$startPos = strpos($content, $startMarker);
if ($startPos === false) {
    die("Start marker not found\n");
}
$startPos += strlen($startMarker);

$endMarker = "';";
$endPos = strpos($content, $endMarker, $startPos);
if ($endPos === false) {
    die("End marker not found\n");
}

$sql = substr($content, $startPos, $endPos - $startPos);
file_put_contents($output, $sql);
echo "Extracted SQL to $output: " . strlen($sql) . " chars\n";
