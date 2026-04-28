<?php
$lines = file('database/seeders/Academic/QuestionSeeder.php');
foreach ($lines as $num => $line) {
    if (preg_match('/^\s*\\\??$/', $line)) {
        echo "Line " . ($num+1) . ": " . var_export($line, true) . "\n";
    }
}
echo "Done scanning.\n";
