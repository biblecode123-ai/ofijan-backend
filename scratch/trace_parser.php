<?php

function debugExtract($sql) {
    $sql = preg_replace('/--.*$/m', '', $sql);
    $len = strlen($sql);
    $depth = 0;
    $start = -1;
    $inString = false;
    $tuples = [];

    for ($i = 0; $i < $len; $i++) {
        $char = $sql[$i];
        
        if ($char === "'") {
            if ($inString && isset($sql[$i+1]) && $sql[$i+1] === "'") {
                $i++;
                continue;
            }
            if ($i > 0 && $sql[$i-1] === '\\') {
            } else {
                $inString = !$inString;
            }
        }

        if (!$inString) {
            if ($char === '(') {
                if ($depth === 0) $start = $i;
                $depth++;
            } elseif ($char === ')') {
                $depth--;
                if ($depth === 0 && $start !== -1) {
                    $tuple = substr($sql, $start, $i - $start + 1);
                    $tuples[] = $tuple;
                    $start = -1;
                    echo "Extracted tuple starting at $start ending at $i\n";
                }
            }
        }
        
        // Print status for lines around 793
        if (strpos($sql, '793') !== false && $i > strpos($sql, '793') - 100 && $i < strpos($sql, '793') + 1000) {
            // Optional: echo "$i: $char (d:$depth, s:" . ($inString?'Y':'N') . ")\n";
        }
    }
    return $tuples;
}

$content = file_get_contents('rawdat/infromation system 2018.txt');
$vPos = stripos($content, 'INSERT INTO questions');
// Find the 8th occurrence
$count = 0;
while (($vPos = stripos($content, 'INSERT INTO questions', $vPos + 1)) !== false) {
    $count++;
    if ($count === 7) {
        $vPosValues = stripos($content, 'VALUES', $vPos);
        $chunk = substr($content, $vPosValues + 6);
        echo "Processing chunk 8...\n";
        $tuples = debugExtract($chunk);
        echo "Total extracted: " . count($tuples) . "\n";
        break;
    }
}
