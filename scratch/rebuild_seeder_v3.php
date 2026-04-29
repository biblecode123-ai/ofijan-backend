<?php

$sqlPath = 'ofijan (2)_cleaned.sql';
$seederPath = 'database/seeders/Academic/QuestionSeeder.php';

function clean($v) {
    if ($v === null || strtolower($v) === 'null' || $v === "''" || $v === "") return null;
    $v = trim($v);
    // Remove \' and \'
    if (str_starts_with($v, "\\'") && str_ends_with($v, "\\'")) {
        $v = substr($v, 2, -2);
    }
    // Remove ' and '
    if (str_starts_with($v, "'") && str_ends_with($v, "'")) {
        $v = substr($v, 1, -1);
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
    
    if ($inQuestions && preg_match("/\((.*)\)(?:,|;)/", $trimmed, $m)) {
        $parts = str_getcsv($m[1], ",", "'");
        
        if (count($parts) >= 15) {
            $nq = [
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
            
            if (empty($nq['answer']) || $nq['answer'] == 'null') {
                $ans = getAns($nq['explanation']);
                if ($ans) $nq['answer'] = $ans;
            }
            
            $questions[] = $nq;
            $count++;
            if ($count >= 300) break;
        }
    } else if ($inQuestions && str_contains($trimmed, "INSERT INTO")) {
        if (!str_contains($trimmed, "`questions`")) $inQuestions = false;
    }
}
fclose($handle);

echo "Extracted $count questions from SQL.\n";

$out = "<?php\n\nnamespace Database\Seeders\Academic;\n\nuse Illuminate\Database\Seeder;\nuse Illuminate\Support\Facades\DB;\n\nclass QuestionSeeder extends Seeder\n{\n    public function run(): void\n    {\n        \$data = [\n";
foreach ($questions as $q) {
    $out .= "            [\n";
    foreach ($q as $k => $v) {
        if ($v === null) {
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
