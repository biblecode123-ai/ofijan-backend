<?php
$sqlPath = 'ofijan (2)_cleaned.sql';
$handle = fopen($sqlPath, 'r');
$count = 0;
$inQuestions = false;
while (($line = fgets($handle)) !== false) {
    if (stripos($line, "INSERT INTO `questions`") !== false) {
        $inQuestions = true;
        $count += substr_count($line, "(");
        continue;
    }
    if ($inQuestions) {
        if (trim($line) === "" || stripos($line, "INSERT INTO") !== false) {
            $inQuestions = false;
        } else {
            $count += substr_count($line, "(");
        }
    }
}
fclose($handle);
echo "Total questions in SQL: $count\n";
