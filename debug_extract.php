<?php
$content = file_get_contents('database/seeders/Refactored/AfaanOromoExit2018Seeder_original.php');
echo "File length: " . strlen($content) . "\n";
$startPos = strpos($content, '$sql = \'');
if ($startPos === false) {
    echo "Could not find '\$sql = '\''\n";
    // Try alternative patterns
    $startPos = strpos($content, '$sql =');
    if ($startPos !== false) {
        echo "Found '\$sql =' at position $startPos\n";
        echo "Nearby text: " . substr($content, $startPos, 200) . "\n";
    }
} else {
    echo "Found '\$sql = '\'' at position $startPos\n";
    $start = $startPos + 8;
    $end = strpos($content, '\';', $start);
    if ($end === false) {
        echo "Could not find closing '\\'';'\n";
    } else {
        echo "Closing found at position $end\n";
        $sql = substr($content, $start, $end - $start);
        file_put_contents('database/seeders/Refactored/AfaanOromoExit2018Data.sql', $sql);
        echo "Wrote " . strlen($sql) . " characters\n";
    }
}
