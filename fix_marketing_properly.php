<?php
$baseDir = __DIR__;
$input = "$baseDir/rawdata/marketing_exam_seeder.sql";
$output = "$baseDir/rawdata/marketing_exam_seeder_FIXED.sql";

$content = file_get_contents($input);
$blocks = preg_split('/(?=INSERT INTO questions)/', $content);

$out = '';
$totalQuestions = 0;
$fixedCount = 0;

foreach ($blocks as $block) {
    if (strpos($block, 'INSERT INTO questions') === false) {
        $out .= $block;
        continue;
    }
    
    $totalQuestions++;
    
    // Extract core question fields
    if (!preg_match("/VALUES\s*\([^)]*?,\s*'([^']*)'\s*,\s*'/", $block, $qm)) {
        $out .= $block; continue;
    }
    $qtext = addslashes($qm[1]);
    
    if (!preg_match("/'$qm[1]'\s*,\s*'([^']*)'\s*,\s*'/", $block, $exm)) {
        $out .= $block; continue;
    }
    $expl = addslashes($exm[1]);
    
    if (!preg_match("/'$exm[1]'\s*,\s*'([a-d])'\s*,/", $block, $am)) {
        $out .= $block; continue;
    }
    $answer = $am[1];
    
    // Extract topic
    if (!preg_match("/topic_name\s*=\s*'([^']+)'/", $block, $tm)) {
        $topic = 'General Marketing';
    } else {
        $topic = addslashes($tm[1]);
    }
    
    // Get remaining fields from the original question line
    if (preg_match("/'$answer'\s*,\s*'([^']*)'\s*,\s*(\d+)\s*,\s*(\d+)\s*,\s*1\s*,\s*NOW\(\)\s*,\s*NOW\(\)/", $block, $rest)) {
        $qtype = $rest[1];
        $approved = $rest[2];
        $points = $rest[3];
    } else {
        $qtype = 'multiple_choice';
        $approved = 1;
        $points = 1;
    }
    
    // Find option INSERT lines
    preg_match_all('/INSERT INTO question_options\s*\([^)]+\)\s*VALUES\s*\([^)]+\)/i', $block, $optMatches);
    $optLines = $optMatches[0];
    
    // Process options
    $optionData = []; // label => ['text'=>..., 'correct'=>0/1]
    
    if (count($optLines) >= 4) {
        // Properly formatted: extract each option's label, text, correct
        foreach ($optLines as $line) {
            if (preg_match("/VALUES\s*\([^)]*,\s*'([a-d])'\s*,\s*'([^']*)'\s*,\s*(\d+)\s*\)/", $line, $om)) {
                $optionData[$om[1]] = ['text' => addslashes($om[2]), 'correct' => (int)$om[3]];
            } elseif (preg_match("/VALUES\s*\([^)]*,\s*'([a-d])'\s*,\s*\"([^\"]*)\"\s*,\s*(\d+)\s*\)/", $line, $om2)) {
                // double-quoted option text
                $optionData[$om2[1]] = ['text' => addslashes($om2[2]), 'correct' => (int)$om2[3]];
            }
        }
    } elseif (count($optLines) == 1) {
        // Malformed: all options in one row's option_text
        $line = $optLines[0];
        if (preg_match("/VALUES\s*\([^)]*,\s*'([a-d])'\s*,\s*'([^']*)'\s*,\s*\d+\s*\)/", $line, $om)) {
            $combined = $om[2];
            // Split combined text into 4 parts using regex for letter markers
            // Pattern: "a. Text b. Text c. Text d. Text" or "a Text b Text c Text d Text"
            // Insert delimiter before each letter a-d that appears as separate word
            $marked = preg_replace('/(?<![a-zA-Z])([a-d])\.?/', '|$1', $combined);
            $parts = explode('|', $marked);
            $parts = array_filter(array_map('trim', $parts), fn($x)=>$x!=='');
            
            if (count($parts) >= 4) {
                $labels = ['a','b','c','d'];
                for ($i=0; $i<4; $i++) {
                    $text = addslashes(trim($parts[$i]));
                    // Remove leading label letter if still present
                    $text = preg_replace('/^[a-d]\.?\s*/', '', $text);
                    $optionData[$labels[$i]] = ['text' => $text, 'correct' => ($labels[$i] == $answer) ? 1 : 0];
                }
            } else {
                // Fallback: mark all as missing
                $optionData['a'] = ['text'=> addslashes($combined), 'correct'=> ($answer=='a')?1:0];
            }
        }
    } else {
        // No option lines? skip
    }
    
    // Build new question block
    $newBlock = "INSERT INTO questions (exam_id, topic_id, question_text, explanation, answer, question_type, approved, points, created_by, created_at, updated_at)\n";
    $newBlock .= "VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name = '$topic' LIMIT 1), '$qtext', '$expl', '$answer', '$qtype', $approved, $points, 1, NOW(), NOW());\n";
    $newBlock .= "SET @question_id = LAST_INSERT_ID();\n";
    
    // Write 4 option rows
    foreach (['a','b','c','d'] as $lbl) {
        if (!isset($optionData[$lbl])) {
            // Create placeholder
            $newBlock .= "INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES (@question_id, '$lbl', 'Option $lbl', 0);\n";
        } else {
            $txt = $optionData[$lbl]['text'];
            $corr = $optionData[$lbl]['correct'];
            $newBlock .= "INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES (@question_id, '$lbl', '$txt', $corr);\n";
        }
    }
    
    $out .= $newBlock . "\n";
    if (count($optLines) == 1) $fixedCount++;
}

file_put_contents($output, $out);

echo "Finished processing $totalQuestions questions.\n";
echo "Fixed (expanded from single-line) questions: $fixedCount\n";
echo "Output: $output\n";

// Now validate the output
echo "\n=== VALIDATING FIXED FILE ===\n";
preg_match_all('/INSERT INTO questions/', $out, $qm2);
$qc = count($qm2[0]);
preg_match_all('/INSERT INTO question_options/', $out, $om2);
$oc = count($om2[0]);
preg_match_all("/is_correct\s*=>\s*1/is", $out, $cm2); // careful: format is VALUES, not =>
// Better: count correct with is_correct = 1
preg_match_all('/is_correct\)\s*VALUES\s*\([^)]*,\s*\'[a-d]\'\s*,\s*\'[^\']*\'\s*,\s*1\s*\)/', $out, $cm3);
$cc = count($cm3[0]);

echo "Questions: $qc\n";
echo "Option rows: $oc\n";
echo "Correct=1 rows: $cc\n";
if ($qc == 100 && $oc == 400 && $cc == 100) {
    echo "✓ Fixed file looks perfect! Ready to replace original.\n";
} else {
    echo "✗ Still issues detected.\n";
}
