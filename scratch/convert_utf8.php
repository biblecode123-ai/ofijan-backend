<?php
$path = 'database/seeders/Auth/UserSeeder.php';
$content = file_get_contents($path);
$converted = mb_convert_encoding($content, 'UTF-8', 'UTF-16LE');
// Remove any BOM if present
$converted = ltrim($converted, "\xEF\xBB\xBF");
file_put_contents($path, $converted);
echo "Converted $path to UTF-8\n";
