<?php

namespace Database\Seeders\Activity;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UserActivityLogSeeder extends Seeder
{
    /**
     * Memory-efficient: parses the original data file line-by-line
     * and inserts in chunks without loading the full array into memory.
     */
    public function run(): void
    {
        $sourceFile = __DIR__ . '/UserActivityLogSeeder.php';

        if (!file_exists($sourceFile)) {
            $this->command->warn('UserActivityLogSeeder source data not found. Skipping.');
            return;
        }

        $fp = fopen($sourceFile, 'r');
        if (!$fp) {
            $this->command->warn('Cannot open UserActivityLogSeeder source. Skipping.');
            return;
        }        $inData = false;
        $chunk = [];
        $totalCount = 0;
        $chunkSize = 500;

        while (($line = fgets($fp)) !== false) {
            $line = rtrim($line, "\r\n");

            // Only a real "$data = [" assignment line opens the data block.
            // A bare strpos() match also hits this file's own source below,
            // which made the seeder parse itself and build rows from its
            // comments (e.g. an insert with only a 'key' column).
            if (! $inData && preg_match('/^\s*\$data\s*=\s*\[/', $line)) {
                $inData = true;
                continue;
            }

            if ($inData && trim($line) === '];') {
                break;
            }

            if (! $inData) continue;

            // Never treat comments as data rows.
            $trimmed = ltrim($line);
            if ($trimmed === '' || str_starts_with($trimmed, '//')
                || str_starts_with($trimmed, '/*') || str_starts_with($trimmed, '*')) {
                continue;
            }

            // Parse each key-value pair, handling escaped quotes in values
            $row = [];
            // Match 'key' => 'value' or 'key' => null patterns
            if ($inData) {
                preg_match_all("/'(\\w+)'\\s*=>\\s*(?:'((?:[^'\\\\]|\\\\.)*')|null)/", $line, $matches);

                for ($i = 0; $i < count($matches[1]); $i++) {
                    $key = $matches[1][$i];
                    $value = isset($matches[2][$i]) && $matches[2][$i] !== ''
                        ? stripslashes(trim($matches[2][$i], "'"))
                        : null;
                    $row[$key] = $value;
                }
            }

            if (!empty($row)) {
                $chunk[] = $row;
                $totalCount++;

                if (count($chunk) >= $chunkSize) {
                    DB::table('user_activity_logs')->insertOrIgnore($chunk);
                    $chunk = [];
                }
            }
        }

        if (!empty($chunk)) {
            DB::table('user_activity_logs')->insertOrIgnore($chunk);
        }

        fclose($fp);

        // The bulk seed data is not tracked in git (large-file cleanup), so a
        // fresh checkout contains no "$data = [" block. Report that honestly
        // instead of parsing the file's own source code.
        if ($totalCount === 0) {
            $this->command->warn('UserActivityLogSeeder: no embedded $data block found in this checkout (seed data is not tracked in git). Skipped.');
            return;
        }

        $this->command->info("Seeded {$totalCount} records into 'user_activity_logs'.");
    }
}
