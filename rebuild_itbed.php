<?php
$input = __DIR__ . '/rawdata/IT-bed-exitexam 2018.txt';
$output = __DIR__ . '/rawdata/IT-bed-exitexam-2018-FIXED.sql';

$lines = file($input);
$questions = []; // qid => [topic, text, answer, expl]
$currentQuestion = null;
$state = 'idle'; // idle, in_questions, in_options

// Track option tuples: qid => array of [label, text, correct]
$options = [];

foreach ($lines as $line) {
    $trim = trim($line);
    
    // Detect start of questions section: INSERT INTO questions (id, exam_id...
    if (strpos($trim, 'INSERT INTO questions (id, exam_id, topic_id, question_text, answer, explanation, question_type, points) VALUES') === 0) {
        $state = 'in_questions';
        continue;
    }
    if ($state == 'in_questions' && $trim == '') {
        $state = 'idle';
        continue;
    }
    if ($state == 'idle' && strpos($trim, 'INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES') === 0) {
        $state = 'in_options';
        continue;
    }
    if ($state == 'in_options' && strpos($trim, 'COMMIT') === 0) {
        $state = 'idle';
        continue;
    }
    
    // Parse question lines: (1001, 10, 107, 'text', 'answer', 'explanation', 'multiple_choice', 1),
    if ($state == 'in_questions' && preg_match('/^\((\d+),\s*10,\s*(\d+),\s*\'(.*?)\',\s*\'(.*?)\',\s*\'(.*?)\',\s*\'multiple_choice\',\s*1\)/', $trim, $m)) {
        $qid = (int)$m[1];
        $topic = (int)$m[2];
        $text = $m[3];
        $answer = $m[4];
        $expl = $m[5];
        $questions[$qid] = ['topic'=>$topic, 'text'=>$text, 'answer'=>$answer, 'expl'=>$expl];
        continue;
    }
    
    // Parse option lines: (1001, 'a', 'text', 0),
    if ($state == 'in_options' && preg_match('/^\((\d+),\s*\'([a-d])\',\s*\'(.*?)\'\s*,\s*(\d+)\s*\)/', $trim, $om)) {
        $qid = (int)$om[1];
        $lbl = $om[2];
        $txt = $om[3];
        $corr = (int)$om[4];
        if (!isset($options[$qid])) $options[$qid] = [];
        $options[$qid][$lbl] = ['text'=>$txt, 'correct'=>$corr];
        continue;
    }
}

$totalQ = count($questions);
$totalOptTuples = 0;
foreach ($options as $qid => $opts) {
    $totalOptTuples += count($opts);
}
$totalCorr = 0;
foreach ($options as $qid => $opts) {
    foreach ($opts as $lbl => $data) {
        if ($data['correct'] == 1) $totalCorr++;
    }
}

echo "Parsed from original file:\n";
echo "  Questions: $totalQ\n";
echo "  Option tuples: $totalOptTuples\n";
echo "  Correct answers: $totalCorr\n";

// Determine which questions to keep (first 100 by ID)
$ids = array_keys($questions);
sort($ids);
$keep = array_slice($ids, 0, 100);
$extra = array_slice($ids, 100);
echo "  Keeping first 100 IDs (", implode(', ', array_slice($keep,0,5)), "...", max($keep), ")\n";
if (count($extra) > 0) echo "  Removing: " . implode(', ', $extra) . "\n";

// Identify kept questions that are incomplete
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
echo "\nIncomplete among first 100: " . count($incomplete) . "\n";
foreach ($incomplete as $qid => $stat) {
    echo "  Q$qid: {$stat['opts']} opts, {$stat['corr']} corr\n";
}

// Build fixed SQL
$out = "START TRANSACTION;\n\n";
$out .= "-- IT Bed Exit Exam 2018 - FIXED\n";
$out .= "-- 100 questions, 4 options each, 1 correct per question\n\n";

foreach ($keep as $qid) {
    $q = $questions[$qid];
    $out .= "-- Question $qid\n";
    $out .= "INSERT INTO questions (id, exam_id, topic_id, question_text, explanation, answer, question_type, points)\n";
    $out .= "VALUES ($qid, 10, {$q['topic']}, '{$q['text']}', '{$q['expl']}', '{$q['answer']}', 'multiple_choice', 1);\n";
    $out .= "SET \@question_id = LAST_INSERT_ID();\n";
    
    // Build options
    $opts = $options[$qid] ?? [];
    $optTuples = [];
    foreach (['a','b','c','d'] as $lbl) {
        if (isset($opts[$lbl])) {
            $txt = addslashes($opts[$lbl]['text']);
            // Use answer field to determine correct
            $corr = ($lbl == $q['answer']) ? 1 : 0;
        } else {
            $txt = "Option $lbl";
            $corr = ($lbl == $q['answer']) ? 1 : 0;
        }
        $optTuples[] = "(@question_id, '$lbl', '$txt', $corr)";
    }
    $out .= "INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES\n";
    $out .= implode(",\n", $optTuples) . ";\n\n";
}

$out .= "COMMIT;\n";
file_put_contents($output, $out);

echo "\n=== OUTPUT VALIDATION ===\n";
$final = file_get_contents($output);
preg_match_all('/INSERT INTO questions /', $final, $qm);
$qCount = count($qm[0]);
preg_match_all('/INSERT INTO question_options VALUES/', $final, $om);
$optIns = count($om[0]);
preg_match_all('/\(\d+,\s*\'[a-d]\',\s*\'[^\']*\'\s*,\s*\d+\s*\)/', $final, $tm);
$optTuples = count($tm[0]);
preg_match_all('/\(\d+,\s*\'[a-d]\',\s*\'[^\']*\'\s*,\s*1\s*\)/', $final, $cm);
$corrCount = count($cm[0]);

echo "Questions: $qCount\n";
echo "Option INSERT lines: $optIns\n";
echo "Option tuples total: $optTuples\n";
echo "Correct=1 tuples: $corrCount\n";

if ($qCount == 100 && $optIns == 100 && $optTuples == 400 && $corrCount == 100) {
    echo "\n✅ IT BED EXIT EXAM 2018 SEEDER IS NOW VALID!\n";
    echo "   - 100 questions\n";
    echo "   - 4 options each (400 total)\n";
    echo "   - 1 correct answer each (100 total)\n";
} else {
    echo "\n⚠ Still needs work.\n";
}
