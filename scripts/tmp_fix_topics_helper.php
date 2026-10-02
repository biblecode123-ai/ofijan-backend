<?php
// TEMP: rewrite the broken topics helper in the recently generated exam seeders.

$files = [
    'database/seeders/Academic/CSModelExamOSSECompilerAOCSeeder.php',
    'database/seeders/Academic/ExitModel2015Seeder.php',
    'database/seeders/Academic/GondarUniversityMockExamSeeder.php',
    'database/seeders/Academic/ITModel3rdRoundSeeder.php',
    'database/seeders/Academic/ITProjectManagementExitExam2015Seeder.php',
    'database/seeders/Academic/InformationAssuranceExitExam2015Seeder.php',
    'database/seeders/Academic/InformationSystemsModelExitExamSeeder.php',
    'database/seeders/Academic/InternetProgrammingIIExitExam2015Seeder.php',
    'database/seeders/Academic/ComputerMaintenanceExitExam2015Seeder.php',
];

$pattern = '/\$getTopicId = function \(string \$topicName\) use \([^)]*\): int \{.*?\n        \};/s';

$newBody = <<<'PHP'
        $getTopicId = function (string $topicName) use (&$topicCache): int {
            if (isset($topicCache[$topicName])) {
                return $topicCache[$topicName];
            }

            // `topics` only has topic_name (no name / department_id / created_by columns).
            $tId = DB::table('topics')->where('topic_name', $topicName)->value('id');
            if (! $tId) {
                $tId = DB::table('topics')->insertGetId([
                    'topic_name' => $topicName,
                    'description' => $topicName . ' questions for exit examination.',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            $topicCache[$topicName] = $tId;
            return $tId;
        };
PHP;

$failures = 0;

foreach ($files as $file) {
    $src = file_get_contents($file);

    if (! preg_match($pattern, $src, $m)) {
        echo "!! no match: $file\n";
        $failures++;
        continue;
    }

    if (substr_count($src, $m[0]) !== 1) {
        echo "!! ambiguous match: $file\n";
        $failures++;
        continue;
    }

    if (strpos($m[0], "where('name'") === false && strpos($m[0], 'department_id') === false) {
        echo "!! old helper does not look broken, leaving alone: $file\n";
        continue;
    }

    // Preserve the file's line endings.
    $eol = (substr_count($src, "\r\n") > 0) ? "\r\n" : "\n";
    $replacement = str_replace("\n", $eol, $newBody);

    $src = str_replace($m[0], $replacement, $src);
    file_put_contents($file, $src);
    echo "fixed: $file\n";
}

echo $failures === 0 ? "OK\n" : "FAILURES: $failures\n";
