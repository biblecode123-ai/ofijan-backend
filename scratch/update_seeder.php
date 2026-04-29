<?php

$seederPath = 'database/seeders/Academic/QuestionSeeder.php';
$sqlPath = 'ofijan (2)_cleaned.sql';
$outputPath = 'database/seeders/Academic/QuestionSeeder.php';

echo "Reading existing seeder...\n";
$content = file_get_contents($seederPath);

// Function to clean the weird '\'String\'' format
function cleanValue($val) {
    if ($val === null || strtolower($val) === 'null') return null;
    $val = trim($val);
    // Remove outer escaped single quotes if they exist
    if (preg_match("/^'\\\\'(.*)\\\\''$/s", $val, $m)) {
        return str_replace("\\'", "'", $m[1]);
    }
    // Remove normal outer single quotes
    if (preg_match("/^'(.*)'$/s", $val, $m)) {
        return str_replace("\\'", "'", $m[1]);
    }
    return str_replace("\\'", "'", $val);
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
// We look for arrays like ['id' => '1', ...]
preg_match_all("/\[\s*'id'\s*=>.*?\]/s", $content, $matches);
$questions = [];
$existingIds = [];

foreach ($matches[0] as $entry) {
    // Extract key-value pairs
    preg_match_all("/'(\w+)'\s*=>\s*(NULL|null|'.*?')/s", $entry, $kv);
    $q = [];
    foreach ($kv[1] as $index => $key) {
        $q[$key] = cleanValue($kv[2][$index]);
    }
    
    if (isset($q['id'])) {
        if (empty($q['answer']) || $q['answer'] === 'null') {
            $ans = extractAnswer($q['explanation']);
            if ($ans) $q['answer'] = $ans;
        }
        $questions[] = $q;
        $existingIds[$q['id']] = true;
    }
}

echo "Found " . count($questions) . " existing questions.\n";

// Parse SQL for NEW questions
if (file_exists($sqlPath)) {
    echo "Reading SQL file for new questions...\n";
    $handle = fopen($sqlPath, 'r');
    $newCount = 0;
    while (($line = fgets($handle)) !== false) {
        if (str_contains($line, "INSERT INTO `questions`")) {
            // SQL values look like (id, exam_id, ...)
            preg_match_all("/\((\d+),\s*(.*?)\)/", $line, $sqlMatches, PREG_SET_ORDER);
            foreach ($sqlMatches as $m) {
                $id = $m[1];
                if (isset($existingIds[$id])) continue;
                
                // Very rough split of SQL values
                preg_match_all("/'(?:''|[^'])*'|NULL|\d+/", $m[2], $parts);
                $parts = $parts[0];
                
                if (count($parts) >= 12) {
                    $newQ = [
                        'id' => $id,
                        'exam_id' => trim($parts[0], "'"),
                        'order_number' => trim($parts[1], "'"),
                        'topic_id' => trim($parts[2], "'"),
                        'question_text' => str_replace("''", "'", trim($parts[3], "'")),
                        'instruction' => $parts[4] === 'NULL' ? null : str_replace("''", "'", trim($parts[4], "'")),
                        'question_image' => $parts[5] === 'NULL' ? null : trim($parts[5], "'"),
                        'question_type' => trim($parts[6], "'"),
                        'created_by' => trim($parts[7], "'"),
                        'approved' => trim($parts[8], "'"),
                        'explanation' => $parts[9] === 'NULL' ? null : str_replace("''", "'", trim($parts[9], "'")),
                        'answer' => $parts[10] === 'NULL' ? null : trim($parts[10], "'"),
                        'points' => trim($parts[11], "'"),
                        'created_at' => str_replace("''", "'", trim($parts[12], "'")),
                        'updated_at' => str_replace("''", "'", trim($parts[13], "'")),
                    ];
                    
                    if (empty($newQ['answer'])) {
                        $ans = extractAnswer($newQ['explanation']);
                        if ($ans) $newQ['answer'] = $ans;
                    }
                    
                    $questions[] = $newQ;
                    $existingIds[$id] = true;
                    $newCount++;
                    if ($newCount >= 50) break 2;
                }
            }
        }
    }
    fclose($handle);
    echo "Added $newCount new questions.\n";
}

// Generate new file content
$newContent = "<?php\n\nnamespace Database\Seeders\Academic;\n\nuse Illuminate\Database\Seeder;\nuse Illuminate\Support\Facades\DB;\n\nclass QuestionSeeder extends Seeder\n{\n    public function run(): void\n    {\n        \$data = [\n";

foreach ($questions as $q) {
    $newContent .= "            [\n";
    foreach ($q as $k => $v) {
        if ($v === null || $v === 'null') {
            $newContent .= "                '$k' => null,\n";
        } else {
            $escaped = str_replace("'", "\\'", $v);
            $newContent .= "                '$k' => '$escaped',\n";
        }
    }
    // Ensure created_at and updated_at exist
    if (!isset($q['created_at'])) $newContent .= "                'created_at' => now(),\n";
    if (!isset($q['updated_at'])) $newContent .= "                'updated_at' => now(),\n";
    if (!isset($q['deleted_at'])) $newContent .= "                'deleted_at' => null,\n";
    
    $newContent .= "            ],\n";
}

$newContent .= "        ];\n\n        foreach (array_chunk(\$data, 200) as \$chunk) {\n            DB::table('questions')->insert(\$chunk);\n        }\n        \$this->command->info(\"Seeded \" . count(\$data) . \" records into 'questions'.\");\n    }\n}\n";

file_put_contents($outputPath, $newContent);
echo "Successfully updated seeder with " . count($questions) . " total questions.\n";
