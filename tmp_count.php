<?php
$c = file_get_contents(__DIR__ . '/generate_exam_seeders.php');
// Count lines matching "^<digits>. " within the heredoc region (lines 7..1078).
$lines = explode("\n", $c);
$nums = [];
for ($i = 6; $i <= 1077; $i++) { // 0-indexed lines 7..1078
    $line = $lines[$i] ?? '';
    if (preg_match('/^(\d+|-?\d+-\d+)?\s*(\d+)\.\s/', $line, $m)) {
        $nums[] = (int)$m[2] . " @line" . ($i + 1);
    }
}
echo "Total numbered question lines found in heredoc region: " . count($nums) . "\n";
$numsOnly = [];
foreach ($lines as $idx => $line) {
    if (preg_match('/^(\d+)\.\s/', $line, $m)) { $numsOnly[] = (int)$m[1]; }
}
sort($numsOnly);
echo "Distinct question numbers: " . count($numsOnly) . "\n";
echo "First: " . ($numsOnly[0] ?? 'n/a') . " Last: " . ($numsOnly ? end($numsOnly) : 'n/a') . "\n";
echo "Range max: " . (max($numsOnly ?: [0])) . "\n";
// Show any numbers > 100
$above100 = array_filter($numsOnly, fn($n) => $n > 100);
echo "Numbers > 100 count: " . count($above100) . " :: " . implode(',', $above100) . "\n";
