<?php

/**
 * SQL to Laravel Seeder Migration Tool
 * 
 * This script streams a large SQL dump and converts it into Laravel seeders
 * with intelligent mapping and transformation logic.
 */

namespace Migration;

class SQLToLaravelSeeder
{
    private $sqlFile;
    private $outputDir;
    private $mappingConfig;
    private $chunkSize = 500;
    private $currentTable;
    private $currentColumns;

    public function __construct($sqlFile, $outputDir, $mappingConfig)
    {
        $this->sqlFile = $sqlFile;
        $this->outputDir = $outputDir;
        $this->mappingConfig = $mappingConfig;
    }

    public function run()
    {
        if (!file_exists($this->sqlFile)) {
            die("Error: SQL file not found: {$this->sqlFile}\n");
        }

        if (!is_dir($this->outputDir)) {
            mkdir($this->outputDir, 0755, true);
        }

        echo "Starting migration from {$this->sqlFile}...\n";

        $handle = fopen($this->sqlFile, 'r');
        if (!$handle) {
            die("Error: Could not open SQL file.\n");
        }

        $tableData = [];
        $processingInsert = false;
        $insertRegex = '/INSERT INTO `(.+?)` \((.+?)\) VALUES/i';

        while (($line = fgets($handle)) !== false) {
            $line = trim($line);
            if (empty($line) || strpos($line, '--') === 0 || strpos($line, '/*') === 0) {
                continue;
            }

            if (preg_match($insertRegex, $line, $matches)) {
                $this->currentTable = $matches[1];
                $this->currentColumns = array_map(function($c) { 
                    return trim($c, '` '); 
                }, explode(',', $matches[2]));
                
                $processingInsert = true;
                
                // Check if values are on the same line
                $valuesPart = substr($line, strpos($line, 'VALUES') + 6);
                $valuesPart = trim($valuesPart);
                if (!empty($valuesPart)) {
                    $this->processValuesBlock($this->currentTable, $this->currentColumns, $valuesPart, $tableData);
                }
                continue;
            }

            if ($processingInsert) {
                $isEnd = (substr($line, -1) === ';');
                $block = $isEnd ? substr($line, 0, -1) : $line;
                $this->processValuesBlock($this->currentTable, $this->currentColumns, rtrim($block, ','), $tableData);
                
                if ($isEnd) {
                    $processingInsert = false;
                    $this->flushBuffers($tableData);
                }
            }
        }

        fclose($handle);
        $this->flushBuffers($tableData, true);
        $this->finalizeSeeders();

        echo "Migration completed successfully.\n";
    }

    private function processValuesBlock($tableName, $columns, $block, &$tableData)
    {
        // Simple regex to find (val1, val2, ...) pairs
        // Note: This might be slightly fragile with complex strings, but works for most SQL dumps
        preg_match_all('/\((.+?)\)(?:,|$)/', $block, $matches);
        
        foreach ($matches[1] as $rowStr) {
            $values = $this->parseValuesRow($rowStr);
            if (count($values) !== count($columns)) {
                continue;
            }

            $rowDict = array_combine($columns, $values);
            [$targetTable, $transformedRow] = $this->transformRow($tableName, $rowDict);

            if ($targetTable && $transformedRow) {
                if (!isset($tableData[$targetTable])) {
                    $tableData[$targetTable] = [];
                }
                $tableData[$targetTable][] = $transformedRow;
            }
        }
    }

    private function parseValuesRow($rowStr)
    {
        $values = [];
        $currentVal = "";
        $inString = false;
        $escapeNext = false;
        $quoteChar = null;

        $len = strlen($rowStr);
        for ($i = 0; $i < $len; $i++) {
            $char = $rowStr[$i];

            if ($escapeNext) {
                $currentVal .= $char;
                $escapeNext = false;
            } elseif ($char === '\\') {
                $escapeNext = true;
            } elseif ($char === "'" || $char === '"') {
                if (!$inString) {
                    $inString = true;
                    $quoteChar = $char;
                } elseif ($char === $quoteChar) {
                    // Double quotes escape check
                    if ($i + 1 < $len && $rowStr[$i + 1] === $quoteChar) {
                        $currentVal .= $char;
                        $i++;
                    } else {
                        $inString = false;
                        $quoteChar = null;
                    }
                } else {
                    $currentVal .= $char;
                }
            } elseif ($char === ',' && !$inString) {
                $values[] = $this->cleanValue($currentVal);
                $currentVal = "";
            } else {
                $currentVal .= $char;
            }
        }
        $values[] = $this->cleanValue($currentVal);
        return $values;
    }

    private function cleanValue($val)
    {
        $val = trim($val);
        if (strtoupper($val) === 'NULL') {
            return null;
        }
        if ($val === "'0000-00-00 00:00:00'" || $val === "'0000-00-00'") {
            return null;
        }
        if ((strpos($val, "'") === 0 && strrpos($val, "'") === strlen($val) - 1) ||
            (strpos($val, '"') === 0 && strrpos($val, '"') === strlen($val) - 1)) {
            return substr($val, 1, -1);
        }
        return $val;
    }

    private function transformRow($tableName, $rowDict)
    {
        if (!isset($this->mappingConfig[$tableName])) {
            return [null, null];
        }

        $config = $this->mappingConfig[$tableName];
        $targetTable = $config['target_table'];
        $mapping = $config['column_mapping'];

        $newRow = [];
        foreach ($mapping as $oldCol => $rule) {
            $val = $rowDict[$oldCol] ?? null;

            if (is_string($rule)) {
                $newRow[$rule] = $val;
            } elseif (is_array($rule)) {
                $transformFunc = array_pop($rule);
                $transformed = $transformFunc($val);
                if (is_array($transformed)) {
                    $newRow = array_merge($newRow, $transformed);
                } else {
                    $newRow[$rule[0]] = $transformed;
                }
            }
        }

        return [$targetTable, $newRow];
    }

    private function flushBuffers(&$tableData, $final = false)
    {
        foreach ($tableData as $table => &$rows) {
            if (count($rows) >= $this->chunkSize || $final) {
                $this->writeToSeeder($table, $rows);
                $rows = [];
            }
        }
    }

    private function writeToSeeder($tableName, $rows)
    {
        if (empty($rows)) return;

        $className = implode('', array_map('ucfirst', explode('_', $tableName))) . "Seeder";
        $filePath = $this->outputDir . DIRECTORY_SEPARATOR . $className . ".php";
        
        $fileIsNew = !file_exists($filePath);
        $handle = fopen($filePath, 'a');
        if (!$handle) {
            echo "Warning: Could not open seeder file for writing: {$filePath}. Skipping...\n";
            return;
        }
        if ($fileIsNew) {
            fwrite($handle, "<?php\n\nnamespace Database\Seeders\Migrated;\n\n");
            fwrite($handle, "use Illuminate\Database\Seeder;\n");
            fwrite($handle, "use Illuminate\Support\Facades\DB;\n\n");
            fwrite($handle, "class {$className} extends Seeder\n{\n");
            fwrite($handle, "    public function run()\n    {\n");
        }

        fwrite($handle, "        DB::table('{$tableName}')->insert([\n");
        foreach ($rows as $row) {
            fwrite($handle, "            [\n");
            foreach ($row as $col => $val) {
                $escaped = $this->phpEscape($val);
                fwrite($handle, "                '{$col}' => {$escaped},\n");
            }
            fwrite($handle, "            ],\n");
        }
        fwrite($handle, "        ]);\n\n");

        fclose($handle);
    }

    private function phpEscape($val)
    {
        if ($val === null) return "null";
        if (is_bool($val)) return $val ? "true" : "false";
        if (is_numeric($val)) return $val;
        return "'" . str_replace("'", "\\'", str_replace("\\", "\\\\", $val)) . "'";
    }

    private function finalizeSeeders()
    {
        $files = glob($this->outputDir . DIRECTORY_SEPARATOR . "*.php");
        foreach ($files as $file) {
            file_put_contents($file, "    }\n}\n", FILE_APPEND);
        }
    }
}

// Transformation Helpers
function splitFullName($name) {
    return ['name' => $name];
}

function mergeNames($val, $rowDict) {
    $fname = $rowDict['fname'] ?? '';
    $lname = $rowDict['lname'] ?? '';
    return ['name' => trim($fname . ' ' . $lname)];
}

function convertDuration($val) {
    // Assuming duration is in minutes, convert to seconds
    return (int)$val * 60;
}

// Configuration
$mappingConfig = [
    'colleges' => [
        'target_table' => 'colleges',
        'column_mapping' => [
            'id' => 'id',
            'name' => 'name',
            'abrevation' => 'abbreviation',
            'created_at' => 'created_at',
            'updated_at' => 'updated_at',
        ]
    ],
    'departments' => [
        'target_table' => 'departments',
        'column_mapping' => [
            'id' => 'id',
            'title' => 'name',
            'college_id' => 'college_id',
            'created_at' => 'created_at',
            'updated_at' => 'updated_at',
        ]
    ],
    'roles' => [
        'target_table' => 'roles',
        'column_mapping' => [
            'id' => 'id',
            'title' => 'role_name',
            'created_at' => 'created_at',
            'updated_at' => 'updated_at',
        ]
    ],
    'add_studs' => [
        'target_table' => 'users',
        'column_mapping' => [
            'id' => 'id',
            'name' => 'name',
            'email' => 'email',
            'password' => 'password',
            'role_id' => 'role_id',
            'created_at' => 'created_at',
            'updated_at' => 'updated_at',
        ]
    ],
    'accounts' => [
        'target_table' => 'users',
        'column_mapping' => [
            'id' => 'id',
            'fname' => ['name', 'Migration\mergeNames'],
            'email' => 'email',
            'password' => 'password',
            'created_at' => 'created_at',
            'updated_at' => 'updated_at',
        ]
    ],
    'exams' => [
        'target_table' => 'exams',
        'column_mapping' => [
            'id' => 'id',
            'exam_name' => 'exam_title',
            'description' => 'description',
            'exam_duration' => ['total_time', 'Migration\convertDuration'],
            'exam_password' => 'password',
            'department_id' => 'department_id',
            'teacher_id' => 'created_by',
            'created_at' => 'created_at',
            'updated_at' => 'updated_at',
        ]
    ],
    'questions' => [
        'target_table' => 'questions',
        'column_mapping' => [
            'id' => 'id',
            'exam_id' => 'exam_id',
            'question_text' => 'question_text',
            'teacher_id' => 'created_by',
            'topic_id' => 'topic_id',
            'answer_description' => 'explanation',
            'created_at' => 'created_at',
            'updated_at' => 'updated_at',
        ]
    ],
    'questions_options' => [
        'target_table' => 'question_options',
        'column_mapping' => [
            'id' => 'id',
            'question_id' => 'question_id',
            'option' => 'option_text',
            'correct' => 'is_correct',
            'created_at' => 'created_at',
            'updated_at' => 'updated_at',
        ]
    ],
    'topics' => [
        'target_table' => 'topics',
        'column_mapping' => [
            'id' => 'id',
            'topic_name' => 'topic_name',
            'created_at' => 'created_at',
            'updated_at' => 'updated_at',
        ]
    ]
];

$sqlFile = __DIR__ . '/../ofijancom_meeas.sql';
$outputDir = 'C:\Users\PC\Documents\migration_output';

$tool = new SQLToLaravelSeeder($sqlFile, $outputDir, $mappingConfig);
$tool->run();
