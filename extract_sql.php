<?php
$content = file_get_contents('database/seeders/Refactored/AfaanOromoExit2018Seeder_original.php');
$start = strpos($content, '$sql = \'');
if ($start !== false) {
    $start += 8; // length of '$sql = \''
    $end = strpos($content, '\';', $start);
    if ($end !== false) {
        $sql = substr($content, $start, $end - $start);
        file_put_contents('database/seeders/Refactored/AfaanOromoExit2018Data.sql', $sql);
        echo "SQL extracted successfully. Length: " . strlen($sql) . "\n";
    }
}
