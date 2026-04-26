<?php
$f = fopen('ofijancom_meeas.sql', 'r');
$counts = [];
while (($l = fgets($f)) !== false) {
    if (preg_match('/INSERT INTO `(\w+)`/', $l, $m)) {
        $counts[$m[1]] = ($counts[$m[1]] ?? 0) + 1;
    }
}
arsort($counts);
foreach ($counts as $table => $count) {
    echo "{$table}: {$count}\n";
}
