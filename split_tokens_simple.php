<?php
/**
 * Convert PersonalAccessTokensSeeder to use raw SQL instead of PHP arrays.
 * This avoids PHP memory issues with large arrays.
 */

$sourceFile = __DIR__ . '/database/seeders/Refactored/PersonalAccessTokensSeeder.php';
$outputDir = __DIR__ . '/database/seeders/Refactored';
$sqlDir = __DIR__ . '/database/seeders/sql';

if (!is_dir($sqlDir)) {
    mkdir($sqlDir, 0755, true);
}

// Read file line by line
$lines = file($sourceFile);
$currentMethod = null;
$inDataArray = false;
$tokens = [];
$currentToken = [];

foreach ($lines as $line) {
    // Detect method start
    if (preg_match('/private function (seedPart\d+)/', $line, $match)) {
        $currentMethod = $match[1];
        continue;
    }
    
    // Detect data array start
    if (strpos($line, '$data = [') !== false) {
        $inDataArray = true;
        continue;
    }
    
    // Parse token rows
    if ($inDataArray && preg_match("/'id' => (\d+).*?'tokenable_type' => '([^']+)'.*?'tokenable_id' =>\s*(\d+).*?'name' => '([^']+)'.*?'token' => '([^']+)'.*?'abilities' => '([^']+)'.*?'last_used_at' => ([^,]+).*?'created_at' => '([^']+)'.*?'updated_at' => '([^']+)'/", $line, $m)) {
        $tokens[] = [
            'id' => $m[1],
            'tokenable_type' => str_replace('\\\\', '\\', $m[2]),
            'tokenable_id' => $m[3],
            'name' => $m[4],
            'token' => $m[5],
            'abilities' => str_replace('\\\\', '\\', $m[6]),
            'last_used_at' => $m[7] === 'null' ? null : $m[7],
            'created_at' => $m[8],
            'updated_at' => $m[9],
        ];
    }
    
    // Detect data array end
    if ($inDataArray && strpos($line, '];') !== false) {
        $inDataArray = false;
    }
}

echo "Parsed " . count($tokens) . " tokens\n";

// Generate SQL file in chunks
$chunkSize = 500;
$chunks = array_chunk($tokens, $chunkSize);
$sqlFiles = [];

foreach ($chunks as $index => $chunk) {
    $chunkNum = $index + 1;
    $sqlFile = $sqlDir . "/personal_access_tokens_chunk{$chunkNum}.sql";
    
    $sql = "-- Chunk {$chunkNum}\n";
    $sql .= "INSERT INTO personal_access_tokens (id, tokenable_type, tokenable_id, name, token, abilities, last_used_at, created_at, updated_at) VALUES\n";
    
    $values = [];
    foreach ($chunk as $token) {
        $lastUsed = $token['last_used_at'] === null ? 'NULL' : $token['last_used_at'];
        $values[] = "({$token['id']}, '{$token['tokenable_type']}', {$token['tokenable_id']}, '{$token['name']}', '{$token['token']}', '{$token['abilities']}', {$lastUsed}, '{$token['created_at']}', '{$token['updated_at']}')";
    }
    
    $sql .= implode(",\n", $values);
    $sql .= ";\n";
    
    file_put_contents($sqlFile, $sql);
    $sqlFiles[] = $sqlFile;
    echo "Created: {$sqlFile} with " . count($chunk) . " records\n";
}

// Create new simplified seeder
$newSeeder = <<<'PHP'
<?php

namespace Database\Seeders\Refactored;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class PersonalAccessTokensSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('personal_access_tokens')->truncate();
        
        $sqlDir = __DIR__ . '/../sql';
        $files = File::glob($sqlDir . '/personal_access_tokens_chunk*.sql');
        sort($files);
        
        foreach ($files as $file) {
            $sql = File::get($file);
            // Split by semicolon to handle multiple statements if needed
            $statements = array_filter(array_map('trim', explode(';', $sql)));
            foreach ($statements as $statement) {
                if (!empty($statement)) {
                    DB::statement($statement);
                }
            }
        }
        
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }
}
PHP;

// Backup original
$backupFile = $sourceFile . '.backup' . time();
copy($sourceFile, $backupFile);
echo "Backed up original to: {$backupFile}\n";

// Write new seeder
file_put_contents($sourceFile, $newSeeder);
echo "Created new simplified seeder: {$sourceFile}\n";
echo "Done!\n";
