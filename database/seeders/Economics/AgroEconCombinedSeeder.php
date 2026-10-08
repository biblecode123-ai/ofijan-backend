<?php

namespace Database\Seeders\Economics;

use App\Models\Exam;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Seeds the Combined Agro-Economics and Model Economics 2018 Questions.
 */
class AgroEconCombinedSeeder extends Seeder
{
    public function run(): void
    {
        $dataFile = __DIR__ . '/../data/economics/agro_econ_combined.json';
        if (!is_file($dataFile)) {
            $this->command->error('Missing data file: ' . $dataFile);
            return;
        }

        $data = json_decode(file_get_contents($dataFile), true);
        if (!is_array($data)) {
            $this->command->error('agro_econ_combined.json is invalid.');
            return;
        }

        $categoryId = DB::table('exam_categories')->where('slug', 'exit-exam')->value('id');
        $deptName = 'Agro-Economics';
        $departmentId = DB::table('departments')->where('name', $deptName)->value('id') ?? DB::table('departments')->first()->id;
        
        $userId = DB::table('users')->value('id') ?? 1;
        
        $topicId = DB::table('topics')->where('topic_name', $deptName)->value('id');
        if (!$topicId) {
             $topicId = DB::table('topics')->insertGetId([
                 'topic_name' => $deptName,
                 'created_at' => now(),
                 'updated_at' => now(),
             ]);
        }

        $exam = Exam::updateOrCreate(
            ['exam_title' => $data['exam_title']],
            [
                'description' => $data['description'],
                'category_id' => $categoryId,
                'department_id' => $departmentId,
                'total_time' => 180,
                'is_active' => true,
                'created_by' => $userId,
            ]
        );

        DB::transaction(function () use ($exam, $data, $topicId, $userId) {
            $oldIds = DB::table('exam_questions')->where('exam_id', $exam->id)->pluck('question_id');
            DB::table('exam_questions')->where('exam_id', $exam->id)->delete();
            DB::table('questions')->whereIn('id', $oldIds)->delete();

            $order = 1;
            foreach ($data['questions'] as $q) {
                // Map a,b,c,d,e,f to indices 0-5
                $ansKey = strtolower($q['answer']);
                $correctMap = ['a' => 0, 'b' => 1, 'c' => 2, 'd' => 3, 'e' => 4, 'f' => 5];
                $correctIdx = $correctMap[$ansKey] ?? 0;
                
                if (!isset($q['options'][$correctIdx])) {
                    $this->command->warn("Skipping question due to invalid answer: " . $q['text']);
                    continue;
                }

                $correctText = $q['options'][$correctIdx]['text'];

                $questionId = DB::table('questions')->insertGetId([
                    'topic_id' => $topicId,
                    'question_text' => $q['text'],
                    'question_type' => 'multiple_choice',
                    'answer' => $correctText,
                    'points' => 1,
                    'approved' => 1,
                    'created_by' => $userId,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                foreach ($q['options'] as $i => $opt) {
                    DB::table('question_options')->insert([
                        'question_id' => $questionId,
                        'option_text' => $opt['text'],
                        'is_correct' => ($i === $correctIdx) ? 1 : 0,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                DB::table('exam_questions')->insert([
                    'exam_id' => $exam->id,
                    'question_id' => $questionId,
                    'order_number' => $order,
                    'points' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                $order++;
            }
        });

        $this->command->info("Seeded exam: {$data['exam_title']}");
    }
}
