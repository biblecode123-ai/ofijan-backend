<?php
$file = 'C:\Users\PC\Documents\ofijan-backend\rawdata\cs_exam_seeder.sql';
$content = file_get_contents($file);

// Find the 52nd occurrence of "INSERT INTO questions"
$pos = 0;
$found = 0;
$lines = explode("\n", $content);
$lineCount = count($lines);

for ($i = 0; $i < $lineCount; $i++) {
    if (strpos($lines[$i], 'INSERT INTO questions') !== false) {
        $found++;
        if ($found == 52) {
            echo "=== Q52 found starting at line " . ($i+1) . " ===\n\n";
            // Print from line $i up to maybe 20 lines after to capture options
            $end = min($i + 30, $lineCount);
            for ($j = $i; $j <= $end; $j++) {
                echo sprintf("%4d: %s", $j+1, $lines[$j]) . "\n";
            }
            break;
        }
    }
}
if ($found < 52) {
    echo "Question 52 not found (only $found questions total).\n";
}