<?php
$filePath = 'database/seeders/Refactored/QuestionsSeeder.php';
$content = file_get_contents($filePath);
$lines = explode("\n", $content);

// Reconstruct header
$newHead = [
    '<?php',
    '',
    'namespace Database\Seeders\Refactored;',
    '',
    'use Illuminate\Database\Seeder;',
    'use Illuminate\Support\Facades\DB;',
    '',
    'class QuestionsSeeder extends Seeder',
    '{',
    '    public function run(): void',
    '    {',
    "        DB::statement('SET FOREIGN_KEY_CHECKS=0;');",
    '        ',
    '        try {',
    '            echo "Truncating questions table...\n";',
    "            DB::table('questions')->truncate();",
    '            ',
    '            DB::beginTransaction();',
    '            try {',
    '                echo "Seeding questions...\n";',
    '                ',
    '                for ($i = 1; $i <= 48; $i++) {',
    '                    $method = "seedPart{$i}";',
    '                    if (method_exists($this, $method)) {',
    '                        $this->$method();',
    '                    }',
    '                }',
    '                ',
    '                DB::commit();',
    "                echo \"Successfully seeded \" . DB::table('questions')->count() . \" questions.\\n\";",
    '            } catch (\Exception $e) {',
    '                if (DB::transactionLevel() > 0) {',
    '                    DB::rollBack();',
    '                }',
    '                throw $e;',
    '            }',
    '        } catch (\Exception $e) {',
    '            echo "Error seeding questions: " . $e->getMessage() . "\n";',
    '            throw $e;',
    '        } finally {',
    "            DB::statement('SET FOREIGN_KEY_CHECKS=1;');",
    '        }',
    '    }',
    '',
    '    private function seedPart1(): void',
    '    {',
    '        $data = [',
];

// Find where data starts (line 17 in current file)
// We look for the first line that contains "['id' =>"
$startIndex = -1;
foreach ($lines as $index => $line) {
    if (strpos($line, "['id' =>") !== false) {
        $startIndex = $index;
        break;
    }
}

if ($startIndex !== -1) {
    // Keep everything from startIndex onwards
    $dataLines = array_slice($lines, $startIndex);
    $finalContent = implode("\n", $newHead) . "\n" . implode("\n", $dataLines);
    file_put_contents($filePath, $finalContent);
    echo "Reconstructed file head. Data starts at index $startIndex.\n";
} else {
    echo "Could not find data start.\n";
}
?>
