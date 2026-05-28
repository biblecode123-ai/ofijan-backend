<?php

$content = file_get_contents(__DIR__ . '/../Geography 2017 Exam Questions.txt');

// Split by Question \d+: pattern
$pattern = '/(?:\r?\n|^)Question\s+(\d+):\s*(.*?)(?=(?:\r?\n\s*Question\s+\d+:|$))/s';
preg_match_all($pattern, $content, $matches, PREG_SET_ORDER);

echo "Total questions matched: " . count($matches) . "\n\n";

$issues = [];
foreach ($matches as $match) {
    $num = $match[1];
    $qContent = trim($match[2]);
    
    // Extract Answer
    $answer = null;
    if (preg_match('/Answer:\s*([A-D])/i', $qContent, $ansMatch)) {
        $answer = strtoupper($ansMatch[1]);
    }
    
    // Extract Topic
    $topic = null;
    if (preg_match('/Topic:\s*(.*?)(?=\r?\n\s*Explanation:|$)/is', $qContent, $topMatch)) {
        $topic = trim($topMatch[1]);
    }
    
    // Extract Explanation
    $explanation = null;
    if (preg_match('/Explanation:\s*(.*?)(?=\r?\n\s*Topic:|$)/is', $qContent, $expMatch)) {
        $explanation = trim($expMatch[1]);
    } elseif (preg_match('/Explanation:\s*(.*?)$/is', $qContent, $expMatch)) {
        $explanation = trim($expMatch[1]);
    }
    
    // Clean content to extract question stem and options
    $cleanContent = preg_replace('/Answer:\s*([A-D]).*$/is', '', $qContent);
    $cleanContent = preg_replace('/Explanation:.*$/is', '', $cleanContent);
    $cleanContent = preg_replace('/Topic:.*$/is', '', $cleanContent);
    $cleanContent = trim($cleanContent);
    
    // Remove "Options:" label if present
    $cleanContent = preg_replace('/^Options:\s*/i', '', $cleanContent);
    $cleanContent = trim($cleanContent);
    
    // Extract options
    $options = [];
    $optionPattern = '/([A-D])\.\s*(.*?)(?=(?:\r?\n\s*[A-D]\.|$))/s';
    preg_match_all($optionPattern, $cleanContent, $optMatches, PREG_SET_ORDER);
    
    foreach ($optMatches as $optMatch) {
        $options[strtoupper($optMatch[1])] = trim($optMatch[2]);
    }
    
    // Ensure all 4 options are present or default them
    foreach (['A', 'B', 'C', 'D'] as $letter) {
        if (!isset($options[$letter])) {
            $options[$letter] = "N/A";
        }
    }
    ksort($options);
    
    // Question stem is the part before the options
    $questionStem = preg_replace('/[A-D]\.\s*(.*?)(?=(?:\r?\n\s*[A-D]\.|$))/s', '', $cleanContent);
    $questionStem = trim(preg_replace('/^Options:\s*/i', '', $questionStem));
    
    // Clean up any remaining artifacts like Batch/Shutterstock lines from stem
    $questionStem = preg_replace('/^(?:Batch\s+\d+.*?|Shutterstock|Explore)\s*\r?\n/im', '', $questionStem);
    $questionStem = trim($questionStem);
    
    if (!$answer || !$topic || $options['A'] === 'N/A') {
        $issues[] = [
            'number' => $num,
            'answer' => $answer,
            'topic' => $topic,
            'options' => $options,
            'stem' => substr($questionStem, 0, 50) . '...'
        ];
    }
    
    if ($num <= 3 || $num >= 98) {
        echo "Question #{$num}:\n";
        echo "Stem: $questionStem\n";
        echo "Options:\n";
        foreach ($options as $k => $v) {
            echo "  $k: $v\n";
        }
        echo "Answer: $answer\n";
        echo "Topic: $topic\n";
        echo "Explanation: $explanation\n";
        echo "-----------------------------------------\n";
    }
}

if (!empty($issues)) {
    echo "\nIssues found: " . count($issues) . "\n";
    foreach ($issues as $issue) {
        echo "Issue in Question #{$issue['number']}: Answer={$issue['answer']}, Topic={$issue['topic']}, Stem={$issue['stem']}\n";
    }
}
