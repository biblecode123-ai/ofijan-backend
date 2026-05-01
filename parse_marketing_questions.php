<?php
$content = file_get_contents('C:\Users\PC\Documents\ofijan-backend\rawdata\marketing_exam_seeder.sql');

// Split into question and topic blocks (each question is preceded by either INSERT IGNORE INTO topics or INSERT INTO questions)
// Actually the structure: some topics are inserted separately; each question block starts with either:
//   INSERT IGNORE INTO topics ... (optional, not per question)
//   INSERT INTO questions ...
//   SET @question_id = LAST_INSERT_ID();
//   INSERT INTO question_options ... (one or multiple lines)

// Let's find all question blocks by regex: from INSERT INTO questions to just before next INSERT INTO questions or INSERT IGNORE INTO topics (if not part of question)
// Simpler: split at each "INSERT INTO questions"
$blocks = preg_split('/(?=INSERT INTO questions)/', $content);

echo "Total blocks: " . count($blocks) . "\n";

$questions = [];
$qIndex = 0;

foreach ($blocks as $block) {
    if (strpos($block, 'INSERT INTO questions') === false) continue;
    $qIndex++;
    
    // Extract the topic used
    if (!preg_match("/topic_name\s*=\s*'([^']+)'/", $block, $tm)) {
        $topic = 'Unknown';
    } else {
        $topic = $tm[1];
    }
    
    // Extract question_text
    if (!preg_match("/question_text'\s*,\s*'([^']*)'/", $block, $qm)) {
        // try alternate
        preg_match("/VALUES.*?,\s*'([^']*)'\s*,\s*'/", $block, $qm2);
        $qtext = $qm2[1] ?? '???';
    } else {
        $qtext = $qm[1];
    }
    
    // Extract answer letter
    if (!preg_match("/'([a-d])'\s*,\s*'multiple_choice'/", $block, $am)) {
        $answer = '?';
    } else {
        $answer = $am[1];
    }
    
    // Extract explanation (may be empty)
    if (!preg_match("/answer'\s*,\s*'([^']*)'\s*,/", $block, $exm)) {
        $expl = '';
    } else {
        $expl = $exm[1];
    }
    
    // Collect option rows: look for INSERT INTO question_options lines that follow
    $lines = explode("\n", $block);
    $optionLines = [];
    $inOptions = false;
    foreach ($lines as $line) {
        if (strpos($line, 'INSERT INTO question_options') !== false) {
            $inOptions = true;
        }
        if ($inOptions && strpos($line, 'VALUES') !== false) {
            $optionLines[] = trim($line);
        }
        if ($inOptions && trim($line) == ');' && end($optionLines) !== '') {
            break; // maybe
        }
    }
    
    // Actually, let's just get the following lines after SET @question_id until next INSERT IGNORE INTO topics or INSERT INTO questions
    $questions[] = [
        'index' => $qIndex,
        'topic' => $topic,
        'text' => $qtext,
        'answer' => $answer,
        'expl' => $expl,
        'raw_options' => $optionLines,
        'block' => $block
    ];
}

echo "Parsed " . count($questions) . " question blocks.\n";
foreach (array_slice($questions, 0, 5) as $q) {
    echo "\n--- Q{$q['index']} ---\n";
    echo "Topic: {$q['topic']}\n";
    echo "Text: " . substr($q['text'], 0, 60) . "...\n";
    echo "Answer: {$q['answer']}\n";
    echo "Option lines count: " . count($q['raw_options']) . "\n";
    foreach ($q['raw_options'] as $ol) {
        echo "  $ol\n";
    }
}
echo "\n";
