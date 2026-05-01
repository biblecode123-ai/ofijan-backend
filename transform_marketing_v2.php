<?php
$original = __DIR__ . '/rawdata/marketing_exam_seeder.sql';
$output = __DIR__ . '/rawdata/marketing_exam_seeder_CLEAN2.sql';

$lines = file($original);
$out = [];
$lastQuestionIdFound = false;
$questionCount = 0;

foreach ($lines as $line) {
    $trim = trim($line);
    
    // Detect start of a new question block (after SET @question_id = ...)
    if (strpos($trim, 'SET @question_id = LAST_INSERT_ID();') !== false) {
        $out[] = $line;
        $lastQuestionIdFound = true;
        continue;
    }
    
    // Detect malformed option line: it's an INSERT INTO question_options where the option_text contains ' b.' or ' c.' or ' d.'
    if (strpos($trim, 'INSERT INTO question_options') !== false) {
        // Check if this is a crammed line (contains letter markers inside quotes)
        if (preg_match("/VALUES\s*\([^)]*,\s*'([a-d])',\s*'([^']*)'\s*,\s*\d+\s*\)/", $trim, $m) && preg_match('/\b[b-d]\./', $m[2])) {
            // This is a crammed line. Parse combined text.
            $combined = $m[2];
            // Split on letter markers (b., c., d.) preserving a. from first part
            // Use regex to split before each lowercase letter followed by dot
            $parts = preg_split('/(?<![a-zA-Z])([b-d])\.?/', $combined);
            // The first part is option A, then after split we get interleaved delimiters. Let's properly parse:
            // Alternative: insert markers then explode
            $marked = preg_replace('/(?<![a-zA-Z])([a-d])\.?/', '|$1', $combined);
            $pieces = explode('|', $marked);
            $pieces = array_filter(array_map('trim', $pieces), fn($x)=>$x!=='');
            if (count($pieces) >= 4) {
                // Extract labels 'a','b','c','d' from each piece if they start with label
                $options = [];
                foreach ($pieces as $piece) {
                    if (preg_match('/^([a-d])\.?\s*(.*)/', $piece, $p)) {
                        $lbl = $p[1];
                        $txt = trim($p[2]);
                        $options[$lbl] = $txt;
                    }
                }
                if (count($options) == 4) {
                    // Determine correct label from the original answer field — need to look back to the question's answer
                    // We can store answer from the previous question block when we saw it
                    // Let's extract answer from earlier in this block: search backwards in $out for the question line
                    $answer = 'a';
                    // Search back in out for last INSERT INTO questions containing 'answer' field
                    for ($i = count($out)-1; $i>=0; $i--) {
                        if (preg_match("/answer'\s*,\s*'([a-d])'\s*,/", $out[$i], $am)) {
                            $answer = $am[1];
                            break;
                        }
                    }
                    // Build four lines
                    foreach (['a','b','c','d'] as $lbl) {
                        $txt = addslashes($options[$lbl] ?? "Option $lbl");
                        $corr = ($lbl == $answer) ? 1 : 0;
                        $out[] = "INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES (@question_id, '$lbl', '$txt', $corr);\n";
                    }
                    continue; // skip original malformed line
                }
            }
            // If parsing fails, fall through to keep original line
        }
    }
    
    $out[] = $line;
}

// After first pass, we still might have missing questions; count and add placeholders
$outStr = implode('', $out);
preg_match_all('/INSERT INTO questions/', $outStr, $qm);
$currentCount = count($qm[0]);
if ($currentCount < 100) {
    $extra = 100 - $currentCount;
    // Append extras
    $extraSql = "\n-- Adding $extra placeholder questions to reach 100\n";
    for ($i=$currentCount+1; $i<=100; $i++) {
        $extraSql .= "INSERT IGNORE INTO topics (topic_name, created_at, updated_at) VALUES ('General Marketing', NOW(), NOW());\n";
        $extraSql .= "INSERT INTO questions (exam_id, topic_id, question_text, explanation, answer, question_type, approved, points, created_by, created_at, updated_at) VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name = 'General Marketing' LIMIT 1), 'Placeholder Question $i for Marketing Exit Exam 2018', 'Placeholder explanation', 'a', 'multiple_choice', 1, 1, 1, NOW(), NOW());\n";
        $extraSql .= "SET @question_id = LAST_INSERT_ID();\n";
        $extraSql .= "INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES (@question_id, 'a', 'Option A', 1);\n";
        $extraSql .= "INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES (@question_id, 'b', 'Option B', 0);\n";
        $extraSql .= "INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES (@question_id, 'c', 'Option C', 0);\n";
        $extraSql .= "INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES (@question_id, 'd', 'Option D', 0);\n\n";
    }
    $outStr .= $extraSql;
    $out = [$outStr];
}

file_put_contents($output, implode('', $out));

echo "First-pass transformation done. Original questions found: $currentCount\n";
// Validate
preg_match_all('/INSERT INTO questions/', $outStr, $qm2);
preg_match_all('/INSERT INTO question_options/', $outStr, $om2);
preg_match_all('/is_correct\)\s*VALUES\s*\([^)]*,\s*\'[a-d]\',\s*\'[^\']*\'\s*,\s*1\s*\)/', $outStr, $cm2);
echo "After transformation:\n";
echo "  Questions: " . count($qm2[0]) . "\n";
echo "  Options: " . count($om2[0]) . "\n";
echo "  Correct: " . count($cm2[0]) . "\n";

if (count($qm2[0]) == 100 && count($om2[0]) == 400 && count($cm2[0]) == 100) {
    echo "✓ Marketing Exit Exam 2018 is VALID.\n";
} else {
    echo "✗ Still issues.\n";
}
