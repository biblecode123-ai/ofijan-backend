<?php

function fixCreatedByInSeeders($dir) {
    $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir));
    $count = 0;
    
    foreach ($files as $file) {
        if ($file->isFile() && $file->getExtension() === 'php') {
            $path = $file->getRealPath();
            $content = file_get_contents($path);
            
            // Check if it's inserting into questions
            if (strpos($content, "DB::table('questions')->insertGetId") !== false || strpos($content, "DB::table('questions')->insert") !== false) {
                // If created_by is missing, inject it right after points or question_type
                if (strpos($content, "'created_by'") === false) {
                    // Try to inject after 'points' => ...
                    $newContent = preg_replace("/('points'\s*=>\s*[^,]+,)/", "$1\n            'created_by' => 1,", $content);
                    
                    if ($newContent !== $content) {
                        file_put_contents($path, $newContent);
                        echo "Added created_by to: " . basename($path) . "\n";
                        $count++;
                    }
                }
            }
        }
    }
    
    echo "Total files updated with created_by: $count\n";
}

fixCreatedByInSeeders(__DIR__ . '/../../database/seeders/Academic');
