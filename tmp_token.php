<?php
// Use PHP's tokenizer to robustly get the heredoc string, then count questions.
$src = file_get_tokens ? null : null;
$c = file_get_contents(__DIR__ . '/generate_exam_seeders.php');
$tokens = token_get_all($c);
$rawData = null;
for ($i = 0; $i < count($tokens); $i++) {
    $t = $tokens[$i];
    if (is_array($t) && $t[0] === T_VARIABLE && $t[1] === '$rawData') {
        // next non-trivial token should be = then a string
        for ($j = $i + 1; $j < count($tokens); $j++) {
            if (is_string($tokens[$j])) { continue; }
            if ($tokens[$j][0] === T_WHITESPACE) { continue; }
            if ($tokens[$j][0] === T_CONSTANT_ENCAPSED_STRING || $tokens[$j][0] === T_START_HEREDOC) {
                // found assignment target
            }
            // We'll just grab the next string/heredoc token
            if ($tokens[$j][0] === T_START_HEREDOC) {
                // find the T_END_HEREDOC / string
                for ($k = $j + 1; $k < count($tokens); $k++) {
                    if (is_array($tokens[$k]) && in_array($tokens[$k][0], [T_END_HEREDOC, T_STRING, T_CONSTANT_ENCAPSED_STRING], true)) {
                        $rawData = $tokens[$k][1];
                        break;
                    }
                    if (is_array($tokens[$k]) && $tokens[$k][0] === T_END_HEREDOC) {
                        $rawData = $tokens[$k][1];
                        break;
                    }
                }
            }
            if ($tokens[$j][0] === T_CONSTANT_ENCAPSED_STRING) {
                // raw nowdoc: token value includes quotes
                $rawData = $tokens[$j][1];
            }
            break;
        }
        break;
    }
}
echo "rawData raw (via tokenizer) first 200: " . substr((string)$rawData, 0, 200) . "\n";
echo "rawData is null? " . ($rawData === null ? 'YES' : 'no') . "\n";
