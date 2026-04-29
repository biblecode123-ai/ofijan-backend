<?php
$content = file_get_contents("database/seeders/Academic/QuestionSeeder.php");
echo "Total length: " . strlen($content) . "\n";
echo "First 500 chars:\n" . substr($content, 0, 500) . "\n";
if (preg_match_all("/'id' => '(\d+)'/", $content, $m)) {
    echo "Found " . count($m[0]) . " matches for 'id' => '(\d+)'\n";
    print_r(array_slice($m[1], 0, 5));
} else {
    echo "No matches for simple ID regex.\n";
}
