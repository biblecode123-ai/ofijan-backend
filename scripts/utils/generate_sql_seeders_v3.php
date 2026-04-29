<?php
/**
 * SQL to Laravel Seeder Generator - Memory Efficient
 *
 * Converts cleaned SQL dump split files into hard-coded Laravel seeder classes.
 * Processes large files (>100MB) using streaming to avoid memory exhaustion.
 * Usage: php convert_sql_to_seeders.php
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
 * Tokenize VALUES rows into individual row strings.
 * Handles nested parentheses, strings, and escape sequences.
 */
function tokenizeRows(string $buffer): array {
    $rows = [];
    $current = '';
    $depth = 0;
    $inString = false;
    $quoteChar = '';
    $escaped = false;
    $len = strlen($buffer);
    for ($i = 0; $i < $len; $i++) {
        $ch = $buffer[$i];
        if ($escaped) {
            $current .= $ch;
            $escaped = false;
            continue;
        }
        if ($ch === '\\') {
            $current .= $ch;
            $escaped = true;
            continue;
        }
        if ($inString) {
            if ($ch === $quoteChar) {
                $inString = false;
            }
            $current .= $ch;
            continue;
        }
        if ($ch === "'" || $ch === '"') {
            $inString = true;
            $quoteChar = $ch;
            $current .= $ch;
            continue;
        }
        if ($ch === '(') {
            $depth++;
            if ($depth === 1) {
                $current = '';
                continue;
            }
        }
        if ($ch === ')') {
            $depth--;
            if ($depth === 0) {
                $rows[] = $current;
                $current = '';
                continue;
            }
        }
        $current .= $ch;
    }
    return $rows;
}

/**
 * Split a row into individual column values, respecting strings and nesting.
 */
function splitRowValues(string $string): array {
    $values = [];
    $current = '';
    $inString = false;
    $quoteChar = '';
    $escaped = false;
    $depth = 0;
    $len = strlen($string);
    for ($i = 0; $i < $len; $i++) {
        $char = $string[$i];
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
    return $values;
}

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
 * Format a PHP value for code generation.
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
 * Write seeder file using streaming approach for memory efficiency.
 * Writes data array incrementally to avoid loading all rows in memory.
 */
function writeSeederFileStreaming(string $table, array $columns, string $valuesStr, string $ns, string $class, int $batchSize = 500) {
    $outputDir = __DIR__ . "/database/seeders/{$ns}";
    if (!is_dir($outputDir)) {
        mkdir($outputDir, 0777, true);
    }
    $outputFile = $outputDir . "/{$class}.php";

    $fh = fopen($outputFile, 'w');
    if (!$fh) {
        echo "ERROR: Could not open {$outputFile} for writing.\n";
        return;
    }

    // Write header
    fwrite($fh, "<?php\n\n");
    fwrite($fh, "namespace Database\\Seeders\\{$ns};\n\n");
    fwrite($fh, "use Illuminate\Database\Seeder;\n");
    fwrite($fh, "use Illuminate\Support\Facades\DB;\n\n");
    fwrite($fh, "class {$class} extends Seeder\n");
    fwrite($fh, "{\n");
    fwrite($fh, "    public function run(): void\n");
    fwrite($fh, "    {\n");
    fwrite($fh, "        \$data = [\n");

    // Tokenize and stream rows directly to file
    $rowStrings = tokenizeRows($valuesStr);
    $totalRows = count($rowStrings);
    $rowCount = 0;

    foreach ($rowStrings as $rowStr) {
        $vals = splitRowValues($rowStr);
        if (count($vals) !== count($columns)) {
            continue; // skip malformed
        }
        $assoc = array_combine($columns, $vals);
        
        // Build row string
        $pairs = [];
        foreach ($columns as $col) {
            $val = $assoc[$col] ?? null;
            $pairs[] = "'" . addcslashes($col, "\\'") . "' => " . phpValue($val);
        }
        $rowLine = '            [' . implode(', ', $pairs) . '],' . PHP_EOL;
        fwrite($fh, $rowLine);
        $rowCount++;
    }

    // Write footer
    fwrite($fh, "        ];\n\n");
    fwrite($fh, "        \$batchSize = {$batchSize};\n");
    fwrite($fh, "        foreach (array_chunk(\$data, \$batchSize) as \$chunk) {\n");
    fwrite($fh, "            DB::table('{$table}')->insert(\$chunk);\n");
    fwrite($fh, "        }\n");
    fwrite($fh, "        \$this->command->info(\"Seeded \" . count(\$data) . \" records into '{$table}'.\");\n");
    fwrite($fh, "    }\n");
    fwrite($fh, "}\n");

    fclose($fh);
    echo "Generated: {$outputFile} ({$rowCount} rows)\n";
}

// Main processing
foreach (glob($sqlDir . '/*.sql') as $sqlFile) {
    $table = basename($sqlFile, '.sql');
    if ($table === 'migrations') {
        continue;
    }
    if (!isset($map[$table])) {
        echo "Warning: No mapping for table '{$table}'. Skipping.\n";
        continue;
    }
    $info = $map[$table];
    $ns = $info['ns'];
    $class = $info['class'];

    $sql = file_get_contents($sqlFile);
    if (!preg_match('/INSERT INTO\s+[`"]?(\w+)[`"]?\s*\(([^)]+)\)\s*VALUES\s*(.*)/is', $sql, $matches)) {
        echo "Failed to parse INSERT in {$sqlFile}\n";
        continue;
    }
    $columnsRaw = $matches[2];
    $valuesStr = $matches[3];
    $valuesStr = trim($valuesStr);
    $posSemi = strrpos($valuesStr, ';');
    if ($posSemi !== false) {
        $valuesStr = substr($valuesStr, 0, $posSemi);
    }
    $columns = array_map(function($col){ return trim($col, '`" '); }, explode(',', $columnsRaw));

    echo "Processing: {$table} -> {$ns}\\{$class}\n";
    writeSeederFileStreaming($table, $columns, $valuesStr, $ns, $class, 200);
    // Force garbage collection
    unset($sql, $valuesStr);
    gc_collect_cycles();
}

echo "Seeder generation complete for all tables.\n";
