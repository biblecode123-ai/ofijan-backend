<?php
$baseDir = __DIR__ . '/rawdata';
$files = [
    'econ_exam_seeder.sql',
    'econ_batch1.sql',
    'econ_batch2.sql',
    'econ_batch3.sql',
    'econ_batch4.sql',
    'econ_batch5.sql',
    'econ_batch6.sql',
    'econ_batch7.sql',
    'econ_batch8.sql',
    'econ_batch9.sql'
];

echo "=== ECONOMICS EXIT EXAM 2018 VALIDATION ===\n\n";

$totalQuestions = 0;
$totalOptionTuples = 0;
$details = [];

foreach ($files as $file) {
    $path = "$baseDir/$file";
    $content = file_get_contents($path);
    
    // Count INSERT INTO questions occurrences
    $qCount = substr_count($content, 'INSERT INTO questions');
    $totalQuestions += $qCount;
    
    // Count option tuples: each option row is like: (@q_id, 'x', 'text', N)
    // This pattern appears once per option regardless of single-line or multi-line format
    preg_match_all('/\(\s*@q_id,\s*\'[a-d]\',\s*\'[^\']*\'\s*,\s*\d+\s*\)/', $content, $tupleMatches);
    $optCount = count($tupleMatches[0]);
    $totalOptionTuples += $optCount;
    
    // Count correct answers
    preg_match_all('/\(\s*@q_id,\s*\'[a-d]\',\s*\'[^\']*\'\s*,\s*1\s*\)/', $content, $correctMatches);
    $correctCount = count($correctMatches[0]);
    
    $details[] = [
        'file' => $file,
        'questions' => $qCount,
        'options' => $optCount,
        'correct' => $correctCount
    ];
}

echo "=== PER-FILE BREAKDOWN ===\n";
foreach ($details as $d) {
    echo sprintf("%-30s: %2d questions, %3d options, %2d correct\n", 
        $d['file'], 
        $d['questions'], 
        $d['options'], 
        $d['correct']
    );
}

echo "\n=== TOTALS ===\n";
echo "Total questions: $totalQuestions\n";
echo "Total option tuples: $totalOptionTuples\n";
echo "Expected for 100 questions × 4 options: 400\n";
echo "Expected for 100 questions × 1 correct: 100\n\n";

if ($totalQuestions == 100 && $totalOptionTuples == 400) {
    echo "✓ Question count and option count look correct.\n";
    echo "Now checking that each question has exactly 4 options and 1 correct answer...\n\n";
    
    // Now do per-question analysis
    analyzePerQuestion($files);
} else {
    echo "✗ Mismatch detected.\n";
    if ($totalQuestions != 100) echo "  - Question count: expected 100, got $totalQuestions\n";
    if ($totalOptionTuples != 400) echo "  - Option count: expected 400, got $totalOptionTuples\n";
}

function analyzePerQuestion($files) {
    $baseDir = __DIR__ . '/rawdata';
    $questionStats = [];
    $qNum = 0;
    
    foreach ($files as $file) {
        $path = "$baseDir/$file";
        $content = file_get_contents($path);
        
        // Split into question blocks
        $blocks = preg_split('/(?=-- Question )/', $content);
        foreach ($blocks as $block) {
            if (strpos($block, 'INSERT INTO questions') === false) continue;
            
            // Extract question number if available
            if (preg_match('/-- Question (\d+)/', $block, $qm)) {
                $num = (int)$qm[1];
            } else {
                $qNum++;
                $num = $qNum;
            }
            
            // Count options for this question
            preg_match_all('/\(\s*@q_id,\s*\'[a-d]\',\s*\'[^\']*\'\s*,\s*\d+\s*\)/', $block, $opts);
            $optionCount = count($opts[0]);
            
            // Count correct
            preg_match_all('/\(\s*@q_id,\s*\'[a-d]\',\s*\'[^\']*\'\s*,\s*1\s*\)/', $block, $cOpts);
            $correctCount = count($cOpts[0]);
            
            $questionStats[$num] = ['options'=>$optionCount, 'correct'=>$correctCount, 'file'=>$file];
        }
    }
    
    ksort($questionStats);
    
    $issues = [];
    foreach ($questionStats as $num => $stat) {
        if ($stat['options'] != 4) $issues[] = "Q$num has {$stat['options']} options";
        if ($stat['correct'] != 1) $issues[] = "Q$num has {$stat['correct']} correct answers";
    }
    
    if (count($issues) == 0) {
        echo "✓ All 100 questions have exactly 4 options and 1 correct answer.\n";
    } else {
        echo "✗ Issues found:\n";
        foreach ($issues as $issue) {
            echo "  - $issue\n";
        }
    }
    
    // Print summary of all 100 for verification
    echo "\n=== ALL 100 QUESTIONS SUMMARY ===\n";
    foreach ($questionStats as $num => $stat) {
        $status = ($stat['options']==4 && $stat['correct']==1) ? 'OK' : 'BAD';
        echo sprintf("Q%3d: options=%d, correct=%d [%s]\n", $num, $stat['options'], $stat['correct'], $status);
    }
}
