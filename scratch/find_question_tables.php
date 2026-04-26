<?php
$f = fopen('ofijancom_meeas.sql', 'r');
$tables = [];
while (($l = fgets($f)) !== false) {
    if (preg_match('/INSERT INTO `([^`]*question[^`]*)`/', $l, $m)) {
        $tables[$m[1]] = true;
    }
}
print_r(array_keys($tables));
