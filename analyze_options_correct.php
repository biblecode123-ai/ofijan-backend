<?php
$questionsFile = __DIR__ . '/database/seeders/Refactored/QuestionsSeeder.php';
$optionsFile = __DIR__ . '/database/seeders/Refactored/QuestionsOptionsSeeder.php';

// Get expected question IDs
preg_match_all("/'id'\s*=>\s*(\d+)/", file_get_contents($questionsFile), $qMatches);
$expected = array_unique(array_map('intval', $qMatches[1]));

// Parse all options: question_id => is_correct array
$content = file_get_contents($optionsFile);
// Match lines: ['id' => ..., 'question_id' => X, 'option_text' => ..., 'is_correct' => Y, ...]
preg_match_all("/\['id'\s*=>\s*\d+\s*,\s*'question_id'\s*=>\s*(\d+)\s*,[\s\S]*?'is_correct'\s*=>\s*(\d+)/", $content, $matches, PREG_SET_ORDER);

$optionData = []; // qid => ['count' => total, 'correct' => count of correct]
foreach ($matches as $m) {
    $qid = (int)$m[1];
    $correct = (int)$m[2];
    if (!isset($optionData[$qid])) {
        $optionData[$qid] = ['count' => 0, 'correct' => 0];
    }
    $optionData[$qid]['count']++;
    if ($correct == 1) $optionData[$qid]['correct']++;
}

// Find questions with < 4 or >4
$less4 = $more4 = [];
foreach ($expected as $qid) {
    $cnt = $optionData[$qid]['count'] ?? 0;
    if ($cnt < 4) $less4[$qid] = $optionData[$qid];
    elseif ($cnt > 4) $more4[$qid] = $optionData[$qid];
}

echo "Questions with <4 options: " . count($less4) . "\n";
echo "Questions with >4 options: " . count($more4) . "\n\n";

// Show details for <4: how many already have a correct answer?
$needCorrect = [];
foreach ($less4 as $qid => $data) {
    if ($data['correct'] == 0) {
        $needCorrect[] = $qid;
    }
}
echo "Among <4, those with NO correct answer yet: " . count($needCorrect) . "\n";
echo "Sample IDs needing a correct answer: " . implode(', ', array_slice($needCorrect, 0, 20)) . "\n\n";

// Show sample with counts <4
echo "First 20 with <4 options (qid, total, correct):\n";
$i=0;
foreach ($less4 as $qid => $data) {
    echo "  Q$qid: total={$data['count']}, correct={$data['correct']}\n";
    if (++$i >= 20) break;
}
