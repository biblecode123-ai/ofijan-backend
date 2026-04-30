<?php

/**
 * SQL to Laravel Hardcoded Seeder Generator V4
 * State-machine based parser for multi-line INSERT statements.
 */

$sqlFile = __DIR__ . '/../../../ofijancom_meeas.sql';
if (!file_exists($sqlFile)) {
    die("SQL file not found at: $sqlFile\n");
}

$tableConfig = [
    'add_studs' => [
        'table' => 'users',
        'class' => 'UserSeeder',
        'namespace' => 'Database\Seeders\Auth',
        'path' => 'database/seeders/Auth/UserSeeder.php'
    ],
    'roles' => [
        'table' => 'roles',
        'class' => 'RoleSeeder',
        'namespace' => 'Database\Seeders\Auth',
        'path' => 'database/seeders/Auth/RoleSeeder.php'
    ],
    'colleges' => [
        'table' => 'colleges',
        'class' => 'CollegeSeeder',
        'namespace' => 'Database\Seeders\Academic',
        'path' => 'database/seeders/Academic/CollegeSeeder.php'
    ],
    'departments' => [
        'table' => 'departments',
        'class' => 'DepartmentSeeder',
        'namespace' => 'Database\Seeders\Academic',
        'path' => 'database/seeders/Academic/DepartmentSeeder.php'
    ],
    'questions' => [
        'table' => 'questions',
        'class' => 'QuestionSeeder',
        'namespace' => 'Database\Seeders\Academic',
        'path' => 'database/seeders/Academic/QuestionSeeder.php'
    ],
    'questions_options' => [
        'table' => 'questions_options',
        'class' => 'QuestionOptionSeeder',
        'namespace' => 'Database\Seeders\Academic',
        'path' => 'database/seeders/Academic/QuestionOptionSeeder.php'
    ],
    'exams' => [
        'table' => 'exams',
        'class' => 'ExamSeeder',
        'namespace' => 'Database\Seeders\Academic',
        'path' => 'database/seeders/Academic/ExamSeeder.php'
    ],
    'topics' => [
        'table' => 'topics',
        'class' => 'TopicSeeder',
        'namespace' => 'Database\Seeders\Academic',
        'path' => 'database/seeders/Academic/TopicSeeder.php'
    ],
    'exam_categories' => [
        'table' => 'exam_categories',
        'class' => 'ExamCategorySeeder',
        'namespace' => 'Database\Seeders\Academic',
        'path' => 'database/seeders/Academic/ExamCategorySeeder.php'
    ],
    'exam_modes' => [
        'table' => 'exam_modes',
        'class' => 'ExamModeSeeder',
        'namespace' => 'Database\Seeders\Academic',
        'path' => 'database/seeders/Academic/ExamModeSeeder.php'
    ],
    'quiz_time_limits' => [
        'table' => 'quiz_time_limits',
        'class' => 'QuizTimeLimitSeeder',
        'namespace' => 'Database\Seeders\Academic',
        'path' => 'database/seeders/Academic/QuizTimeLimitSeeder.php'
    ],
    'results' => [
        'table' => 'results',
        'class' => 'ResultSeeder',
        'namespace' => 'Database\Seeders\Academic',
        'path' => 'database/seeders/Academic/ResultSeeder.php'
    ],
    'references' => [
        'table' => 'references',
        'class' => 'ReferenceSeeder',
        'namespace' => 'Database\Seeders\Academic',
        'path' => 'database/seeders/Academic/ReferenceSeeder.php'
    ],
];

function formatValue($val) {
    if ($val === null || strtoupper($val) === 'NULL') return 'null';
    if (is_numeric($val) && !preg_match('/^0\d+/', $val)) return $val;
    return var_export($val, true);
}

$handle = fopen($sqlFile, 'r');
$tempDir = __DIR__ . '/temp_parts';
if (!is_dir($tempDir)) mkdir($tempDir);

$currentTable = '';
$columns = [];
$tableRows = [];
$state = 'IDLE'; // IDLE, CAPTURING

echo "Starting stream parsing (V4)...\n";

while (($line = fgets($handle)) !== false) {
    $line = trim($line);
    if (empty($line)) continue;

    if ($state === 'IDLE') {
        if (preg_match('/INSERT INTO `?(\w+)`?\s*\((.*?)\)\s*VALUES/i', $line, $matches)) {
            $currentTable = $matches[1];
            $colString = $matches[2];
            $columns = array_map(function($c) { return trim($c, " `\t\n\r\0\x0B"); }, explode(',', $colString));
            $state = 'CAPTURING';
            
            if (!isset($tableRows[$currentTable])) {
                $tableRows[$currentTable] = [
                    'count' => 0,
                    'handle' => fopen("$tempDir/$currentTable.tmp", 'w')
                ];
            }
        }
    } elseif ($state === 'CAPTURING') {
        // Look for tuples like (val1, val2), or (val3, val4);
        // Note: tuples can be multi-line in some dumps, but here they seem to be one per line or similar.
        // We'll use a regex that matches balanced parentheses.
        if (preg_match_all('/\((.*?)\)(?:,|$|;)/', $line, $tupleMatches)) {
            foreach ($tupleMatches[1] as $tuple) {
                $values = str_getcsv($tuple, ',', "'");
                if (count($values) !== count($columns)) continue;
                
                $rowData = array_combine($columns, $values);
                fwrite($tableRows[$currentTable]['handle'], json_encode($rowData) . "\n");
                $tableRows[$currentTable]['count']++;
            }
        }
        
        if (str_ends_with($line, ';')) {
            $state = 'IDLE';
        }
    }
}
fclose($handle);

echo "Parsing complete. Found " . count($tableRows) . " tables.\n";

$basePath = realpath(__DIR__ . '/../../../');
$rowsPerPart = 250;

foreach ($tableRows as $tableName => $meta) {
    fclose($meta['handle']);
    
    if (!isset($tableConfig[$tableName])) {
        echo "Skipping table $tableName (not in config)\n";
        continue;
    }
    
    $config = $tableConfig[$tableName];
    $targetPath = $basePath . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $config['path']);
    $dir = dirname($targetPath);
    if (!is_dir($dir)) mkdir($dir, 0755, true);
    
    $targetTable = $config['table'];
    $className = $config['class'];
    $namespace = $config['namespace'];
    
    $out = fopen($targetPath, 'w');
    fwrite($out, "<?php\n\nnamespace $namespace;\n\nuse Illuminate\Database\Seeder;\nuse Illuminate\Support\Facades\DB;\n\nclass $className extends Seeder\n{\n");
    fwrite($out, "    public function run(): void\n    {\n");
    fwrite($out, "        DB::table('$targetTable')->truncate();\n");
    
    $totalRows = $meta['count'];
    $partsCount = ceil($totalRows / $rowsPerPart);
    
    for ($i = 1; $i <= $partsCount; $i++) {
        fwrite($out, "        \$this->seedPart$i();\n");
    }
    fwrite($out, "    }\n\n");
    
    $tempHandle = fopen("$tempDir/$tableName.tmp", 'r');
    $currentPart = 1;
    $currentRowInPart = 0;
    
    while (($json = fgets($tempHandle)) !== false) {
        if ($currentRowInPart == 0) {
            fwrite($out, "    private function seedPart$currentPart(): void\n    {\n");
            fwrite($out, "        \$data = [\n");
        }
        
        $row = json_decode($json, true);
        $lineItems = [];
        foreach ($row as $k => $v) {
            $lineItems[] = var_export($k, true) . " => " . formatValue($v);
        }
        fwrite($out, "            [" . implode(", ", $lineItems) . "],\n");
        
        $currentRowInPart++;
        if ($currentRowInPart >= $rowsPerPart) {
            fwrite($out, "        ];\n");
            fwrite($out, "        DB::table('$targetTable')->insertOrIgnore(\$data);\n");
            fwrite($out, "    }\n\n");
            $currentPart++;
            $currentRowInPart = 0;
        }
    }
    
    if ($currentRowInPart > 0) {
        fwrite($out, "        ];\n");
        fwrite($out, "        DB::table('$targetTable')->insertOrIgnore(\$data);\n");
        fwrite($out, "    }\n\n");
    }
    
    fwrite($out, "}\n");
    fclose($out);
    fclose($tempHandle);
    echo "Generated $className ($totalRows rows)\n";
}

// Cleanup
array_map('unlink', glob("$tempDir/*.tmp"));
rmdir($tempDir);
echo "All done!\n";
