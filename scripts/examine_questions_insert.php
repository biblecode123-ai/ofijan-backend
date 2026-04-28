<?php
$handle = fopen('ofijan (2).sql', 'r');
$found = 0;

while (($line = fgets($handle)) !== false) {
    if (str_starts_with(trim($line), 'INSERT INTO `questions`')) {
        echo "Line: " . $line;
        // Print following lines until we hit the first row or closing paren
        for ($i = 0; $i < 5; $i++) {
            $next = fgets($handle);
            echo $next;
            if (str_contains($next, 'VALUES')) break;
        }
        $found++;
        if ($found >= 2) break;
    }
}
fclose($handle);
