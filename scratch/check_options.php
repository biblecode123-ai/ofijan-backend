<?php
require __DIR__ . '/parse_questions.php';

$tir = parse_file(__DIR__ . '/tir_questions.txt');
$hasEmbeddedOptions = 0;
foreach ($tir as $q) {
    if (preg_match('/[A-D]\.\s/m', $q['text'])) {
        $hasEmbeddedOptions++;
    }
}
echo "Tir questions with embedded options in text: {$hasEmbeddedOptions} / " . count($tir) . "\n";

$sene = parse_file(__DIR__ . '/sene_questions.txt');
$hasEmbeddedOptionsSene = 0;
foreach ($sene as $q) {
    if (preg_match('/[A-D]\.\s/m', $q['text'])) {
        $hasEmbeddedOptionsSene++;
    }
}
echo "Sene questions with embedded options in text: {$hasEmbeddedOptionsSene} / " . count($sene) . "\n";

// Show first 5 answers from Tir
for ($i = 0; $i < 5; $i++) {
    echo "Tir Q" . ($i+1) . " ans: " . $tir[$i]['answer'] . "\n";
}
