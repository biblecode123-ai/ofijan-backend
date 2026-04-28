<?php
/**
 * Clean HTML tags from question_text in questions table of ofijan (2).sql
 * Also counts total questions.
 */

$inputFile  = 'ofijan (2).sql';
$outputFile = 'ofijan (2)_cleaned.sql';

if (!file_exists($inputFile)) {
    fwrite(STDERR, "File not found: $inputFile\n");
    exit(1);
}

echo "Cleaning: $inputFile\n";
echo "Output:   $outputFile\n";

$inQuestions = false;
$columns      = [];
$buffer       = '';
$totalQuestions = 0;
$processedRows  = 0;

$handleIn  = fopen($inputFile, 'r');
$handleOut = fopen($outputFile, 'w');

while (($line = fgets($handleIn)) !== false) {
    $trimmed = trim($line);

    // Write non-data lines as-is
    if (empty($trimmed) || str_starts_with($trimmed, '--') || str_starts_with($trimmed, '/*')) {
        fwrite($handleOut, $line);
        continue;
    }

    // Detect start of questions INSERT
    if (preg_match('/^INSERT INTO `questions`\s+\((.*?)\)\s+VALUES/i', $trimmed, $m)) {
        $inQuestions = true;
        $columns = array_map(fn($c) => trim($c, '`" '), explode(',', $m[1]));
        $buffer = '';
        // Capture any content after VALUES if present (should be nothing if rows start on next line)
        fwrite($handleOut, $line);
        continue;
    }

    if ($inQuestions) {
        $buffer .= " " . $trimmed;

        if (str_ends_with($trimmed, ';')) {
            // Process this questions INSERT statement
            $result = processQuestionsInsert($buffer, $columns, $totalQuestions, $processedRows);
            fwrite($handleOut, $result['sql']);
            $totalQuestions = $result['total'];
            $processedRows  = $result['processed'];

            $inQuestions = false;
            $columns = [];
            $buffer = '';
        }
    } else {
        fwrite($handleOut, $line);
    }
}

fclose($handleIn);
fclose($handleOut);

echo "\n";
echo "============================\n";
echo "Total question rows: $totalQuestions\n";
echo "Processed & cleaned:  $processedRows\n";
echo "Cleaned file saved:   $outputFile\n";

/**
 * Process a QUESTIONS INSERT buffer: strip HTML from question_text column.
 * $buffer contains the VALUES section (row data only, no "INSERT...VALUES").
 */
function processQuestionsInsert(string $buffer, array $columns, int &$totalCount, int &$processedCount): array
{
    $rows = tokenizeRows($buffer, $semicolon);
    $totalCount += count($rows);

    $output = 'INSERT INTO `questions` (' . implode(', ', array_map(fn($c) => "`$c`", $columns)) . ') VALUES' . PHP_EOL;

    $first = true;
    foreach ($rows as $rowStr) {
        $vals = splitValues($rowStr);
        if (count($vals) !== count($columns)) {
            continue;
        }

        $assoc = array_combine($columns, $vals);
        foreach ($assoc as $col => &$val) {
            if ($col === 'question_text' && $val !== null) {
                $val = cleanText($val);
            }
        }
        unset($val);

        $processedCount++;

        $escaped = array_map(fn($v) => $v === null ? 'NULL' : "'" . addslashes($v) . "'", array_values($assoc));
        $output .= ($first ? '  ' : '  ,') . '(' . implode(', ', $escaped) . ')' . PHP_EOL;
        $first = false;
    }

    $output .= ';' . PHP_EOL;
    return ['sql' => $output, 'total' => $totalCount, 'processed' => $processedCount];
}

/**
 * Tokenize VALUES into row strings.
 */
function tokenizeRows(string $buffer, &$foundSemicolon = false): array
{
    $rows = [];
    $current = '';
    $depth = 0;
    $inString = false;
    $quoteChar = '';
    $len = strlen($buffer);
    $foundSemicolon = false;

    for ($i = 0; $i < $len; $i++) {
        $char = $buffer[$i];

        if ($char === '\\' && $i + 1 < $len && $depth > 0) {
            $current .= $char . $buffer[$i+1];
            $i++;
            continue;
        }

        if ($inString) {
            $current .= $char;
            if ($char === $quoteChar) {
                $inString = false;
            }
            continue;
        }

        if ($char === "'" || $char === '"') {
            $inString = true;
            $quoteChar = $char;
            if ($depth > 0) $current .= $char;
            continue;
        }

        if ($char === '(') { $depth++; if ($depth === 1) { $current = ''; continue; } }
        if ($char === ')') { $depth--; if ($depth === 0) { $rows[] = $current; $current = ''; continue; } }
        if ($char === ';' && $depth === 0) { $foundSemicolon = true; break; }

        if ($depth > 0) $current .= $char;
    }
    return $rows;
}

/**
 * Split row string into values.
 */
function splitValues(string $rowStr): array
{
    $vals = [];
    $cur = '';
    $inStr = false;
    $qchar = '';
    $escaped = false;
    $len = strlen($rowStr);

    for ($i = 0; $i < $len; $i++) {
        $c = $rowStr[$i];

        if ($escaped) {
            $cur .= $c;
            $escaped = false;
            continue;
        }

        if ($c === '\\') {
            $cur .= $c;
            $escaped = true;
            continue;
        }

        if (($c === "'" || $c === '"') && !$inStr) {
            $inStr = true;
            $qchar = $c;
            $cur .= $c;
            continue;
        }

        if ($inStr && $c === $qchar) {
            $inStr = false;
            $cur .= $c;
            continue;
        }

        if (!$inStr && $c === ',') {
            $vals[] = trim($cur);
            $cur = '';
            continue;
        }

        $cur .= $c;
    }
    $vals[] = trim($cur);
    return $vals;
}

/**
 * Clean text: decode entities, strip tags, remove stray brackets.
 */
function cleanText(?string $text): ?string
{
    if ($text === null) return null;
    $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $text = strip_tags($text);
    $text = preg_replace('/<[^>]*>/', '', $text);
    return trim($text);
}
