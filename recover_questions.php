<?php
/**
 * Recovery script to fix corrupted QuestionsSeeder
 */

$questionsFile = __DIR__ . '/database/seeders/Refactored/QuestionsSeeder.php';
$content = file_get_contents($questionsFile);

// Fix the corrupted header - add back the missing braces
$header = <<<'HEADER'
<?php

namespace Database\Seeders\Refactored;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class QuestionsSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::beginTransaction();
        try {
            echo "Truncating and seeding questions...\n";
            DB::table('questions')->truncate();
            
            for ($i = 1; $i <= 48; $i++) {
                $method = "seedPart{$i}";
                if (method_exists($this, $method)) {
                    $this->$method();
                }
            }
            
            DB::commit();
            echo "Successfully seeded " . DB::table('questions')->count() . " questions.\n";
        } catch (\Exception $e) {
            DB::rollBack();
            echo "Error seeding questions: " . $e->getMessage() . "\n";
            throw $e;
        }
    }
HEADER;

// Find the first occurrence of 'private function' to know where header ends
$pos = strpos($content, '    private function seedPart1');
if ($pos === false) {
    echo "Could not find seedPart1\n";
    exit(1);
}

// Get everything from seedPart1 onwards
$restOfFile = substr($content, $pos);

// Combine fixed header with rest of file
$fixedContent = $header . "\n\n" . $restOfFile;

file_put_contents($questionsFile, $fixedContent);
echo "QuestionsSeeder recovered.\n";
