<?php
/**
 * Strip HTML tags from question_text in ofijancom_meeas.sql
 *
 * Streams the 213MB SQL file, processes only INSERTs for the `questions` table,
 * strips HTML tags from question_text, and writes everything else unchanged.
 *
 * Usage: php scripts/clean_main_dump.php [input.sql] [output.sql]
 */

$inputFile  = $argv[1] ?? __DIR__ . '/../ofijancom_meeas.sql';
$outputFile = $argv[2] ?? __DIR__ . '/../ofijancom_meeas_cleaned.sql';

if (!file_exists($inputFile)) {
    fwrite(STDERR, "File not found: $inputFile\n");
    exit(1);
}

$size = number_format(filesize($inputFile) / 1024 / 1024, 2);
echo "Processing: $inputFile (${size}MB)\n";
echo "Output to:   $outputFile\n";

$inInsert    = false;
$currentTable = null;
$columns     = [];
$buffer      = '';
$written     = 0;

$handleIn  = fopen($inputFile, 'r');
$handleOut = fopen($outputFile, 'w');

while (($line = fgets($handleIn)) !== false) {
    $trimmed = trim($line);

    // Write comments/empty lines as-is
    if (empty($trimmed) || str_starts_with($trimmed, '--') || str_starts_with($trimmed, '/*')) {
        fwrite($handleOut, $line);
        continue;
    }

    // Detect INSERT INTO `table` (columns)
    if (preg_match('/^INSERT INTO `?(\w+)`?\s+\((.*?)\)/i', $trimmed, $m)) {
        // Flush previous buffer if it was for `questions`
        if ($inInsert && $currentTable === 'questions') {
            $out = processQuestionsBuffer($buffer, $columns);
            fwrite($handleOut, $out);
            $written += strlen($out);
        }

        $currentTable = $m[1];
        $columns = array_map(fn($c) => trim($c, '`" '), explode(',', $m[2]));
        $inInsert = true;
        $buffer = '';

        // If VALUES on same line, capture after it
        if (preg_match('/VALUES/i', $trimmed)) {
            $buffer = substr($trimmed, strpos(strtoupper($trimmed), 'VALUES') + 6);
        }
        fwrite($handleOut, $line);
        continue;
    }

    if ($inInsert) {
        $buffer .= " " . $trimmed;

        if (str_ends_with($trimmed, ';')) {
            if ($currentTable === 'questions') {
                $out = processQuestionsBuffer($buffer, $columns);
                fwrite($handleOut, $out);
                $written += strlen($out);
            } else {
                fwrite($handleOut, $line);
            }
            $inInsert = false;
            $currentTable = null;
            $buffer = '';
        }
    } else {
        fwrite($handleOut, $line);
    }
}

// Final flush
if ($inInsert && $currentTable === 'questions') {
    $out = processQuestionsBuffer($buffer, $columns);
    fwrite($handleOut, $out);
    $written += strlen($out);
}

fclose($handleIn);
fclose($handleOut);

$outSize = number_format(filesize($outputFile) / 1024 / 1024, 2);
echo "Done.\n";
echo "Written: " . number_format($written / 1024 / 1024, 2) . " MB of processed data.\n";
echo "Output file: ${outputFile} (${outSize}MB)\n";

/**
 * Process a VALUES buffer for the `questions` table.
 * Strips HTML tags from question_text column.
 */
function processQuestionsBuffer(string $buffer, array $columns): string
{
    $rows = tokenizeRows($buffer, $semicolon);
    if (empty($rows)) {
        return '';
    }

    $out = 'INSERT INTO `questions` (' . implode(', ', array_map(fn($c) => "`$c`", $columns)) . ') VALUES' . PHP_EOL;

    $first = true;
    foreach ($rows as $rowStr) {
        $vals = splitValues($rowStr);
        if (count($vals) !== count($columns)) {
            continue;
        }

        $assoc = array_combine($columns, $vals);
        foreach ($assoc as $col => &$val) {
            if ($col === 'question_text' && $val !== null) {
                $val = strip_tags(unescapeSql($val));
            }
        }
        unset($val);

        $rowVals = array_values($assoc);
        $escaped = array_map(fn($v) => $v === null ? 'NULL' : "'" . addslashes($v) . "'", $rowVals);
        $out    .= ($first ? '  ' : '  ,') . '(' . implode(', ', $escaped) . ')' . PHP_EOL;
        $first = false;
    }

    $out .= ';' . PHP_EOL;
    return $out;
}

/**
 * Tokenize a VALUES clause into row strings.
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
 * Split a row string into individual field values.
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
 * Unescape SQL string literals.
 */
function unescapeSql(string $s): string
{
    return str_replace(['\\\'', '\\"', '\\\\', '\\n', '\\r', '\\t'], ["'", '"', '\\', "\n", "\r", "\t"], $s);
}
