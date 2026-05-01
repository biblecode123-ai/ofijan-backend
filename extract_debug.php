<?php
$lines = file('database/seeders/Refactored/AfaanOromoExit2018Seeder_original.php', FILE_IGNORE_NEW_LINES);
$startLineIdx = -1;
$endLineIdx = -1;

foreach ($lines as $idx => $line) {
    $trim = trim($line);
    if (strpos($trim, '$sql =') === 0) {
        echo "Found at line ".($idx+1).": '$trim'\n";
        $startLineIdx = $idx;
        break;
    }
}

if ($startLineIdx === -1) {
    die("Could not find start line\n");
}

// ... rest same as before ...
