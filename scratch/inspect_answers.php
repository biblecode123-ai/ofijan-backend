<?php

require __DIR__ . '/parse_questions.php';

$tir = parse_file(__DIR__ . '/tir_questions.txt');
$sene = parse_file(__DIR__ . '/sene_questions.txt');

echo "Tir count: " . count($tir) . "\n";
echo "Sene count: " . count($sene) . "\n";

// Let's inspect answer formats
$tir_letters = [];
foreach ($tir as $q) {
    if (preg_match('/^([a-d])\.\s*(.*)$/i', $q['answer'], $m)) {
        $tir_letters[] = strtolower($m[1]);
    } else {
        echo "Tir Q{$q['num']} answer format: '{$q['answer']}'\n";
    }
}
print_r(array_count_values($tir_letters));

$sene_letters = [];
foreach ($sene as $q) {
    if (preg_match('/^([a-d])\.\s*(.*)$/i', $q['answer'], $m)) {
        $sene_letters[] = strtolower($m[1]);
    } else {
        echo "Sene Q{$q['num']} answer format: '{$q['answer']}'\n";
    }
}
print_r(array_count_values($sene_letters));
