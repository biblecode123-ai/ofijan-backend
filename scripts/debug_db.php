<?php

require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;

try {
    $databaseName = DB::getDatabaseName();
    echo "Analyzing database: " . $databaseName . "\n";

    // Replicating Full Table Scan detection logic
    $results = DB::select("
        SELECT
            UPPER(t.OBJECT_NAME) AS table_name,
            t.COUNT_READ AS total_reads,
            ROUND(t.SUM_TIMER_READ / 1000000000, 4) AS read_wait_ms,
            ROUND((SELECT MAX(s.COUNT_READ)
                   FROM performance_schema.table_io_waits_summary_by_index_usage s
                   WHERE s.OBJECT_SCHEMA = t.OBJECT_SCHEMA
                     AND s.OBJECT_NAME = t.OBJECT_NAME
                     AND s.INDEX_NAME IS NOT NULL
                     AND s.INDEX_NAME != 'PRIMARY'), 0) AS max_index_reads
        FROM performance_schema.table_io_waits_summary_by_table t
        WHERE t.OBJECT_SCHEMA = :schema
          AND t.COUNT_READ > 0
        HAVING max_index_reads IS NULL
            OR (total_reads > max_index_reads * 3)
        ORDER BY total_reads DESC
    ", ['schema' => $databaseName]);

    echo "Potential Full Table Scans:\n";
    foreach ($results as $row) {
        echo "Table: {$row->table_name}, Reads: {$row->total_reads}, Max Index Reads: {$row->max_index_reads}\n";
    }

} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
