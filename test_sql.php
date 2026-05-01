<?php
$content = file_get_contents('database/seeders/Refactored/AfaanOromoExit2018Seeder_original.php');
$count = substr_count($content, '$sql =');
echo "Occurrences of '\$sql =': $count\n";
if ($count > 0) {
    $pos = strpos($content, '$sql =');
    echo "First at position $pos\n";
    echo "Context: " . substr($content, $pos, 80) . "\n";
}
