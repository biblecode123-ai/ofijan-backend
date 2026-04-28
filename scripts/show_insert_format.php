<?php
$handle = fopen('ofijan (2).sql', 'r');
$found = 0;

while (($line = fgets($handle)) !== false) {
    if (str_contains($line, 'INSERT') && str_contains($line, 'questions')) {
        echo "Line $found: " . substr($line, 0, 200) . "\n";
        $found++;
        if ($found >= 3) break;
    }
}
fclose($handle);
