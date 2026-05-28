<?php

$content = file_get_contents(__DIR__ . '/../economic.txt');

// Split by question number pattern (e.g. "1. ", "2. ", etc. at the start of a line/string)
$pattern = '/(?:\r?\n|^)(\d+)\.\s+(.*?)(?=\r?\n\s*\d+\.\s+|$)/s';
preg_match_all($pattern, $content, $matches, PREG_SET_ORDER);

echo "Total questions matched: " . count($matches) . "\n\n";

$issues = [];
foreach ($matches as $match) {
    $num = $match[1];
    $qContent = trim($match[2]);
    
    // Extract answer
    $answer = null;
    if (preg_match('/Answer:\s*([A-D])/i', $qContent, $ansMatch)) {
        $answer = strtoupper($ansMatch[1]);
    }
    
    // Extract topic
    $topic = null;
    if (preg_match('/Topic:\s*(.*?)$/is', $qContent, $topMatch)) {
        $topic = trim($topMatch[1]);
    }
    
    // Extract explanation
    $explanation = null;
    if (preg_match('/Explanation:\s*(.*?)(?=\n\s*Topic:|$)/is', $qContent, $expMatch)) {
        $explanation = trim($expMatch[1]);
    }
    
    // Remove answer, explanation, topic from content to parse options/question stem
    $cleanContent = preg_replace('/Answer:\s*([A-D]).*$/is', '', $qContent);
    $cleanContent = preg_replace('/Explanation:.*$/is', '', $cleanContent);
    $cleanContent = preg_replace('/Topic:.*$/is', '', $cleanContent);
    $cleanContent = trim($cleanContent);
    
    // Extract options
    $options = [];
    $optionPattern = '/([A-D])\.\s*(.*?)(?=(?:[A-D]\.|$))/s';
    preg_match_all($optionPattern, $cleanContent, $optMatches, PREG_SET_ORDER);
    
    foreach ($optMatches as $optMatch) {
        $options[strtoupper($optMatch[1])] = trim($optMatch[2]);
    }
    
    // Question stem is what remains after removing options
    $questionStem = preg_replace('/[A-D]\.\s*(.*?)(?=(?:[A-D]\.|$))/s', '', $cleanContent);
    $questionStem = trim($questionStem);
    
    // If options are empty, let's see if we can deduce them
    if (empty($options)) {
        // Check if there are values inside the question content that look like answers, or if we should parse them manually
        // For example, in Q75: "Answer: A (2.2 million)". We can make option A = "2.2 million" and others empty or placeholder
        if ($answer) {
            // Try to extract the answer text from "Answer: A (some text)"
            if (preg_match('/Answer:\s*[A-D]\s*\((.*?)\)/i', $qContent, $ansTextMatch)) {
                $options[$answer] = trim($ansTextMatch[1]);
            } else {
                $options[$answer] = "Correct Answer";
            }
            // Add placeholders for other options so we have 4 options
            foreach (['A', 'B', 'C', 'D'] as $letter) {
                if (!isset($options[$letter])) {
                    $options[$letter] = "N/A";
                }
            }
            ksort($options);
        }
    }
    
    // Check for missing elements
    if (!$answer || !$topic || empty($options)) {
        $issues[] = [
            'number' => $num,
            'answer' => $answer,
            'topic' => $topic,
            'options_count' => count($options),
            'options' => $options,
            'question_stem' => substr($questionStem, 0, 50) . '...'
        ];
    }
    
    if ($num <= 3 || $num >= 74) {
        echo "Question #{$num}:\n";
        echo "Stem: " . substr($questionStem, 0, 100) . "\n";
        echo "Options:\n";
        foreach ($options as $k => $v) {
            echo "  $k: $v\n";
        }
        echo "Answer: $answer\n";
        echo "Topic: $topic\n";
        echo "Explanation: " . substr($explanation, 0, 100) . "\n";
        echo "-----------------------------------------\n";
    }
}

if (!empty($issues)) {
    echo "\nIssues found: " . count($issues) . "\n";
    print_r($issues);
}
