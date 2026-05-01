<?php
$file = __DIR__ . '/rawdata/marketing_exam_seeder_FIXED.sql';
$content = file_get_contents($file);

preg_match_all('/-- Question (\d+)/', $content, $qm);
$ids = array_map('intval', $qm[1]);
$unique = array_unique($ids);
sort($unique);
echo "Total comments with question numbers: " . count($unique) . "\n";
echo "IDs found: " . implode(', ', $unique) . "\n";
$missing = array_diff(range(1,100), $unique);
$extra = array_diff($unique, range(1,100));
if ($missing) echo "Missing: " . implode(', ', $missing) . "\n";
if ($extra) echo "Extra: " . implode(', ', $extra) . "\n";

// Also count INSERT INTO questions blocks to cross-check
$blocks = preg_split('/(?=INSERT INTO questions)/', $content);
$blockCount = 0;
foreach ($blocks as $b) {
    if (strpos($b, 'INSERT INTO questions') !== false) $blockCount++;
}
echo "INSERT INTO questions blocks: $blockCount\n";
