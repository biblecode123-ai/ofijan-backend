<?php
/**
 * Split the large PersonalAccessTokensSeeder into smaller files
 * to avoid memory exhaustion during parsing.
 */

$sourceFile = __DIR__ . '/database/seeders/Refactored/PersonalAccessTokensSeeder.php';
$outputDir = __DIR__ . '/database/seeders/Refactored';

// Read the entire file
$content = file_get_contents($sourceFile);

// Extract the class header (up to run() method)
$headerPattern = '/(<\?php.*?)private function seedPart1/s';
preg_match($headerPattern, $content, $headerMatch);
$classHeader = $headerMatch[1] ?? '';

// Extract all seedPart methods
$methodPattern = '/private function (seedPart\d+)\(\): void\s*\{(?:[^{}]|\{(?:[^{}]|\{[^{}]*\})*\})*\}/s';
preg_match_all($methodPattern, $content, $methodMatches, PREG_SET_ORDER);

echo "Found " . count($methodMatches) . " seedPart methods\n";

// Create base seeder with run() method only
$baseSeeder = $classHeader;
$baseSeeder .= "    public function run(): void\n    {\n";
$baseSeeder .= "        DB::statement('SET FOREIGN_KEY_CHECKS=0;');\n";
$baseSeeder .= "        DB::table('personal_access_tokens')->truncate();\n";

// Group methods into chunks of 10
$chunkSize = 10;
$chunks = array_chunk($methodMatches, $chunkSize);

foreach ($chunks as $index => $chunk) {
    $chunkNum = $index + 1;
    $chunkFile = $outputDir . "/PersonalAccessTokensSeederChunk{$chunkNum}.php";
    
    $chunkContent = "<?php\n\n";
    $chunkContent .= "namespace Database\\Seeders\\Refactored;\n\n";
    $chunkContent .= "use Illuminate\\Database\\Seeder;\n";
    $chunkContent .= "use Illuminate\\Support\\Facades\\DB;\n\n";
    $chunkContent .= "class PersonalAccessTokensSeederChunk{$chunkNum} extends Seeder\n";
    $chunkContent .= "{\n";
    $chunkContent .= "    public function run(): void\n";
    $chunkContent .= "    {\n";
    
    foreach ($chunk as $method) {
        $methodName = $method[1];
        $chunkContent .= "        \$this->{$methodName}();\n";
    }
    
    $chunkContent .= "    }\n\n";
    
    // Add the actual method implementations
    foreach ($chunk as $method) {
        $chunkContent .= $method[0] . "\n\n";
    }
    
    $chunkContent .= "}\n";
    
    file_put_contents($chunkFile, $chunkContent);
    echo "Created: {$chunkFile}\n";
    
    // Add chunk call to base seeder
    $baseSeeder .= "        (new PersonalAccessTokensSeederChunk{$chunkNum}())->run();\n";
}

$baseSeeder .= "        DB::statement('SET FOREIGN_KEY_CHECKS=1;');\n";
$baseSeeder .= "    }\n}\n";

// Write the main seeder
file_put_contents($sourceFile, $baseSeeder);
echo "Updated main seeder: {$sourceFile}\n";
echo "Done!\n";
