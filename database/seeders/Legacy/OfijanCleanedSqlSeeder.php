<?php

namespace Database\Seeders\Legacy;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class OfijanCleanedSqlSeeder extends Seeder
{
    public function run(): void
    {
        $splitDir = database_path('sql_splits/clean');
        $splitFiles = [];

        if (is_dir($splitDir)) {
            $splitFiles = collect(File::files($splitDir))
                ->filter(fn ($f) => str_ends_with(strtolower($f->getFilename()), '.sql'))
                ->sortBy(fn ($f) => $f->getFilename())
                ->values()
                ->all();
        }

        // Fallback to the full dump (not recommended for deployment due to size).
        $fallbackDump = base_path('ofijan (2)_cleaned.sql');
        if (empty($splitFiles) && !is_file($fallbackDump)) {
            $this->command->error('No SQL sources found. Expected either split files in database/sql_splits/clean/*.sql or the full dump at: '.$fallbackDump);
            return;
        }

        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::statement("SET sql_mode=(SELECT REPLACE(@@sql_mode,'ONLY_FULL_GROUP_BY',''));");

        $executedTotal = 0;
        $skippedTotal = 0;

        try {
            if (!empty($splitFiles)) {
                $this->command->info('Importing INSERT data from split files in: '.$splitDir);
                foreach ($splitFiles as $file) {
                    [$executed, $skipped] = $this->importSqlFile($file->getPathname(), $file->getFilename());
                    $executedTotal += $executed;
                    $skippedTotal += $skipped;
                }
            } else {
                $this->command->warn('Split files not found. Falling back to full dump (large): '.$fallbackDump);
                [$executed, $skipped] = $this->importSqlFile($fallbackDump, basename($fallbackDump));
                $executedTotal += $executed;
                $skippedTotal += $skipped;
            }
        } finally {
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        }

        $this->command->info("Done. Executed: $executedTotal, skipped(non-data): $skippedTotal");
    }

    /**
     * @return array{0:int,1:int} [executed, skipped]
     */
    private function importSqlFile(string $sqlPath, string $label): array
    {
        if (!is_file($sqlPath)) {
            $this->command->warn('SQL file not found: '.$sqlPath);
            return [0, 0];
        }

        $this->command->info('Importing INSERT data from: '.$label);

        $handle = fopen($sqlPath, 'rb');
        if (!$handle) {
            $this->command->warn('Cannot open SQL file for reading: '.$label);
            return [0, 0];
        }

        $stmt = '';
        $inString = false;
        $stringChar = '';
        $escaped = false;

        $executed = 0;
        $skipped = 0;

        try {
            while (($chunk = fgets($handle)) !== false) {
                $line = rtrim($chunk, "\r\n");

                // Skip obvious noise fast (safe only when not currently building a statement)
                $trim = ltrim($line);
                if ($stmt === '' && ($trim === '' || str_starts_with($trim, '--') || str_starts_with($trim, '/*') || str_starts_with($trim, '/*!'))) {
                    continue;
                }

                $stmt .= ($stmt === '' ? '' : "\n").$line;

                // Scan line to detect statement terminator ';' outside of strings.
                $len = strlen($line);
                for ($i = 0; $i < $len; $i++) {
                    $ch = $line[$i];

                    if ($escaped) {
                        $escaped = false;
                        continue;
                    }

                    if ($inString) {
                        if ($ch === '\\') {
                            $escaped = true;
                            continue;
                        }
                        if ($ch === $stringChar) {
                            $inString = false;
                            $stringChar = '';
                        }
                        continue;
                    }

                    if ($ch === "'" || $ch === '"') {
                        $inString = true;
                        $stringChar = $ch;
                        continue;
                    }

                    if ($ch !== ';') {
                        continue;
                    }

                    // We reached end of a statement.
                    $candidate = trim($stmt);
                    $stmt = '';

                    if ($candidate === '') {
                        continue;
                    }

                    // Keep only INSERT/REPLACE statements (data), skip structure and dump session noise.
                    $upper = strtoupper(ltrim($candidate));
                    if (
                        str_starts_with($upper, 'INSERT INTO ')
                        || str_starts_with($upper, 'REPLACE INTO ')
                    ) {
                        try {
                            DB::unprepared($candidate.';');
                            $executed++;
                            if ($executed % 250 === 0) {
                                $this->command->info("Executed $executed statements from $label...");
                            }
                        } catch (\Throwable $e) {
                            // Keep going; dumps sometimes contain duplicates/edge cases.
                            $this->command->warn('Failed statement #'.$executed.' from '.$label.': '.$e->getMessage());
                        }
                    } else {
                        $skipped++;
                    }

                    // Reset string parsing state at statement boundary
                    $inString = false;
                    $stringChar = '';
                    $escaped = false;
                }
            }

            if (trim($stmt) !== '') {
                $this->command->warn('SQL file ended with a partial statement; it was ignored: '.$label);
            }
        } finally {
            fclose($handle);
        }

        return [$executed, $skipped];
    }
}

