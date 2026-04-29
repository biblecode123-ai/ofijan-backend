<?php
/**
 * SQL to Laravel Seeder Generator (memory-optimized)
 *
 * Converts cleaned SQL dump split files into hard-coded Laravel seeder classes.
 * Usage: php generate_sql_seeders.php
 */

$baseDir = __DIR__;
$sqlDir = $baseDir . '/database/sql_splits/clean';
$outputBase = $baseDir . '/database/seeders';

// Mapping: table_name => ['namespace' => '...', 'class' => '...Seeder']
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

// Helper: clean field value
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

// Split row values string into array of raw values (still need to clean)
function splitMigrationValues(string $string): array {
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

// Process a single SQL file and generate seeder
function processSqlFile($sqlFile, $table, $ns, $class) {
    $sql = file_get_contents($sqlFile);
    if (!preg_match('/INSERT INTO\s+[`"]?(\w+)[`"]?\s*\(([^)]+)\)\s*VALUES\s*(.*)/is', $sql, $m)) {
        echo "  Failed to parse INSERT in " . basename($sqlFile) . "\n";
        return;
    }
    $columnsRaw = $m[2];
    $valuesStr = $m[3];
    // Trim trailing semicolon and anything after
    $posSemi = strrpos($valuesStr, ';');
    if ($posSemi !== false) {
        $valuesStr = substr($valuesStr, 0, $posSemi);
    }
    $columns = array_map(function($col){ return trim($col, '`" '); }, explode(',', $columnsRaw));

    $outputDir = $GLOBALS['outputBase'] . '/' . $ns;
    if (!is_dir($outputDir)) {
        mkdir($outputDir, 0777, true);
    }
    $outputFile = $outputDir . '/' . $class . '.php';

    $fh = fopen($outputFile, 'w');
    if (!$fh) {
        echo "  Cannot write to $outputFile\n";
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

    // Stream rows from valuesStr
    $len = strlen($valuesStr);
    $rowBuffer = '';
    $depth = 0;
    $inString = false;
    $quoteChar = '';
    $escaped = false;
    $firstRow = true;
    $rowsCount = 0;

    for ($i = 0; $i < $len; $i++) {
        $ch = $valuesStr[$i];
        if ($escaped) {
            if ($depth >= 1) $rowBuffer .= $ch;
            $escaped = false;
            continue;
        }
        if ($ch === '\\') {
            if ($depth >= 1) $rowBuffer .= $ch;
            $escaped = true;
            continue;
        }
        if ($inString) {
            $rowBuffer .= $ch;
            if ($ch === $quoteChar) {
                $inString = false;
            }
            continue;
        }
        if ($ch === "'" || $ch === '"') {
            $inString = true;
            $quoteChar = $ch;
            $rowBuffer .= $ch;
            continue;
        }
        if ($ch === '(') {
            $depth++;
            if ($depth === 1) {
                $rowBuffer = ''; // start new row, skip '('
                continue;
            }
            // depth > 1, keep '('
            $rowBuffer .= $ch;
            continue;
        }
        if ($ch === ')') {
            if ($depth > 1) {
                $rowBuffer .= $ch;
            }
            $depth--;
            if ($depth === 0) {
                // Completed a row
                $rowStr = $rowBuffer;
                $vals = splitMigrationValues($rowStr);
                if (count($vals) === count($columns)) {
                    $assoc = array_combine($columns, $vals);
                    $line = var_export($assoc, true);
                    if (!$firstRow) {
                        fwrite($fh, ",\n");
                    }
                    fwrite($fh, "            " . $line);
                    $firstRow = false;
                    $rowsCount++;
                }
                $rowBuffer = '';
            }
            continue;
        }
        if ($depth >= 1) {
            $rowBuffer .= $ch;
        }
    }

    // End
    fwrite($fh, "\n        ];\n\n");
    fwrite($fh, "        DB::table('{$table}')->insert(\$data);\n");
    fwrite($fh, "    }\n");
    fwrite($fh, "}\n");
    fclose($fh);

    echo "Generated: {$outputFile} ({$rowsCount} rows)\n";

    // Free memory
    unset($sql, $valuesStr, $columns, $rowBuffer);
    gc_collect_cycles();
}

// Main loop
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
    echo "Processing {$table} -> {$ns}\\{$class}\n";
    processSqlFile($sqlFile, $table, $ns, $class);
}

echo "Seeder generation completed.\n";
