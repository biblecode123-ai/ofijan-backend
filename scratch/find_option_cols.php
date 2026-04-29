<?php
$h = fopen('ofijan (2)_cleaned.sql', 'r');
while (($l = fgets($h)) !== false) {
    if (stripos($l, "INSERT INTO `question_options`") !== false) {
        echo $l;
        break;
    }
}
fclose($h);
