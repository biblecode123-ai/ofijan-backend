<?php
$handle = fopen('ofijancom_meeas.sql', 'r');
$found = 0;
$lastLine = '';

while (($line = fgets($handle)) !== false) {
    $lastLine = $line;
    if (str_contains($line, 'INSERT INTO `questions`')) {
        if (preg_match('/<[^>]+>/', $line)) {
            echo "HTML found:\n";
            echo substr($line, 0, 500) . "\n\n";
            $found++;
            if ($found >= 2) break;
        }
    }
}
fclose($handle);

if ($found === 0) {
    echo "No HTML in first questions INSERT. Checking last questions INSERT...\n";
    // File is huge; maybe HTML appears later
    // Re-read near the end
    $handle = fopen('ofijancom_meeas.sql', 'r');
    fseek($handle, -5000, SEEK_END);
    $tail = fread($handle, 5000);
    if (preg_match_all('/INSERT INTO `questions`[^;]*;/s', $tail, $matches)) {
        foreach ($matches[0] as $m) {
            if (preg_match('/<[^>]+>/', $m)) {
                echo "HTML in tail:\n";
                echo substr($m, 0, 500) . "\n";
                break;
            }
        }
    }
    fclose($handle);
}
