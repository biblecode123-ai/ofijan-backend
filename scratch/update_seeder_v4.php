<?php

$seederPath = 'database/seeders/Academic/QuestionSeeder.php';
$sqlPath = 'ofijan (2)_cleaned.sql';
$outputPath = 'database/seeders/Academic/QuestionSeeder.php';

echo "Reading existing seeder...\n";
$content = file_get_contents($seederPath);

// Better clean function
function cleanValue($val) {
    if ($val === null || strtolower($val) === 'null') return null;
    $val = trim($val);
    
    // Check if it's '\'string\'' or 'string' or string
    if (preg_match("/^'\\\\'(.*)\\\\''$/s", $val, $m)) {
        $val = $m[1];
    } elseif (preg_match("/^'(.*)'$/s", $val, $m)) {
        $val = $m[1];
    }
    
    // Fix escapes
    $val = str_replace("\\'", "'", $val);
    $val = str_replace("''", "'", $val);
    
    // If it's literally the string 'null', return real null
    if (strtolower($val) === 'null') return null;
    
    return $val;
}

function extractAnswer($explanation) {
    if (!$explanation) return null;
    $patterns = [
        "/Answer:\s*([A-D])/i",
        "/Correct Answer:\s*([A-D])/i",
        "/Answer is\s*([A-D])/i",
        "/<strong>Answer<\/strong>:\s*<strong>([A-D])<\/strong>/i",
        "/✅\s*([A-D])/i",
        "/([A-D])\.\s.*is the drug/i",
        "/<strong>([A-D])\. .*<\/strong>/i",
        "/Final Answer:\s*<strong>([A-D])\./i"
    ];
    foreach ($patterns as $pattern) {
        if (preg_match($pattern, $explanation, $matches)) {
            return strtolower($matches[1]);
        }
    }
    return null;
}

// Parse existing questions
echo "Parsing existing questions...\n";
// Find the block between $data = [ and ];
if (preg_match("/\\\$data\s*=\s*\[(.*)\];\s*foreach/s", $content, $m)) {
    $dataBlock = $m[1];
    // Find all [...] entries
    preg_match_all("/\[(.*?)\]/s", $dataBlock, $entries);
    $questions = [];
    $existingIds = [];
    
    foreach ($entries[1] as $entry) {
        $q = [];
        // Extract key-value pairs
        preg_match_all("/'(\w+)'\s*=>\s*(NULL|null|'.*?'|'.*?')/s", $entry, $kv);
        foreach ($kv[1] as $index => $key) {
            $q[$key] = cleanValue($kv[2][$index]);
        }
        
        if (isset($q['id'])) {
            if (empty($q['answer']) || $q['answer'] === 'null') {
                $ans = extractAnswer($q['explanation'] ?? '');
                if ($ans) $q['answer'] = $ans;
            }
            $questions[] = $q;
            $existingIds[$q['id']] = true;
        }
    }
} else {
    echo "Could not find \$data block in seeder!\n";
    exit(1);
}

echo "Found " . count($questions) . " existing questions.\n";

// Parse SQL for NEW questions
if (file_exists($sqlPath)) {
    echo "Reading SQL file for new questions...\n";
    $handle = fopen($sqlPath, 'r');
    $newCount = 0;
    $inQuestions = false;
    
    while (($line = fgets($handle)) !== false) {
        if (str_contains($line, "INSERT INTO `questions`")) {
            $inQuestions = true;
            continue;
        }
        
        if ($inQuestions) {
            // Check if line looks like a value row: (id, ...)
            if (preg_match("/^\((\d+),\s*(.*)\)(?:,|;)/", trim($line), $m)) {
                $id = $m[1];
                if (!isset($existingIds[$id])) {
                    $rest = $m[2];
                    preg_match_all("/'(?:''|[^'])*'|NULL|\d+/", $rest, $parts);
                    $parts = $parts[0];
                    
                    if (count($parts) >= 12) {
                        $newQ = [
                            'id' => $id,
                            'exam_id' => trim($parts[0], "'"),
                            'order_number' => trim($parts[1], "'"),
                            'topic_id' => trim($parts[2], "'"),
                            'question_text' => str_replace("''", "'", trim($parts[3] ?? '', "'")),
                            'instruction' => ($parts[4] ?? 'NULL') === 'NULL' ? null : str_replace("''", "'", trim($parts[4], "'")),
                            'question_image' => ($parts[5] ?? 'NULL') === 'NULL' ? null : trim($parts[5], "'"),
                            'question_type' => trim($parts[6] ?? 'multiple_choice', "'"),
                            'created_by' => trim($parts[7] ?? '1', "'"),
                            'approved' => trim($parts[8] ?? '1', "'"),
                            'explanation' => ($parts[9] ?? 'NULL') === 'NULL' ? null : str_replace("''", "'", trim($parts[9], "'")),
                            'answer' => ($parts[10] ?? 'NULL') === 'NULL' ? null : trim($parts[10], "'"),
                            'points' => trim($parts[11] ?? '1', "'"),
                            'created_at' => str_replace("''", "'", trim($parts[12] ?? '', "'")),
                            'updated_at' => str_replace("''", "'", trim($parts[13] ?? '', "'")),
                        ];
                        
                        if (empty($newQ['answer'])) {
                            $ans = extractAnswer($newQ['explanation']);
                            if ($ans) $newQ['answer'] = $ans;
                        }
                        
                        $questions[] = $newQ;
                        $existingIds[$id] = true;
                        $newCount++;
                        if ($newCount >= 50) break;
                    }
                }
            } elseif (str_contains($line, "INSERT INTO")) {
                // If we hit another table, stop looking for questions
                if (!str_contains($line, "`questions`")) $inQuestions = false;
            }
        }
    }
    fclose($handle);
    echo "Added $newCount new questions from SQL.\n";
}

// Generate new file content
$newContent = "<?php\n\nnamespace Database\Seeders\Academic;\n\nuse Illuminate\Database\Seeder;\nuse Illuminate\Support\Facades\DB;\n\nclass QuestionSeeder extends Seeder\n{\n    public function run(): void\n    {\n        \$data = [\n";

foreach ($questions as $q) {
    $newContent .= "            [\n";
    foreach ($q as $k => $v) {
        if ($v === null || $v === 'null' || $v === 'NULL') {
            $newContent .= "                '$k' => null,\n";
        } else {
            $escaped = str_replace("'", "\\'", $v);
            $newContent .= "                '$k' => '$escaped',\n";
        }
    }
    // Final check for missing fields
    if (!isset($q['deleted_at'])) $newContent .= "                'deleted_at' => null,\n";
    
    $newContent .= "            ],\n";
}

$newContent .= "        ];\n\n        foreach (array_chunk(\$data, 200) as \$chunk) {\n            DB::table('questions')->insert(\$chunk);\n        }\n        \$this->command->info(\"Seeded \" . count(\$data) . \" records into 'questions'.\");\n    }\n}\n";

file_put_contents($outputPath, $newContent);
echo "Successfully updated seeder with " . count($questions) . " total questions.\n";
