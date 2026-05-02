<?php
$filePath = 'database/seeders/Refactored/QuestionsSeeder.php';
$content = file_get_contents($filePath);

$target = '                // Sync pivot table for any new questions
                echo "Syncing exam_questions pivot table...\n";
                $unpivotedQuestions = DB::table(\'questions\')
                    ->whereNotNull(\'exam_id\')
                    ->whereNotExists(function ($query) {
                        $query->select(DB::raw(1))
                            ->from(\'exam_questions\')
                            ->whereRaw(\'exam_questions.question_id = questions.id\')
                            ->whereRaw(\'exam_questions.exam_id = questions.exam_id\');
                    })
                    ->select(\'id as question_id\', \'exam_id\', \'order_number\', \'points\')
                    ->get();

                if ($unpivotedQuestions->isNotEmpty()) {
                    $pivotData = $unpivotedQuestions->map(function ($q) {
                        return [
                            \'exam_id\' => $q->exam_id,
                            \'question_id\' => $q->question_id,
                            \'order_number\' => $q->order_number ?? 0,
                            \'points\' => $q->points ?? 1,
                            \'created_at\' => now(),
                            \'updated_at\' => now(),
                        ];
                    })->toArray();

                    foreach (array_chunk($pivotData, 1000) as $chunk) {
                        DB::table(\'exam_questions\')->insertOrIgnore($chunk);
                    }
                    echo "Synced " . count($pivotData) . " questions to pivot table.\n";
                }';

$replacement = '                // Sync pivot table for any new questions - ONLY if table exists
                echo "Syncing exam_questions pivot table...\n";
                if (\Illuminate\Support\Facades\Schema::hasTable(\'exam_questions\')) {
                    $unpivotedQuestions = DB::table(\'questions\')
                        ->whereNotNull(\'exam_id\')
                        ->whereNotExists(function ($query) {
                            $query->select(DB::raw(1))
                                ->from(\'exam_questions\')
                                ->whereRaw(\'exam_questions.question_id = questions.id\')
                                ->whereRaw(\'exam_questions.exam_id = questions.exam_id\');
                        })
                        ->select(\'id as question_id\', \'exam_id\', \'order_number\', \'points\')
                        ->get();

                    if ($unpivotedQuestions->isNotEmpty()) {
                        $pivotData = $unpivotedQuestions->map(function ($q) {
                            return [
                                \'exam_id\' => $q->exam_id,
                                \'question_id\' => $q->question_id,
                                \'order_number\' => $q->order_number ?? 0,
                                \'points\' => $q->points ?? 1,
                                \'created_at\' => now(),
                                \'updated_at\' => now(),
                            ];
                        })->toArray();

                        foreach (array_chunk($pivotData, 1000) as $chunk) {
                            DB::table(\'exam_questions\')->insertOrIgnore($chunk);
                        }
                        echo "Synced " . count($pivotData) . " questions to pivot table.\n";
                    }
                } else {
                    echo "Warning: \'exam_questions\' table not found. Skipping pivot sync.\n";
                }';

if (strpos($content, $target) !== false) {
    $newContent = str_replace($target, $replacement, $content);
    file_put_contents($filePath, $newContent);
    echo "Successfully updated QuestionsSeeder.php\n";
} else {
    echo "Could not find target content in QuestionsSeeder.php\n";
}
