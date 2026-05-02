<?php

function extractTuples($sql) {
    preg_match_all('/\((?>[^()]+|(?R))*\)/', $sql, $matches);
    return $matches[0];
}

$content = file_get_contents('rawdat/infromation system 2018.txt');
$chunks = preg_split('/(INSERT INTO|START TRANSACTION|COMMIT|--)/i', $content, -1, PREG_SPLIT_DELIM_CAPTURE | PREG_SPLIT_NO_EMPTY);

$allQuestions = [];
for ($i = 0; $i < count($chunks); $i++) {
    $token = strtoupper(trim($chunks[$i]));
    $next = isset($chunks[$i+1]) ? $chunks[$i+1] : '';

    if ($token === 'INSERT INTO') {
        if (stripos($next, 'questions') !== false) {
            $tuples = extractTuples($next);
            echo "Found questions chunk with " . count($tuples) . " tuples\n";
            foreach ($tuples as $t) {
                $allQuestions[] = $t;
            }
            $i++;
        }
    }
}

echo "Total questions found: " . count($allQuestions) . "\n";
