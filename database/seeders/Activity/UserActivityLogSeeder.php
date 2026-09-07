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
        }

        $inData = false;
        $chunk = [];
        $totalCount = 0;
        $chunkSize = 500;
        $columns = ['id', 'user_id', 'activity_type', 'reference_id', 'description', 'user_agent', 'ip_address', 'session_id', 'duration_seconds', 'metadata', 'created_at', 'updated_at'];

        while (($line = fgets($fp)) !== false) {
            $line = rtrim($line, "\r\n");

            if (strpos($line, '$data = [') !== false) {
                $inData = true;
                continue;
            }

            if ($inData && trim($line) === '];') {
                break;
            }

            if (!$inData) continue;

            // Parse each key-value pair, handling escaped quotes in values
            $row = [];
            // Match 'key' => 'value' or 'key' => null patterns
            preg_match_all("/'(\\w+)'\\s*=>\\s*(?:'((?:[^'\\\\]|\\\\.)*')|null)/", $line, $matches);

            for ($i = 0; $i < count($matches[1]); $i++) {
                $key = $matches[1][$i];
                $value = isset($matches[2][$i]) && $matches[2][$i] !== ''
                    ? stripslashes(trim($matches[2][$i], "'"))
                    : null;
                $row[$key] = $value;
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
        $this->command->info("Seeded {$totalCount} records into 'user_activity_logs'.");
    }
}
