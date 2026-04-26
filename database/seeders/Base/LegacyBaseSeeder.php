<?php

namespace Database\Seeders\Base;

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
            $rootPath = base_path($filename);
            if (File::exists($rootPath)) {
                $path = $rootPath;
            } else {
                if ($filename === 'ofijancom_meeas.sql') {
                    foreach ($handlers as $tableName => $handler) {
                        $fragmentPath = base_path("database/sql_splits/{$tableName}.sql");
                        if (File::exists($fragmentPath)) {
                            $this->parseSqlStream("{$tableName}.sql", [$tableName => $handler]);
                        }
                    }
                    return;
                }
                $this->command->warn("SQL file not found: {$path}. Skipping.");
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

            // Detect start of INSERT
            if (preg_match('/INSERT INTO `?(\w+)`?\s+\((.*?)\)\s+VALUES/i', $line, $matches)) {
                $tableName = $matches[1];
                if (isset($handlers[$tableName])) {
                    $currentTable = $tableName;
                    $columns = array_map(fn($col) => trim($col, '`" '), explode(',', $matches[2]));
                    $buffer = substr($line, strpos(strtoupper($line), 'VALUES') + 6);
                } else {
                    $currentTable = null;
                    $buffer = "";
                }
                // Don't continue; the same line might contain the first row(s)
            }

            if ($currentTable) {
                if (!str_contains($line, 'INSERT INTO')) {
                    $buffer .= " " . $line;
                }
                
                // If we have a complete set of rows (ending in ; or we've accumulated a lot)
                if (str_contains($buffer, ';') || strlen($buffer) > 50000) {
                    $this->processTableBuffer($buffer, $columns, $handlers[$currentTable]);
                    
                    // If it ended with ;, we are done with this INSERT block
                    if (str_contains($buffer, ';')) {
                        $currentTable = null;
                        $buffer = "";
                    } else {
                        // Keep the last partial row if any
                        $lastParen = strrpos($buffer, ')');
                        if ($lastParen !== false) {
                            $processed = substr($buffer, 0, $lastParen + 1);
                            $buffer = substr($buffer, $lastParen + 1);
                        }
                    }
                }
            }
        }
        fclose($handle);
    }

    private function processTableBuffer(string &$buffer, array $columns, callable $handler)
    {
        $rows = $this->tokenizeRows($buffer);
        foreach ($rows as $rowStr) {
            $values = $this->splitMigrationValues($rowStr);
            if (count($values) === count($columns)) {
                $handler(array_combine($columns, $values));
            }
        }
    }

    private function tokenizeRows(string $buffer)
    {
        $rows = [];
        $current = '';
        $depth = 0;
        $inString = false;
        $quoteChar = '';
        $len = strlen($buffer);

        for ($i = 0; $i < $len; $i++) {
            $char = $buffer[$i];

            if ($inString) {
                if ($char === '\\' && $i + 1 < $len) {
                    $current .= $buffer[$i+1];
                    $i++;
                } elseif ($char === $quoteChar) {
                    $inString = false;
                    $current .= $char;
                } else {
                    $current .= $char;
                }
                continue;
            }

            if ($char === "'" || $char === '"') {
                $inString = true;
                $quoteChar = $char;
                $current .= $char;
                continue;
            }

            if ($char === '(') {
                $depth++;
                if ($depth === 1) {
                    $current = ''; // Start of a row
                    continue;
                }
            }

            if ($char === ')') {
                $depth--;
                if ($depth === 0) {
                    $rows[] = $current;
                    $current = '';
                    continue;
                }
            }

            if ($char === ';' && $depth === 0) {
                break; // End of INSERT statement
            }

            if ($depth > 0) {
                $current .= $char;
            }
        }

        return $rows;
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
