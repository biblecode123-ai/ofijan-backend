<?php

function fixSeeders($dir) {
    $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir));
    $count = 0;
    
    foreach ($files as $file) {
        if ($file->isFile() && $file->getExtension() === 'php') {
            $path = $file->getRealPath();
            $content = file_get_contents($path);
            
            // Only replace DB::table('table_name')->insert($chunk) or insert($data) patterns
            // to avoid breaking custom insertions that might legitimately use insert.
            if (preg_match("/DB::table\('[^']+'\)->insert\(/", $content)) {
                $newContent = preg_replace("/(DB::table\('[^']+'\)->)insert\(/", "$1insertOrIgnore(", $content);
                if ($newContent !== $content) {
                    file_put_contents($path, $newContent);
                    echo "Fixed: " . basename($path) . "\n";
                    $count++;
                }
            }
        }
    }
    
    echo "Total files fixed: $count\n";
}

fixSeeders(__DIR__ . '/../../database/seeders');
