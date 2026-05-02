<?php

require_once 'scripts/generate_separate_seeders.php';

$content = file_get_contents('rawdat/infromation system 2018.txt');
$parts = preg_split("/(?=INSERT INTO|SET @q_id|SET @question_id|START TRANSACTION|COMMIT|SET FOREIGN_KEY_CHECKS)/i", $content);

foreach ($parts as $part) {
    if (stripos($part, 'INSERT INTO questions') !== false && stripos($part, '791') !== false) {
        echo "Found the last chunk!\n";
        $vPos = stripos($part, 'VALUES');
        $valuesPart = substr($part, $vPos + 6);
        echo "Values part length: " . strlen($valuesPart) . "\n";
        
        $tuples = extractTuples($valuesPart);
        echo "Extracted " . count($tuples) . " tuples.\n";
        
        foreach ($tuples as $idx => $t) {
            echo "Tuple $idx: " . (is_array($t) ? "Array(" . count($t) . ")" : "String") . "\n";
            if (is_array($t)) {
                echo "  First value: " . $t[0] . "\n";
            }
        }
    }
}
