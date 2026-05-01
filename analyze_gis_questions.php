<?php
$baseDir = __DIR__ . '/rawdata';
$files = [
    'gis_exam_seeder.sql',
    'gis_batch2.sql',
    'gis_batch4.sql',
    'gis_batch5.sql',
    'gis_batch6.sql',
    'gis_batch7.sql',
    'gis_batch8.sql',
    'gis_batch9.sql',
    'gis_batch10.sql',
    'gis_batch11.sql'
];

echo "=== QUESTION ID DISTRIBUTION ===\n\n";

$allQuestions = [];

foreach ($files as $file) {
    $path = "$baseDir/$file";
    $content = file_get_contents($path);
    
    preg_match_all('/-- Question (\d+)/', $content, $qm);
    $ids = array_map('intval', $qm[1]);
    if (count($ids) > 0) {
        $min = min($ids);
        $max = max($ids);
        echo "$file: Q$min - Q$max (" . count($ids) . " questions)\n";
        $allQuestions = array_merge($allQuestions, $ids);
    } else {
        echo "$file: (no questions)\n";
    }
}

sort($allQuestions);
$expected = range(1, 100);
$extra = array_diff($allQuestions, $expected);
$missing = array_diff($expected, $allQuestions);

echo "\n=== ANALYSIS ===\n";
echo "Total IDs found: " . count($allQuestions) . "\n";
echo "Unique IDs: " . count(array_unique($allQuestions)) . "\n";

if (count($extra) > 0) {
    echo "Extra question IDs beyond 100: " . implode(', ', $extra) . "\n";
}
if (count($missing) > 0) {
    echo "Missing question IDs (1–100): " . implode(', ', $missing) . "\n";
}
