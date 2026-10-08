<?php

$json = file_get_contents('data/ag_ec_exit_model_exam_moe_2112.json'); // Wait, need to use the right file
$json = file_get_contents('data/ag_ec_mock_exit_exam.json'); // Correct file
$questions = json_decode($json, true);

$output = "<?php

namespace Database\Seeders;

use App\Models\Exam;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AgriculturalEconomicsMockExitExamSeeder extends Seeder
{
    public function run(): void
    {
        \$exam = Exam::updateOrCreate(
            ['exam_title' => 'Agricultural Economics Mock Exit Exam'],
            [
                'category_id' => 1,
                'total_time' => 120,
                'is_active' => true,
                'created_by' => 1,
            ]
        );

        \$questions = [\n";

foreach ($questions as $q) {
    $options = [];
    foreach ($q['options'] as $opt) {
        $options[] = preg_replace('/^[a-d]\.\s+/i', '', $opt);
    }
    
    // Map answer letter to array index: a=0, b=1, c=2, d=3
    // Note: The data uses uppercase A-D, need to handle case-insensitively
    $answerMap = ['a' => 0, 'b' => 1, 'c' => 2, 'd' => 3, 'A' => 0, 'B' => 1, 'C' => 2, 'D' => 3];
    $answerIdx = $answerMap[$q['correct_answer']] ?? 0;
    
    $output .= "            [\n";
    $output .= "                'text' => '" . addslashes($q['question']) . "',\n";
    $output .= "                'options' => ['" . implode("', '", array_map('addslashes', $options)) . "'],\n";
    $output .= "                'answer' => $answerIdx\n";
    $output .= "            ],\n";
}

$output .= "        ];

        \$topicId = DB::table('topics')->min('id');
        if (!\$topicId) {
            \$this->command->error('No topics found - questions.topic_id is a required foreign key.');
            return;
        }

        DB::beginTransaction();
        try {
            \$oldQuestionIds = DB::table('exam_questions')->where('exam_id', \$exam->id)->pluck('question_id');
            DB::table('exam_questions')->where('exam_id', \$exam->id)->delete();
            DB::table('questions')->whereIn('id', \$oldQuestionIds)->delete();

            \$order = 1;
            \$labels = ['a', 'b', 'c', 'd'];
            foreach (\$questions as \$q) {
                \$qId = DB::table('questions')->insertGetId([
                    'topic_id' => \$topicId,
                    'question_text' => \$q['text'],
                    'question_type' => 'multiple_choice',
                    'points' => 1,
                    'created_by' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                foreach (\$q['options'] as \$i => \$optText) {
                    DB::table('question_options')->insert([
                        'question_id' => \$qId,
                        'option_label' => \$labels[\$i] ?? null,
                        'option_text' => \$optText,
                        'is_correct' => (\$i === \$q['answer']) ? 1 : 0,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                DB::table('exam_questions')->insert([
                    'exam_id' => \$exam->id,
                    'question_id' => \$qId,
                    'order_number' => \$order++,
                ]);
            }

            DB::commit();
            \$this->command->info('Seeded ' . count(\$questions) . ' questions for exam #' . \$exam->id . '.');
        } catch (\Throwable \$e) {
            DB::rollBack();
            throw \$e;
        }
    }
}
";

file_put_contents('database/seeders/AgriculturalEconomicsMockExitExamSeeder.php', $output);
echo "Seeder generated successfully.";
