<?php
$dir = 'database/seeders/Refactored';
$files = scandir($dir);

foreach ($files as $file) {
    if (pathinfo($file, PATHINFO_EXTENSION) !== 'php') continue;
    $path = "$dir/$file";
    $content = file_get_contents($path);
    $modified = false;

    // Fix 1: Specific fix for QuestionsSeeder transaction logic
    if ($file === 'QuestionsSeeder.php') {
        $oldRun = '/public function run\(\): void\s+\{(.*?)\n\s+private function seedPart1/s';
        $newRun = 'public function run(): void
    {
        DB::statement(\'SET FOREIGN_KEY_CHECKS=0;\');
        
        try {
            echo "Truncating questions table...\n";
            DB::table(\'questions\')->truncate();
            
            DB::beginTransaction();
            try {
                echo "Seeding questions...\n";
                
                for ($i = 1; $i <= 48; $i++) {
                    $method = "seedPart{$i}";
                    if (method_exists($this, $method)) {
                        $this->$method();
                    }
                }
                
                DB::commit();
                echo "Successfully seeded " . DB::table(\'questions\')->count() . " questions.\\n";
            } catch (\\Exception $e) {
                if (DB::transactionLevel() > 0) {
                    DB::rollBack();
                }
                throw $e;
            }
        } catch (\\Exception $e) {
            echo "Error seeding questions: " . $e->getMessage() . "\\n";
            throw $e;
        } finally {
            DB::statement(\'SET FOREIGN_KEY_CHECKS=1;\');
        }
    }

    private function seedPart1';
        
        if (preg_match($oldRun, $content)) {
            $content = preg_replace($oldRun, $newRun, $content);
            $modified = true;
            echo "Fixed QuestionsSeeder.php run method.\n";
        } else {
            echo "Could not find run method in QuestionsSeeder.php with regex.\n";
        }
    } else {
        // Fix 2: General fix for extra brace in run method
        // Pattern: run() { ... ; {
        $pattern = '/(public function run\(\): void\s*\{\s+DB::statement\(\'SET FOREIGN_KEY_CHECKS=0;\'\);\s*)\{/s';
        if (preg_match($pattern, $content)) {
            $content = preg_replace($pattern, '$1', $content);
            $modified = true;
            echo "Fixed extra brace in $file\n";
        }
    }

    if ($modified) {
        file_put_contents($path, $content);
    }
}
?>
