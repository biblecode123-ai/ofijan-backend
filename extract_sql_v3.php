<?php
$lines = file('database/seeders/Refactored/AfaanOromoExit2018Seeder_original.php', FILE_IGNORE_NEW_LINES);
$sqlLines = [];
$inSql = false;

foreach ($lines as $line) {
    if (strpos($line, "$sql = '") !== false) {
        // This line has the start: find the opening quote and take the rest
        $pos = strpos($line, "'");
        if ($pos !== false) {
            $sqlPart = substr($line, $pos + 1);
            // Check if the line also contains the closing '\'';'
            $endPos = strpos($sqlPart, "';");
            if ($endPos !== false) {
                $sqlLines[] = substr($sqlPart, 0, $endPos);
                break;
            } else {
                $sqlLines[] = $sqlPart;
                $inSql = true;
            }
        }
        continue;
    }
    
    if ($inSql) {
        // Check for closing '\'';'
        $endPos = strpos($line, "';");
        if ($endPos !== false) {
            $sqlLines[] = substr($line, 0, $endPos);
            break;
        } else {
            $sqlLines[] = $line;
        }
    }
}

$sql = implode("\n", $sqlLines);
file_put_contents('database/seeders/Refactored/AfaanOromoExit2018Data.sql', $sql);
echo "Extracted " . count($sqlLines) . " lines, " . strlen($sql) . " chars\n";
