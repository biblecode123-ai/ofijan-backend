<?php

namespace Database\Seeders\Legacy;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

/**
 * Base seeder for SQL files from sql_splits/
 * Strips CREATE TABLE and ALTER TABLE statements before inserting data
 */
class SqlBaseSeeder extends Seeder
{
    protected $table;

    public function run()
    {
        if (! $this->table) {
            $this->command->error('Table name not defined in seeder');

            return;
        }

        $path = base_path("database/sql_splits/{$this->table}.sql");

        if (File::exists($path)) {
            $this->command->info("Seeding table: {$this->table}");
            $this->seedTable($path);
        } else {
            $this->command->error("SQL file not found: {$path}");
        }
    }

    protected function seedTable($path)
    {
        $sql = File::get($path);

        // Remove CREATE TABLE statements
        $sql = preg_replace('/CREATE TABLE[^;]+;/i', '', $sql);

        // Remove ALTER TABLE statements
        $sql = preg_replace('/ALTER TABLE[^;]+;/i', '', $sql);

        // Remove COMMIT statements
        $sql = preg_replace('/COMMIT\s*;/i', '', $sql);

        // Remove START TRANSACTION and SET statements
        $sql = preg_replace('/^(SET|SSTART TRANSACTION).*$/mi', '', $sql);

        // Remove comments
        $sql = preg_replace('/--[^\n]*/', '', $sql);
        $sql = preg_replace('/\/\*.*?\*\//s', '', $sql);

        // Clean up extra whitespace
        $sql = preg_replace('/\s+/', ' ', $sql);
        $sql = trim($sql);

        // Extract and execute INSERT statements one by one
        if (preg_match_all('/INSERT INTO\s+`?'.preg_quote($this->table, '/').'`?\s*\((.*?)\)\s*VALUES\s*(.*?)(?:;|$)/is', $sql, $matches, PREG_SET_ORDER)) {
            foreach ($matches as $match) {
                $columns = $match[1];
                $values = $match[2];

                // Split multiple value sets
                $valueSets = preg_split('/\),\s*\(/', $values);

                foreach ($valueSets as $valueSet) {
                    $valueSet = trim($valueSet);
                    if (empty($valueSet)) {
                        continue;
                    }

                    // Ensure parentheses
                    if (! str_starts_with($valueSet, '(')) {
                        $valueSet = '('.$valueSet;
                    }
                    if (! str_ends_with($valueSet, ')')) {
                        $valueSet = $valueSet.')';
                    }

                    $insertSql = "INSERT INTO `{$this->table}` ($columns) VALUES $valueSet";

                    try {
                        DB::unprepared($insertSql);
                    } catch (\Exception $e) {
                        // Skip duplicates or continue silently
                    }
                }
            }
        }
    }
}
