<?php
$file = 'extracted_questions.sql';
$content = file_get_contents($file);
$content = str_replace("\\'", "''", $content);
file_put_contents($file, $content);
echo "Quotes fixed.\n";
