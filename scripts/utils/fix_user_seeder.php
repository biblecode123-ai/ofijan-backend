<?php
$file = 'database/seeders/Auth/UserSeeder.php';
$content = file_get_contents($file);
$content = str_replace("DB::table('users')->insert(\$data);", "DB::table('users')->insertOrIgnore(\$data);", $content);
file_put_contents($file, $content);
echo "Fixed UserSeeder.php\n";
