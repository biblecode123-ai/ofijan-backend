<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

echo "Database Index Audit\n";
echo "====================\n\n";

// Get all tables
$tables = DB::select("SHOW TABLES");
$tableNames = [];
foreach ($tables as $table) {
    $tableNames[] = array_values((array)$table)[0];
}

echo "Found " . count($tableNames) . " tables\n\n";

$allIndexes = [];

foreach ($tableNames as $table) {
    $indexes = DB::select("SHOW INDEX FROM `{$table}`");
    
    foreach ($indexes as $index) {
        $index = (array)$index;
        $indexName = $index['Key_name'];
        $columnName = $index['Column_name'];
        $seqInIndex = $index['Seq_in_index'];
        $isUnique = $index['Non_unique'] == 0;
        $indexType = $index['Index_type'];
        
        if (!isset($allIndexes[$table])) {
            $allIndexes[$table] = [];
        }
        
        if (!isset($allIndexes[$table][$indexName])) {
            $allIndexes[$table][$indexName] = [
                'columns' => [],
                'unique' => $isUnique,
                'type' => $indexType,
                'primary' => $indexName === 'PRIMARY'
            ];
        }
        
        $allIndexes[$table][$indexName]['columns'][$seqInIndex] = $columnName;
        ksort($allIndexes[$table][$indexName]['columns']);
    }
}

// Sort columns by sequence
foreach ($allIndexes as $table => $indexes) {
    foreach ($indexes as $indexName => $indexData) {
        $allIndexes[$table][$indexName]['columns'] = array_values($indexData['columns']);
    }
}

echo "Index Analysis\n";
echo "===============\n\n";

$duplicates = [];
$overlaps = [];
$redundants = [];

foreach ($allIndexes as $table => $indexes) {
    if (count($indexes) < 2) continue;
    
    $indexList = [];
    foreach ($indexes as $name => $data) {
        $indexList[$name] = $data;
    }
    
    // Check for exact duplicates
    foreach ($indexList as $name1 => $data1) {
        foreach ($indexList as $name2 => $data2) {
            if ($name1 >= $name2) continue;
            
            if ($data1['columns'] === $data2['columns'] && 
                $data1['unique'] === $data2['unique'] &&
                $data1['type'] === $data2['type']) {
                $duplicates[] = [
                    'table' => $table,
                    'index1' => $name1,
                    'index2' => $name2,
                    'columns' => $data1['columns']
                ];
            }
        }
    }
    
    // Check for overlapping (prefix) indexes
    foreach ($indexList as $name1 => $data1) {
        foreach ($indexList as $name2 => $data2) {
            if ($name1 === $name2) continue;
            if ($data1['primary'] || $data2['primary']) continue; // Skip PRIMARY
            
            $cols1 = $data1['columns'];
            $cols2 = $data2['columns'];
            
            // Check if one is a prefix of the other
            if (count($cols1) < count($cols2)) {
                $isPrefix = true;
                for ($i = 0; $i < count($cols1); $i++) {
                    if ($cols1[$i] !== $cols2[$i]) {
                        $isPrefix = false;
                        break;
                    }
                }
                if ($isPrefix) {
                    $overlaps[] = [
                        'table' => $table,
                        'prefix_index' => $name1,
                        'prefix_columns' => $cols1,
                        'full_index' => $name2,
                        'full_columns' => $cols2
                    ];
                }
            }
        }
    }
    
    // Check for redundant (same columns, different order)
    foreach ($indexList as $name1 => $data1) {
        foreach ($indexList as $name2 => $data2) {
            if ($name1 >= $name2) continue;
            if ($data1['primary'] || $data2['primary']) continue;
            
            $cols1 = $data1['columns'];
            $cols2 = $data2['columns'];
            
            if (count($cols1) === count($cols2) && 
                count($cols1) > 1 &&
                $cols1 !== $cols2 &&
                array_diff($cols1, $cols2) === [] &&
                array_diff($cols2, $cols1) === []) {
                $redundants[] = [
                    'table' => $table,
                    'index1' => $name1,
                    'columns1' => $cols1,
                    'index2' => $name2,
                    'columns2' => $cols2
                ];
            }
        }
    }
}

echo "=== DUPLICATE INDEXES ===\n";
if (empty($duplicates)) {
    echo "No duplicate indexes found.\n\n";
} else {
    foreach ($duplicates as $dup) {
        echo "Table: {$dup['table']}\n";
        echo "  Index 1: {$dup['index1']} (" . implode(', ', $dup['columns']) . ")\n";
        echo "  Index 2: {$dup['index2']} (" . implode(', ', $dup['columns']) . ")\n";
        echo "  RECOMMENDATION: Drop one of these indexes\n\n";
    }
}

echo "=== OVERLAPPING (PREFIX) INDEXES ===\n";
if (empty($overlaps)) {
    echo "No overlapping indexes found.\n\n";
} else {
    foreach ($overlaps as $overlap) {
        echo "Table: {$overlap['table']}\n";
        echo "  Prefix Index: {$overlap['prefix_index']} (" . implode(', ', $overlap['prefix_columns']) . ")\n";
        echo "  Full Index: {$overlap['full_index']} (" . implode(', ', $overlap['full_columns']) . ")\n";
        echo "  RECOMMENDATION: Consider dropping the prefix index if the full index covers the same queries\n\n";
    }
}

echo "=== REDUNDANT (SAME COLUMNS, DIFFERENT ORDER) INDEXES ===\n";
if (empty($redundants)) {
    echo "No redundant indexes found.\n\n";
} else {
    foreach ($redundants as $redundant) {
        echo "Table: {$redundant['table']}\n";
        echo "  Index 1: {$redundant['index1']} (" . implode(', ', $redundant['columns1']) . ")\n";
        echo "  Index 2: {$redundant['index2']} (" . implode(', ', $redundant['columns2']) . ")\n";
        echo "  RECOMMENDATION: Keep the one that matches your most common query patterns\n\n";
    }
}

echo "=== SUMMARY ===\n";
echo "Duplicate indexes: " . count($duplicates) . "\n";
echo "Overlapping indexes: " . count($overlaps) . "\n";
echo "Redundant indexes: " . count($redundants) . "\n";
echo "Total issues: " . (count($duplicates) + count($overlaps) + count($redundants)) . "\n";
