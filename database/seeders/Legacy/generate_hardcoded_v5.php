<?php

/**
 * SQL to Laravel Hardcoded Seeder Generator V5
 * - Fixed multi-line INSERT statements
 * - Generates into Database\Seeders\Refactored
 * - Email transformation for users
 */

$sqlFile = __DIR__ . '/../../../ofijancom_meeas.sql';
if (!file_exists($sqlFile)) {
    die("SQL file not found at: $sqlFile\n");
}

$tableConfig = [
    'add_studs' => ['table' => 'users', 'class' => 'UsersSeeder'],
    'roles' => ['table' => 'roles', 'class' => 'RolesSeeder'],
    'colleges' => ['table' => 'colleges', 'class' => 'CollegesSeeder'],
    'departments' => ['table' => 'departments', 'class' => 'DepartmentsSeeder'],
    'questions' => ['table' => 'questions', 'class' => 'QuestionsSeeder'],
    'questions_options' => ['table' => 'questions_options', 'class' => 'QuestionsOptionsSeeder'],
    'exams' => ['table' => 'exams', 'class' => 'ExamsSeeder'],
    'topics' => ['table' => 'topics', 'class' => 'TopicsSeeder'],
    'exam_categories' => ['table' => 'exam_categories', 'class' => 'ExamCategoriesSeeder'],
    'exam_modes' => ['table' => 'exam_modes', 'class' => 'ExamModesSeeder'],
    'quiz_time_limits' => ['table' => 'quiz_time_limits', 'class' => 'QuizTimeLimitsSeeder'],
    'results' => ['table' => 'results', 'class' => 'ResultsSeeder'],
    'references' => ['table' => 'references', 'class' => 'ReferencesSeeder'],
    'blogs' => ['table' => 'blogs', 'class' => 'BlogsSeeder'],
    'comments' => ['table' => 'comments', 'class' => 'CommentsSeeder'],
    'enrolled_students' => ['table' => 'enrolled_students', 'class' => 'EnrolledStudentsSeeder'],
    'equestions' => ['table' => 'equestions', 'class' => 'EquestionsSeeder'],
    'exam_stats' => ['table' => 'exam_stats', 'class' => 'ExamStatsSeeder'],
    'migrations' => ['table' => 'migrations', 'class' => 'MigrationsSeeder'],
    'pdfs' => ['table' => 'pdfs', 'class' => 'PdfsSeeder'],
    'personal_access_tokens' => ['table' => 'personal_access_tokens', 'class' => 'PersonalAccessTokensSeeder'],
    'purchases' => ['table' => 'purchases', 'class' => 'PurchasesSeeder'],
    'selected_answers' => ['table' => 'selected_answers', 'class' => 'SelectedAnswersSeeder'],
    'seller_edus' => ['table' => 'seller_edus', 'class' => 'SellerEdusSeeder'],
    'tags' => ['table' => 'tags', 'class' => 'TagsSeeder'],
    'user_actions' => ['table' => 'user_actions', 'class' => 'UserActionsSeeder'],
    'views' => ['table' => 'views', 'class' => 'ViewsSeeder'],
    'bsquestions' => ['table' => 'bsquestions', 'class' => 'BsquestionsSeeder'],
];

function formatValue($val, $key, $tableName) {
    if ($val === null || strtoupper($val) === 'NULL') return 'null';
    
    // Transform email for users if it's in UGR/... format
    if ($tableName === 'add_studs' && $key === 'email') {
        if (strpos($val, '/') !== false) {
            $id = str_replace('/', '', strtolower($val));
            // We don't have the original 'id' here easily in this helper, 
            // but we can generate a consistent dummy one or just keep the ID part.
            // Actually, let's just make it look like the existing seeder: ugr000812_ID@ofijan.com
            // But we need the ID. Let's handle this in the main loop instead.
        }
    }

    if (is_numeric($val) && !preg_match('/^0\d+/', $val)) return $val;
    return var_export($val, true);
}

$handle = fopen($sqlFile, 'r');
$tempDir = __DIR__ . '/temp_parts_v5';
if (!is_dir($tempDir)) mkdir($tempDir);

$tableRows = [];
$insertBuffer = '';
$state = 'IDLE'; // IDLE, BUFFERING_COLUMNS, CAPTURING_VALUES

echo "Starting stream parsing (V5)...\n";

while (($line = fgets($handle)) !== false) {
    $trimmedLine = trim($line);
    if (empty($trimmedLine)) continue;

    if ($state === 'IDLE') {
        if (preg_match('/INSERT INTO `?(\w+)`?\s*\(/i', $trimmedLine, $matches)) {
            $currentTable = $matches[1];
            $insertBuffer = $trimmedLine;
            if (strpos(strtoupper($trimmedLine), 'VALUES') !== false) {
                // Same line
                processInsertHeader($insertBuffer, $currentTable, $columns, $state);
            } else {
                $state = 'BUFFERING_COLUMNS';
            }
        }
    } elseif ($state === 'BUFFERING_COLUMNS') {
        $insertBuffer .= ' ' . $trimmedLine;
        if (strpos(strtoupper($trimmedLine), 'VALUES') !== false) {
            processInsertHeader($insertBuffer, $currentTable, $columns, $state);
        }
    } elseif ($state === 'CAPTURING_VALUES') {
        if (preg_match_all('/\((.*?)\)(?:,|$|;)/', $trimmedLine, $tupleMatches)) {
            if (!isset($tableRows[$currentTable])) {
                $tableRows[$currentTable] = [
                    'count' => 0,
                    'handle' => fopen("$tempDir/$currentTable.tmp", 'w')
                ];
            }
            
            foreach ($tupleMatches[1] as $tuple) {
                $values = str_getcsv($tuple, ',', "'");
                if (count($values) !== count($columns)) continue;
                
                $rowData = array_combine($columns, $values);
                
                // Specific transformation for add_studs emails
                if ($currentTable === 'add_studs') {
                    $email = $rowData['email'];
                    if (strpos($email, '/') !== false) {
                        $cleanId = str_replace('/', '', strtolower($email));
                        $rowData['email'] = $cleanId . '_' . $rowData['id'] . '@ofijan.com';
                    }
                }

                fwrite($tableRows[$currentTable]['handle'], json_encode($rowData) . "\n");
                $tableRows[$currentTable]['count']++;
            }
        }
        
        if (str_ends_with($trimmedLine, ';')) {
            $state = 'IDLE';
        }
    }
}
fclose($handle);

function processInsertHeader($buffer, &$table, &$cols, &$state) {
    if (preg_match('/INSERT INTO `?(\w+)`?\s*\((.*?)\)\s*VALUES/is', $buffer, $matches)) {
        $table = $matches[1];
        $colString = $matches[2];
        $cols = array_map(function($c) { return trim($c, " `\t\n\r\0\x0B"); }, explode(',', $colString));
        $state = 'CAPTURING_VALUES';
    }
}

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
    $targetPath = $basePath . '/database/seeders/Refactored/' . $config['class'] . '.php';
    $dir = dirname($targetPath);
    if (!is_dir($dir)) mkdir($dir, 0755, true);
    
    $targetTable = $config['table'];
    $className = $config['class'];
    $namespace = 'Database\Seeders\Refactored';
    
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
            $lineItems[] = var_export($k, true) . " => " . formatValue($v, $k, $tableName);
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
    echo "Generated Refactored\\$className ($totalRows rows)\n";
}

// Cleanup
array_map('unlink', glob("$tempDir/*.tmp"));
rmdir($tempDir);
echo "All done!\n";
