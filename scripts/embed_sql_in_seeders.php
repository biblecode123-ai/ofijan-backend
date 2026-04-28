<?php
// This script reads the cleaned SQL files and embeds them directly into self-contained Laravel Seeders.
// This allows the user to upload ONLY the Seeder .php files without any .sql files.

$inputDir = 'database/sql_splits/clean';
$outputDir = 'database/seeders/Academic';

$files = [
    'topics.sql' => ['className' => 'TopicSeeder', 'tableName' => 'topics'],
    'exams.sql' => ['className' => 'ExamSeeder', 'tableName' => 'exams'],
    'questions.sql' => ['className' => 'QuestionSeeder', 'tableName' => 'questions'],
    'question_options.sql' => ['className' => 'QuestionOptionSeeder', 'tableName' => 'question_options'],
];

foreach ($files as $sqlFile => $config) {
    $filePath = "$inputDir/$sqlFile";
    if (!file_exists($filePath)) {
        echo "Missing $filePath\n";
        continue;
    }

    $sqlContent = file_get_contents($filePath);
    $className = $config['className'];

    $seederCode = <<<PHP
<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class {$className} extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (!Schema::hasTable('{$config['tableName']}')) {
            \$this->command->warn("Table '{$config['tableName']}' does not exist. Skipping seeder.");
            return;
        }

        \$this->command->info('Seeding {$config['tableName']}...');
        
        // Disable foreign key checks for bulk inserting
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        DB::unprepared(<<<SQL
$sqlContent
SQL
        );

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        
        \$this->command->info('{$config['tableName']} seeded successfully!');
    }
}
PHP;

    file_put_contents("$outputDir/{$className}.php", $seederCode);
    echo "Generated $outputDir/{$className}.php (" . round(strlen($seederCode)/1024/1024, 2) . " MB)\n";
}
