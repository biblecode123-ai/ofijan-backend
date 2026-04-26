<?php
$c = file_get_contents('database/sql_splits/questions.sql');
preg_match_all("/INSERT INTO \`?questions\`?\s*\((.*?)\)\s*VALUES/i", $c, $matches, PREG_OFFSET_CAPTURE);
$totalRows = 0;
foreach ($matches[0] as $match) {
    $start = $match[1];
    $end = strpos($c, ';', $start);
    if ($end === false) $end = strlen($c);
    $block = substr($c, $start, $end - $start);
    preg_match_all('/\),[\r\n\s]+\(/', $block, $rowMatches);
    $totalRows += count($rowMatches[0]) + 1;
}
echo "database/sql_splits/questions.sql: $totalRows rows\n";
