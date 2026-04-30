<?php

/**
 * SQL to Laravel Hardcoded Seeder Generator V3
 * Optimized for large SQL files and existing project structure.
 */

$sqlFile = __DIR__ . '/../../../ofijancom_meeas.sql';
if (!file_exists($sqlFile)) {
    die("SQL file not found at: $sqlFile\n");
}

// Configuration: Map SQL tables to Seeder classes and namespaces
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
    'exam_shuffle_settings' => [
        'table' => 'exam_shuffle_settings',
        'class' => 'ExamShuffleSettingsSeeder',
        'namespace' => 'Database\Seeders\Academic',
        'path' => 'database/seeders/Academic/ExamShuffleSettingsSeeder.php'
    ],
];

// Helper to sanitize values for PHP array
function formatValue($val) {
    if (strtoupper($val) === 'NULL') return 'null';
    
    // Remove surrounding quotes if they exist (generator might have left them)
    if (preg_match('/^\'(.*)\'$/s', $val, $matches)) {
        $inner = $matches[1];
        // Handle escaped single quotes: \' -> '
        $inner = str_replace("\\'", "'", $inner);
        return var_export($inner, true);
    }
    
    if (is_numeric($val)) return $val;
    
    return var_export($val, true);
}

$handle = fopen($sqlFile, 'r');
$currentTable = '';
$columns = [];
$rowsPerPart = 250;
$tableRows = []; // Only stores file handles and metadata

$basePath = realpath(__DIR__ . '/../../../');

// Create temporary directory for parts to avoid memory bloat
$tempDir = __DIR__ . '/temp_parts';
if (!is_dir($tempDir)) mkdir($tempDir);

echo "Starting stream parsing...\n";

while (($line = fgets($handle)) !== false) {
    $line = trim($line);
    if (empty($line)) continue;

    // Detect INSERT INTO
    if (preg_match('/INSERT INTO `?(\w+)`?\s*\((.*?)\)\s*VALUES/i', $line, $matches)) {
        $currentTable = $matches[1];
        $colString = $matches[2];
        $columns = array_map(function($c) { return trim($c, " `\t\n\r\0\x0B"); }, explode(',', $colString));
        
        // Extract values block
        $valuesStart = strpos($line, 'VALUES') + 6;
        $valuesBlock = substr($line, $valuesStart);
        
        // Simple regex to split values tuples (val1, val2), (val3, val4)
        // Note: This is a bit naive but works for standard SQL dumps
        preg_match_all('/\((.*?)\)(?:,|$)/', $valuesBlock, $tupleMatches);
        
        foreach ($tupleMatches[1] as $tuple) {
            // Split by comma but respect quotes
            $values = str_getcsv($tuple, ',', "'");
            
            if (count($values) !== count($columns)) continue;
            
            $rowData = array_combine($columns, $values);
            
            // Write to temp file for this table
            if (!isset($tableRows[$currentTable])) {
                $tableRows[$currentTable] = [
                    'count' => 0,
                    'handle' => fopen("$tempDir/$currentTable.tmp", 'w')
                ];
            }
            
            fwrite($tableRows[$currentTable]['handle'], json_encode($rowData) . "\n");
            $tableRows[$currentTable]['count']++;
        }
    }
}
fclose($handle);

echo "Parsing complete. Generating Seeder files...\n";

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
    
    // Write run() method
    fwrite($out, "    public function run(): void\n    {\n");
    fwrite($out, "        DB::table('$targetTable')->truncate();\n");
    
    $totalRows = $meta['count'];
    $partsCount = ceil($totalRows / $rowsPerPart);
    
    for ($i = 1; $i <= $partsCount; $i++) {
        fwrite($out, "        \$this->seedPart$i();\n");
    }
    fwrite($out, "    }\n\n");
    
    // Read from temp file and write parts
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
    
    // Close last part if needed
    if ($currentRowInPart > 0) {
        fwrite($out, "        ];\n");
        fwrite($out, "        DB::table('$targetTable')->insertOrIgnore(\$data);\n");
        fwrite($out, "    }\n\n");
    }
    
    fwrite($out, "}\n");
    fclose($out);
    fclose($tempHandle);
    
    echo "Generated $className for table $targetTable ($totalRows rows)\n";
}

// Cleanup
array_map('unlink', glob("$tempDir/*.tmp"));
rmdir($tempDir);

echo "Done!\n";
