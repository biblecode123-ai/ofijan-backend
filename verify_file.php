<?php
$path = 'database/seeders/Refactored/AfaanOromoExit2018Seeder_original.php';
if (!file_exists($path)) {
    die("File not found: $path\n");
}
$content = file_get_contents($path);
echo "File size: " . strlen($content) . " bytes\n";
// Show first occurrences of various patterns
$patterns = ['$sql', 'START TRANSACTION', 'COMMIT;'];
foreach ($patterns as $p) {
    $pos = strpos($content, $p);
    if ($pos !== false) {
        echo "Found '$p' at $pos\n";
    } else {
        echo "Not found: '$p'\n";
    }
}
