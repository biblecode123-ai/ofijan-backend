<?php

/**
 * Check controllers for paginate() calls potentially missing ->with().
 *
 * For each ->paginate(), walks backward through the file to the enclosing
 * method's 'function' keyword, checking for ->with() in that range.
 * This is a best-effort heuristic — it will produce both false positives
 * (methods where ->with() is applied indirectly) and false negatives
 * (methods that chain across multiple statements).
 *
 * Usage: php scripts/check_eager_loading.php
 * Exit code: 0 if clean, 1 if violations found.
 *
 * To suppress false positives, add a comment on the same line or the line
 * before the paginate() call containing "eager:ok".
 */

$controllersDir = __DIR__ . '/../app/Http/Controllers';

$violations = [];
$files = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator($controllersDir, RecursiveDirectoryIterator::SKIP_DOTS)
);

foreach ($files as $file) {
    if ($file->getExtension() !== 'php') continue;

    $path = $file->getRealPath();
    $relative = str_replace(dirname(__DIR__) . '/', '', $path);
    $content = file_get_contents($path);
    if ($content === false) continue;
    $lines = explode("\n", $content);

    $fileViolations = scanFile($lines, $relative);
    $violations = array_merge($violations, $fileViolations);
}

if (empty($violations)) {
    echo "✅ All paginated queries have ->with() eager-loading.\n";
    exit(0);
}

echo "❌ Found " . count($violations) . " paginate() call(s) potentially missing ->with():\n";
echo "   (prefix a line with 'eager:ok' to suppress a known false positive)\n\n";
foreach ($violations as $v) {
    echo "  {$v['file']}:{$v['line']}\n";
    echo "    " . trim($v['code']) . "\n\n";
}

exit(1);

function scanFile(array $lines, string $relative): array
{
    $violations = [];

    foreach ($lines as $idx => $line) {
        if (!preg_match('/->(?:paginate|cursorPaginate|simplePaginate)\s*\(/', $line)) {
            continue;
        }

        // Skip lines explicitly marked as okay
        if (preg_match('/eager\s*:\s*ok/', $line)) {
            continue;
        }

        // Check this line AND walk backward for ->with(
        if (hasWithInRange($lines, $idx)) {
            continue;
        }

        $violations[] = [
            'file' => $relative,
            'line' => $idx + 1,
            'code' => trim($line),
        ];
    }

    return $violations;
}

function hasWithInRange(array $lines, int $startIdx): bool
{
    for ($i = $startIdx; $i >= 0; $i--) {
        if (hasWithCall($lines[$i])) {
            return true;
        }

        // Stop at method/class/interface/trait boundaries
        if (preg_match('/^\s*(?:(?:public|protected|private|static)\s+)*function\s+\w+\s*\(/', $lines[$i])) {
            return false;
        }
        if (preg_match('/^\s*(?:class|interface|trait)\s+/', $lines[$i])) {
            return false;
        }
    }

    return false;
}

function hasWithCall(string $line): bool
{
    $s = preg_replace('/\/\/.*$/', '', $line);
    $s = preg_replace('/#.*$/', '', $s);
    $s = preg_replace('/\'[^\']*\'/', '', $s);
    $s = preg_replace('/"[^"]*"/', '', $s);

    return (bool) preg_match('/->with\s*\(|::with\s*\(/', $s);
}
