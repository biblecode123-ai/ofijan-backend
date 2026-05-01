<?php
$baseDir = __DIR__ . '/rawdata';
$files = [
    'management_exam_seeder.sql',
    'management_batch2.sql',
    'management_batch3.sql',
    'management_batch4.sql',
    'management_batch5.sql',
    'management_batch6.sql',
    'management_batch7.sql',
    'management_batch8.sql',
    'management_batch9.sql',
    'management_batch10.sql'
];

echo "=== MANAGEMENT TOPIC COVERAGE ===\n\n";

$topicUsage = [];
$topicDefs = [];

foreach ($files as $file) {
    $path = "$baseDir/$file";
    $content = file_get_contents($path);
    
    // Track topic definitions
    if (preg_match_all("/INSERT INTO topics.*?VALUES\s*\([^)]+\)/s", $content, $matches)) {
        foreach ($matches[0] as $m) {
            if (preg_match("/'([^']+)'\s*,\s*NOW/", $m, $t)) {
                $topicDefs[$t[1]] = $file;
            }
        }
    }
    
    // Track topic usage per question
    $blocks = preg_split('/(?=-- Question )/', $content);
    foreach ($blocks as $block) {
        if (strpos($block, 'INSERT INTO questions') === false) continue;
        if (!preg_match("/topic_name='([^']+)'/", $block, $tm)) continue;
        $topic = $tm[1];
        if (!isset($topicUsage[$topic])) $topicUsage[$topic] = 0;
        $topicUsage[$topic]++;
    }
}

echo "=== TOPIC DEFINITIONS (where topics are inserted) ===\n";
foreach ($topicDefs as $topic => $file) {
    echo "  $topic defined in $file\n";
}

echo "\n=== TOPIC USAGE ACROSS QUESTIONS ===\n";
foreach ($topicUsage as $topic => $count) {
    echo "  $topic: $count questions\n";
}

$total = array_sum($topicUsage);
echo "\nTotal accounted questions: $total\n";
