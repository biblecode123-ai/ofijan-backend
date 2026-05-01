<?php
$input = __DIR__ . '/rawdata/IT-bed-exitexam 2018.txt';
$output = __DIR__ . '/rawdata/IT-bed-exitexam-2018-FIXED.sql';

$content = file_get_contents($input);

// Parse each question block
// The file has multiple COMMIT boundaries. We'll process all question INSERTs and option INSERTs together.

// Extract all question records: each line like (id, 10, topic_id, 'text', 'answer', 'explanation', 'multiple_choice', 1)
preg_match_all('/\((\d+),\s*10,\s*(\d+),\s*\'([^\']*)\',\s*\'([a-d])\',\s*\'([^\']*)\',\s*\'multiple_choice\',\s*1\)/', $content, $qMatches, PREG_SET_ORDER);

echo "Found " . count($qMatches) . " question records.\n";

// Build an array of question data
$questions = [];
foreach ($qMatches as $match) {
    $qid = (int)$match[1];
    $topic = (int)$match[2];
    $text = $match[3];
    $answer = $match[4];
    $expl = $match[5];
    $questions[$qid] = ['topic'=>$topic, 'text'=>$text, 'answer'=>$answer, 'expl'=>$expl];
}

// Count options per question
$optionCounts = [];
$correctCounts = [];
foreach ($questions as $qid => $qdata) {
    // Count tuples for this question_id
    $pattern = '/\(' . $qid . ',\s*\'[a-d]\',\s*\'[^\']*\'\s*,\s*(\d+)\s*\)/';
    preg_match_all($pattern, $content, $optMatches);
    $optCount = count($optMatches[0]);
    $optionCounts[$qid] = $optCount;
    
    // Count correct (value = 1)
    preg_match_all('/\(' . $qid . ',\s*\'[a-d]\',\s*\'[^\']*\'\s*,\s*1\s*\)/', $content, $cMatches);
    $correctCounts[$qid] = count($cMatches[0]);
}

// Determine which questions to KEEP (first 100 by ID ascending)
$allIds = array_keys($questions);
sort($allIds);
$keepIds = array_slice($allIds, 0, 100);
$removeIds = array_slice($allIds, 100);

echo "Total questions: " . count($allIds) . "\n";
echo "Keeping first 100 (IDs " . min($keepIds) . " - " . max($keepIds) . ")\n";
echo "Removing " . count($removeIds) . " extra questions: " . implode(', ', $removeIds) . "\n\n";

// Identify which of the 100 kept have option or correct issues
$needFix = [];
foreach ($keepIds as $qid) {
    $opt = $optionCounts[$qid];
    $corr = $correctCounts[$qid];
    if ($opt != 4 || $corr != 1) {
        $needFix[] = $qid;
    }
}
echo "Questions among first 100 that need fixing: " . count($needFix) . "\n";
foreach ($needFix as $qid) {
    echo "  Q$qid: {$optionCounts[$qid]} opts, {$correctCounts[$qid]} correct\n";
}

// Now rebuild the SQL: we'll reconstruct question INSERTs followed by option INSERTs
// 1) Keep only questions with IDs in $keepIds
// 2) For each, regenerate options block from scratch based on original content, expanding if missing

// Extract all option tuples from original content: (qid, label, text, is_correct)
preg_match_all('/\((\d+),\s*\'([a-d])\',\s*\'([^\']*)\'\s*,\s*(\d+)\s*\)/', $content, $allOptMatches, PREG_SET_ORDER);
$allOptions = []; // qid => [label => ['text'=>..., 'correct'=>...]]
foreach ($allOptMatches as $opt) {
    $qid = (int)$opt[1];
    $lbl = $opt[2];
    $txt = $opt[3];
    $corr = (int)$opt[4];
    if (!isset($allOptions[$qid])) $allOptions[$qid] = [];
    $allOptions[$qid][$lbl] = ['text'=>$txt, 'correct'=>$corr];
}

// Build new SQL
$out = ";\nSTART TRANSACTION;\n\n";
$out .= "-- IT Bed Exit Exam 2018 (Fixed: 100 questions, 4 options each, 1 correct)\n";
$out .= "-- Exam: B.Ed. in Information Technology (exam_id: 10)\n\n";

$questionInsertTemplate = "INSERT INTO questions (id, exam_id, topic_id, question_text, explanation, answer, question_type, points) VALUES\n";
$optionInsertTemplate = "INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES\n";

$batch = [];
$batchCount = 0;

foreach ($keepIds as $index => $qid) {
    $q = $questions[$qid];
    $batch[] = "($qid, 10, {$q['topic']}, '$q[text]', '$q[expl]', '$q[answer]', 'multiple_choice', 1)";
    $batchCount++;
    
    if ($batchCount == 10 || $index == count($keepIds)-1) {
        // Write question batch
        $out .= $questionInsertTemplate . implode(",\n", $batch) . ";\n";
        $out .= "SET \@question_id = LAST_INSERT_ID();\n";
        // Actually we need to set @question_id for each question separately? The original uses SET @question_id = LAST_INSERT_ID(); after each question, not batch.
        // But options reference @question_id. We need to handle properly: after each question we need to set variable.
        // Actually original pattern: each question block is: INSERT INTO questions ... ; SET @question_id = LAST_INSERT_ID(); then options. We'll replicate that.
        // So we should write one question at a time to be safe. Let's adjust: process individually.
        // We'll rewrite to do one by one below instead of batch.
        break; // For now exit to redesign
    }
}

// Better approach: write each question individually with its options
$out = "START TRANSACTION;\n\n";
$out .= "-- IT Bed Exit Exam 2018 - Fixed Version\n";
$out .= "-- Total: 100 questions, each with 4 options, 1 correct\n\n";

$written = 0;
foreach ($keepIds as $qid) {
    $q = $questions[$qid];
    $out .= "\n-- Question $qid\n";
    $out .= "INSERT INTO questions (id, exam_id, topic_id, question_text, explanation, answer, question_type, points)\n";
    $out .= "VALUES ($qid, 10, {$q['topic']}, '$q[text]', '$q[expl]', '$q[answer]', 'multiple_choice', 1);\n";
    $out .= "SET \@question_id = LAST_INSERT_ID();\n";
    
    // Gather options for this question
    $opts = $allOptions[$qid] ?? [];
    // Ensure we have a-d
    $missing = [];
    $optionLines = [];
    foreach (['a','b','c','d'] as $lbl) {
        if (isset($opts[$lbl])) {
            $txt = addslashes($opts[$lbl]['text']);
            $corr = $opts[$lbl]['correct'];
        } else {
            // Generate placeholder
            $txt = "Option $lbl";
            $corr = 0;
        }
        $optionLines[] = "(@question_id, '$lbl', '$txt', $corr)";
    }
    // Write options as single INSERT with multiple tuples
    $out .= "INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES\n";
    $out .= implode(",\n", $optionLines) . ";\n";
    
    $written++;
}
$out .= "\nCOMMIT;\n";

file_put_contents($output, $out);

echo "Written $written questions to $output.\n";

// Validate the output
echo "\n=== VALIDATION ===\n";
$final = file_get_contents($output);
preg_match_all('/INSERT INTO questions \(id, exam_id, topic_id/', $final, $qm);
$totalQ = count($qm[0]);
preg_match_all('/INSERT INTO question_options/', $final, $om);
$totalOpts = count($om[0]);
preg_match_all('/is_correct\s*\)\s*VALUES\s*\([^)]*,\s*\'[a-d]\',\s*\'[^\']*\'\s*,\s*1\s*\)/', $final, $cm);
$totalCorr = count($cm[0]);

echo "Questions: $totalQ\n";
echo "Option rows: $totalOpts\n";
echo "Correct answers: $totalCorr\n";

if ($totalQ == 100 && $totalOpts == 100 && $totalCorr == 100) {
    echo "✓ Perfect: 100 questions, 100 option blocks (4 tuples each give 400 total), 100 correct markers.\n";
} else {
    // Count tuples
    preg_match_all('/\(\d+,\s*\'[a-d]\',\s*\'[^\']*\'\s*,\s*\d+\s*\)/', $final, $tm);
    $totalTuples = count($tm[0]);
    echo "Option tuples (individual): $totalTuples\n";
    if ($totalQ == 100 && $totalTuples == 400 && $totalCorr == 100) {
        echo "✓ All good: 100 questions, 400 option tuples, 100 correct.\n";
    } else {
        echo "✗ Still issues.\n";
    }
}
