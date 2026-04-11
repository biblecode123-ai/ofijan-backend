<?php

exec("cd /home/barakajz/ofijan.barakaagroplc.com/ofijan-backend && git pull origin main 2>&1", $output);

echo "<pre>";
print_r($output);
echo "</pre>";