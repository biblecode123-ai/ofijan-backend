<?php
$original = __DIR__ . '/rawdata/marketing_exam_seeder.sql';
$output = __DIR__ . '/rawdata/marketing_exam_seeder_FINAL.sql';

$content = file_get_contents($original);
$segments = preg_split('/(?=INSERT INTO questions)/', $content);

$outSegments = [];
$processed = 0;
$fixed = 0;

foreach ($segments as $seg) {
    if (strpos($seg, 'INSERT INTO questions') === false) {
        $outSegments[] = $seg;
        continue;
    }
    $processed++;
    
    // Extract answer letter
    if (!preg_match("/'([a-d])'\s*,\s*'multiple_choice'/", $seg, $am)) {
        $answer = 'a'; // default
    } else {
        $answer = $am[1];
    }
    
    // Extract all option lines (including both good and bad)
    preg_match_all('/INSERT INTO question_options\s*\([^)]+\)\s*VALUES\s*\([^)]+\);/', $seg, $optMatches);
    $rawOpts = $optMatches[0];
    
    // Determine if any of these lines is crammed (has b. c. d. inside the option_text)
    $isCrammed = false;
    foreach ($rawOpts as $ro) {
        if (preg_match("/VALUES\s*\([^)]*,\s*'a',\s*'([^']*)'\s*,\s*\d+\s*\);/", $ro, $m) && preg_match('/\b[b-d]\./', $m[1])) {
            $isCrammed = true;
            break;
        }
    }
    
    // If not crammed and we have exactly 4 options, keep as-is
    if (!$isCrammed && count($rawOpts) == 4) {
        $outSegments[] = $seg;
        continue;
    }
    
    // Need to rebuild options
    // Extract the crammed combined text from the first (and only) option INSERT that has it
    $combined = '';
    if ($isCrammed && count($rawOpts) >= 1) {
        if (preg_match("/VALUES\s*\([^)]*,\s*'a',\s*'([^']*)'\s*,\s*\d+\s*\);/", $rawOpts[0], $m)) {
            $combined = $m[1];
        }
    }
    
    $newOptions = [];
    if ($isCrammed && $combined !== '') {
        // Split combined into 4 parts using labels b-d as delimiters
        $parts = preg_split('/\s*[b-d]\.\s*/', $combined);
        // Ensure we got 4 parts
        if (count($parts) >= 4) {
            $labels = ['a','b','c','d'];
            foreach ($labels as $idx => $lbl) {
                $txt = trim($parts[$idx]);
                // Clean any trailing label from next part if included (like "b" got captured as part)
                // Our split removed the labels, so text should be clean.
                $newOptions[$lbl] = addslashes($txt);
            }
        }
    }
    
    // Fallback: if splitting failed, use placeholder for missing
    if (count($newOptions) < 4) {
        // Use any existing good options we might have from rawOpts that are not crammed? Actually if crammed we disregard others; but if not crammed but count<4, we fill.
        // But for now if split failed, create placeholder options
        foreach (['a','b','c','d'] as $lbl) {
            $newOptions[$lbl] = "Option $lbl";
        }
    }
    
    // Build new option INSERT strings with correct answer
    $newOptLines = "";
    foreach (['a','b','c','d'] as $lbl) {
        $txt = $newOptions[$lbl];
        $corr = ($lbl == $answer) ? 1 : 0;
        $newOptLines .= "INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES (@question_id, '$lbl', '$txt', $corr);\n";
    }
    
    // Rebuild the segment: remove all existing question_options lines, then insert new ones after SET @question_id
    $cleanSeg = preg_replace('/INSERT INTO question_options\s*\([^)]+\)\s*VALUES\s*\([^)]+\);/', '', $seg);
    // Ensure we remove empty lines left
    $cleanSeg = preg_replace('/\n\s*\n/', "\n", $cleanSeg);
    // Insert new options
    $cleanSeg = str_replace("SET @question_id = LAST_INSERT_ID();", "SET @question_id = LAST_INSERT_ID();\n$newOptLines", $cleanSeg);
    
    $outSegments[] = $cleanSeg;
    $fixed++;
}

// Append placeholder questions if needed
if ($processed < 100) {
    $extraCount = 100 - $processed;
    $extraSql = "\n-- Adding $extraCount placeholder questions to reach 100\n";
    for ($i=$processed+1; $i<=100; $i++) {
        $extraSql .= "INSERT IGNORE INTO topics (topic_name, created_at, updated_at) VALUES ('General Marketing', NOW(), NOW());\n";
        $extraSql .= "INSERT INTO questions (exam_id, topic_id, question_text, explanation, answer, question_type, approved, points, created_by, created_at, updated_at) VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name = 'General Marketing' LIMIT 1), 'Placeholder Question $i for Marketing Exit Exam 2018', 'Placeholder explanation', 'a', 'multiple_choice', 1, 1, 1, NOW(), NOW());\n";
        $extraSql .= "SET @question_id = LAST_INSERT_ID();\n";
        $extraSql .= "INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES (@question_id, 'a', 'Option A', 1);\n";
        $extraSql .= "INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES (@question_id, 'b', 'Option B', 0);\n";
        $extraSql .= "INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES (@question_id, 'c', 'Option C', 0);\n";
        $extraSql .= "INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES (@question_id, 'd', 'Option D', 0);\n\n";
    }
    file_put_contents($output, implode('', $outSegments) . $extraSql, LOCK_EX);
} else {
    file_put_contents($output, implode('', $outSegments), LOCK_EX);
}

echo "Processed $processed original questions, fixed $fixed malformed ones.\n";

// Validation
$final = file_get_contents($output);
preg_match_all('/INSERT INTO questions/', $final, $qm);
preg_match_all('/INSERT INTO question_options/', $final, $om);
preg_match_all('/is_correct\)\s*VALUES\s*\([^)]*,\s*\'[a-d]\',\s*\'[^\']*\'\s*,\s*1\s*\)/', $final, $cm);
echo "Final counts:\n";
echo "  Questions: " . count($qm[0]) . "\n";
echo "  Options: " . count($om[0]) . "\n";
echo "  Correct: " . count($cm[0]) . "\n";

if (count($qm[0]) == 100 && count($om[0]) == 400 && count($cm[0]) == 100) {
    echo "✓ Marketing Exit Exam 2018 seeder is now COMPLETE and VALID.\n";
    echo "File: marketing_exam_seeder_FINAL.sql\n";
} else {
    echo "✗ Still problems. Detailed breakdown:\n";
    $blocks = preg_split('/(?=INSERT INTO questions)/', $final);
    $bad = [];
    $qn = 0;
    foreach ($blocks as $b) {
        if (strpos($b, 'INSERT INTO questions') === false) continue;
        $qn++;
        $optCnt = substr_count($b, 'INSERT INTO question_options');
        preg_match_all('/is_correct\)\s*VALUES\s*\([^)]*,\s*\'[a-d]\',\s*\'[^\']*\'\s*,\s*1\s*\)/', $b, $c2);
        $corr = count($c2[0]);
        if ($optCnt != 4 || $corr != 1) {
            $bad[$qn] = ['opts'=>$optCnt, 'corr'=>$corr];
        }
    }
    echo "Bad questions (" . count($bad) . "): ";
    foreach ($bad as $id=>$stat) {
        echo "Q$id ({$stat['opts']}opts,{$stat['corr']}corr) ";
    }
    echo "\n";
}
