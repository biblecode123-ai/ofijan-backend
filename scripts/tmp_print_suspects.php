<?php
// TEMP: print specific suspect questions from the recently added seeders.

function extractLiteral(string $src, string $needle): ?string
{
    $pos = strpos($src, $needle);
    if ($pos === false) {
        return null;
    }
    $start = $pos + strlen($needle) - 1;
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

function loadQuestions(string $file): array
{
    $lit = extractLiteral(file_get_contents($file), '$questions = [');
    return eval('return ' . $lit . ';');
}

$suspects = [
    'database/seeders/Academic/CSModelExamOSSECompilerAOCSeeder.php' => [2, 5],
    'database/seeders/Academic/ITProjectManagementExitExam2015Seeder.php' => [28, 40],
    'database/seeders/Academic/InternetProgrammingIIExitExam2015Seeder.php' => [4, 5, 8, 10, 12, 20],
];

// cross-file duplicates
$exitQs = loadQuestions('database/seeders/Academic/ExitModel2015Seeder.php');
$isQs = loadQuestions('database/seeders/Academic/InformationSystemsModelExitExamSeeder.php');
$isByText = [];
foreach ($isQs as $i => $q) {
    $isByText[trim($q['text'])] = $i;
}
echo "\n===== ExitModel2015 questions duplicated in InformationSystemsModelExitExam\n";
foreach ($exitQs as $i => $q) {
    $t = trim($q['text']);
    if (isset($isByText[$t])) {
        $j = $isByText[$t];
        echo "--- ExitModel Q" . ($i + 1) . " == ISModel Q" . ($j + 1) . "\n";
        echo "    TEXT: {$q['text']}\n";
        echo "    ExitModel options:\n";
        foreach ($q['options'] as $k => $o) {
            $marker = ($k === $q['answer']) ? ' => ' : '    ';
            echo "    $marker [" . chr(65 + $k) . "] $o\n";
        }
        $q2 = $isQs[$j];
        echo "    ISModel options:\n";
        foreach ($q2['options'] as $k => $o) {
            $marker = ($k === $q2['answer']) ? ' => ' : '    ';
            echo "    $marker [" . chr(65 + $k) . "] $o\n";
        }
    }
}

foreach ($suspects as $file => $nums) {
    $qs = loadQuestions($file);
    echo "\n===== " . basename($file) . " (total " . count($qs) . ")\n";
    if ($nums) {
        foreach ($nums as $n) {
            $q = $qs[$n - 1];
            echo "--- Q$n [{$q['part']}]\n";
            echo "    TEXT: {$q['text']}\n";
            foreach ($q['options'] as $i => $o) {
                $marker = ($i === $q['answer']) ? ' => ' : '    ';
                echo "    $marker [" . chr(65 + $i) . "] $o\n";
            }
            echo "    ANSWER IDX: {$q['answer']}\n";
        }
    } else {
        // print duplicate-text questions
        $seen = [];
        foreach ($qs as $i => $q) {
            $t = trim($q['text']);
            if (isset($seen[$t])) {
                echo "--- Q" . ($i + 1) . " duplicates Q" . ($seen[$t] + 1) . "\n";
                echo "    TEXT: {$q['text']}\n";
                foreach ($q['options'] as $k => $o) {
                    $marker = ($k === $q['answer']) ? ' => ' : '    ';
                    echo "    $marker [" . chr(65 + $k) . "] $o\n";
                }
            }
            $seen[$t] = $i;
        }
    }
}
