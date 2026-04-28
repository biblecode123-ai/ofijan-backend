<?php
$outputDir = 'database/seeders/Academic';
$files = ['exams.sql' => ['className' => 'ExamSeeder', 'tableName' => 'exams']];
foreach ($files as $sqlFile => $config) {
    $filePath = file_exists('database/sql_splits/clean/'.$sqlFile) ? 'database/sql_splits/clean/'.$sqlFile : 'database/sql_splits/'.$sqlFile;
    if (!file_exists($filePath)) continue;
    $sqlContent = file_get_contents($filePath);
    $className = $config['className'];
    $seederCode = "<?php\n\nnamespace Database\Seeders\Academic;\n\nuse Illuminate\Database\Seeder;\nuse Illuminate\Support\Facades\DB;\nuse Illuminate\Support\Facades\Schema;\n\nclass {$className} extends Seeder\n{\n    public function run(): void\n    {\n        if (!Schema::hasTable('{$config['tableName']}')) return;\n        DB::statement('SET FOREIGN_KEY_CHECKS=0;');\n        DB::unprepared(<<<SQL\n{$sqlContent}\nSQL\n        );\n        DB::statement('SET FOREIGN_KEY_CHECKS=1;');\n    }\n}\n";
    file_put_contents("$outputDir/{$className}.php", $seederCode);
    echo "Generated $outputDir/{$className}.php\n";
}
