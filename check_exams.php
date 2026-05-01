<?php
$examFile = __DIR__ . '/database/seeders/Refactored/ExamsSeeder.php';
$content = file_get_contents($examFile);

preg_match_all("/'id' => (\d+)/", $content, $matches);
$ids = array_unique($matches[1]);
sort($ids);
echo "Exams seeded: " . implode(', ', $ids) . "\n";
echo "Total exams: " . count($ids) . "\n";
echo "Max exam ID: " . max($ids) . "\n";
echo "Min exam ID: " . min($ids) . "\n";
echo "Missing IDs (gaps): " . implode(', ', array_diff(range(1, max($ids)), $ids)) . "\n";
