<?php
$content = file_get_contents('routes/api.php');
$lines = explode("\n", $content);
$open = 0;
foreach ($lines as $i => $line) {
    $lineNum = $i + 1;
    $openedInLine = substr_count($line, '{');
    $closedInLine = substr_count($line, '}');
    $open += $openedInLine;
    $open -= $closedInLine;
    if ($open < 0) {
        echo "Line $lineNum: Unbalanced closing brace! (Level: $open)\n";
    }
}
echo "Final level: $open\n";
