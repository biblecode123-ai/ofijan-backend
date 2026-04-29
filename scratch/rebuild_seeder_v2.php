<?php

$sqlPath = 'ofijan (2)_cleaned.sql';
$seederPath = 'database/seeders/Academic/QuestionSeeder.php';

function clean($v) {
    if ($v === null || strtolower($v) === 'null') return null;
    $v = trim($v);
    // Handle both 'value' and \'value\'
    if (preg_match("/^'(\\\\')?(.*)(\\\\')?'$/s", $v, $m)) {
        $v = $m[2];
    }
    $v = str_replace(["\\'", "''"], "'", $v);
    return $v == 'null' ? null : $v;
}

function getAns($exp) {
    if (!$exp) return null;
    if (preg_match("/Answer:?\s*<strong>([A-D])<\/strong>/i", $exp, $m)) return strtolower($m[1]);
    if (preg_match("/Answer:?\s*([A-D])\./i", $exp, $m)) return strtolower($m[1]);
    if (preg_match("/<strong>([A-D])\. /i", $exp, $m)) return strtolower($m[1]);
    if (preg_match("/Correct Answer is ([A-D])/i", $exp, $m)) return strtolower($m[1]);
    return null;
}

if (!file_exists($sqlPath)) {
    echo "SQL file not found!\n";
    exit(1);
}

echo "Reading SQL file...\n";
$handle = fopen($sqlPath, 'r');
$questions = [];
$count = 0;
$inQuestions = false;

while (($line = fgets($handle)) !== false) {
    $trimmed = trim($line);
    if (str_contains($trimmed, "INSERT INTO `questions`")) {
        $inQuestions = true;
        continue;
    }
    
    if ($inQuestions) {
        // Match (id, rest of columns)
        if (preg_match("/(?:^|,)\s*\((\d+),\s*(.*)\)(?:,|;|$)/", $trimmed, $m)) {
            $id = $m[1];
            $rest = $m[2];
            
            $parts = [];
            $current = '';
            $inQuote = false;
            for ($i = 0; $i < strlen($rest); $i++) {
                $char = $rest[$i];
                // Handle escaped quotes in SQL
                if ($char === "'" && ($i === 0 || $rest[$i-1] !== "\\")) {
                    $inQuote = !$inQuote;
                }
                if ($char === ',' && !$inQuote) {
                    $parts[] = trim($current);
                    $current = '';
                } else {
                    $current .= $char;
                }
            }
            $parts[] = trim($current);
            
            if (count($parts) >= 12) {
                $nq = [
                    'id' => $id,
                    'exam_id' => clean($parts[0]),
                    'order_number' => clean($parts[1]),
                    'topic_id' => clean($parts[2]),
                    'question_text' => clean($parts[3]),
                    'instruction' => clean($parts[4]),
                    'question_image' => null,
                    'question_type' => clean($parts[6]),
                    'created_by' => clean($parts[7]),
                    'approved' => clean($parts[8]),
                    'explanation' => clean($parts[9]),
                    'answer' => clean($parts[10]),
                    'points' => clean($parts[11]),
                    'created_at' => clean($parts[12]),
                    'updated_at' => clean($parts[13]),
                    'deleted_at' => null
                ];
                
                if (empty($nq['answer']) || $nq['answer'] == 'null') {
                    $ans = getAns($nq['explanation']);
                    if ($ans) $nq['answer'] = $ans;
                }
                
                $questions[] = $nq;
                $count++;
                if ($count >= 300) break;
            }
        } else if (str_contains($trimmed, "INSERT INTO") && !str_contains($trimmed, "`questions`")) {
            $inQuestions = false;
        }
    }
}
fclose($handle);

echo "Extracted $count questions from SQL.\n";

$out = "<?php\n\nnamespace Database\Seeders\Academic;\n\nuse Illuminate\Database\Seeder;\nuse Illuminate\Support\Facades\DB;\n\nclass QuestionSeeder extends Seeder\n{\n    public function run(): void\n    {\n        \$data = [\n";
foreach ($questions as $q) {
    $out .= "            [\n";
    foreach ($q as $k => $v) {
        if ($v === null || strtolower($v) === 'null') {
            $out .= "                '$k' => null,\n";
        } else {
            $escaped = addslashes($v);
            $out .= "                '$k' => '$escaped',\n";
        }
    }
    $out .= "            ],\n";
}
$out .= "        ];\n\n        foreach (array_chunk(\$data, 100) as \$chunk) {\n            DB::table('questions')->insertOrIgnore(\$chunk);\n        }\n        \$this->command->info(\"Seeded \" . count(\$data) . \" records into 'questions'.\");\n    }\n}\n";

file_put_contents($seederPath, $out);
echo "Seeder rebuilt successfully with $count records.\n";
