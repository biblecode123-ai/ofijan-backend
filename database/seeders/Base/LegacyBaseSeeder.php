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
        // Special case for the main dump: handle fragments if they exist, fallback to main if not
        if ($filename === 'ofijancom_meeas.sql') {
            $remainingHandlers = [];
            foreach ($handlers as $tableName => $handler) {
                $fragmentPath = database_path("sql_splits/{$tableName}.sql");
                if (File::exists($fragmentPath)) {
                    $this->parseSqlStream("{$tableName}.sql", [$tableName => $handler]);
                } else {
                    $remainingHandlers[$tableName] = $handler;
                }
            }
            if (empty($remainingHandlers)) return;
            $handlers = $remainingHandlers;
        }

        $path = database_path("sql_splits/{$filename}");
        if (!File::exists($path)) {
            // Try project root as fallback (for main dump files)
            $path = base_path($filename);
            if (!File::exists($path)) {
                $this->command->warn("SQL file not found: {$filename} (Checked in database/sql_splits/ and root). Skipping.");
                return;
            }
        }

        $this->command->info("Streaming migration from {$filename}...");

        $handle = fopen($path, "r");
        $buffer = "";
        $currentTable = null;
        $columns = [];

        $headerBuffer = "";
        while (($line = fgets($handle)) !== false) {
            $line = trim($line);
            if (empty($line) || str_starts_with($line, '--') || str_starts_with($line, '/*')) {
                continue;
            }

            // Detect start of INSERT
            if (str_starts_with(strtoupper($line), 'INSERT INTO') || !empty($headerBuffer)) {
                $headerBuffer .= " " . $line;
                if (preg_match('/INSERT INTO `?(\w+)`?\s+\((.*?)\)/i', $headerBuffer, $matches)) {
                    $tableName = $matches[1];
                    if (isset($handlers[$tableName])) {
                        if ($currentTable) {
                            $this->processRemainingBuffer($buffer, $columns, $handlers[$currentTable]);
                        }
                        $currentTable = $tableName;
                        $columns = array_map(fn($col) => trim($col, '`" '), explode(',', $matches[2]));
                        
                        if (preg_match('/VALUES/i', $headerBuffer)) {
                            $buffer = substr($headerBuffer, strpos(strtoupper($headerBuffer), 'VALUES') + 6);
                        } else {
                            $buffer = "";
                        }
                        $headerBuffer = "";
                    } else {
                        $currentTable = null;
                        $buffer = "";
                        $headerBuffer = "";
                    }
                    continue;
                }
                // If it's a very long header and still no match, reset to avoid memory leak
                if (strlen($headerBuffer) > 2000) {
                    $headerBuffer = "";
                }
                continue;
            }

            if ($currentTable) {
                // If we are waiting for VALUES keyword
                if (empty($buffer) && preg_match('/^\s*VALUES/i', $line)) {
                    $buffer = substr($line, strpos(strtoupper($line), 'VALUES') + 6);
                    continue;
                }
                
                if (empty($buffer) && !preg_match('/^\s*VALUES/i', $line) && !str_contains($line, '(')) {
                    continue; // Still skipping header lines before VALUES
                }

                $buffer .= " " . $line;
                
                // If we have a lot of data, process it in chunks
                if (str_contains($line, ';') || strlen($buffer) > 100000) {
                    $foundSemicolon = false;
                    $rows = $this->tokenizeRows($buffer, $foundSemicolon);
                    foreach ($rows as $rowStr) {
                        $values = $this->splitMigrationValues($rowStr);
                        if (count($values) === count($columns)) {
                            $handlers[$currentTable](array_combine($columns, $values));
                        }
                    }
                    
                    if ($foundSemicolon) {
                        $currentTable = null;
                        $buffer = "";
                    } else {
                        // Keep the last partial row if any
                        $lastParen = strrpos($buffer, ')');
                        if ($lastParen !== false) {
                            $buffer = substr($buffer, $lastParen + 1);
                        }
                    }
                }
            }
        }
        fclose($handle);
    }

    private function processRemainingBuffer(string &$buffer, array $columns, callable $handler)
    {
        $dummy = false;
        $rows = $this->tokenizeRows($buffer, $dummy);
        foreach ($rows as $rowStr) {
            $values = $this->splitMigrationValues($rowStr);
            if (count($values) === count($columns)) {
                $handler(array_combine($columns, $values));
            }
        }
        $buffer = "";
    }

    protected function tokenizeRows(string $buffer, &$foundSemicolon = false)
    {
        $rows = [];
        $current = '';
        $depth = 0;
        $inString = false;
        $quoteChar = '';
        $len = strlen($buffer);
        $foundSemicolon = false;

        for ($i = 0; $i < $len; $i++) {
            $char = $buffer[$i];

            if ($char === '\\' && $i + 1 < $len) {
                if ($depth > 0) {
                    $current .= $char . $buffer[$i+1];
                }
                $i++;
                continue;
            }

            if ($inString) {
                $current .= $char;
                if ($char === $quoteChar) {
                    $inString = false;
                }
                continue;
            }

            if ($char === "'" || $char === '"') {
                $inString = true;
                $quoteChar = $char;
                if ($depth > 0) {
                    $current .= $char;
                }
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
                $foundSemicolon = true;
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
