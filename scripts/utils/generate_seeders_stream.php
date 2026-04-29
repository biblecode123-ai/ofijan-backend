<?php
/**
 * SQL to Laravel Seeder Generator - Line-by-Line Streaming
 *
 * Handles gigabyte-scale SQL dumps with constant memory (< 10MB).
 * Assumes each row is on its own line after the INSERT INTO ... VALUES line.
 */

$baseDir = __DIR__;
$sqlDir = $baseDir . '/database/sql_splits/clean';
$outputBase = $baseDir . '/database/seeders';

$map = [
    'ads' => ['ns' => 'Content', 'class' => 'AdSeeder'],
    'blog_categories' => ['ns' => 'Content', 'class' => 'BlogCategorySeeder'],
    'colleges' => ['ns' => 'Academic', 'class' => 'CollegeSeeder'],
    'departments' => ['ns' => 'Academic', 'class' => 'DepartmentSeeder'],
    'exam_attempts' => ['ns' => 'Activity', 'class' => 'ExamAttemptSeeder'],
    'exam_categories' => ['ns' => 'Academic', 'class' => 'ExamCategorySeeder'],
    'exam_modes' => ['ns' => 'Academic', 'class' => 'ExamModeSeeder'],
    'exam_shuffle_settings' => ['ns' => 'Academic', 'class' => 'ExamShuffleSettingsSeeder'],
    'exams' => ['ns' => 'Academic', 'class' => 'ExamSeeder'],
    'leaderboards' => ['ns' => 'Activity', 'class' => 'LeaderboardSeeder'],
    'notifications' => ['ns' => 'Activity', 'class' => 'NotificationSeeder'],
    'option_statistics' => ['ns' => 'Activity', 'class' => 'OptionStatisticSeeder'],
    'permission_role' => ['ns' => 'Auth', 'class' => 'PermissionRoleSeeder'],
    'permissions' => ['ns' => 'Auth', 'class' => 'PermissionSeeder'],
    'plans' => ['ns' => 'Finance', 'class' => 'PlanSeeder'],
    'post_categories' => ['ns' => 'Content', 'class' => 'PostCategorySeeder'],
    'post_comments' => ['ns' => 'Content', 'class' => 'PostCommentSeeder'],
    'post_likes' => ['ns' => 'Content', 'class' => 'PostLikeSeeder'],
    'post_media' => ['ns' => 'Content', 'class' => 'PostMediaSeeder'],
    'post_tags' => ['ns' => 'Content', 'class' => 'PostTagSeeder'],
    'posts' => ['ns' => 'Content', 'class' => 'PostSeeder'],
    'question_images' => ['ns' => 'Academic', 'class' => 'QuestionImageSeeder'],
    'question_options' => ['ns' => 'Academic', 'class' => 'QuestionOptionSeeder'],
    'question_shuffle_rules' => ['ns' => 'Academic', 'class' => 'QuestionShuffleRuleSeeder'],
    'question_stats' => ['ns' => 'Activity', 'class' => 'QuestionStatSeeder'],
    'questions' => ['ns' => 'Academic', 'class' => 'QuestionSeeder'],
    'roles' => ['ns' => 'Auth', 'class' => 'RoleSeeder'],
    'scholarship_images' => ['ns' => 'Content', 'class' => 'ScholarshipImageSeeder'],
    'scholarship_types' => ['ns' => 'Content', 'class' => 'ScholarshipTypeSeeder'],
    'scholarships' => ['ns' => 'Content', 'class' => 'ScholarshipSeeder'],
    'student_answers' => ['ns' => 'Activity', 'class' => 'StudentAnswerSeeder'],
    'student_exam_preferences' => ['ns' => 'Activity', 'class' => 'StudentExamPreferenceSeeder'],
    'student_scholarship_preferences' => ['ns' => 'Activity', 'class' => 'StudentScholarshipPreferenceSeeder'],
    'subscription_payments' => ['ns' => 'Finance', 'class' => 'SubscriptionPaymentSeeder'],
    'subscriptions' => ['ns' => 'Finance', 'class' => 'SubscriptionSeeder'],
    'system_settings' => ['ns' => 'System', 'class' => 'SystemSettingSeeder'],
    'tags' => ['ns' => 'Content', 'class' => 'TagSeeder'],
    'telegram_scholarship_notifications' => ['ns' => 'Content', 'class' => 'TelegramScholarshipNotificationSeeder'],
    'template_categories' => ['ns' => 'System', 'class' => 'TemplateCategorySeeder'],
    'templates' => ['ns' => 'System', 'class' => 'TemplateSeeder'],
    'topics' => ['ns' => 'Academic', 'class' => 'TopicSeeder'],
    'tutor_grades' => ['ns' => 'Activity', 'class' => 'TutorGradeSeeder'],
    'tutor_messages' => ['ns' => 'Activity', 'class' => 'TutorMessageSeeder'],
    'tutor_profiles' => ['ns' => 'Activity', 'class' => 'TutorProfileSeeder'],
    'user_activity_logs' => ['ns' => 'Activity', 'class' => 'UserActivityLogSeeder'],
    'users' => ['ns' => 'Auth', 'class' => 'UserSeeder'],
];

/**
 * Clean and escape a field value from SQL
 */
function cleanFieldValue($value) {
    $value = trim($value);
    $upper = strtoupper($value);
    if ($upper === 'NULL' || $value === "''" || $value === '""') {
        return null;
    }
    if ((str_starts_with($value, "'") && str_ends_with($value, "'")) ||
        (str_starts_with($value, '"') && str_ends_with($value, '"'))) {
        $value = substr($value, 1, -1);
    }
    $search = ["\\'", '\\"', '\\\\', '\\n', '\\r', '\\t'];
    $replace = ["'", '"', '\\', "\n", "\r", "\t"];
    $value = str_replace($search, $replace, $value);
    return $value;
}

/**
 * Convert a PHP value to its literal representation for code generation.
 */
function phpValue($v) {
    if (is_null($v)) return 'null';
    if (is_bool($v)) return $v ? 'true' : 'false';
    if (is_int($v)) return (string)$v;
    if (is_float($v)) {
        return number_format($v, 2, '.', '');
    }
    $escaped = addcslashes($v, "\\'");
    return "'" . $escaped . "'";
}

/**
 * Parse column names from INSERT line
 */
function parseColumns(string $insertLine): array {
    if (!preg_match('/INSERT INTO\s+[`"]?\w+[`"]?\s*\(([^)]+)\)/i', $insertLine, $m)) {
        return [];
    }
    $cols = array_map(function($c) { return trim($c, '`" '); }, explode(',', $m[1]));
    return $cols;
}

/**
 * Parse a single data row line into associative array.
 * Handles: (1, 'text', NULL, ...)
 */
function parseRowLine(string $line, array $columns): array {
    $line = trim($line);
    // Remove trailing comma and semicolon
    $line = rtrim($line, ",;");
    if (str_starts_with($line, '(') && str_ends_with($line, ')')) {
        $line = substr($line, 1, -1);
    } else {
        return [];
    }
    
    $values = [];
    $current = '';
    $inString = false;
    $quoteChar = '';
    $escaped = false;
    $depth = 0;
    $len = strlen($line);
    
    for ($i = 0; $i < $len; $i++) {
        $char = $line[$i];
        if ($escaped) {
            $current .= $char;
            $escaped = false;
            continue;
        }
        if ($char === '\\') {
            $current .= $char;
            $escaped = true;
            continue;
        }
        if (($char === "'" || $char === '"') && $depth === 0) {
            if (!$inString) {
                $inString = true;
                $quoteChar = $char;
            } elseif ($char === $quoteChar) {
                $inString = false;
            } else {
                $current .= $char;
            }
            continue;
        }
        if (!$inString) {
            if ($char === '(') $depth++;
            if ($char === ')') $depth--;
            if ($char === ',' && $depth === 0) {
                $values[] = cleanFieldValue($current);
                $current = '';
                continue;
            }
        }
        $current .= $char;
    }
    $values[] = cleanFieldValue($current);
    
    if (count($values) !== count($columns)) {
        return [];
    }
    return array_combine($columns, $values);
}

/**
 * Generate seeder file from SQL using line-by-line streaming
 */
function generateSeederFromSql(string $sqlFile, string $table, string $ns, string $class, int $batchSize = 500) {
    $outputDir = __DIR__ . "/database/seeders/{$ns}";
    if (!is_dir($outputDir)) mkdir($outputDir, 0777, true);
    $outputFile = $outputDir . "/{$class}.php";
    
    $fh = fopen($outputFile, 'w');
    if (!$fh) {
        echo "ERROR: Cannot write to {$outputFile}\n";
        return 0;
    }
    
    // Write file header
    fwrite($fh, "<?php\n\n");
    fwrite($fh, "namespace Database\\Seeders\\{$ns};\n\n");
    fwrite($fh, "use Illuminate\Database\Seeder;\n");
    fwrite($fh, "use Illuminate\Support\Facades\DB;\n\n");
    fwrite($fh, "class {$class} extends Seeder\n");
    fwrite($fh, "{\n");
    fwrite($fh, "    public function run(): void\n");
    fwrite($fh, "    {\n");
    fwrite($fh, "        \$data = [\n");
    
    $columns = [];
    $rowCount = 0;
    $inValues = false;
    
    $handle = fopen($sqlFile, 'r');
    if (!$handle) {
        echo "ERROR: Cannot open {$sqlFile}\n";
        fclose($fh);
        return 0;
    }
    
    while (($line = fgets($handle)) !== false) {
        $trim = trim($line);
        
        // Skip comments and empty lines
        if ($trim === '' || str_starts_with($trim, '--') || str_starts_with($trim, '/*')) {
            continue;
        }
        
        // Detect INSERT line and extract columns
        if (stripos($trim, 'INSERT INTO') !== false) {
            $columns = parseColumns($trim);
            if (empty($columns)) {
                echo "ERROR: Could not parse columns from INSERT line.\n";
                break;
            }
            $inValues = true;
            continue;
        }
        
        if ($inValues) {
            // Stop at non-data line (e.g., blank line, another SQL statement)
            if (str_starts_with($trim, '--') || str_starts_with($trim, 'INSERT') || str_starts_with($trim, 'CREATE')) {
                break;
            }
            if (empty($trim)) continue;
            
            $row = parseRowLine($trim, $columns);
            if (empty($row)) continue;
            
            // Build PHP array entry
            $pairs = [];
            foreach ($columns as $col) {
                $val = $row[$col] ?? null;
                $pairs[] = "'" . addcslashes($col, "\\'") . "' => " . phpValue($val);
            }
            fwrite($fh, '            [' . implode(', ', $pairs) . '],' . PHP_EOL);
            $rowCount++;
        }
    }
    
    fclose($handle);
    
    // Write footer
    fwrite($fh, "        ];\n\n");
    fwrite($fh, "        foreach (array_chunk(\$data, {$batchSize}) as \$chunk) {\n");
    fwrite($fh, "            DB::table('{$table}')->insert(\$chunk);\n");
    fwrite($fh, "        }\n");
    fwrite($fh, "        \$this->command->info(\"Seeded \" . count(\$data) . \" records into '{$table}'.\");\n");
    fwrite($fh, "    }\n");
    fwrite($fh, "}\n");
    
    fclose($fh);
    return $rowCount;
}

// MAIN
$startAll = microtime(true);
$skipped = [];

foreach (glob($sqlDir . '/*.sql') as $sqlFile) {
    $table = basename($sqlFile, '.sql');
    if ($table === 'migrations') continue;
    if (!isset($map[$table])) {
        $skipped[] = $table;
        continue;
    }
    
    $info = $map[$table];
    $ns = $info['ns'];
    $class = $info['class'];
    
    echo "[{$table}] Generating...\n";
    $count = generateSeederFromSql($sqlFile, $table, $ns, $class, 200);
    if ($count > 0) {
        echo "[{$table}] ✓ {$count} rows\n";
    } else {
        echo "[{$table}] ✗ no rows generated\n";
    }
    
    // Force cleanup
    clearstatcache();
    if (function_exists('gc_collect_cycles')) gc_collect_cycles();
}

$elapsed = round(microtime(true) - $startAll, 2);
echo "\nComplete in {$elapsed}s.\n";
if ($skipped) {
    echo "Skipped (no mapping): " . implode(', ', $skipped) . "\n";
}
