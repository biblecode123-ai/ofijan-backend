<?php
$examFile = 'C:/Users/PC/Documents/ofijan-backend/database/data/chemical_exam.txt';
$answersFile = 'C:/Users/PC/Documents/ofijan-backend/database/data/answers.txt';

$examContent = file_get_contents($examFile);
$answers = file($answersFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

// Split into questions (heuristic: question lines tend to be longer and end with '?' or ':')
// This is not perfect, but we'll try to group them.
// The exam has 96 questions. Let's try to extract blocks of 5 lines.

$lines = explode("\n", $examContent);
$cleanLines = [];
foreach ($lines as $line) {
    $line = trim($line);
    if (!empty($line)) $cleanLines[] = $line;
}

$questions = [];
$i = 0;
while ($i < count($cleanLines)) {
    // A question block is usually 5 lines: Question + 4 options
    $text = $cleanLines[$i];
    $options = [
        $cleanLines[$i+1] ?? '',
        $cleanLines[$i+2] ?? '',
        $cleanLines[$i+3] ?? '',
        $cleanLines[$i+4] ?? ''
    ];
    
    $answer = $answers[count($questions)] ?? 'A';
    $answerIndex = ord(strtoupper($answer)) - ord('A');
    
    $questionData = [
        'text' => $text,
        'options' => []
    ];
    
    foreach ($options as $index => $optText) {
        $questionData['options'][] = [
            'text' => $optText,
            'is_correct' => ($index === $answerIndex ? 1 : 0)
        ];
    }
    
    $questions[] = $questionData;
    $i += 5;
}

echo "<?php\n\nreturn " . var_export($questions, true) . ";";
