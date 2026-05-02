<?php

$dir = __DIR__ . '/database/seeders/Refactored';
$files = glob("$dir/*.php");

foreach ($files as $file) {
    $filename = basename($file);
    echo "Sanitizing $filename...\n";
    
    $tempFile = $file . '.tmp';
    $handle = fopen($file, 'r');
    $tempHandle = fopen($tempFile, 'w');
    
    if ($handle && $tempHandle) {
        while (($line = fgets($handle)) !== false) {
            $newLine = str_replace("' NULL'", "null", $line);
            $newLine = str_replace("'NULL'", "null", $newLine); // Just in case
            fwrite($tempHandle, $newLine);
        }
        fclose($handle);
        fclose($tempHandle);
        
        rename($tempFile, $file);
    }
}

echo "Done!\n";
