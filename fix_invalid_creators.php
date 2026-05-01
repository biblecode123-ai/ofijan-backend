<?php
$questionsFile = __DIR__ . '/database/seeders/Refactored/QuestionsSeeder.php';
$content = file_get_contents($questionsFile);

$invalidIds = [3097, 3749, 4022, 4437, 20314, 21456, 21565, 22764, 26296];
$replacements = 0;
foreach ($invalidIds as $invalidId) {
    $pattern = "/'created_by'\s*=>\s*$invalidId\b/";
    $count = preg_match_all($pattern, $content);
    if ($count > 0) {
        echo "Found $count occurrences of created_by => $invalidId\n";
        $content = preg_replace($pattern, "'created_by' => 16", $content);
        $replacements += $count;
    }
}

file_put_contents($questionsFile, $content);
echo "Made $replacements replacements for invalid creator IDs.\n";

// Verify
foreach ($invalidIds as $invalidId) {
    $pattern = "/'created_by'\s*=>\s*$invalidId\b/";
    $count = preg_match_all($pattern, $content);
    echo "  Remaining $invalidId: $count\n";
}
