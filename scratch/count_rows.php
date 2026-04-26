<?php
$c = file_get_contents('database/sql_splits/questions.sql.bak');
preg_match_all('/INSERT INTO/i', $c, $m);
echo "Inserts: " . count($m[0]) . "\n";
preg_match_all('/\), \(/', $c, $m);
echo "Row separators (approx rows): " . count($m[0]) . "\n";
preg_match_all('/\),[\r\n\s]+\(/', $c, $m);
echo "Multi-line row separators: " . count($m[0]) . "\n";
