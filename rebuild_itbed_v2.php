<?php
$input = __DIR__ . '/rawdata/IT-bed-exitexam 2018.txt';
$output = __DIR__ . '/rawdata/IT-bed-exitexam-2018-FIXED.sql';

$lines = file($input);
$questions = [];   // qid => [topic, text, answer, expl]
$options = [];     // qid => [ ['label'=>a, 'text'=>..., 'correct'=>0/1], ... ]

$state = 'idle';   // idle, questions_block, options_block
$currentQuestionText = '';
$currentTopic = 0;
$currentAnswer = '';
$currentExpl = '';

foreach ($lines as $line) {
    $trim = trim($line);
    
    // Detect entering questions VALUES section
    if (strpos($trim, 'INSERT INTO questions (id, exam_id, topic_id, question_text, answer, explanation, question_type, points) VALUES') === 0) {
        $state = 'questions_block';
        continue;
    }
    if ($state == 'questions_block' && $trim == '') {
        $state = 'idle';
        continue;
    }
    // Detect entering options VALUES section
    if (strpos($trim, 'INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES') === 0) {
        $state = 'options_block';
        continue;
    }
    if ($state == 'options_block' && strpos($trim, 'COMMIT') === 0) {
        $state = 'idle';
        continue;
    }
    
    // Parse question lines: (1001, 10, 107, 'text', 'answer', 'expl', 'multiple_choice', 1),
    if ($state == 'questions_block' && preg_match('/^\((\d+),\s*10,\s*(\d+),\s*\'(.*?)\',\s*\'(.*?)\',\s*\'(.*?)\',\s*\'multiple_choice\',\s*1\)/', $trim, $m)) {
        $qid = (int)$m[1];
        $topic = (int)$m[2];
        $text = $m[3];
        $answer = $m[4];
        $expl = $m[5];
        $questions[$qid] = ['topic'=>$topic, 'text'=>$text, 'answer'=>$answer, 'expl'=>$expl];
        continue;
    }
    
    // Parse option tuples inside options_block. These may span multiple lines; accumulate until COMMIT
    if ($state == 'options_block') {
        // Each tuple pattern: (qid, 'label', 'text', value)
        if (preg_match_all('/\((\d+),\s*\'([a-d])\',\s*\'(.*?)\'\s*,\s*(\d+)\s*\)/', $trim, $tuples, PREG_SET_ORDER)) {
            foreach ($tuples as $t) {
                $qid = (int)$t[1];
                $lbl = $t[2];
                $txt = $t[3];
                $corr = (int)$t[4];
                if (!isset($options[$qid])) $options[$qid] = [];
                $options[$qid][$lbl] = ['text'=>$txt, 'correct'=>$corr];
            }
        }
        continue;
    }
}

echo "Parsed:\n";
echo "  Questions: " . count($questions) . "\n";
$optCount = 0;
$corrCount = 0;
foreach ($options as $qid => $opts) {
    $optCount += count($opts);
    foreach ($opts as $o) if ($o['correct']==1) $corrCount++;
}
echo "  Option tuples: $optCount\n";
echo "  Correct answers: $corrCount\n";

// Keep first 100 IDs
$ids = array_keys($questions);
sort($ids);
$keep = array_slice($ids, 0, 100);
$extra = array_slice($ids, 100);
echo "\nKeeping 100 questions (IDs " . min($keep) . " - " . max($keep) . ")\n";
if ($extra) echo "Removing: " . implode(', ', $extra) . "\n";

// Check completeness of kept questions
$incomplete = [];
foreach ($keep as $qid) {
    $cnt = count($options[$qid] ?? []);
    $myCorr = 0;
    foreach ($options[$qid] ?? [] as $lbl => $d) {
        if ($d['correct']==1) $myCorr++;
    }
    if ($cnt != 4 || $myCorr != 1) {
        $incomplete[$qid] = ['opts'=>$cnt, 'corr'=>$myCorr];
    }
}
echo "Incomplete among kept: " . count($incomplete) . "\n";
foreach ($incomplete as $qid => $stat) {
    echo "  Q$qid: {$stat['opts']} opts, {$stat['corr']} corr\n";
}

// Build fixed file
$out = "START TRANSACTION;\n\n";
$out .= "-- IT Bed Exit Exam 2018 - FIXED\n";
$out .= "-- 100 questions, 4 options each (400 total), 1 correct each\n";
$out .= "-- Category: Exit Exam (exam_id = 10)\n\n";

foreach ($keep as $qid) {
    $q = $questions[$qid];
    $out .= "-- Question $qid\n";
    $out .= "INSERT INTO questions (id, exam_id, topic_id, question_text, explanation, answer, question_type, points)\n";
    $out .= "VALUES ($qid, 10, {$q['topic']}, '{$q['text']}', '{$q['expl']}', '{$q['answer']}', 'multiple_choice', 1);\n";
    $out .= "SET \@question_id = LAST_INSERT_ID();\n";
    
    $opts = $options[$qid] ?? [];
    $tuples = [];
    foreach (['a','b','c','d'] as $lbl) {
        if (isset($opts[$lbl])) {
            $txt = addslashes($opts[$lbl]['text']);
            $corr = ($lbl == $q['answer']) ? 1 : 0;
        } else {
            $txt = "Option $lbl";
            $corr = ($lbl == $q['answer']) ? 1 : 0;
        }
        $tuples[] = "(@question_id, '$lbl', '$txt', $corr)";
    }
    $out .= "INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES\n";
    $out .= implode(",\n", $tuples) . ";\n\n";
}
$out .= "COMMIT;\n";

file_put_contents($output, $out);

echo "\n=== OUTPUT VALIDATION ===\n";
$final = file_get_contents($output);
// Count questions
preg_match_all('/INSERT INTO questions \(id, exam_id, topic_id, question_text, explanation, answer, question_type, points\) VALUES/', $final, $qm);
$qCount = count($m[0]);
// Count option INSERT lines
preg_match_all('/INSERT INTO question_options \(question_id, option_label, option_text, is_correct\) VALUES/', $final, $om);
$oCount = count($om[0]);
// Count individual option tuples
preg_match_all('/\(\d+,\s*\'[a-d]\',\s*\'[^\']*\'\s*,\s*\d+\s*\)/', $final, $tm);
$tCount = count($tm[0]);
// Count correct=1
preg_match_all('/\(\d+,\s*\'[a-d]\',\s*\'[^\']*\'\s*,\s*1\s*\)/', $final, $cm);
$cCount = count($cm[0]);

echo "Questions: " . count(preg_match_all('/INSERT INTO questions \(id, exam_id/', $final, $dummy)) . "\n";
echo "Option INSERT statements: $oCount\n";
echo "Option tuples: $tCount\n";
echo "Correct=1 tuples: $cCount\n";

if ($oCount == 100 && $tCount == 400 && $cCount == 100) {
    echo "\n✅ FIXED: 100 questions, 400 option tuples, 100 correct answers.\n";
} else {
    echo "\n❌ Still issues.\n";
}
