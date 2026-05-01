<?php
/**
 * Script to fix QuestionsSeeder FK issues
 */

$questionsFile = __DIR__ . '/database/seeders/Refactored/QuestionsSeeder.php';
$content = file_get_contents($questionsFile);

// Fix syntax error: remove extra brace after SET FOREIGN_KEY_CHECKS
$content = preg_replace(
    "/DB::statement\('SET FOREIGN_KEY_CHECKS=0;'\);\s*\{\s*DB::beginTransaction\(\);/",
    "DB::statement('SET FOREIGN_KEY_CHECKS=0');\n        DB::beginTransaction();",
    $content
);

// Fix 1: topic_id = 0 -> 1
$content = preg_replace_callback(
    "/'topic_id'\s*=>\s*0\b/",
    fn() => "'topic_id' => 1",
    $content
);

// Fix 2: created_by = 0 -> 16 (Salah - seeded user)
$content = preg_replace_callback(
    "/'created_by'\s*=>\s*0\b/",
    fn() => "'created_by' => 16",
    $content
);

// Fix 3: exam_id = 2 -> 1 (exam 2 doesn't exist, map to exam 1)
$content = preg_replace_callback(
    "/'exam_id'\s*=>\s*2\b/",
    fn() => "'exam_id' => 1",
    $content
);

file_put_contents($questionsFile, $content);
echo "QuestionsSeeder fixed.\n";

// Also count to verify
$topic0 = preg_match_all("/'topic_id'\s*=>\s*0\b/", $content);
$created0 = preg_match_all("/'created_by'\s*=>\s*0\b/", $content);
$exam2 = preg_match_all("/'exam_id'\s*=>\s*2\b/", $content);
echo "Remaining topic_id=0: $topic0\n";
echo "Remaining created_by=0: $created0\n";
echo "Remaining exam_id=2: $exam2\n";
