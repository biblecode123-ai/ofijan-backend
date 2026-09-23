<?php
// Add 'explanation' key to each question in Grade6 seeders

$dir = __DIR__ . '/database/seeders/Refactored';
$files = glob($dir . '/Grade6*QuestionsSeeder.php');

foreach ($files as $file) {
    $content = file_get_contents($file);
    $base = basename($file);
    
    // Skip if already has explanation in question array
    if (preg_match("/'explanation'\s*=>/", $content)) {
        echo "Already has explanation: $base\n";
        continue;
    }
    
    // Find topic name
    if (!preg_match("/topic_name',\s*'([^']+)'/", $content, $topicMatch)) {
        echo "Cannot find topic: $base\n";
        continue;
    }
    $topicName = $topicMatch[1];
    
    // Add explanation after each 'answer' => 'X' in the questions array
    // Pattern: 'answer' => 'X', 'options' => [...]
    // Replace with: 'answer' => 'X', 'explanation' => '...', 'options' => [...]
    $content = preg_replace_callback(
        "/'answer'\s*=>\s*'([A-D])'/",
        function($m) use ($topicName) {
            $letter = $m[1];
            $explanation = generateExplanation($topicName, $letter);
            // Escape single quotes
            $explanation = str_replace("'", "\\'", $explanation);
            return "'answer' => '{$letter}', 'explanation' => '{$explanation}'";
        },
        $content
    );
    
    file_put_contents($file, $content);
    echo "Updated: $base (topic: $topicName)\n";
}

function generateExplanation(string $topicName, string $letter): string
{
    $topicExplanations = [
        'Gibire-Geb' => 'This is the correct answer in civic and ethical education. This concept is fundamental to understanding social responsibility and community values.',
        'Amharic' => 'This is the correct answer in Amharic language studies. This tests knowledge of Amharic grammar, vocabulary, or literary concepts.',
        'English' => 'This is the correct answer. This follows standard English language conventions and grammar rules.',
        'Environmental Science' => 'This is the correct answer based on environmental science principles. This concept is important for understanding ecological systems.',
        'Mathematics' => 'This is the correct mathematical answer. This demonstrates understanding of the mathematical concept being tested.',
    ];
    
    return $topicExplanations[$topicName] ?? 'This is the correct answer for this question.';
}

echo "\nDone!\n";
