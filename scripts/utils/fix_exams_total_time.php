<?php

function fixExamsTotalTime($dir) {
    $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir));
    $count = 0;
    
    foreach ($files as $file) {
        if ($file->isFile() && $file->getExtension() === 'php') {
            $path = $file->getRealPath();
            $content = file_get_contents($path);
            
            // Check if it's inserting into exams table
            if (strpos($content, "DB::table('exams')->insertGetId([") !== false || strpos($content, "DB::table('exams')->insert([") !== false) {
                // If total_time is missing, inject it
                if (strpos($content, "'total_time'") === false) {
                    // Try to inject right after 'is_active' => ...
                    $newContent = preg_replace("/('is_active'\s*=>\s*[^,]+,)/", "$1\n            'total_time' => 120,", $content);
                    
                    if ($newContent !== $content) {
                        file_put_contents($path, $newContent);
                        echo "Added total_time to: " . basename($path) . "\n";
                        $count++;
                    } else {
                        // If 'is_active' wasn't found, try after category_id
                        $newContent2 = preg_replace("/('category_id'\s*=>\s*[^,]+,)/", "$1\n            'total_time' => 120,", $content);
                        if ($newContent2 !== $content) {
                            file_put_contents($path, $newContent2);
                            echo "Added total_time (fallback) to: " . basename($path) . "\n";
                            $count++;
                        }
                    }
                }
            }
        }
    }
    
    echo "Total files updated with total_time: $count\n";
}

fixExamsTotalTime(__DIR__ . '/../../database/seeders/Academic');
