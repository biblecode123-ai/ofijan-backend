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

echo "=== ECONOMICS EXIT EXAM 2018 DETAILED VALIDATION ===\n\n";

$totalQuestions = 0;
$totalOptions = 0;
$questionDetails = [];

foreach ($files as $file) {
    $path = "$baseDir/$file";
    $content = file_get_contents($path);
    
    // Split by question blocks (each starts with -- Question N or INSERT INTO questions)
    $blocks = preg_split('/(?=-- Question |INSERT INTO questions)/', $content);
    
    foreach ($blocks as $block) {
        if (strpos($block, 'INSERT INTO questions') === false) continue;
        
        // Get question number for identification
        $qlabel = 'unknown';
        if (preg_match('/-- Question (\d+)/', $block, $qm)) {
            $qlabel = 'Q' . $qm[1];
        }
        
        // Count options: 
        // Option A: count "INSERT INTO question_options" lines (the whole statement)
        // But we need to count individual option tuples inside VALUES
        // Pattern: ( @q_id, 'a', 'text', 0 ) separated by commas before the closing );
        $optCount = 0;
        
        // Find all INSERT INTO question_options blocks
        preg_match_all('/INSERT INTO question_options\s*\([^)]+\)\s*VALUES\s*(\([^)]+\)\s*(?:,\s*\([^)]+\)\s*)*)/', $block, $valBlocks);
        foreach ($valBlocks[0] as $valBlock) {
            // Count individual tuples: each is ( @q_id, 'x', 'text', N )
            preg_match_all('/\(\s*@q_id,\s*\'[a-d]\',\s*\'[^\']*\'\s*,\s*\d\s*\)/', $valBlock, $tuples);
            $optCount += count($tuples[1]);
        }
        
        // Also count single-line format where each option is a separate INSERT (like CS format)
        if ($optCount == 0) {
            preg_match_all('/\(\s*@q_id,\s*\'[a-d]\',\s*\'[^\']*\'\s*,\s*\d\s*\)/', $block, $singleOpts);
            $optCount = count($singleOpts[0]);
        }
        
        // Count correct answers
        preg_match_all('/\(\s*@q_id,\s*\'[a-d]\',\s*\'[^\']*\'\s*,\s*1\s*\)/', $block, $correctOpts);
        $correctCount = count($correctOpts[0]);
        
        $totalQuestions++;
        $totalOptions += $optCount;
        $questionDetails[] = [
            'file' => basename($file),
            'label' => $qlabel,
            'options' => $optCount,
            'correct' => $correctCount
        ];
    }
}

echo "Total questions: $totalQuestions\n";
echo "Total options: $totalOptions\n";
echo "Avg per question: " . ($totalQuestions > 0 ? round($totalOptions/$totalQuestions, 2) : 0) . "\n\n";

$less4 = $more4 = $noCorrect = [];
foreach ($questionDetails as $i => $q) {
    if ($q['options'] != 4) {
        if ($q['options'] < 4) $less4[] = $i;
        else $more4[] = $i;
    }
    if ($q['correct'] != 1) $noCorrect[] = $i;
}

echo "=== ISSUES ===\n";
echo "Questions with exactly 4 options: " . (count($questionDetails) - count($less4) - count($more4)) . "\n";
echo "Questions with <4 options: " . count($less4) . "\n";
echo "Questions with >4 options: " . count($more4) . "\n";
echo "Questions with !=1 correct: " . count($noCorrect) . "\n\n";

if (count($less4) > 0) {
    echo "<4 options (first 10):\n";
    foreach (array_slice($less4, 0, 10) as $idx) {
        $q = $questionDetails[$idx];
        echo "  #$idx ({$q['file']} {$q['label']}): {$q['options']} opts, {$q['correct']} correct\n";
    }
}
if (count($more4) > 0) {
    echo "\n>4 options (first 10):\n";
    foreach (array_slice($more4, 0, 10) as $idx) {
        $q = $questionDetails[$idx];
        echo "  #$idx ({$q['file']} {$q['label']}): {$q['options']} opts, {$q['correct']} correct\n";
    }
}
if (count($noCorrect) > 0) {
    echo "\nWrong correct count (first 10):\n";
    foreach (array_slice($noCorrect, 0, 10) as $idx) {
        $q = $questionDetails[$idx];
        echo "  #$idx ({$q['file']} {$q['label']}): {$q['options']} opts, {$q['correct']} correct\n";
    }
}

if (count($less4)==0 && count($more4)==0 && count($noCorrect)==0 && $totalQuestions==100) {
    echo "\n✓ All checks passed.\n";
}
