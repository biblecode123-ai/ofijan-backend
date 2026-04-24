<?php
$inputFile = 'ofijancom_meeas.sql';
$outputDir = 'database/sql_splits';

if (!is_dir($outputDir)) {
    mkdir($outputDir, 0755, true);
}

$handle = fopen($inputFile, 'r');
$currentTable = null;
$currentHandle = null;

echo "Splitting SQL file...\n";

while (($line = fgets($handle)) !== false) {
    if (preg_match('/INSERT INTO `(.+?)`/', $line, $matches)) {
        $tableName = $matches[1];
        if ($currentTable !== $tableName) {
            if ($currentHandle) {
                fclose($currentHandle);
            }
            $currentTable = $tableName;
            $currentHandle = fopen($outputDir . '/' . $tableName . '.sql', 'w');
            echo "Processing table: $tableName\n";
        }
    }
    
    if ($currentHandle) {
        fwrite($currentHandle, $line);
    }
}

if ($currentHandle) {
    fclose($currentHandle);
}
fclose($handle);

echo "Done! Files are in $outputDir\n";
