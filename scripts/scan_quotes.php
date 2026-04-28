<?php
/**
 * Scan the QuestionSeeder.php file for unescaped single quotes inside single-quoted strings
 * and other syntax issues that could cause "unexpected token '\'" errors.
 */

$file = 'database/seeders/Academic/QuestionSeeder.php';
$lines = file($file);
$totalLines = count($lines);

echo "Scanning {$totalLines} lines...\n";

$inString = false;
$stringStartLine = 0;
$quoteStack = []; // track nested string contexts
$problems = [];

for ($i = 0; $i < $totalLines; $i++) {
    $line = $lines[$i];
    $lineNum = $i + 1;
    
    // Skip very long lines (they're likely data rows we can ignore for structural checks)
    if (strlen($line) > 500) {
        continue;
    }
    
    // Look for specific patterns that indicate broken strings
    // Pattern 1: Unescaped single quote that's NOT part of \'
    // We need to detect: opening ' then later a ' that is not preceded by \
    
    // Simple heuristic: count unescaped single quotes in regions that look like array data
    // The problematic area is around line 8864
    
    if ($lineNum >= 8800 && $lineNum <= 8900) {
        // Check for lines that end with a backslash (line continuation)
        if (preg_match('/\\\\\s*$/', $line)) {
            $problems[] = "Line {$lineNum}: Ends with backslash (line continuation)";
        }
        
        // Count single quotes that appear in pairs (normal) vs odd count (potential issue)
        // But need to exclude escaped ones
        $unescapedSingle = 0;
        $len = strlen($line);
        $prev = '';
        for ($j = 0; $j < $len; $j++) {
            $c = $line[$j];
            if ($c === "'" && $prev !== '\\') {
                $unescapedSingle++;
            }
            $prev = $c;
        }
        
        // Also check for odd number of unescaped single quotes in this line
        if ($unescapedSingle % 2 === 1) {
            // But it might be part of a multi-line string, so check context
            // If we're NOT currently inside a string from previous line, this is suspicious
            if (empty($quoteStack)) {
                $problems[] = "Line {$lineNum}: Odd unescaped single quotes ({$unescapedSingle}) - possible unclosed string";
            }
        }
    }
}

// Also do a focused search around line 8864 for any line that has a single quote
// followed immediately by a backslash + something that looks like an escape sequence
echo "\nDetailed check around line 8864:\n";
for ($i = 8860 - 5; $i <= 8864 + 5; $i++) {
    if ($i >= 1 && $i <= $totalLines) {
        $line = $lines[$i - 1];
        $lineNum = $i;
        // Show lines with single quotes
        if (strpos($line, "'") !== false) {
            echo "Line {$lineNum}: " . trim($line) . "\n";
        }
    }
}

echo "\nProblems found:\n";
if (empty($problems)) {
    echo "None detected with simple heuristics.\n";
} else {
    foreach ($problems as $p) {
        echo "- {$p}\n";
    }
}
