<?php
$c = file_get_contents('ofijancom_meeas.sql');

$tables = [
    'questions',
    'tfquestions',
    'bsquestions',
    'equestions',
    'question_essays',
    'questions_options'
];

foreach ($tables as $table) {
    preg_match_all("/INSERT INTO \`?$table\`?\s*\((.*?)\)\s*VALUES/i", $c, $matches, PREG_OFFSET_CAPTURE);
    
    $totalRows = 0;
    
    foreach ($matches[0] as $match) {
        $start = $match[1];
        // find the next semicolon
        $end = strpos($c, ';', $start);
        if ($end === false) $end = strlen($c);
        
        $block = substr($c, $start, $end - $start);
        
        // Count row separators
        preg_match_all('/\),[\r\n\s]+\(/', $block, $rowMatches);
        $totalRows += count($rowMatches[0]) + 1; // separators + 1
    }
    
    echo "$table: $totalRows rows\n";
}
