<?php
$lines = file('database/seeders/Academic/QuestionSeeder.php');
$start = max(0, 8864 - 200);
$end   = min(count($lines), 8864 + 10);

for ($i = $start; $i < $end; $i++) {
    $line = $lines[$i];
    $lineNum = $i + 1;
    
    // Check for unclosed quote patterns
    // Count single quotes that are NOT escaped
    $singleUnescaped = 0;
    $len = strlen($line);
    $prev = '';
    for ($j = 0; $j < $len; $j++) {
        $c = $line[$j];
        if ($c === "'" && $prev !== '\\') {
            $singleUnescaped++;
        }
        $prev = $c;
    }
    
    // Look for notable patterns
    $hasProblematic = false;
    $msg = '';
    if (strpos($line, "\\'") !== false || strpos($line, '\\"') !== false) {
        $hasProblematic = true;
        $msg = ' HAS ESCAPED QUOTES';
    }
    if (preg_match("/'[^']*\\\\$/", $line)) {
        $hasProblematic = true;
        $msg = ' ENDS WITH BACKSLASH INSIDE SINGLE QUOTE';
    }
    if (preg_match("/'[^']*$/", $line) && $singleUnescaped % 2 === 1) {
        $hasProblematic = true;
        $msg = ' UNCLOSED SINGLE QUOTE';
    }
    
    if ($hasProblematic) {
        echo "Line $lineNum$msg: " . $line;
    }
}
echo "Scan complete.\n";
