<?php

$filePath = 'database/seeders/Refactored/QuestionsSeeder.php';
$content = file_get_contents($filePath);

$tokens = token_get_all($content);
$output = '';

$targetKeys = ["'question_text'", "'answer'", "'explanation'", '"question_text"', '"answer"', '"explanation"'];

$inTargetKey = false;
$expectingValue = false;

foreach ($tokens as $token) {
    if (is_array($token)) {
        $tokenId = $token[0];
        $tokenText = $token[1];

        if ($tokenId === T_CONSTANT_ENCAPSED_STRING) {
            if ($expectingValue && $inTargetKey) {
                // This is the string we want to clean
                // First, evaluate the string to get the real value
                $realValue = eval("return $tokenText;");
                
                // Clean the value
                $realValue = strip_tags($realValue);
                $realValue = str_replace(["\r\n", "\n", "\r", "\t"], " ", $realValue);
                $realValue = str_replace('&nbsp;', ' ', $realValue);
                $realValue = preg_replace('/\s+/', ' ', $realValue);
                $realValue = trim($realValue);

                // Escape it back
                $escapedValue = "'" . addcslashes($realValue, "'\\") . "'";
                $output .= $escapedValue;

                $expectingValue = false;
                $inTargetKey = false;
            } else {
                // Check if this is one of our target keys
                if (in_array($tokenText, $targetKeys)) {
                    $inTargetKey = true;
                }
                $output .= $tokenText;
            }
        } elseif ($tokenId === T_DOUBLE_ARROW) {
            if ($inTargetKey) {
                $expectingValue = true;
            }
            $output .= $tokenText;
        } elseif ($tokenId === T_WHITESPACE) {
            $output .= $tokenText;
        } else {
            // Some other token (like commas, arrays, etc.)
            // If we hit something else before the value, we might have lost the sequence
            if ($expectingValue && $tokenId !== T_WHITESPACE) {
                $expectingValue = false;
                $inTargetKey = false;
            }
            $output .= $tokenText;
        }
    } else {
        // String tokens like ',', '[', ']'
        $tokenText = $token;
        if ($expectingValue && trim($tokenText) !== '') {
            $expectingValue = false;
            $inTargetKey = false;
        }
        $output .= $tokenText;
    }
}

file_put_contents($filePath, $output);
echo "QuestionsSeeder.php properly cleaned and written.\n";

