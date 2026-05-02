<?php

$dir = __DIR__ . '/database/seeders/Refactored';
$files = glob("$dir/*.php");

foreach ($files as $file) {
    $filename = basename($file);
    
    // Skip already refactored or helper files
    if ($filename === 'QuestionsSeeder.php' || str_contains($filename, 'Chunk')) {
        continue;
    }

    $content = file_get_contents($file);
    
    // Skip if it doesn't look like a seeder
    if (!str_contains($content, 'class ') || !str_contains($content, 'function run')) {
        continue;
    }

    echo "Processing $filename...\n";

    // 1. Identify the table name
    $tableName = '';
    if (preg_match("/DB::table\(['\"](.+?)['\"]\)->truncate\(\)/", $content, $matches)) {
        $tableName = $matches[1];
    }

    // 2. Identify all seedPartX methods
    preg_match_all("/private function (seedPart\d+)\(\)/", $content, $matches);
    $parts = $matches[1];
    $numParts = count($parts);

    // 3. Construct the new run() method
    $newRunMethod = "    public function run(): void\n";
    $newRunMethod .= "    {\n";
    $newRunMethod .= "        DB::statement('SET FOREIGN_KEY_CHECKS=0;');\n";
    
    if ($tableName) {
        $newRunMethod .= "        DB::table('$tableName')->truncate();\n";
    }

    $newRunMethod .= "\n";
    $newRunMethod .= "        DB::beginTransaction();\n";
    $newRunMethod .= "        try {\n";

    if ($numParts > 0) {
        // Use a loop for many parts, or individual calls for few
        if ($numParts > 10) {
            // Find the highest number in parts
            $maxPart = 0;
            foreach ($parts as $part) {
                if (preg_match("/seedPart(\d+)/", $part, $m)) {
                    $maxPart = max($maxPart, (int)$m[1]);
                }
            }
            $newRunMethod .= "            for (\$i = 1; \$i <= $maxPart; \$i++) {\n";
            $newRunMethod .= "                \$method = \"seedPart{\$i}\";\n";
            $newRunMethod .= "                if (method_exists(\$this, \$method)) {\n";
            $newRunMethod .= "                    \$this->\$method();\n";
            $newRunMethod .= "                }\n";
            $newRunMethod .= "            }\n";
        } else {
            foreach ($parts as $part) {
                $newRunMethod .= "            \$this->$part();\n";
            }
        }
    } else {
        // Special case for PersonalAccessTokensSeeder which calls Chunk classes
        if ($filename === 'PersonalAccessTokensSeeder.php') {
            // Find how many chunks there are
            $chunkFiles = glob("$dir/PersonalAccessTokensSeederChunk*.php");
            $numChunks = count($chunkFiles);
            $newRunMethod .= "            for (\$i = 1; \$i <= $numChunks; \$i++) {\n";
            $newRunMethod .= "                \$class = \"\\\\Database\\\\Seeders\\\\Refactored\\\\PersonalAccessTokensSeederChunk{\$i}\";\n";
            $newRunMethod .= "                if (class_exists(\$class)) {\n";
            $newRunMethod .= "                    \$this->call(\$class);\n";
            $newRunMethod .= "                }\n";
            $newRunMethod .= "            }\n";
        } else {
            // Handle files with inline code in run()
            echo "  Warning: No seedPart methods found in $filename. Skipping run() rewrite.\n";
            continue;
        }
    }

    $newRunMethod .= "            DB::commit();\n";
    $newRunMethod .= "        } catch (\\Exception \$e) {\n";
    $newRunMethod .= "            DB::rollBack();\n";
    $newRunMethod .= "            throw \$e;\n";
    $newRunMethod .= "        } finally {\n";
    $newRunMethod .= "            DB::statement('SET FOREIGN_KEY_CHECKS=1;');\n";
    $newRunMethod .= "        }\n";
    $newRunMethod .= "    }";

    // 4. Replace the old run() method
    // Match the entire run method including braces
    // This regex is a bit complex to handle nested braces in the original run()
    $content = preg_replace("/public function run\(\): void\s*\{(?:[^{}]*|\{(?:[^{}]*|\{[^{}]*\})*\})*\}/s", $newRunMethod, $content);

    file_put_contents($file, $content);
}

echo "Done!\n";
