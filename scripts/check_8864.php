<?php
$lines = file('database/seeders/Academic/QuestionSeeder.php');
$start = 8860;
$end   = 8869;
for ($i = $start - 1; $i < $end; $i++) {
    echo ($i + 1) . ": " . $lines[$i];
}
