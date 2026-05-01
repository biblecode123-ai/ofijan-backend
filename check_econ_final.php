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
$errors = [];
$topicCounts = [];

foreach ($files as $file) {
    $path = "$baseDir/$file";
    if (!file_exists($path)) {
        echo "File not found: $file\n";
        continue;
    }
    $content = file_get_contents($path);
    
    // Find all INSERT INTO questions blocks
    preg_match_all('/(?=INSERT INTO questions)/', $content, $dummy, PREG_OFFSET_CAPTURE);
    // Better: count INSERT INTO questions occurrences
    $questionInsertCount = substr_count($content, 'INSERT INTO questions');
    $totalQuestions += $questionInsertCount;
    
    // Count individual option rows by counting lines like:
    // ( @question_id, 'a', 'text', 0 )
    preg_match_all('/\(\s*@question_id,\s*\'[a-d]\',\s*\'[^\']*\'\s*,\s*\d\s*\)/', $content, $optMatches);
    $optCount = count($optMatches[0]);
    $totalOptRows += $optCount;
    
    // Try to extract topic information from the batch
    // Look for topic insertions
    preg_match_all("/INSERT INTO topics.*?VALUES\s*\([^)]+\)/s", $content, $topicMatches);
    foreach ($topicMatches[0] as $t) {
        if (preg_match("/'([^']+)'\s*,\s*NOW/", $t, $tn)) {
            $topic = $tn[1];
            $topicCounts[$topic] = ($topicCounts[$topic] ?? 0) + $questionInsertCount;
        }
    }
    
    // If no topics inserted in this batch, assume "Computer Science" is the topic for all questions in it
    if (count($topicMatches[0]) == 0) {
        $topicCounts['Economics (default)'] = ($topicCounts['Economics (default)'] ?? 0) + $questionInsertCount;
    }
}

echo "Total questions (INSERT INTO questions): $totalQuestions\n";
echo "Total option rows counted: $totalOptRows\n";
echo "Average options per question: " . ($totalQuestions > 0 ? round($totalOptRows/$totalQuestions, 2) : 0) . "\n\n";

echo "=== TOPIC DISTRIBUTION ===\n";
foreach ($topicCounts as $topic => $count) {
    echo "  $topic: $count questions (approx)\n";
}

if ($totalQuestions == 100 && $totalOptRows == 400) {
    echo "\n✓ Economics Exit Exam 2018 meets requirements:\n";
    echo "  - 100 total questions\n";
    echo "  - 4 options per question (400 total options)\n";
    echo "  - Assuming 1 correct per question (each option row has is_correct 0 or 1)\n";
} else {
    echo "\n✗ Issues detected:\n";
    if ($totalQuestions != 100) echo "  - Expected 100 questions, found $totalQuestions\n";
    if ($totalOptRows != 400) echo "  - Expected 400 options, found $totalOptRows\n";
}
