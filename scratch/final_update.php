<?php

$seederPath = 'database/seeders/Academic/QuestionSeeder.php';
$sqlPath = 'ofijan (2)_cleaned.sql';

function clean($v) {
    if ($v === null || strtolower($v) === 'null') return null;
    $v = trim($v, " '");
    $v = str_replace(["\\'", "''"], "'", $v);
    return $v == 'null' ? null : $v;
}

function getAns($exp) {
    if (!$exp) return null;
    if (preg_match("/Answer:?\s*<strong>([A-D])<\/strong>/i", $exp, $m)) return strtolower($m[1]);
    if (preg_match("/Answer:?\s*([A-D])\./i", $exp, $m)) return strtolower($m[1]);
    if (preg_match("/<strong>([A-D])\. /i", $exp, $m)) return strtolower($m[1]);
    return null;
}

$content = file_get_contents($seederPath);
preg_match_all("/\[\s*'id'\s*=>.*?\]/s", $content, $matches);
$questions = [];
$ids = [];
foreach ($matches[0] as $m) {
    preg_match_all("/'(\w+)'\s*=>\s*(NULL|null|'.*?')/s", $m, $kv);
    $q = [];
    foreach ($kv[1] as $i => $k) $q[$k] = clean($kv[2][$i]);
    if (isset($q['id'])) {
        if (empty($q['answer']) || $q['answer'] == 'null') $q['answer'] = getAns($q['explanation'] ?? '');
        $questions[] = $q;
        $ids[$q['id']] = true;
    }
}

if (file_exists($sqlPath)) {
    $sql = file_get_contents($sqlPath);
    if (preg_match("/INSERT INTO `questions`.*?VALUES\s*(.*);/sU", $sql, $m)) {
        preg_match_all("/\((\d+),\s*(.*?)\)(?:,|\s*;)/s", $m[1], $rows, PREG_SET_ORDER);
        $count = 0;
        foreach ($rows as $r) {
            $id = $r[1];
            if (isset($ids[$id])) continue;
            preg_match_all("/'(?:''|[^'])*'|NULL|\d+/", $r[2], $p);
            $p = $p[0];
            if (count($p) >= 12) {
                $nq = [
                    'id' => $id, 'exam_id' => clean($p[0]), 'order_number' => clean($p[1]), 'topic_id' => clean($p[2]),
                    'question_text' => clean($p[3]), 'instruction' => clean($p[4]), 'question_image' => null,
                    'question_type' => clean($p[6]), 'created_by' => clean($p[7]), 'approved' => clean($p[8]),
                    'explanation' => clean($p[9]), 'answer' => clean($p[10]), 'points' => clean($p[11]),
                    'created_at' => clean($p[12]), 'updated_at' => clean($p[13]), 'deleted_at' => null
                ];
                if (empty($nq['answer'])) $nq['answer'] = getAns($nq['explanation']);
                $questions[] = $nq;
                $ids[$id] = true;
                if (++$count >= 50) break;
            }
        }
    }
}

$out = "<?php\n\nnamespace Database\Seeders\Academic;\n\nuse Illuminate\Database\Seeder;\nuse Illuminate\Support\Facades\DB;\n\nclass QuestionSeeder extends Seeder\n{\n    public function run(): void\n    {\n        \$data = [\n";
foreach ($questions as $q) {
    $out .= "            [\n";
    foreach ($q as $k => $v) $out .= "                '$k' => " . ($v === null ? "null" : "'" . str_replace("'", "\\'", $v) . "'") . ",\n";
    $out .= "            ],\n";
}
$out .= "        ];\n        foreach (array_chunk(\$data, 200) as \$chunk) DB::table('questions')->insert(\$chunk);\n        \$this->command->info(\"Seeded \" . count(\$data) . \" records.\");\n    }\n}\n";
file_put_contents($seederPath, $out);
echo "Updated " . count($questions) . " questions.";
