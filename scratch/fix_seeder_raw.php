<?php

$filePath = 'database/seeders/Refactored/QuestionsSeeder.php';
$content = file_get_contents($filePath);
$lines = explode("\n", $content);
$fixedCount = 0;

foreach ($lines as $lineNum => &$line) {
    // Only process data lines that have question_text
    if (strpos($line, "'question_text'") === false) {
        continue;
    }

    // Strategy: use the KNOWN array structure to find the question_text value.
    // The structure is always:
    //   'question_text' => 'VALUE',   'question_type' => ...
    // We find the start marker and end marker in raw text, extract between them,
    // clean the value, and re-insert.

    $startMarker = "'question_text' => '";
    $startPos = strpos($line, $startMarker);
    if ($startPos === false) continue;
    $valueStart = $startPos + strlen($startMarker);

    // Find the end: look for the pattern that marks the NEXT field.
    // The next field is always 'question_type'. We look for:  ',   'question_type'  or  ','question_type'
    // We search for  ','  followed by optional whitespace and  'question_type'
    // But we need to find this in the raw text AFTER our value starts.
    $endPattern = ",'question_type'";  // minimal pattern without spaces
    // Try to find it with varying whitespace
    $searchArea = substr($line, $valueStart);
    
    // Find the LAST occurrence of the end-of-value pattern before 'question_type'
    // The pattern is: optional-whitespace ' , optional-whitespace 'question_type'
    // Since the value might contain commas, we look for 'question_type' and work backwards
    $qtPos = strpos($searchArea, "'question_type'");
    if ($qtPos === false) continue;

    // Work backwards from 'question_type' to find the comma separator
    // The raw text before 'question_type' should be: VALUE' ,  (with possible whitespace)
    // But since the string might be broken, we look for the comma before 'question_type'
    $beforeQT = substr($searchArea, 0, $qtPos);
    
    // Trim trailing whitespace from the part before 'question_type'
    $beforeQT = rtrim($beforeQT);
    
    // This should end with a comma (the separator between question_text value and question_type key)
    if (substr($beforeQT, -1) !== ',') continue;
    
    // Remove the trailing comma
    $beforeQT = substr($beforeQT, 0, -1);
    
    // Now $beforeQT should be the raw value including any broken escapes,
    // and it should end with a single quote (the closing quote of the value)
    // BUT in broken cases, the quote might be escaped, so let's strip any trailing
    // combination of quotes and backslashes
    $rawValue = $beforeQT;
    
    // Remove the closing quote (and any trailing backslashes before it)
    $rawValue = rtrim($rawValue);
    if (substr($rawValue, -1) === "'") {
        $rawValue = substr($rawValue, 0, -1);
    }
    // If it ends with backslashes followed by (now removed) quote, those were escape artifacts
    $rawValue = rtrim($rawValue, '\\');
    $rawValue = rtrim($rawValue);
    
    // Now clean the value:
    // 1. Remove PHP escape sequences (unescape)
    $cleanValue = str_replace(['\\\\', "\\'"], ['\\', "'"], $rawValue);
    
    // 2. Strip HTML tags
    $cleanValue = strip_tags($cleanValue);
    
    // 3. Decode HTML entities
    $cleanValue = html_entity_decode($cleanValue, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    
    // 4. Clean whitespace
    $cleanValue = str_replace(["\r\n", "\n", "\r", "\t"], ' ', $cleanValue);
    $cleanValue = preg_replace('/\s+/', ' ', $cleanValue);
    $cleanValue = trim($cleanValue);
    
    // 5. Re-escape for PHP single-quoted string
    $escaped = str_replace(['\\', "'"], ['\\\\', "\\'"], $cleanValue);
    
    // Rebuild the line: replace from valueStart to the position of 'question_type'
    $absoluteQTPos = $valueStart + $qtPos;
    $prefix = substr($line, 0, $valueStart);
    $suffix = substr($line, $absoluteQTPos);
    
    $line = $prefix . $escaped . "',   " . $suffix;
    $fixedCount++;
}

$result = implode("\n", $lines);
file_put_contents($filePath, $result);
echo "Fixed $fixedCount question_text values.\n";

// Verify syntax
exec('php -l ' . escapeshellarg($filePath) . ' 2>&1', $output, $exitCode);
echo implode("\n", $output) . "\n";
if ($exitCode === 0) {
    echo "✅ File is syntactically valid!\n";
} else {
    echo "❌ Still has syntax errors. Investigating...\n";
}
