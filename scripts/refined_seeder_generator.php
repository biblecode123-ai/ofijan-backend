<?php
/**
 * Refined SQL to Laravel Seeder Generator v3
 * 
 * Generates hardcoded, well-organized Laravel seeders.
 * Handles multiple INSERT statements per file and splits large datasets into methods.
 */

$baseDir = dirname(__DIR__);
$sqlDir = $baseDir . '/database/sql_splits/clean';
$outputBase = $baseDir . '/database/seeders';

$map = [
    'colleges' => ['ns' => 'Academic', 'class' => 'CollegeSeeder'],
    'departments' => ['ns' => 'Academic', 'class' => 'DepartmentSeeder'],
    'exam_categories' => ['ns' => 'Academic', 'class' => 'ExamCategorySeeder'],
    'exams' => ['ns' => 'Academic', 'class' => 'ExamSeeder'],
    'topics' => ['ns' => 'Academic', 'class' => 'TopicSeeder'],
    'questions' => ['ns' => 'Academic', 'class' => 'QuestionSeeder'],
    'question_options' => ['ns' => 'Academic', 'class' => 'QuestionOptionSeeder'],
    'roles' => ['ns' => 'Auth', 'class' => 'RoleSeeder'],
    'users' => ['ns' => 'Auth', 'class' => 'UserSeeder'],
    'ads' => ['ns' => 'Content', 'class' => 'AdSeeder'],
    'blog_categories' => ['ns' => 'Content', 'class' => 'BlogCategorySeeder'],
    'posts' => ['ns' => 'Content', 'class' => 'PostSeeder'],
    'scholarships' => ['ns' => 'Content', 'class' => 'ScholarshipSeeder'],
    'tags' => ['ns' => 'Content', 'class' => 'TagSeeder'],
    'plans' => ['ns' => 'Finance', 'class' => 'PlanSeeder'],
    'subscriptions' => ['ns' => 'Finance', 'class' => 'SubscriptionSeeder'],
    'system_settings' => ['ns' => 'System', 'class' => 'SystemSettingSeeder'],
    'exam_attempts' => ['ns' => 'Activity', 'class' => 'ExamAttemptSeeder'],
    'leaderboards' => ['ns' => 'Activity', 'class' => 'LeaderboardSeeder'],
];

function cleanValue($val) {
    $val = trim($val);
    if (strtoupper($val) === 'NULL') return null;
    if ((str_starts_with($val, "'") && str_ends_with($val, "'")) ||
        (str_starts_with($val, '"') && str_ends_with($val, '"'))) {
        $val = substr($val, 1, -1);
    }
    $val = str_replace(["\\'", "\\\"", "\\\\", "\\n", "\\r", "\\t"], ["'", '"', "\\", "\n", "\r", "\t"], $val);
    return $val;
}

function formatPhpValue($v) {
    if (is_null($v)) return 'null';
    if (is_numeric($v) && (string)(int)$v === (string)$v && strlen($v) < 10) return $v;
    return "'" . addcslashes($v, "'\\") . "'";
}

foreach ($map as $table => $info) {
    $sqlFile = "{$sqlDir}/{$table}.sql";
    if (!file_exists($sqlFile)) continue;

    echo "Processing {$table}...\n";
    $sql = file_get_contents($sqlFile);
    
    // Find all INSERT blocks
    preg_match_all('/INSERT INTO\s+[`"]?'.$table.'[`"]?\s*\(([^)]+)\)\s*VALUES\s*(.*?)(?=(?:INSERT INTO|;;|\z))/is', $sql, $matches, PREG_SET_ORDER);

    if (empty($matches)) {
        echo "Error parsing {$table}: No INSERT blocks found.\n";
        continue;
    }

    $allRows = [];
    $columns = [];

    foreach ($matches as $match) {
        if (empty($columns)) {
            $columns = array_map(function($c) { return trim($c, '`" '); }, explode(',', $match[1]));
        }
        $valuesStr = trim($match[2]);
        if (str_ends_with($valuesStr, ';')) $valuesStr = substr($valuesStr, 0, -1);

        // Robust row tokenization
        $current = '';
        $depth = 0;
        $inString = false;
        $escaped = false;
        for ($i = 0; $i < strlen($valuesStr); $i++) {
            $ch = $valuesStr[$i];
            if ($escaped) { $current .= $ch; $escaped = false; continue; }
            if ($ch === '\\') { $current .= $ch; $escaped = true; continue; }
            if ($ch === "'") { $inString = !$inString; $current .= $ch; continue; }
            if (!$inString) {
                if ($ch === '(') { $depth++; if ($depth === 1) { $current = ''; continue; } }
                if ($ch === ')') { $depth--; if ($depth === 0) { $allRows[] = $current; continue; } }
            }
            $current .= $ch;
        }
    }

    $ns = $info['ns'];
    $class = $info['class'];
    $outputDir = "{$outputBase}/{$ns}";
    if (!is_dir($outputDir)) mkdir($outputDir, 0777, true);
    $outputPath = "{$outputDir}/{$class}.php";

    $handle = fopen($outputPath, 'w');
    fwrite($handle, "<?php\n\nnamespace Database\\Seeders\\{$ns};\n\nuse Illuminate\\Database\\Seeder;\nuse Illuminate\\Support\\Facades\\DB;\n\nclass {$class} extends Seeder\n{\n    public function run(): void\n    {\n        DB::table('{$table}')->truncate();\n");
    
    $chunks = array_chunk($allRows, 1000);
    foreach ($chunks as $idx => $chunk) {
        fwrite($handle, "        \$this->seedPart" . ($idx + 1) . "();\n");
    }
    
    fwrite($handle, "    }\n\n");

    foreach ($chunks as $idx => $chunk) {
        fwrite($handle, "    private function seedPart" . ($idx + 1) . "(): void\n    {\n        \$data = [\n");
        foreach ($chunk as $row) {
            $vals = preg_split("/,(?=(?:[^']*'[^']*')*[^']*$)/", $row);
            if (count($vals) !== count($columns)) continue;

            $pairs = [];
            foreach ($columns as $i => $col) {
                $pairs[] = "'{$col}' => " . formatPhpValue(cleanValue($vals[$i]));
            }
            fwrite($handle, "            [" . implode(', ', $pairs) . "],\n");
        }
        fwrite($handle, "        ];\n\n        DB::table('{$table}')->insert(\$data);\n    }\n\n");
    }

    fwrite($handle, "}\n");
    fclose($handle);
    echo "Generated {$outputPath} (" . count($allRows) . " rows)\n";
}
