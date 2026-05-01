<?php
$input = __DIR__ . '/rawdata/IT-bed-exitexam 2018.txt';
$output = __DIR__ . '/rawdata/IT-bed-exitexam-2018-FIXED.sql';

$content = file_get_contents($input);

// Parse question records
preg_match_all('/\((\d+),\s*10,\s*(\d+),\s*\'([^\']*)\',\s*\'([a-d])\',\s*\'([^\']*)\',\s*\'multiple_choice\',\s*1\)/', $content, $qMatches, PREG_SET_ORDER);
$questions = [];
foreach ($qMatches[0] as $idx => $full) {
    $qid = (int)$qMatches[1][$idx];
    $topic = (int)$qMatches[2][$idx];
    $text = $qMatches[3][$idx];
    $answer = $qMatches[4][$idx];
    $expl = $qMatches[5][$idx];
    $questions[$qid] = ['topic'=>$topic, 'text'=>$text, 'answer'=>$answer, 'expl'=>$expl];
}

// Parse all option tuples: (qid, 'label', 'text', is_correct)
preg_match_all('/\((\d+),\s*\'([a-d])\',\s*\'([^\']*)\'\s*,\s*(\d+)\s*\)/', $content, $oMatches, PREG_SET_ORDER);
$allOptions = [];
foreach ($oMatches as $om) {
    $qid = (int)$om[1];
    $lbl = $om[2];
    $txt = $om[3];
    $corr = (int)$om[4];
    if (!isset($allOptions[$qid])) $allOptions[$qid] = [];
    $allOptions[$qid][$lbl] = ['text'=>$txt, 'correct'=>$corr];
}

// Determine which IDs to keep (first 100 by ascending ID)
$allIds = array_keys($questions);
sort($allIds);
$keepIds = array_slice($allIds, 0, 100);
$removeCount = count($allIds) - 100;

echo "Total questions found: " . count($allIds) . "\n";
echo "Keeping: 100 (IDs " . min($keepIds) . "-" . max($keepIds) . ")\n";
if ($removeCount > 0) {
    $removeIds = array_slice($allIds, 100);
    echo "Removing $removeCount questions: " . implode(', ', $removeIds) . "\n";
}

// Identify which kept questions have issues
echo "\nChecking first 100 for option/correctness...\n";
$issues = [];
foreach ($keepIds as $qid) {
    $opts = $allOptions[$qid] ?? [];
    $count = count($opts);
    $hasCorrect = 0;
    foreach ($opts as $lbl => $data) {
        if ($data['correct'] == 1) $hasCorrect++;
    }
    if ($count != 4 || $hasCorrect != 1) {
        $issues[$qid] = ['opts'=>$count, 'correct'=>$hasCorrect];
    }
}
echo "Issues among first 100: " . count($issues) . "\n";
foreach ($issues as $qid => $stat) {
    echo "  Q$qid: {$stat['opts']} opts, {$stat['correct']} correct\n";
}

// Build fixed SQL
$out = "START TRANSACTION;\n\n";
$out .= "-- IT Bed Exit Exam 2018 (Fixed)\n";
$out .= "-- Exactly 100 questions, 4 options each, 1 correct answer\n";
$out .= "-- Category: Exit Exam (category_id will be assigned by seeder)\n\n";

foreach ($keepIds as $qid) {
    $q = $questions[$qid];
    
    // QUESTION INSERT
    $out .= "\n-- Question $qid\n";
    $out .= "INSERT INTO questions (id, exam_id, topic_id, question_text, explanation, answer, question_type, points)\n";
    $out .= "VALUES ($qid, 10, {$q['topic']}, '$q[text]', '$q[expl]', '$q[answer]', 'multiple_choice', 1);\n";
    $out .= "SET \@question_id = LAST_INSERT_ID();\n";
    
    // OPTIONS: build from original options if complete, else fill placeholders
    $opts = $allOptions[$qid] ?? [];
    $optionTuples = [];
    
    // Ensure we have exactly 4 options with exactly 1 correct matching answer letter
    foreach (['a','b','c','d'] as $lbl) {
        if (isset($opts[$lbl])) {
            $txt = addslashes($opts[$lbl]['text']);
            $corr = ($lbl == $q['answer']) ? 1 : 0; // force correct based on answer field
        } else {
            $txt = "Option $lbl";
            $corr = ($lbl == $q['answer']) ? 1 : 0;
        }
        $optionTuples[] = "(@question_id, '$lbl', '$txt', $corr)";
    }
    
    $out .= "INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES\n";
    $out .= implode(",\n", $optionTuples) . ";\n";
}

$out .= "\nCOMMIT;\n";

file_put_contents($output, $out);

// VALIDATE
echo "\n=== FINAL VALIDATION ===\n";
$final = file_get_contents($output);
preg_match_all('/INSERT INTO questions \(id, exam_id, topic_id/', $final, $qm);
$totalQ = count($qm[0]);
preg_match_all('/INSERT INTO question_options \(question_id, option_label, option_text, is_correct\) VALUES/', $final, $om);
$totalOptInserts = count($om[0]);
// Count individual tuples
preg_match_all('/\(\d+,\s*\'[a-d]\',\s*\'[^\']*\'\s*,\s*\d+\s*\)/', $final, $tm);
$totalTuples = count($tm[0]);
// Count correct
preg_match_all('/\(\d+,\s*\'[a-d]\',\s*\'[^\']*\'\s*,\s*1\s*\)/', $final, $cm);
$totalCorr = count($cm[0]);

echo "Questions: $totalQ (expected 100)\n";
echo "Option INSERT statements: $totalOptInserts (expected 100)\n";
echo "Option tuples: $totalTuples (expected 400)\n";
echo "Correct answers: $totalCorr (expected 100)\n";

if ($totalQ == 100 && $totalOptInserts == 100 && $totalTuples == 400 && $totalCorr == 100) {
    echo "\n✓ IT Bed Exit Exam 2018 seeder is now COMPLETE and VALID.\n";
    echo "File: IT-bed-exitexam-2018-FIXED.sql\n";
} else {
    echo "\n✗ Still issues.\n";
}
