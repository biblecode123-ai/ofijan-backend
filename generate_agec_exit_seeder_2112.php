<?php

$json = file_get_contents('data/agec_exit_model_exam_moe_2112.json');
$questions = json_decode($json, true);

$output = "<?php\n\nnamespace Database\Seeders;\n\nuse App\Models\Exam;\nuse Illuminate\Database\Seeder;\nuse Illuminate\Support\Facades\DB;\n\nclass AgEcExitModelExamMoE2112Seeder extends Seeder\n{\n    public function run(): void\n    {\n        \$exam = Exam::updateOrCreate(\n            ['exam_title' => 'AgEc Exit Model Exam (MoE 2112)'],\n            [\n                'category_id' => 1, // Assumed category ID\n                'total_time' => 120,\n                'is_active' => true,\n                'created_by' => 1,\n            ]\n        );\n\n        \$questions = [\n";

foreach ($questions as $q) {
    $options = [];
    foreach ($q['options'] as $opt) {
        $options[] = preg_replace('/^[a-d]\.\s+/i', '', $opt);
    }
    
    // Map 'a' -> 0, 'b' -> 1, 'c' -> 2, 'd' -> 3
    $answerMap = ['a' => 0, 'b' => 1, 'c' => 2, 'd' => 3];
    $answerIdx = $answerMap[strtolower($q['correct_answer'])] ?? 0;
    
    $output .= "            [\n";
    $output .= "                'text' => '" . addslashes($q['question']) . "',\n";
    $output .= "                'options' => ['" . implode("', '", array_map('addslashes', $options)) . "'],\n";
    $output .= "                'answer' => $answerIdx\n";
    $output .= "            ],\n";
}

$output .= "        ];\n\n";
$output .= "        \$topicId = DB::table('topics')->min('id');\n";
$output .= "        if (!\$topicId) {\n";
$output .= "            \$this->command->error('No topics found - questions.topic_id is a required foreign key.');\n";
$output .= "            return;\n";
$output .= "        }\n\n";
$output .= "        DB::beginTransaction();\n";
$output .= "        try {\n";
$output .= "            \$oldQuestionIds = DB::table('exam_questions')->where('exam_id', \$exam->id)->pluck('question_id');\n";
$output .= "            DB::table('exam_questions')->where('exam_id', \$exam->id)->delete();\n";
$output .= "            DB::table('questions')->whereIn('id', \$oldQuestionIds)->delete();\n\n";
$output .= "            \$order = 1;\n";
$output .= "            \$labels = ['a', 'b', 'c', 'd'];\n";
$output .= "            foreach (\$questions as \$q) {\n";
$output .= "                \$qId = DB::table('questions')->insertGetId([\n";
$output .= "                    'topic_id' => \$topicId,\n";
$output .= "                    'question_text' => \$q['text'],\n";
$output .= "                    'question_type' => 'multiple_choice',\n";
$output .= "                    'points' => 1,\n";
$output .= "                    'created_by' => 1,\n";
$output .= "                    'created_at' => now(),\n";
$output .= "                    'updated_at' => now(),\n";
$output .= "                ]);\n\n";
$output .= "                foreach (\$q['options'] as \$i => \$optText) {\n";
$output .= "                    DB::table('question_options')->insert([\n";
$output .= "                        'question_id' => \$qId,\n";
$output .= "                        'option_label' => \$labels[\$i] ?? null,\n";
$output .= "                        'option_text' => \$optText,\n";
$output .= "                        'is_correct' => (\$i === \$q['answer']) ? 1 : 0,\n";
$output .= "                        'created_at' => now(),\n";
$output .= "                        'updated_at' => now(),\n";
$output .= "                    ]);\n";
$output .= "                }\n\n";
$output .= "                DB::table('exam_questions')->insert([\n";
$output .= "                    'exam_id' => \$exam->id,\n";
$output .= "                    'question_id' => \$qId,\n";
$output .= "                    'order_number' => \$order++,\n";
$output .= "                ]);\n";
$output .= "            }\n\n";
$output .= "            DB::commit();\n";
$output .= "            \$this->command->info('Seeded ' . count(\$questions) . ' questions for exam #' . \$exam->id . '.');\n";
$output .= "        } catch (\\Throwable \$e) {\n";
$output .= "            DB::rollBack();\n";
$output .= "            throw \$e;\n";
$output .= "        }\n";
$output .= "    }\n";
$output .= "}";

file_put_contents('database/seeders/AgEcExitModelExamMoE2112Seeder.php', $output);
echo "Seeder generated successfully.";
