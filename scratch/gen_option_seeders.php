<?php

$sqlPath = 'ofijan (2)_cleaned.sql';
$seederDir = 'database/seeders/Academic';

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
$options = [];
$inOptions = false;
$count = 0;
$fileIndex = 1;
$batchSize = 10000;

function writeSeeder($index, $data) {
    global $seederDir;
    $className = "QuestionOptionSeeder" . $index;
    $path = "$seederDir/$className.php";
    $out = "<?php\n\nnamespace Database\Seeders\Academic;\n\nuse Illuminate\Database\Seeder;\nuse Illuminate\Support\Facades\DB;\n\nclass $className extends Seeder\n{\n    public function run(): void\n    {\n        \$data = [\n";
    foreach ($data as $o) {
        $out .= "            [\n";
        foreach ($o as $k => $v) {
            $out .= "                '$k' => " . ($v === null ? "null" : "'" . addslashes($v) . "'") . ",\n";
        }
        $out .= "            ],\n";
    }
    $out .= "        ];\n\n        foreach (array_chunk(\$data, 500) as \$chunk) {\n            DB::table('question_options')->insertOrIgnore(\$chunk);\n        }\n    }\n}\n";
    file_put_contents($path, $out);
}

while (($line = fgets($handle)) !== false) {
    $trimmed = trim($line);
    if (stripos($trimmed, "INSERT INTO `question_options`") !== false) {
        $inOptions = true;
        continue;
    }
    
    if ($inOptions) {
        if (preg_match_all("/\((.*?)\)(?:,|;|$)/", $trimmed, $matches)) {
            foreach ($matches[1] as $rowContent) {
                $parts = str_getcsv($rowContent, ",", "'");
                if (count($parts) >= 6) {
                    $options[] = [
                        'id' => clean($parts[0]),
                        'question_id' => clean($parts[1]),
                        'option_text' => clean($parts[2]),
                        'option_image' => null,
                        'is_correct' => clean($parts[4]),
                        'created_at' => clean($parts[5]),
                        'updated_at' => clean($parts[6] ?? null),
                    ];
                    $count++;
                    if (count($options) >= $batchSize) {
                        writeSeeder($fileIndex++, $options);
                        $options = [];
                    }
                }
            }
        } else if (stripos($trimmed, "INSERT INTO") !== false) {
            $inOptions = false;
        }
    }
}
if (!empty($options)) {
    writeSeeder($fileIndex++, $options);
}
fclose($handle);

// Create main QuestionOptionSeeder
$mainPath = "$seederDir/QuestionOptionSeeder.php";
$mainOut = "<?php\n\nnamespace Database\Seeders\Academic;\n\nuse Illuminate\Database\Seeder;\n\nclass QuestionOptionSeeder extends Seeder\n{\n    public function run(): void\n    {\n";
for ($i = 1; $i < $fileIndex; $i++) {
    $mainOut .= "        \$this->call(QuestionOptionSeeder$i::class);\n";
}
$mainOut .= "    }\n}\n";
file_put_contents($mainPath, $mainOut);

echo "Generated QuestionOptionSeeder with $count records split into " . ($fileIndex - 1) . " files.\n";
