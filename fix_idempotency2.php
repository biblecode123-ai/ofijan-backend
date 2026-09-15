<?php
$dir = __DIR__ . '/database/seeders/Refactored';

$files = [
    'Grade6AmharicQuestionsSeeder.php',
    'Grade6AradaAmharic2017QuestionsSeeder.php',
    'Grade6AradaAmharicQuestionsSeeder.php',
    'Grade6AradaEnglishCleanQuestionsSeeder.php',
    'Grade6AradaEnglishQuestionsSeeder.php',
    'Grade6AradaMath2017QuestionsSeeder.php',
    'Grade6EnvScienceQuestionsSeeder.php',
    'Grade6GibireGebQuestionsSeeder.php',
    'Grade6KolfeAmharicQuestionsSeeder.php',
    'Grade6KolfeEnglish2017QuestionsSeeder.php',
    'Grade6KolfeEnvScience2017QuestionsSeeder.php',
    'Grade6KolfeEnvScienceQuestionsSeeder.php',
    'Grade6LidetaEnvScience2016QuestionsSeeder.php',
    'Grade6OromooQuestionsSeeder.php',
];

$checkBlock = "\r\n        // Idempotency: skip if questions already exist for this exam\r\n"
    . "        \$existingCount = DB::table('exam_questions')->where('exam_id', \$examId)->count();\r\n"
    . "        if (\$existingCount > 0) {\r\n"
    . "            \$this->command->info(\"Questions for '\$examTitle' already exist (\" . \$existingCount . ' questions). Skipping.');\r\n"
    . "            return;\r\n"
    . "        }\r\n";

foreach ($files as $fname) {
    $path = $dir . '/' . $fname;
    
    if (!file_exists($path)) {
        echo "MISSING: $fname\n";
        continue;
    }
    
    $content = file_get_contents($path);
    
    if (strpos($content, 'already exist') !== false) {
        echo "Already has check: $fname\n";
        continue;
    }
    
    $search = "            return;\r\n        }\r\n\r\n        \$createdBy = 1;";
    
    if (strpos($content, $search) === false) {
        echo "PATTERN NOT FOUND: $fname\n";
        continue;
    }
    
    $replace = "            return;\r\n        }" . $checkBlock . "\r\n        \$createdBy = 1;";
    $content = str_replace($search, $replace, $content);
    
    $result = file_put_contents($path, $content);
    if ($result !== false) {
        echo "OK: $fname ($result bytes written)\n";
    } else {
        echo "WRITE FAILED: $fname\n";
    }
}
