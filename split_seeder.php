<?php
$content = file_get_contents('database/seeders/Refactored/QuestionsOptionsSeeder.php.bak');

// Extract the methods seedPart111 to seedPart221
        preg_match_all('/(private function seedPart(?:11[1-9]|1[2-9]\d|2[0-1]\d|220|221)\(\): void.*?)(?=\n\s*private function seedPart|\n\s*}\s*$)/s', $content, $matches);

$methods = implode("\n", $matches[1]);

$runCalls = "";
for ($i = 111; $i <= 221; $i++) {
    $runCalls .= "        \$this->seedPart{$i}();\n";
}

$part2Code = "<?php\n\nnamespace Database\\Seeders\\Refactored;\n\nuse Illuminate\\Database\\Seeder;\nuse Illuminate\\Support\\Facades\\DB;\n\nclass QuestionsOptionsSeederPart2 extends Seeder\n{\n    public function run(): void\n    {\n" . $runCalls . "    }\n\n" . $methods . "\n}\n";

file_put_contents('database/seeders/Refactored/QuestionsOptionsSeederPart2.php', $part2Code);
echo "QuestionsOptionsSeederPart2.php generated successfully!\n";
