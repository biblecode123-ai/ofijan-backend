<?php
$lines = file('database/seeders/Academic/QuestionSeeder.php');
foreach ($lines as $num => $line) {
    if (preg_match('/\\\\\s*$/', $line)) {
        echo "Line " . ($num+1) . " ends with backslash: " . substr($line, -30);
    }
}
echo "Done.\n";
