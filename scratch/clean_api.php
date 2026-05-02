<?php
$content = file_get_contents('routes/api.php');
$lines = explode("\n", $content);
// Remove lines 473 to 755 (0-indexed: 472 to 754)
$newLines = array_merge(
    array_slice($lines, 0, 472),
    array_slice($lines, 755)
);
file_put_contents('routes/api.php', implode("\n", $newLines));
echo "Cleaned api.php\n";
