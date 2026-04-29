<?php
/**
 * SQL Analysis Script - Catalogs tables, columns, row counts, and relationships
 * Run: php analyze_sql.php
 */

$sqlDir = __DIR__ . '/database/sql_splits/clean';
$files = glob($sqlDir . '/*.sql');

$results = [];

foreach ($files as $file) {
    $filename = basename($file);
    $tableName = str_replace(['.sql', '_'], ['', ' '], $filename);
    $content = file_get_contents($file);
    
    // Extract INSERT statements
    preg_match_all('/INSERT INTO `?(\w+)`? \((.*?)\) VALUES\s*(.*?)(?:;|$)/is', $content, $matches, PREG_SET_ORDER);
    
    if (empty($matches)) {
        $results[$tableName] = ['columns' => [], 'rows' => [], 'count' => 0];
        continue;
    }
    
    $insertMatch = $matches[0];
    $columns = array_map('trim', explode(',', $insertMatch[2]));
    // Clean column names (remove backticks)
    $columns = array_map(function($col) {
        return trim($col, '` "');
    }, $columns);
    
    // Count rows by counting opening parentheses in VALUES section
    $valuesSection = $insertMatch[3];
    $rowCount = substr_count($valuesSection, '(');
    
    $results[$tableName] = [
        'sql_file' => $filename,
        'columns' => $columns,
        'raw_count' => $rowCount,
    ];
}

// Sort by table name
ksort($results);

// Output summary
echo "TABLE ANALYSIS SUMMARY\n";
echo str_repeat("=", 80) . "\n\n";

foreach ($results as $table => $info) {
    printf("%-35s %-6s columns  %-10s rows\n", 
        $table, 
        count($info['columns']), 
        $info['raw_count']
    );
}

// Identify foreign key candidates
echo "\n\nPOTENTIAL FOREIGN KEY RELATIONSHIPS (by column naming)\n";
echo str_repeat("=", 80) . "\n\n";

foreach ($results as $table => $info) {
    $fkCandidates = [];
    foreach ($info['columns'] as $col) {
        if (preg_match('/(\w+)_id$/', $col, $m) && $col !== 'id') {
            $refTable = $m[1];
            if (isset($results[$refTable]) || in_array($refTable, ['role', 'user', 'college', 'department', 'exam', 'question', 'option', 'topic', 'tag', 'post', 'comment', 'like', 'category', 'plan', 'subscription', 'payment', 'permission', 'scholarship', 'template', 'ad', 'notification', 'leaderboard', 'exam_category', 'exam_mode', 'college'])) {
                $fkCandidates[] = "$col => $refTable";
            }
        }
    }
    if (!empty($fkCandidates)) {
        echo "$table:\n";
        foreach ($fkCandidates as $fk) {
            echo "  - $fk\n";
        }
        echo "\n";
    }
}

// Determine seeding order
echo "\nRECOMMENDED SEEDING ORDER\n";
echo str_repeat("=", 80) . "\n\n";

$noFkTables = [];
$hasFkTables = [];

foreach ($results as $table => $info) {
    $hasFk = false;
    foreach ($info['columns'] as $col) {
        if (preg_match('/(\w+)_id$/', $col, $m) && $col !== 'id') {
            $refTable = $m[1];
            if (isset($results[$refTable])) {
                $hasFk = true;
                break;
            }
        }
    }
    if ($hasFk) {
        $hasFkTables[] = $table;
    } else {
        $noFkTables[] = $table;
    }
}

echo "Phase 1 - No Foreign Keys (seed first):\n";
foreach ($noFkTables as $table) {
    echo "  - $table\n";
}

echo "\nPhase 2 - With Foreign Keys (seed after dependencies):\n";
foreach ($hasFkTables as $table) {
    echo "  - $table\n";
}

echo "\nTotal tables: " . count($results) . "\n";
echo "Total rows (approx): " . array_sum(array_column($results, 'raw_count')) . "\n";
