<?php

$sqlFile = "ofijan (2)_cleaned.sql";
$outputFile = "scratch/new_questions.json";

function cleanSqlString($s) {
    if ($s === 'NULL' || $s === 'null' || $s === null) return null;
    $s = trim($s);
    if (preg_match("/^'(.*)'$/s", $s, $m)) {
        $s = $m[1];
    }
    $s = str_replace("''", "'", $s);
    $s = str_replace("\\'", "'", $s);
    return $s;
}

$handle = fopen($sqlFile, "r");
$questions = [];
$count = 0;

echo "Extracting questions from SQL...\n";

while (($line = fgets($handle)) !== false) {
    if (str_contains($line, "INSERT INTO `questions`")) {
        // Match (id, exam_id, ...)
        // This regex handles (digits, rest_of_values)
        if (preg_match_all("/\((\d+),\s*(.*?)\)(?:,|;)/", $line, $matches, PREG_SET_ORDER)) {
            foreach ($matches as $m) {
                $m_id = $m[1];
                $m_rest = $m[2];
                
                // Split m_rest by comma, but respect single quotes
                // Simplified split: look for '...' or NULL or numbers
                preg_match_all("/'(?:''|[^'])*'|NULL|\d+/", $m_rest, $parts);
                $parts = $parts[0];
                
                if (count($parts) >= 14) {
                    $q = [
                        'id' => $m_id,
                        'exam_id' => $parts[0],
                        'order_number' => $parts[1],
                        'topic_id' => $parts[2],
                        'question_text' => cleanSqlString($parts[3]),
                        'instruction' => cleanSqlString($parts[4]),
                        'question_image' => cleanSqlString($parts[5]),
                        'question_type' => cleanSqlString($parts[6]),
                        'created_by' => $parts[7],
                        'approved' => $parts[8],
                        'explanation' => cleanSqlString($parts[9]),
                        'answer' => cleanSqlString($parts[10]),
                        'points' => $parts[11],
                        'created_at' => cleanSqlString($parts[12]),
                        'updated_at' => cleanSqlString($parts[13])
                    ];
                    $questions[] = $q;
                    $count++;
                    if ($count >= 100) break 2;
                }
            }
        }
    }
}
fclose($handle);

file_put_contents($outputFile, json_encode($questions, JSON_PRETTY_PRINT));
echo "Extracted $count questions to $outputFile\n";
