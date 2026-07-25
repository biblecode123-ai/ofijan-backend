<?php
/**
 * Standalone Orphan Record Analyzer
 * 
 * Reads the project .env file and connects directly to MySQL via PDO.
 * No Laravel dependency — works even if artisan is broken.
 * 
 * Usage:
 *   php scripts/analyze_orphans_standalone.php
 *   php scripts/analyze_orphans_standalone.php --fix
 *   php scripts/analyze_orphans_standalone.php --dry-run
 *   php scripts/analyze_orphans_standalone.php --format=json
 */

// ─── Parse options ──────────────────────────────────────────────────────────
$options = getopt('', ['fix', 'dry-run', 'format::', 'min-orphans::', 'sample::']);
$fix      = isset($options['fix']);
$dryRun   = isset($options['dry-run']);
$format   = $options['format'] ?? 'table';
$minOrphans = (int)($options['min-orphans'] ?? 0);
$sampleSize = (int)($options['sample'] ?? 5);

// ─── Read .env ──────────────────────────────────────────────────────────────
function loadEnv(string $path): array {
    $vars = [];
    if (!file_exists($path)) {
        fwrite(STDERR, "ERROR: .env file not found at: $path\n");
        exit(1);
    }
    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#')) continue;
        if (!str_contains($line, '=')) continue;
        $parts = explode('=', $line, 2);
        $key = trim($parts[0]);
        $val = isset($parts[1]) ? trim($parts[1]) : '';
        // Strip quotes
        if ((str_starts_with($val, '"') && str_ends_with($val, '"')) ||
            (str_starts_with($val, "'") && str_ends_with($val, "'"))) {
            $val = substr($val, 1, -1);
        }
        $vars[$key] = $val;
    }
    return $vars;
}

$env = loadEnv(__DIR__ . '/../.env');

$host     = $env['DB_HOST'] ?? '127.0.0.1';
$port     = $env['DB_PORT'] ?? '3306';
$database = $env['DB_DATABASE'] ?? 'forge';
$username = $env['DB_USERNAME'] ?? 'forge';
$password = $env['DB_PASSWORD'] ?? '';
$charset  = $env['DB_CHARSET'] ?? 'utf8mb4';

// ─── Connect to MySQL ───────────────────────────────────────────────────────
try {
    $dsn = "mysql:host=$host;port=$port;dbname=$database;charset=$charset";
    $pdo = new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
} catch (PDOException $e) {
    fwrite(STDERR, "ERROR: Database connection failed: " . $e->getMessage() . "\n");
    exit(1);
}

// ─── Relationships [child_table, child_column, parent_table, parent_column, nullable] ──
$relationships = [
    // Leaf / high-dependency tables
    ['student_answers',                'attempt_id',  'exam_attempts',            'id', false],
    ['student_answers',                'question_id', 'questions',                'id', false],
    ['exam_questions',                 'exam_id',     'exams',                    'id', false],
    ['exam_questions',                 'question_id', 'questions',                'id', false],
    ['question_options',               'question_id', 'questions',                'id', false],
    ['question_statistics',            'question_id', 'questions',                'id', false],
    ['option_statistics',              'option_id',   'question_options',         'id', false],
    ['study_quiz_answers',             'quiz_id',     'study_quizzes',            'id', false],
    ['essay_answers',                  'question_id', 'questions',                'id', false],
    ['essay_answers',                  'attempt_id',  'exam_attempts',            'id', false],
    ['blank_answers',                  'question_id', 'questions',                'id', false],
    ['blank_answers',                  'attempt_id',  'exam_attempts',            'id', false],
    ['matching_pairs',                 'question_id', 'questions',                'id', false],
    ['question_visualizations',        'question_id', 'questions',                'id', false],
    ['ai_content_suggestions',         'question_id', 'questions',                'id', true],
    ['study_material_analyses',        'study_material_id', 'study_materials',   'id', false],
    ['study_material_analyses',        'user_id',     'users',                    'id', false],
    ['points_ledger',                  'user_id',     'users',                    'id', false],
    ['leaderboard_snapshots',          'user_id',     'users',                    'id', false],
    ['fraud_logs',                     'user_id',     'users',                    'id', false],
    ['user_activity_sessions',         'user_id',     'users',                    'id', false],
    ['user_rewards',                   'user_id',     'users',                    'id', false],
    ['exam_attempts',                  'student_id',  'users',                    'id', true],
    ['exam_attempts',                  'exam_id',     'exams',                    'id', false],
    ['questions',                      'exam_id',     'exams',                    'id', false],
    ['questions',                      'topic_id',    'topics',                   'id', false],
    ['questions',                      'created_by',  'users',                    'id', false],
    ['questions',                      'passage_id',  'passages',                 'id', true],
    ['questions',                      'group_id',    'question_groups',          'id', true],
    ['questions',                      'sub_topic_id','sub_topics',               'id', true],
    ['questions',                      'course_id',   'courses',                  'id', true],
    ['questions',                      'chapter_id',  'chapters',                 'id', true],
    ['exams',                          'category_id', 'exam_categories',          'id', false],
    ['exams',                          'created_by',  'users',                    'id', false],
    ['exams',                          'department_id','departments',             'id', true],
    ['exams',                          'course_id',   'courses',                  'id', true],
    ['subscriptions',                  'user_id',     'users',                    'id', false],
    ['subscriptions',                  'plan_id',     'plans',                    'id', true],
    ['subscriptions',                  'created_by',  'users',                    'id', true],
    ['subscription_payments',          'user_id',     'users',                    'id', false],
    ['subscription_payments',          'plan_id',     'plans',                    'id', false],
    ['subscription_payments',          'admin_id',    'users',                    'id', true],
    ['payments',                       'user_id',     'users',                    'id', false],
    ['payments',                       'subscription_id', 'subscriptions',       'id', true],
    ['courses',                        'department_id','departments',             'id', true],
    ['chapters',                       'course_id',   'courses',                  'id', true],
    ['topics',                         'chapter_id',  'chapters',                 'id', true],
    ['topics',                         'course_id',   'courses',                  'id', true],
    ['sub_topics',                     'topic_id',    'topics',                   'id', false],
    ['departments',                    'college_id',  'colleges',                 'id', false],
    ['question_groups',                'exam_id',     'exams',                    'id', false],
    ['student_activity_logs',          'student_id',  'users',                    'id', false],
    ['student_activity_logs',          'activity_by', 'users',                    'id', true],
    ['user_activity_logs',             'student_id',  'users',                    'id', false],
    ['notifications',                  'user_id',     'users',                    'id', false],
    ['notifications',                  'created_by',  'users',                    'id', true],
    ['study_plans',                    'user_id',     'users',                    'id', false],
    ['study_plan_targets',             'study_plan_id','study_plans',             'id', false],
    ['study_plan_availabilities',      'study_plan_id','study_plans',             'id', false],
    ['study_plan_tasks',               'study_plan_id','study_plans',             'id', false],
    ['study_sessions',                 'user_id',     'users',                    'id', false],
    ['study_quizzes',                  'user_id',     'users',                    'id', false],
    ['student_topic_performances',     'user_id',     'users',                    'id', false],
    ['student_topic_performances',     'topic_id',    'topics',                   'id', false],
    ['study_materials',                'department_id','departments',             'id', true],
    ['study_materials',                'course_id',    'courses',                 'id', true],
    ['study_materials',                'chapter_id',   'chapters',                'id', true],
    ['study_materials',                'topic_id',     'topics',                  'id', true],
    ['study_materials',                'sub_topic_id', 'sub_topics',              'id', true],
    ['student_exam_preferences',       'student_id',   'users',                   'id', false],
    ['student_learning_profiles',      'user_id',      'users',                   'id', false],
    ['student_mastery_profiles',       'user_id',      'users',                   'id', false],
    ['adaptive_learning_sessions',     'user_id',      'users',                   'id', false],
    ['adaptive_quizzes',               'user_id',      'users',                   'id', false],
    ['student_behavior_metrics',       'user_id',      'users',                   'id', false],
    ['tutor_messages',                 'sender_id',    'users',                   'id', false],
    ['tutor_messages',                 'receiver_id',  'users',                   'id', false],
    ['tutor_profiles',                 'user_id',      'users',                   'id', false],
    ['showcased_students',             'user_id',      'users',                   'id', false],
    ['teacher_students',               'teacher_id',   'users',                   'id', false],
    ['teacher_students',               'student_id',   'users',                   'id', false],
    ['exam_students',                  'exam_id',      'exams',                   'id', false],
    ['exam_students',                  'student_id',   'users',                   'id', false],
    ['milestones',                     'user_id',      'users',                   'id', false],
    ['job_preferences',                'user_id',      'users',                   'id', false],
    ['feedback',                       'user_id',      'users',                   'id', true],
    ['student_testimonials',           'user_id',      'users',                   'id', false],
    ['source_documents',               'uploaded_by',  'users',                   'id', true],
    ['leaderboards',                   'student_id',   'users',                   'id', false],
    ['leaderboards',                   'exam_id',      'exams',                   'id', false],
    ['promoter_profiles',              'user_id',      'users',                   'id', false],
    ['affiliate_promoters',            'user_id',      'users',                   'id', false],
    ['affiliate_referral_links',       'promoter_id',  'affiliate_promoters',     'id', false],
    ['affiliate_clicks',               'link_id',      'affiliate_referral_links','id', true],
    ['affiliate_visitors',             'link_id',      'affiliate_referral_links','id', true],
    ['affiliate_user_attributions',    'visitor_id',   'affiliate_visitors',      'id', false],
    ['affiliate_user_attributions',    'user_id',      'users',                   'id', false],
    ['affiliate_user_engagements',     'attribution_id','affiliate_user_attributions', 'id', false],
    ['affiliate_ad_revenues',          'attribution_id','affiliate_user_attributions', 'id', false],
    ['affiliate_premium_commissions',  'commission_id','affiliate_commissions',   'id', false],
    ['affiliate_commissions',          'attribution_id','affiliate_user_attributions','id', false],
    ['affiliate_commissions',          'promoter_id',  'affiliate_promoters',     'id', false],
    ['affiliate_wallets',              'promoter_id',  'affiliate_promoters',     'id', false],
    ['affiliate_withdrawals',          'wallet_id',    'affiliate_wallets',       'id', false],
    ['affiliate_fraud_logs',           'click_id',     'affiliate_clicks',        'id', true],
];

// ─── Helper: check if table/column exists ───────────────────────────────────
function tableExists(PDO $pdo, string $table): bool {
    static $cache = [];
    if (!isset($cache[$table])) {
        $stmt = $pdo->prepare("SHOW TABLES LIKE ?");
        $stmt->execute([$table]);
        $cache[$table] = (bool)$stmt->fetch();
    }
    return $cache[$table];
}

function columnExists(PDO $pdo, string $table, string $column): bool {
    static $cache = [];
    $key = "$table.$column";
    if (!isset($cache[$key])) {
        try {
            $stmt = $pdo->prepare("SHOW COLUMNS FROM `$table` LIKE ?");
            $stmt->execute([$column]);
            $cache[$key] = (bool)$stmt->fetch();
        } catch (PDOException $e) {
            $cache[$key] = false;
        }
    }
    return $cache[$key];
}

// ─── Run analysis ───────────────────────────────────────────────────────────
$results = [];
$totalOrphans = 0;
$totalRelationshipsChecked = 0;

echo "🔍 Ofijan Orphan Record Analyzer\n";
echo "Scanning all FK relationships for orphaned records...\n\n";

foreach ($relationships as $rel) {
    [$childTable, $childColumn, $parentTable, $parentColumn, $nullable] = $rel;

    if (!tableExists($pdo, $childTable) || !columnExists($pdo, $childTable, $childColumn)) {
        continue;
    }

    if (!tableExists($pdo, $parentTable)) {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM `$childTable` WHERE `$childColumn` IS NOT NULL");
        $stmt->execute();
        $orphanCount = (int)$stmt->fetchColumn();
        if ($orphanCount > 0) {
            echo "  ⚠ Table '$parentTable' does not exist — all {$orphanCount} non-null values in {$childTable}.{$childColumn} are orphans.\n";
            $results[] = [$childTable, $childColumn, $parentTable, $parentColumn, $orphanCount, [], $nullable];
            $totalOrphans += $orphanCount;
        }
        continue;
    }

    if (!columnExists($pdo, $parentTable, $parentColumn)) {
        continue;
    }

    $totalRelationshipsChecked++;

    // Orphan query: LEFT JOIN where child FK has no matching parent
    $sql = "SELECT COUNT(*) FROM `$childTable`
            LEFT JOIN `$parentTable` ON `$childTable`.`$childColumn` = `$parentTable`.`$parentColumn`
            WHERE `$childTable`.`$childColumn` IS NOT NULL
            AND `$parentTable`.`$parentColumn` IS NULL";
    $stmt = $pdo->query($sql);
    $orphanCount = (int)$stmt->fetchColumn();

    // Sample IDs
    $sampleIds = [];
    if ($orphanCount > 0 && $sampleSize > 0) {
        $sampleSql = "SELECT `$childTable`.`id`, `$childTable`.`$childColumn`
                      FROM `$childTable`
                      LEFT JOIN `$parentTable` ON `$childTable`.`$childColumn` = `$parentTable`.`$parentColumn`
                      WHERE `$childTable`.`$childColumn` IS NOT NULL
                      AND `$parentTable`.`$parentColumn` IS NULL
                      LIMIT $sampleSize";
        $sStmt = $pdo->query($sampleSql);
        while ($row = $sStmt->fetch()) {
            $sampleIds[] = "ID:{$row['id']}, {$childColumn}:{$row[$childColumn]}";
        }
    }

    $results[] = [$childTable, $childColumn, $parentTable, $parentColumn, $orphanCount, $sampleIds, $nullable];
    $totalOrphans += $orphanCount;
}

// ─── Output ─────────────────────────────────────────────────────────────────
$hasOrphans = false;
foreach ($results as $r) {
    if ($r[4] >= $minOrphans && $r[4] > 0) { $hasOrphans = true; break; }
}

if (!$hasOrphans) {
    echo "✅ No orphaned records found across {$totalRelationshipsChecked} FK relationships!\n";
    if ($format === 'json') {
        echo json_encode(['status' => 'clean', 'total_relationships_checked' => $totalRelationshipsChecked, 'total_orphans' => 0, 'relationships' => $results], JSON_PRETTY_PRINT) . "\n";
    }
    exit(0);
}

// Build output rows (filter by minOrphans)
$outputRows = [];
foreach ($results as $r) {
    if ($r[4] < $minOrphans || $r[4] === 0) continue;
    $icon = $r[6] ? '🟡' : '🔴';
    $sev  = $r[6] ? 'WARN' : 'CRIT';
    $rec  = $r[6] ? 'Set to NULL' : 'Delete orphans';
    $outputRows[] = [$icon, $r[0] . '.' . $r[1], $r[2] . '.' . $r[3], $r[4], $r[6] ? 'Yes' : 'No', $sev, $rec];
}

// Sort: CRIT first, then by count descending
usort($outputRows, function ($a, $b) {
    if ($a[5] !== $b[5]) return $a[5] === 'CRIT' ? -1 : 1;
    return $b[3] - $a[3];
});

if ($format === 'json') {
    $jsonOut = ['status' => 'orphans_found', 'total_relationships_checked' => $totalRelationshipsChecked, 'total_orphans' => $totalOrphans, 'relationships' => []];
    foreach ($results as $r) {
        $jsonOut['relationships'][] = [
            'child_table'   => $r[0],
            'child_column'  => $r[1],
            'parent_table'  => $r[2],
            'parent_column' => $r[3],
            'orphan_count'  => $r[4],
            'sample_ids'    => $r[5],
            'nullable'      => $r[6],
        ];
    }
    echo json_encode($jsonOut, JSON_PRETTY_PRINT) . "\n";
} elseif ($format === 'csv') {
    echo "severity,child_table,child_column,parent_table,parent_column,orphan_count,nullable,recommendation\n";
    foreach ($outputRows as $row) {
        echo implode(',', [$row[5], $row[1], $row[2], $row[3], $row[4], $row[6]]) . "\n";
    }
} else {
    echo "\n⚠️  Found {$totalOrphans} orphaned records across " . count($outputRows) . " FK relationships!\n\n";

    // Table header
    $fmt = "%-4s %-35s %-30s %8s %-9s %-18s\n";
    printf($fmt, '', 'Child (table.column)', 'Parent (table.column)', 'Orphans', 'Nullable', 'Recommendation');
    printf($fmt, str_repeat('─', 4), str_repeat('─', 35), str_repeat('─', 30), str_repeat('─', 8), str_repeat('─', 9), str_repeat('─', 18));
    foreach ($outputRows as $row) {
        printf($fmt, $row[0], $row[1], $row[2], $row[3], $row[4] === 'Yes' ? '🟡 Yes' : '🔴 No', $row[6]);
    }

    // Sample IDs
    $needsHeader = true;
    foreach ($results as $r) {
        if ($r[4] < $minOrphans || $r[4] === 0 || empty($r[5])) continue;
        if ($needsHeader) { echo "\n--- Sample Orphan IDs ---\n"; $needsHeader = false; }
        echo "  {$r[0]}.{$r[1]} -> {$r[2]} ({$r[4]} orphans):\n";
        foreach ($r[5] as $s) echo "    └─ $s\n";
    }
}

echo "\n";

// Summary
$criticalOrphans = 0;
foreach ($results as $r) { if (!$r[6]) $criticalOrphans += $r[4]; }

echo "📊 Summary:\n";
echo "  FK relationships checked:  {$totalRelationshipsChecked}\n";
echo "  Total orphans found:       {$totalOrphans}\n";
echo "  Critical (non-nullable FK): {$criticalOrphans}\n";
echo "  Low-severity (nullable FK): " . ($totalOrphans - $criticalOrphans) . "\n";

// ─── Fix / Dry-Run Mode ─────────────────────────────────────────────────────
if ($fix || $dryRun) {
    echo "\n--- Cleanup ---\n";
    if ($dryRun) echo "[DRY RUN] No records will be modified.\n";
    $totalDeleted = 0;

    foreach ($results as $r) {
        if ($r[4] < $minOrphans || $r[4] === 0) continue;
        $table  = $r[0];
        $column = $r[1];
        $parentTable  = $r[2];
        $parentColumn = $r[3];

        if ($r[6]) {
            echo "  {$table}.{$column}: setting to NULL for {$r[4]} orphans...\n";
            if (!$dryRun) {
                $pdo->beginTransaction();
                $affected = $pdo->exec("UPDATE `$table`
                    SET `$column` = NULL
                    WHERE `$column` IS NOT NULL
                    AND `$column` NOT IN (SELECT `$parentColumn` FROM `$parentTable`)");
                $pdo->commit();
                $totalDeleted += $affected;
                echo "    ✅ {$affected} rows updated.\n";
            }
        } else {
            echo "  {$table}.{$column}: deleting {$r[4]} orphans...\n";
            if (!$dryRun) {
                $pdo->beginTransaction();
                // Get IDs to delete
                $idStmt = $pdo->query("SELECT `$table`.`id` FROM `$table`
                    LEFT JOIN `$parentTable` ON `$table`.`$column` = `$parentTable`.`$parentColumn`
                    WHERE `$table`.`$column` IS NOT NULL
                    AND `$parentTable`.`$parentColumn` IS NULL");
                $ids = $idStmt->fetchAll(PDO::FETCH_COLUMN);

                // Delete in chunks
                $chunkDeleted = 0;
                foreach (array_chunk($ids, 500) as $chunk) {
                    $placeholders = implode(',', array_fill(0, count($chunk), '?'));
                    $delStmt = $pdo->prepare("DELETE FROM `$table` WHERE `id` IN ($placeholders)");
                    $delStmt->execute($chunk);
                    $chunkDeleted += $delStmt->rowCount();
                }
                $pdo->commit();
                $totalDeleted += $chunkDeleted;
                echo "    ✅ {$chunkDeleted} orphans deleted.\n";
            }
        }
    }

    if (!$dryRun) {
        echo "\n✅ Cleanup complete! {$totalDeleted} orphan records resolved.\n";
        echo "   Run the analyzer again to verify no orphans remain.\n";
    }
}

if (!$fix && !$dryRun && $totalOrphans > 0) {
    echo "\n💡 Tip: Run with --dry-run to preview, or --fix to automatically resolve.\n";
    echo "   Nullable FK orphans → set to NULL\n";
    echo "   Non-nullable FK orphans → deleted (bottom-up, safe)\n";
}

exit($totalOrphans > 0 ? 1 : 0);
