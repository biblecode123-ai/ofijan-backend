<?php
$content = file_get_contents('rawdat/infromation system 2018.txt');
$vPos = stripos($content, '793');
echo "--- Context around 793 ---\n";
echo substr($content, $vPos, 1000);
echo "\n--- End ---\n";
