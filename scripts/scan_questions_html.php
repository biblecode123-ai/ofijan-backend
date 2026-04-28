<?php
$filename = 'ofijancom_meeas.sql';
$handle = fopen($filename, 'r');
$inQuestions = false;
$buffer = '';
$matchesFound = 0;

while (($line = fgets($handle)) !== false) {
    $trim = trim($line);
    
    // Detect entering questions table INSERT
    if (str_starts_with($trim, 'INSERT INTO `questions`')) {
        $inQuestions = true;
        $buffer = $line;
        continue;
    }
    
    if ($inQuestions) {
        $buffer .= $line;
        // Check if we've hit a semicolon end of statement
        if (str_ends_with($trim, ';')) {
            // Check this full INSERT for HTML tags in question_text column
            if (preg_match('/`question_text`\s*,\s*`is_correct`/', $buffer) || 1) {
                // Extract just the VALUES part
                if (preg_match('/VALUES\s*(.*)/s', $buffer, $vm)) {
                    $valuesSection = $vm[1];
                    // Look for HTML tags (<...>) inside single quotes
                    if (preg_match_all('/\'((?:[^\'\\\\]|\\\\.)*)\'/m', $valuesSection, $strMatches)) {
                        foreach ($strMatches[1] as $str) {
                            if (preg_match('/<[^>]+>/', $str)) {
                                echo "Found HTML in question_text:\n";
                                echo "  " . substr($str, 0, 200) . "\n";
                                $matchesFound++;
                                if ($matchesFound >= 5) {
                                    break 2; // break out of foreach and while
                                }
                            }
                        }
                    }
                }
            }
            $inQuestions = false;
            $buffer = '';
        }
    }
}
fclose($handle);
echo "Total HTML-containing rows found: $matchesFound\n";
