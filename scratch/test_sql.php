<?php
$line = "    ,('3', '1', '3', '1', '\'Which one is the wrohgkjng statement\'', 'NULL', 'NULL', '\'multiple_choice\'', '1', '1', '\'\'', 'NULL', '1', '\'2023-04-09 09:07:17\'', '\'2023-04-09 09:07:17\'', 'NULL')";
if (preg_match("/\((.*)\)/", $line, $m)) {
    $rest = $m[1];
    $parts = str_getcsv($rest, ",", "'");
    print_r($parts);
}
