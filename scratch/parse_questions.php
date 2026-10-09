<?php

function parse_file($filepath) {
    $content = file_get_contents($filepath);
    preg_match_all('/\*\*(\d+)\.\*\*\s*(.*?)(?=\n\*\*\d+\.\*\*|\Z)/s', $content, $matches, PREG_SET_ORDER);
    
    $questions = [];
    foreach ($matches as $m) {
        $num = (int)$m[1];
        $block = trim($m[2]);
        $lines = explode("\n", $block);
        
        $q_text_lines = [];
        $ans = null;
        $exp = null;
        $bloom = null;
        
        foreach ($lines as $line) {
            $line = trim($line);
            if (preg_match('/^-?\s*\*\*Answer:\*\*\s*(.*)$/', $line, $ans_m)) {
                $ans = trim($ans_m[1]);
            } elseif (preg_match('/^-?\s*\*\*Explanation:\*\*\s*(.*)$/', $line, $exp_m)) {
                $exp = trim($exp_m[1]);
            } elseif (preg_match('/^-?\s*\*\*Bloom\'s Level:\*\*\s*(.*)$/', $line, $bloom_m)) {
                $bloom = trim($bloom_m[1]);
            } elseif (!$ans && !$exp && !$bloom) {
                $q_text_lines[] = $line;
            }
        }
        
        $questions[] = [
            'num' => $num,
            'text' => trim(implode("\n", $q_text_lines)),
            'answer' => $ans,
            'explanation' => $exp,
            'bloom' => $bloom
        ];
    }
    return $questions;
}

$tir = parse_file(__DIR__ . '/tir_questions.txt');
$sene = parse_file(__DIR__ . '/sene_questions.txt');

echo "Parsed Tir: " . count($tir) . " questions\n";
echo "Parsed Sene: " . count($sene) . " questions\n";

foreach ($tir as $q) {
    if (!$q['answer'] || !$q['explanation'] || !$q['bloom']) {
        echo "Tir missing data in Q{$q['num']}: " . json_encode($q) . "\n";
    }
}

foreach ($sene as $q) {
    if (!$q['answer'] || !$q['explanation'] || !$q['bloom']) {
        echo "Sene missing data in Q{$q['num']}: " . json_encode($q) . "\n";
    }
}
