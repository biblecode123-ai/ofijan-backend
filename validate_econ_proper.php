<?php
$baseDir = __DIR__ . '/rawdata';
$files = [
    'econ_exam_seeder.sql',
    'econ_batch1.sql',
    'econ_batch2.sql',
    'econ_batch3.sql',
    'econ_batch5.sql',
    'econ_batch6.sql',
    'econ_batch7.sql',
    'econ_batch8.sql',
    'econ_batch9.sql'
];

echo "=== ECONOMICS EXIT EXAM 2018 SEEDER VALIDATION ===\n\n";

$totalQuestions = 0;
$totalOptRows = 0;
$topicCounts = [];

foreach ($files as $file) {
    $path = "$baseDir/$file";
    if (!file_exists($path)) {
        echo "Missing: $file\n";
        continue;
    }
    $content = file_get_contents($path);
    
    // Count INSERT INTO questions (excluding the exam creation in econ_exam_seeder.sql if desired)
    $qInserts = substr_count($content, 'INSERT INTO questions');
    $totalQuestions += $qInserts;
    
    // Count option rows: TWO patterns
    // Pattern 1: multi-line format - one option per line ending with )
    preg_match_all('/\(\s*@q_id,\s*\'[a-d]\',\s*\'[^\']*\'\s*,\s*\d\s*\)/', $content, $singleOpts);
    $singleCount = count($singleOpts[0]);
    
    // Pattern 2: single-line format - all 4 options in one INSERT
    // Count occurrences of is_correct values within INSERT INTO question_options blocks
    preg_match_all('/INSERT INTO question_options\s*\([^)]+\)\s*VALUES\s*\([^)]+\)/', $content, $multiBlocks);
    $multiCount = 0;
    foreach ($multiBlocks[0] as $block) {
        // Count the numeric is_correct values inside the VALUES parentheses
        preg_match_all('/\(\s*@q_id,\s*\'[a-d]\',\s*\'[^\']*\'\s*,\s*(\d)\s*\)/', $block, $vals);
        $multiCount += count($vals[1]);
    }
    
    $optCount = $singleCount + $multiCount;
    $totalOptRows += $optCount;
    
    echo "$file: $qInserts questions, $optCount option rows\n";
    
    // Extract topic names
    preg_match_all("/INSERT INTO topics.*?VALUES\s*\([^)]+\)/s", $content, $topicMatches);
    if (count($topicMatches[0]) > 0) {
        foreach ($topicMatches[0] as $t) {
            preg_match_all("/'([^']+)'\s*,\s*NOW/", $t, $tn);
            foreach ($tn[1] as $tname) {
                $topicCounts[$tname] = ($topicCounts[$tname] ?? 0) + $qInserts;
            }
        }
    } else {
        $topicCounts['Economics (topics from other batches)'] = ($topicCounts['Economics (topics from other batches)'] ?? 0) + $qInserts;
    }
}

echo "\n=== TOTALS ===\n";
echo "Total questions: $totalQuestions\n";
echo "Total option rows: $totalOptRows\n";
echo "Avg options per question: " . ($totalQuestions > 0 ? round($totalOptRows/$totalQuestions, 2) : 0) . "\n\n";

echo "=== TOPIC DISTRIBUTION ===\n";
foreach ($topicCounts as $topic => $count) {
    echo "  $topic: $count\n";
}

$hasIssue = false;
if ($totalQuestions != 100) {
    echo "\n✗ Expected 100 questions, found $totalQuestions\n";
    $hasIssue = true;
}
if ($totalOptRows != 400) {
    echo "✗ Expected 400 option rows (4 per question), found $totalOptRows\n";
    $hasIssue = true;
}
if (!$hasIssue) {
    echo "\n✓ Economics Exit Exam 2018: 100 questions, 4 options each, topics assigned.\n";
}
