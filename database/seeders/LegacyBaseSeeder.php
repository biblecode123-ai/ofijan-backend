<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

abstract class LegacyBaseSeeder extends Seeder
{
    /**
     * Reusable logic to stream a large SQL file and extract data for multiple tables.
     * 
     * @param string $filename The .sql file to read from database/sql_splits/
     * @param array $handlers Configuration: [ tableName => closure(array $data) ]
     */
    protected function parseSqlStream(string $filename, array $handlers)
    {
        $path = base_path("database/sql_splits/{$filename}");
        if (!File::exists($path)) {
            // Check in root directory as fallback
            $rootPath = base_path($filename);
            if (File::exists($rootPath)) {
                $path = $rootPath;
            } else {
                // If it's the master file that's missing, try to find table-specific fragments
                if ($filename === 'ofijancom_meeas.sql') {
                    foreach ($handlers as $tableName => $handler) {
                        $fragmentPath = base_path("database/sql_splits/{$tableName}.sql");
                        if (File::exists($fragmentPath)) {
                            $this->parseSqlStream("{$tableName}.sql", [$tableName => $handler]);
                        }
                    }
                    return;
                }
                
                $this->command->warn("SQL file not found: {$path}. Skipping this migration chunk.");
                return;
            }
        }

        $this->command->info("Streaming migration from {$filename}...");

        $handle = fopen($path, "r");
        $buffer = "";
        $currentTable = null;
        $columns = [];

        while (($line = fgets($handle)) !== false) {
            $line = trim($line);
            if (empty($line) || str_starts_with($line, '--') || str_starts_with($line, '/*')) {
                continue;
            }

            // Identify target table from INSERT statement
            if (preg_match('/INSERT INTO `?(\w+)`?\s+\((.*?)\)\s+VALUES/i', $line, $matches)) {
                $tableName = $matches[1];
                if (isset($handlers[$tableName])) {
                    $currentTable = $tableName;
                    $columns = array_map(fn($col) => trim($col, '`" '), explode(',', $matches[2]));
                } else {
                    $currentTable = null;
                }
                continue;
            }

            if ($currentTable && str_starts_with($line, '(')) {
                $buffer .= $line;
                
                // If line ends with ); or , and we are NOT inside a base64/long string logic
                // But the simplified approach is to check if it ends with correctly.
                if (str_ends_with($line, ';') || str_ends_with($line, ',')) {
                    $this->processBuffer($buffer, $columns, $handlers[$currentTable]);
                    $buffer = "";
                }
            }
        }
        fclose($handle);
    }

    private function processBuffer(string $buffer, array $columns, callable $handler)
    {
        // Remove trailing comma or semicolon
        $buffer = rtrim(trim($buffer), ',;');
        
        // Remove surrounding parentheses
        $buffer = substr($buffer, 1, -1);

        // Improved value splitter that respects nested parentheses (options/questions) and escaped quotes
        $values = $this->splitMigrationValues($buffer);

        if (count($values) !== count($columns)) {
            // Log discrepancy but don't crash
            return;
        }

        $data = array_combine($columns, $values);
        $handler($data);
    }

    /**
     * Robust SQL value splitter
     */
    protected function splitMigrationValues($string) {
        $values = [];
        $current = '';
        $inString = false;
        $quoteChar = '';
        $escaped = false;
        $depth = 0;

        for ($i = 0; $i < strlen($string); $i++) {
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

            if (($char === "'" || $char === '"') && ($depth === 0)) {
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
                    $values[] = $this->cleanFieldValue($current);
                    $current = '';
                    continue;
                }
            }

            $current .= $char;
        }

        $values[] = $this->cleanFieldValue($current);
        return $values;
    }

    protected function cleanFieldValue($value) {
        $value = trim($value);
        if (strtoupper($value) === 'NULL' || $value === "''" || $value === '""') return null;
        
        // If it starts and ends with quotes, strip them
        if ((str_starts_with($value, "'") && str_ends_with($value, "'")) || 
            (str_starts_with($value, '"') && str_ends_with($value, '"'))) {
            $value = substr($value, 1, -1);
        }

        return str_replace(['\\\'', '\\"', '\\\\', '\\n', '\\r', '\\t'], ["'", '"', '\\', "\n", "\r", "\t"], $value);
    }

    protected function parseDate($date) {
        if (!$date || $date === '0000-00-00 00:00:00') return null;
        try {
            return Carbon::parse($date);
        } catch (\Exception $e) {
            return null;
        }
    }
}
