<?php
$content = file_get_contents('C:\Users\PC\Documents\ofijan-backend\rawdata\marketing_exam_seeder.sql');
$count = substr_count($content, 'INSERT INTO questions');
echo "INSERT INTO questions count: $count\n";

// Also count total option tuples
$tuples = substr_count($content, '(@q_id, ');
echo "Option tuple count: $tuples\n";

// Count correct answers (ending with 1)
preg_match_all('/\(\s*@q_id,\s*\'[a-d]\',\s*\'[^\']*\'\s*,\s*1\s*\)/', $content, $m);
echo "Correct answers (is_correct=1): " . count($m[0]) . "\n";
