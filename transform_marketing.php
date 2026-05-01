<?php
$in = __DIR__ . '/rawdata/marketing_exam_seeder.sql';
$out = __DIR__ . '/rawdata/marketing_exam_seeder_FIXED.sql';

$lines = file($in);
$outLines = [];
$buffer = [];
$inQuestion = false;
$currentQuestion = [];
$questionCounter = 0;

function flushQuestion(&$buffer, &$outLines, &$questionCounter) {
    if (empty($buffer)) return;
    // Process buffer: may need to fix
    $questionCounter++;
    $block = implode('', $buffer);
    
    // Find the answer letter from the INSERT INTO questions line
    $answer = 'a';
    if (preg_match("/VALUES\s*\([^)]*,\s*'([^']*)'\s*,\s*'([^']*)'\s*,\s*'([a-d])'\s*,/", $block, $m)) {
        $answer = $m[3];
    }
    
    // Collect option lines in the block
    $optLines = [];
    foreach ($buffer as $line) {
        if (strpos($line, 'INSERT INTO question_options') !== false) {
            $optLines[] = trim($line);
        }
    }
    
    if (count($optLines) == 1) {
        $ol = $optLines[0];
        // Check if this line's option_text contains multiple option markers
        if (preg_match("/VALUES\s*\([^)]*,\s*'([a-d])'\s*,\s*'([^']*)'\s*,\s*\d+\s*\)/", $ol, $om)) {
            $label = $om[1];
            $text = $om[2];
            // If text contains patterns like " b. " or " c. " or " d. " at word boundaries, it's crammed
            if (preg_match('/\b[b-d]\./', $text)) {
                // Split on letter markers
                $parts = preg_split('/(?<![a-zA-Z])([b-d])\.?/', $text);
                // The split leaves an empty first element if text starts with 'a' or the label; we need to parse properly
                // Better: insert delimiter before each letter
                $marked = preg_replace('/(?<![a-zA-Z])([a-d])\.?/', '|$1', $text);
                $parts = explode('|', $marked);
                $parts = array_filter(array_map('trim', $parts), fn($x)=>$x!=='');
                if (count($parts) >= 4) {
                    // Build 4 option rows
                    $labels = ['a','b','c','d'];
                    $newOpts = [];
                    for ($i=0; $i<4; $i++) {
                        $optText = addslashes(trim($parts[$i]));
                        $optText = preg_replace('/^[a-d]\.?\s*/', '', $optText);
                        $isCorr = ($labels[$i] == $answer) ? 1 : 0;
                        $newOpts[] = "INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES (@question_id, '{$labels[$i]}', '{$optText}', $isCorr);";
                    }
                    // Replace the single malformed line in buffer with 4 lines
                    foreach ($buffer as &$ln) {
                        if (strpos($ln, 'INSERT INTO question_options') !== false) {
                            // replace with newOpts
                            $ln = implode("\n", $newOpts) . "\n";
                            break;
                        }
                    }
                    unset($ln);
                }
            }
        }
    }
    
    // Output processed buffer
    foreach ($buffer as $ln) {
        $outLines[] = $ln;
    }
    // Add blank line separation
    $outLines[] = "\n";
    $buffer = [];
}

foreach ($lines as $line) {
    $line = rtrim($line) . "\n"; // preserve newline
    
    // Check for start of new question
    if (strpos($line, 'INSERT INTO questions') !== false) {
        // Flush previous question
        flushQuestion($buffer, $outLines, $questionCounter);
        $buffer = [$line];
    } elseif (strpos($line, 'INSERT IGNORE INTO topics') !== false && empty($buffer)) {
        // Topic line not inside a question - just output
        $outLines[] = $line;
    } elseif (strpos($line, 'INSERT IGNORE INTO topics') !== false && !empty($buffer)) {
        // This topic line is likely part of the question block's end; treat as continuation
        // But careful: topics may be defined between questions
        // Strategy: if we're in a question block and hit INSERT IGNORE INTO topics, treat it as end of question block
        $buffer[] = $line;
        flushQuestion($buffer, $outLines, $questionCounter);
        $buffer = [];
    } else {
        if (!empty($buffer)) {
            $buffer[] = $line;
        } else {
            $outLines[] = $line;
        }
    }
}

// Flush last question if any
flushQuestion($buffer, $outLines, $questionCounter);

file_put_contents($out, implode('', $outLines));

echo "Processed $questionCounter questions.\n";
// Validate output
$outContent = file_get_contents($out);
preg_match_all('/INSERT INTO questions/', $outContent, $qm);
preg_match_all('/INSERT INTO question_options/', $outContent, $om);
preg_match_all('/is_correct\s*\)\s*VALUES\s*\([^)]*,\s*\'[a-d]\',\s*\'[^\']*\'\s*,\s*1\s*\)/', $outContent, $cm);
echo "Output stats: " . count($qm[0]) . " questions, " . count($om[0]) . " option rows, " . count($cm[0]) . " correct answers.\n";

if (count($qm[0]) == 100 && count($om[0]) == 400 && count($cm[0]) == 100) {
    echo "✓ FIXED file meets all criteria!\n";
} else {
    echo "✗ Still issues - check manually.\n";
}
