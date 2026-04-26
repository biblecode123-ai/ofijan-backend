<?php
$handle = fopen('ofijancom_meeas.sql', 'r');
if (!$handle) die("Could not open file\n");

$totalRows = 0;
$inTable = false;
$lineCount = 0;

while (($line = fgets($handle)) !== false) {
    $lineCount++;
    if (preg_match('/INSERT INTO `questions`/i', $line)) {
        $inTable = true;
    }
    
    if ($inTable) {
        // Count rows in this line. Rows start with ( and end with ), or );
        // We look for patterns like (1, 2, 'text'), 
        $count = preg_match_all('/\),[\r\n\s]+\(/', $line) + preg_match_all('/\);[\r\n\s]*$/', $line);
        if (preg_match('/VALUES\s+\(/i', $line) && !preg_match('/\),[\r\n\s]+\(/', $line)) {
            $count++; // First row on the same line as INSERT INTO
        }
        $totalRows += $count;
        
        if (str_contains($line, ';')) {
            $inTable = false;
        }
    }
}
fclose($handle);
echo "Total rows in questions table in ofijancom_meeas.sql: $totalRows\n";
echo "Total lines in file: $lineCount\n";
