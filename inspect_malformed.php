<?php
$content = file_get_contents('C:\Users\PC\Documents\ofijan-backend\rawdata\marketing_exam_seeder.sql');
preg_match_all('/INSERT INTO question_options[^;]*;/', $content, $matches);
$lines = $matches[0];
$malformed = [];
foreach ($lines as $line) {
    if (strpos($line, ' b.') !== false || strpos($line, ' c.') !== false || strpos($line, ' d.') !== false) {
        $malformed[] = $line;
    }
}
echo "Malformed lines found: " . count($malformed) . "\n";
foreach (array_slice($malformed, 0, 5) as $ml) {
    echo trim($ml) . "\n\n";
}
echo "\nFirst malformed line length: " . strlen($malformed[0]) . "\n";
