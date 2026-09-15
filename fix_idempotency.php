<?php
// Script to add idempotency checks to all Grade6 Questions seeders
$files = glob(__DIR__ . '/database/seeders/Refactored/Grade6*QuestionsSeeder.php');

$checkBlock = "\r\n        // Idempotency: skip if questions already exist for this exam\r\n"
    . "        \$existingCount = DB::table('exam_questions')->where('exam_id', \$examId)->count();\r\n"
    . "        if (\$existingCount > 0) {\r\n"
    . "            \$this->command->info(\"Questions for '\$examTitle' already exist (\" . \$existingCount . ' questions). Skipping.');\r\n"
    . "            return;\r\n"
    . "        }\r\n";

foreach ($files as $f) {
    $content = file_get_contents($f);
    $base = basename($f);
    
    if (strpos($content, 'already exist') !== false) {
        echo "Already has check: $base\n";
        continue;
    }
    
    // Find the pattern with \r\n
    $search = "            return;\r\n        }\r\n\r\n        \$createdBy = 1;";
    $replace = "            return;\r\n        }" . $checkBlock . "\r\n        \$createdBy = 1;";
    
    if (strpos($content, $search) !== false) {
        $content = str_replace($search, $replace, $content);
        file_put_contents($f, $content);
        echo "Added idempotency: $base\n";
    } else {
        echo "PATTERN NOT FOUND: $base\n";
    }
}

echo "\nDone!\n";
