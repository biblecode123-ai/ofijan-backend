<?php
/**
 * Create individual seeder classes for each chunk to avoid memory issues.
 */

$backupFile = __DIR__ . '/database/seeders/Refactored/PersonalAccessTokensSeeder.php.backup1777650598';
$sourceFile = __DIR__ . '/database/seeders/Refactored/PersonalAccessTokensSeeder.php';
$outputDir = __DIR__ . '/database/seeders/Refactored';

// Use the original backup file
if (!file_exists($backupFile)) {
    die("Backup file not found: {$backupFile}\n");
}

$lines = file($backupFile);
$currentMethod = null;
$inDataArray = false;
$currentChunk = [];
$chunkNum = 0;
$chunkSize = 500;

// Create base seeder
$baseSeeder = <<<'PHP'
<?php

namespace Database\Seeders\Refactored;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PersonalAccessTokensSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('personal_access_tokens')->truncate();
        
PHP;

foreach ($lines as $line) {
    // Detect method start
    if (preg_match('/private function (seedPart\d+)/', $line, $match)) {
        $currentMethod = $match[1];
        continue;
    }
    
    // Detect data array start
    if (strpos($line, '$data = [') !== false) {
        $inDataArray = true;
        $currentChunk = [];
        continue;
    }
    
    // Parse token rows
    if ($inDataArray && preg_match("/'id' => (\d+).*?'tokenable_type' => '([^']+)'.*?'tokenable_id' =>\s*(\d+).*?'name' => '([^']+)'.*?'token' => '([^']+)'.*?'abilities' => '([^']+)'.*?'last_used_at' => ([^,]+).*?'created_at' => '([^']+)'.*?'updated_at' => '([^']+)'/", $line, $m)) {
        $currentChunk[] = [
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
    
    // Detect data array end - flush chunk
    if ($inDataArray && strpos($line, '];') !== false) {
        $inDataArray = false;
        
        if (count($currentChunk) >= $chunkSize) {
            $chunkNum++;
            createChunkSeeder($outputDir, $chunkNum, $currentChunk);
            $baseSeeder .= "        (new PersonalAccessTokensSeederChunk{$chunkNum}())->run();\n";
            $currentChunk = [];
        }
    }
}

// Handle remaining tokens
if (!empty($currentChunk)) {
    $chunkNum++;
    createChunkSeeder($outputDir, $chunkNum, $currentChunk);
    $baseSeeder .= "        (new PersonalAccessTokensSeederChunk{$chunkNum}())->run();\n";
}

$baseSeeder .= <<<'PHP'
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }
}
PHP;

// Write the main seeder
file_put_contents($sourceFile, $baseSeeder);
echo "Created main seeder with {$chunkNum} chunks\n";

function createChunkSeeder($outputDir, $chunkNum, $tokens) {
    $className = "PersonalAccessTokensSeederChunk{$chunkNum}";
    
    $content = <<<'PHP'
<?php

namespace Database\Seeders\Refactored;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class {$className} extends Seeder
{
    public function run(): void
    {
        $data = [

PHP;
    $content = str_replace('{$className}', $className, $content);
    
    foreach ($tokens as $token) {
        $lastUsed = $token['last_used_at'] === null ? 'null' : "'{$token['last_used_at']}'";
        $content .= "            ['id' => {$token['id']}, 'tokenable_type' => '{$token['tokenable_type']}', 'tokenable_id' => {$token['tokenable_id']}, 'name' => '{$token['name']}', 'token' => '{$token['token']}', 'abilities' => '{$token['abilities']}', 'last_used_at' => {$lastUsed}, 'created_at' => '{$token['created_at']}', 'updated_at' => '{$token['updated_at']}'],\n";
    }
    
    $content .= <<<'PHP'
        ];
        DB::table('personal_access_tokens')->insertOrIgnore($data);
    }
}
PHP;
    
    file_put_contents("{$outputDir}/{$className}.php", $content);
    echo "Created: {$className} with " . count($tokens) . " records\n";
}

echo "Done!\n";
