<?php
/**
 * TEMPORARY diagnostic: extracts the $questions array literal from exam seeders
 * and reports structural problems. Not part of the app.
 */

$files = [
    'database/seeders/Academic/CSModelExamOSSECompilerAOCSeeder.php',
    'database/seeders/Academic/ExitModel2015Seeder.php',
    'database/seeders/Academic/GondarUniversityMockExamSeeder.php',
    'database/seeders/Academic/ITModel3rdRoundSeeder.php',
    'database/seeders/Academic/ITProjectManagementExitExam2015Seeder.php',
    'database/seeders/Academic/InformationAssuranceExitExam2015Seeder.php',
    'database/seeders/Academic/InformationSystemsModelExitExamSeeder.php',
    'database/seeders/Academic/InternetProgrammingIIExitExam2015Seeder.php',
];

function extractLiteral(string $src, string $needle): ?string
{
    $pos = strpos($src, $needle);
    if ($pos === false) {
        return null;
    }
    $start = $pos + strlen($needle) - 1; // position of '['
    $depth = 0;
    $len = strlen($src);
    $inStr = null;
    for ($i = $start; $i < $len; $i++) {
        $c = $src[$i];
        if ($inStr !== null) {
            if ($c === '\\') { $i++; continue; }
            if ($c === $inStr) { $inStr = null; }
            continue;
        }
        if ($c === "'" || $c === '"') { $inStr = $c; continue; }
        if ($c === '[' || $c === '(' || $c === '{') { $depth++; continue; }
        if ($c === ']' || $c === ')' || $c === '}') {
            $depth--;
            if ($depth === 0) {
                return substr($src, $start, $i - $start + 1);
            }
        }
    }
    return null;
}

$allTitles = [];   // title => [file,...]
$globalTexts = []; // text => [file,...]

foreach ($files as $f) {
    $src = file_get_contents($f);
    $base = basename($f);

    preg_match("/\\['exam_title'\\s*=>\\s*'([^']*)'/", $src, $m);
    $title = $m[1] ?? '(none found)';
    $allTitles[$title][] = $base;

    $lit = extractLiteral($src, '$questions = [');
    if ($lit === null) {
        echo "!! $base: could not extract \$questions literal\n";
        continue;
    }

    $questions = null;
    try {
        $questions = eval('return ' . $lit . ';');
    } catch (Throwable $e) {
        echo "!! $base: eval failed: " . $e->getMessage() . "\n";
        continue;
    }

    $issues = [];
    $seen = [];
    $optCounts = [];
    foreach ($questions as $i => $q) {
        $n = $i + 1;
        if (!is_array($q)) { $issues[] = "Q$n: not an array"; continue; }
        foreach (['part', 'text', 'options', 'answer'] as $k) {
            if (!array_key_exists($k, $q)) { $issues[] = "Q$n: missing key '$k'"; }
        }
        if (isset($q['text'])) {
            $t = trim($q['text']);
            if ($t === '') { $issues[] = "Q$n: empty text"; }
            if (isset($seen[$t])) { $issues[] = "Q$n: duplicate of Q{$seen[$t]}"; }
            $seen[$t] = $n;
            $globalTexts[$t][] = $base;
        }
        if (isset($q['options'])) {
            $oc = count($q['options']);
            $optCounts[$oc] = ($optCounts[$oc] ?? 0) + 1;
            if ($oc < 4) { $issues[] = "Q$n: only $oc options"; }
            if ($oc > 5) { $issues[] = "Q$n: $oc options (labels array only has 5)"; }
            if (count(array_unique($q['options'])) !== $oc) { $issues[] = "Q$n: duplicate option text"; }
            foreach ($q['options'] as $o) {
                if (trim((string)$o) === '') { $issues[] = "Q$n: empty option"; }
            }
        }
        if (isset($q['answer'], $q['options'])) {
            $a = $q['answer'];
            if (!is_int($a)) { $issues[] = "Q$n: answer is " . gettype($a) . " (" . var_export($a, true) . ")"; }
            elseif ($a < 0 || $a >= count($q['options'])) { $issues[] = "Q$n: answer index $a out of range (" . count($q['options']) . " options)"; }
        }
        if (isset($q['part']) && trim((string)$q['part']) === '') { $issues[] = "Q$n: empty part (topic name)"; }
        if (!array_key_exists('explanation', $q)) { $issues[] = "Q$n: missing explanation"; }
        elseif (trim((string)$q['explanation']) === '') { $issues[] = "Q$n: empty explanation"; }
    }

    printf("%-46s questions=%3d  title=%s\n", $base, count($questions), $title);
    if ($issues) {
        foreach ($issues as $iss) {
            echo "    - $iss\n";
        }
    }
}

echo "\n=== duplicate exam titles ===\n";
$dup = false;
foreach ($allTitles as $t => $fs) {
    if (count($fs) > 1) { $dup = true; echo "  '$t' => " . implode(', ', $fs) . "\n"; }
}
if (!$dup) echo "  none among the 8 new seeders\n";

echo "\n=== question texts appearing in more than one of the 8 ===\n";
$found = false;
foreach ($globalTexts as $t => $fs) {
    $unique = array_unique($fs);
    if (count($unique) > 1) {
        $found = true;
        echo "  [" . implode(' | ', $unique) . "] " . substr($t, 0, 90) . "\n";
    }
}
if (!$found) echo "  none\n";
