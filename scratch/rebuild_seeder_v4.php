<?php

$sqlPath = 'ofijan (2)_cleaned.sql';
$seederPath = 'database/seeders/Academic/QuestionSeeder.php';

function clean($v) {
    if ($v === null || strtolower($v) === 'null' || $v === "''" || $v === "") return null;
    $v = trim($v, " '");
    // Handle \'...\'
    if (str_starts_with($v, "\\'") && str_ends_with($v, "\\'")) {
        $v = substr($v, 2, -2);
    }
    $v = str_replace(["\\'", "''"], "'", $v);
    return $v;
}

function getAns($exp) {
    if (!$exp) return null;
    if (preg_match("/Answer:?\s*<strong>([A-D])<\/strong>/i", $exp, $m)) return strtolower($m[1]);
    if (preg_match("/Answer:?\s*([A-D])\./i", $exp, $m)) return strtolower($m[1]);
    if (preg_match("/<strong>([A-D])\. /i", $exp, $m)) return strtolower($m[1]);
    return null;
}

$handle = fopen($sqlPath, 'r');
$questions = [];
$inQuestions = false;
$count = 0;

while (($line = fgets($handle)) !== false) {
    $trimmed = trim($line);
    if (stripos($trimmed, "INSERT INTO `questions`") !== false) {
        $inQuestions = true;
        continue;
    }
    
    if ($inQuestions) {
        if (preg_match("/\((.*)\)/", $trimmed, $m)) {
            $parts = str_getcsv($m[1], ",", "'");
            if (count($parts) >= 12) {
                $questions[] = [
                    'id' => clean($parts[0]),
                    'exam_id' => clean($parts[1]),
                    'order_number' => clean($parts[2]),
                    'topic_id' => clean($parts[3]),
                    'question_text' => clean($parts[4]),
                    'instruction' => clean($parts[5]),
                    'question_image' => null,
                    'question_type' => clean($parts[7]),
                    'created_by' => clean($parts[8]),
                    'approved' => clean($parts[9]),
                    'explanation' => clean($parts[10]),
                    'answer' => clean($parts[11]),
                    'points' => clean($parts[12]),
                    'created_at' => clean($parts[13]),
                    'updated_at' => clean($parts[14]),
                    'deleted_at' => null
                ];
                $count++;
                if ($count >= 300) break;
            }
        } else if (stripos($trimmed, "INSERT INTO") !== false) {
            $inQuestions = false;
        }
    }
}
fclose($handle);

foreach ($questions as &$q) {
    if (empty($q['answer']) || $q['answer'] == 'null') {
        $q['answer'] = getAns($q['explanation']);
    }
}

$out = "<?php\n\nnamespace Database\Seeders\Academic;\n\nuse Illuminate\Database\Seeder;\nuse Illuminate\Support\Facades\DB;\n\nclass QuestionSeeder extends Seeder\n{\n    public function run(): void\n    {\n        \$data = [\n";
foreach ($questions as $q) {
    $out .= "            [\n";
    foreach ($q as $k => $v) {
        $out .= "                '$k' => " . ($v === null ? "null" : "'" . addslashes($v) . "'") . ",\n";
    }
    $out .= "            ],\n";
}
$out .= "        ];\n\n        foreach (array_chunk(\$data, 100) as \$chunk) {\n            DB::table('questions')->insertOrIgnore(\$chunk);\n        }\n        \$this->command->info(\"Seeded \" . count(\$data) . \" records.\");\n    }\n}\n";

file_put_contents($seederPath, $out);
echo "Done. $count questions.";
