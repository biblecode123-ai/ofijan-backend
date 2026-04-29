<?php

$sqlPath = 'ofijan (2)_cleaned.sql';
$seederPath = 'database/seeders/Academic/ExamSeeder.php';

function clean($v) {
    if ($v === null || strtolower(trim($v)) === 'null' || $v === "''" || $v === "") return null;
    $v = trim($v, " '");
    if (str_starts_with($v, "\\'") && str_ends_with($v, "\\'")) {
        $v = substr($v, 2, -2);
    }
    $v = str_replace(["\\'", "''"], "'", $v);
    return $v;
}

$handle = fopen($sqlPath, 'r');
$exams = [];
$inExams = false;

while (($line = fgets($handle)) !== false) {
    $trimmed = trim($line);
    if (stripos($trimmed, "INSERT INTO `exams`") !== false) {
        $inExams = true;
        continue;
    }
    
    if ($inExams) {
        if (preg_match_all("/\((.*?)\)(?:,|;|$)/", $trimmed, $matches)) {
            foreach ($matches[1] as $rowContent) {
                $parts = str_getcsv($rowContent, ",", "'");
                if (count($parts) >= 15) {
                    $exams[] = [
                        'id' => clean($parts[0]),
                        'exam_title' => clean($parts[1]),
                        'description' => clean($parts[2]),
                        'password' => clean($parts[3]),
                        'category_id' => clean($parts[4]),
                        'department_id' => clean($parts[5]),
                        'is_active' => clean($parts[6]),
                        'is_premium' => clean($parts[7]),
                        'total_time' => clean($parts[8]),
                        'created_by' => clean($parts[9]),
                        'created_at' => clean($parts[10]),
                        'updated_at' => clean($parts[11]),
                        'deleted_at' => clean($parts[12]),
                        'is_public' => clean($parts[13]),
                        'is_featured' => clean($parts[14]),
                        'allow_student_access_without_login' => clean($parts[15] ?? null),
                    ];
                }
            }
        } else if (stripos($trimmed, "INSERT INTO") !== false) {
            $inExams = false;
        }
    }
}
fclose($handle);

$out = "<?php\n\nnamespace Database\Seeders\Academic;\n\nuse Illuminate\Database\Seeder;\nuse Illuminate\Support\Facades\DB;\n\nclass ExamSeeder extends Seeder\n{\n    public function run(): void\n    {\n        \$data = [\n";
foreach ($exams as $e) {
    $out .= "            [\n";
    foreach ($e as $k => $v) {
        $out .= "                '$k' => " . ($v === null ? "null" : "'" . addslashes($v) . "'") . ",\n";
    }
    $out .= "            ],\n";
}
$out .= "        ];\n\n        foreach (array_chunk(\$data, 100) as \$chunk) {\n            DB::table('exams')->insertOrIgnore(\$chunk);\n        }\n    }\n}\n";

file_put_contents($seederPath, $out);
echo "Generated ExamSeeder.php with " . count($exams) . " records.\n";
