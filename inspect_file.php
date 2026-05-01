<?php
$path = 'database/seeders/Refactored/AfaanOromoExit2018Seeder_original.php';
$content = file_get_contents($path);
echo "First 200 chars as codes:\n";
for ($i=0; $i<200; $i++) {
    $c = $content[$i];
    printf("%02X ", ord($c));
    if (($i+1)%16==0) echo "\n";
}
echo "\n";
echo "As string (first 200):\n";
echo substr($content, 0, 200) . "\n";
