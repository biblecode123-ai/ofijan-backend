<?php
$lines = file('database/seeders/Refactored/AfaanOromoExit2018Seeder_original.php', FILE_IGNORE_NEW_LINES);
$startLineIdx = -1;
$endLineIdx = -1;

foreach ($lines as $idx => $line) {
    if (strpos($line, '$sql =') === 0 || strpos(trim($line), '$sql =') === 0) {
        $startLineIdx = $idx;
        break;
    }
}

if ($startLineIdx === -1) {
    die("Could not find start line\n");
}

// Find end line containing "');" or "';"
for ($i = $startLineIdx; $i < count($lines); $i++) {
    if (strpos($lines[$i], "';") !== false) {
        $endLineIdx = $i;
        break;
    }
}

if ($endLineIdx === -1) {
    die("Could not find end line\n");
}

echo "SQL from line " . ($startLineIdx+1) . " to " . ($endLineIdx+1) . "\n";

// Extract content: For start line, take after first single quote
$startLine = $lines[$startLineIdx];
$startPos = strpos($startLine, "'");
if ($startPos === false) die("No opening quote\n");
$firstPart = substr($startLine, $startPos + 1);

// For end line, take before "';
$endLine = $lines[$endLineIdx];
$endPos = strpos($endLine, "';");
if ($endPos === false) die("No closing quote-semicolon\n");
$lastPart = substr($endLine, 0, $endPos);

// Build array
$sqlParts = [];
$sqlParts[] = $firstPart;
for ($i = $startLineIdx + 1; $i < $endLineIdx; $i++) {
    $sqlParts[] = $lines[$i];
}
$sqlParts[] = $lastPart;

$sql = implode("\n", $sqlParts);
file_put_contents('database/seeders/Refactored/AfaanOromoExit2018Data.sql', $sql);
echo "Wrote " . strlen($sql) . " chars\n";
