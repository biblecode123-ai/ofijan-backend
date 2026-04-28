<?php
$handle = fopen('ofijan (2).sql', 'r');
$targetPos = 15944273; // from previous output
fseek($handle, $targetPos - 200); // back up a bit

$lines = [];
for ($i = 0; $i < 10; $i++) {
    $lines[] = fgets($handle);
}
fclose($handle);

echo implode('', $lines);
