<?php

namespace Database\Seeders\Activity;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OptionStatisticSeeder extends Seeder
{
    /**
     * Memory-efficient: parses the original data file line-by-line
     * and inserts in chunks without loading the full array into memory.
     */
    public function run(): void
    {
        $sourceFile = __DIR__ . '/OptionStatisticSeeder.php';
        
        // If the source file can't be parsed, skip gracefully
        if (!file_exists($sourceFile)) {
            $this->command->warn('OptionStatisticSeeder source data not found. Skipping.');
            return;
        }

        $fp = fopen($sourceFile, 'r');
        if (!$fp) {
            $this->command->warn('Cannot open OptionStatisticSeeder source. Skipping.');
            return;
        }

        $inData = false;
        $chunk = [];
        $totalCount = 0;
        $chunkSize = 500;

        while (($line = fgets($fp)) !== false) {
            $line = rtrim($line, "\r\n");

            // Only a real "$data = [" assignment line opens the data block.
            // A bare strpos() match also hits this file's own source below,
            // which made the seeder parse itself and insert a fabricated row
            // built from one of its own comments.
            if (! $inData && preg_match('/^\s*\$data\s*=\s*\[/', $line)) {
                $inData = true;
                continue;
            }

            if ($inData && trim($line) === '];') {
                break;
            }

            if (!$inData) continue;

            // Parse: ['id' => '1', 'question_id' => '1', 'option_id' => '1', 'selected_count' => '42', ...]
            if (preg_match_all("/'(\w+)'\\s*=>\\s*(?:'([^']*)'|null)/", $line, $matches)) {
                $row = [];
                for ($i = 0; $i < count($matches[1]); $i++) {
                    $key = $matches[1][$i];
                    $value = $matches[2][$i] ?? null;
                    $row[$key] = $value;
                }

                if (!empty($row)) {
                    $chunk[] = $row;
                    $totalCount++;

                    if (count($chunk) >= $chunkSize) {
                        DB::table('option_statistics')->insertOrIgnore($chunk);
                        $chunk = [];
                    }
                }
            }
        }

        // Insert remaining rows
        if (!empty($chunk)) {
            DB::table('option_statistics')->insertOrIgnore($chunk);
        }

        fclose($fp);

        // The bulk seed data is not tracked in git (large-file cleanup), so a
        // fresh checkout contains no "$data = [" block. Report that honestly
        // instead of parsing the file's own source code.
        if ($totalCount === 0) {
            $this->command->warn('OptionStatisticSeeder: no embedded $data block found in this checkout (seed data is not tracked in git). Skipped.');
            return;
        }

        $this->command->info("Seeded {$totalCount} records into 'option_statistics'.");
    }
}
