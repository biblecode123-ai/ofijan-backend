<?php

$sqlFile = "ofijan (2)_cleaned.sql";
$seederFile = "database/seeders/Academic/QuestionSeeder.php";

echo "Starting PHP processing script...\n";

function cleanSqlString($s) {
    if ($s === 'NULL' || $s === 'null' || $s === null) return null;
    $s = trim($s);
    // Remove wrapping quotes if they exist
    if (preg_match("/^'(.*)'$/s", $s, $m)) {
        $s = $m[1];
    }
    // Fix common escapes
    $s = str_replace("''", "'", $s);
    $s = str_replace("\\'", "'", $s);
    return $s;
}

function extractAnswerFromExplanation($explanation) {
    if (!$explanation) return null;
    $patterns = [
        "/Answer:\s*([A-D])/i",
        "/Correct Answer:\s*([A-D])/i",
        "/Answer is\s*([A-D])/i",
        "/<strong>Answer<\/strong>:\s*<strong>([A-D])<\/strong>/i",
        "/✅\s*([A-D])/i",
        "/([A-D])\)\s*is correct/i",
        "/option\s*([A-D])\s*is the best/i",
        "/answer is\s*<strong>([A-D])<\/strong>/i",
        "/([A-D])\.\s.*is the drug/i",
        "/<strong>([A-D])\. .*<\/strong>/i"
    ];
    foreach ($patterns as $pattern) {
        if (preg_match($pattern, $explanation, $matches)) {
            return strtolower($matches[1]);
        }
    }
    return null;
}

// 1. Parse existing data
echo "Reading $seederFile...\n";
$content = file_get_contents($seederFile);
// Match [...] blocks that start with 'id'
preg_match_all("/\[\s*'id'.*?\]/s", $content, $entries);

$existingQuestions = [];
foreach ($entries[0] as $entry) {
    // Extract key => value pairs
    // Keys: id, exam_id, order_number, topic_id, question_text, instruction, question_image, question_type, created_by, approved, explanation, answer, points, created_at, updated_at, deleted_at
    $keys = ['id', 'exam_id', 'order_number', 'topic_id', 'question_text', 'instruction', 'question_image', 'question_type', 'created_by', 'approved', 'explanation', 'answer', 'points', 'created_at', 'updated_at', 'deleted_at'];
    $d = [];
    foreach ($keys as $key) {
        if (preg_match("/'$key'\s*=>\s*(NULL|'.*?'|null|'.*?')/s", $entry, $kv)) {
            $d[$key] = cleanSqlString($kv[1]);
        }
    }
    
    // Clean up if it was double-wrapped or escaped
    foreach ($d as $k => $v) {
        if (is_string($v)) {
            if (str_starts_with($v, "'") && str_ends_with($v, "'")) $v = substr($v, 1, -1);
            $d[$k] = str_replace("\\'", "'", $v);
        }
    }

    if (empty($d['answer']) || $d['answer'] == 'null') {
        $ans = extractAnswerFromExplanation($d['explanation'] ?? '');
        if ($ans) $d['answer'] = $ans;
    }
    
    if (!empty($d['id'])) {
        $existingQuestions[$d['id']] = $d;
    }
}
echo "Parsed " . count($existingQuestions) . " existing questions.\n";

// 2. Extract more from SQL
if (file_exists($sqlFile)) {
    echo "Reading $sqlFile...\n";
    $handle = fopen($sqlFile, "r");
    $newQuestionsCount = 0;
    while (($line = fgets($handle)) !== false) {
        if (str_contains($line, "INSERT INTO `questions`")) {
            // SQL might have many rows in one INSERT
            preg_match_all("/\((\d+),\s*(.*?)\)/", $line, $matches, PREG_SET_ORDER);
            foreach ($matches as $m) {
                $m_id = $m[1];
                if (isset($existingQuestions[$m_id])) continue;
                
                // Parts are comma separated, but strings can contain commas
                // Using a regex to split SQL values
                preg_match_all("/'(?:''|[^'])*'|NULL|\d+/", $m[2], $parts);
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
                        'updated_at' => cleanSqlString($parts[13]),
                        'deleted_at' => null
                    ];
                    
                    if (empty($q['answer']) || $q['answer'] == 'null') {
                        $ans = extractAnswerFromExplanation($q['explanation']);
                        if ($ans) $q['answer'] = $ans;
                    }
                    
                    $existingQuestions[$m_id] = $q;
                    $newQuestionsCount++;
                    if ($newQuestionsCount >= 50) break 2;
                }
            }
        }
    }
    fclose($handle);
    echo "Found $newQuestionsCount new questions from SQL.\n";
}

// 3. Generate output
echo "Generating output...\n";
$output = "<?php\n\nnamespace Database\Seeders\Academic;\n\nuse Illuminate\Database\Seeder;\nuse Illuminate\Support\Facades\DB;\n\nclass QuestionSeeder extends Seeder\n{\n    public function run(): void\n    {\n        \$data = [\n";

foreach ($existingQuestions as $q) {
    $output .= "            [\n";
    foreach ($q as $k => $v) {
        if ($v === null || $v === 'null' || $v === 'NULL') {
            $output .= "                '$k' => null,\n";
        } else {
            // Standardize: no double wrapping, clean escapes
            $val = str_replace("'", "\\'", $v);
            $output .= "                '$k' => '$val',\n";
        }
    }
    $output .= "            ],\n";
}

$output .= "        ];\n\n        foreach (array_chunk(\$data, 200) as \$chunk) {\n            DB::table('questions')->insert(\$chunk);\n        }\n        \$this->command->info(\"Seeded \" . count(\$data) . \" records into 'questions'.\");\n    }\n}\n";

file_put_contents($seederFile, $output);
echo "Done! Updated " . count($existingQuestions) . " total records in $seederFile.\n";
