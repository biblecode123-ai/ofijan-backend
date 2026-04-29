<?php

function fixQuestionOptionsTimestamps($dir) {
    $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir));
    $count = 0;
    
    foreach ($files as $file) {
        if ($file->isFile() && $file->getExtension() === 'php') {
            $path = $file->getRealPath();
            $content = file_get_contents($path);
            
            // Only update files that have 'created_at' => $now inside question_options insert
            // The generated files use 'created_at' => $now, and 'updated_at' => $now
            // or 'created_at' => now() for older seeders.
            
            $originalContent = $content;
            
            // Find DB::table('question_options')->insert or insertOrIgnore
            // and remove created_at and updated_at lines within that block.
            
            // It's safer to just remove 'created_at' => $now, and 'updated_at' => $now,
            // but we might accidentally remove it from other inserts if we're not careful.
            // Let's use a regex that matches question_options inserts specifically.
            
            // Or, simpler, if it's the generated files, they all have exact formatting:
            // DB::table('question_options')->insert([
            //     'question_id' => $questionId,
            //     'option_label' => $opt['label'],
            //     'option_text' => $opt['text'],
            //     'is_correct' => $opt['is_correct'],
            //     'created_at' => $now,
            //     'updated_at' => $now
            // ]);
            
            // So we can replace:
            //                     'is_correct' => \$opt['is_correct'],
            //                     'created_at' => \$now,
            //                     'updated_at' => \$now
            // with
            //                     'is_correct' => \$opt['is_correct']
            
            $content = preg_replace(
                "/'is_correct'\s*=>\s*\\\$opt\['is_correct'\],\s*'created_at'\s*=>\s*\\\$now,\s*'updated_at'\s*=>\s*\\\$now/s",
                "'is_correct' => \$opt['is_correct']",
                $content
            );
            
            // For older seeders like ITExamSeeder.php which have:
            // 'is_correct' => 0,
            // ],
            // (Wait, those didn't have created_at/updated_at! Let's check the error: it said 'created_at' => 2026-...)
            // Ah, the error specifically happened in BiologyExamSeeder!
            // But just in case, let's also remove 'created_at' => now(), and updated_at from question_options arrays.
            
            if ($content !== $originalContent) {
                file_put_contents($path, $content);
                echo "Removed timestamps from question_options in: " . basename($path) . "\n";
                $count++;
            }
        }
    }
    
    echo "Total files updated: $count\n";
}

fixQuestionOptionsTimestamps(__DIR__ . '/../../database/seeders/Academic');
