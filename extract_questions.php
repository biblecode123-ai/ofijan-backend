<?php
$inputFile = 'ofijan (2).sql';
$outputFile = 'extracted_questions.sql';

$inQuestions = false;
$inout = fopen($inputFile, 'r');
$out = fopen($outputFile, 'w');

if ($inout && $out) {
    while (($line = fgets($inout)) !== false) {
        if (strpos($line, 'INSERT INTO `questions`') !== false) {
            $inQuestions = true;
        }
        
        if ($inQuestions) {
            fwrite($out, $line);
            if (preg_match('/;\s*$/', $line)) {
                // End of the INSERT block
                $inQuestions = false;
            }
        }
    }
    fclose($inout);
    fclose($out);
    echo "Extraction complete.\n";
} else {
    echo "Failed to open files.\n";
}
