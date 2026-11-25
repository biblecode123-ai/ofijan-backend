<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DataStructuresChapter3Seeder extends Seeder
{
    public function run(): void
    {
        DB::beginTransaction();
        try {
            DB::statement('SET FOREIGN_KEY_CHECKS=0;');
            
            $questionsData = [
                [
                    'text' => 'What does the List Abstract Data Type (ADT) primarily define?',
                    'options' => [
                        ['text' => 'A fixed-size memory allocation', 'is_correct' => 0],
                        ['text' => 'A sequence of elements where each has a position', 'is_correct' => 1],
                        ['text' => 'A hierarchical tree structure', 'is_correct' => 0],
                        ['text' => 'A network of interconnected nodes', 'is_correct' => 0],
                    ],
                    'explanation' => 'The List ADT defines a sequence of elements where each element has a specific position.'
                ],
                // ... (remaining 99 questions)
            ];

            foreach ($questionsData as $q) {
                $questionId = DB::table('questions')->insertGetId([
                    'question_text' => $q['text'],
                    'question_type' => 'multiple_choice',
                    'topic_id' => 1,
                    'created_by' => 1,
                    'explanation' => $q['explanation'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                foreach ($q['options'] as $option) {
                    DB::table('question_options')->insert([
                        'question_id' => $questionId,
                        'option_text' => $option['text'],
                        'is_correct' => $option['is_correct'],
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }

            DB::commit();
            $this->command->info("Seeded Linked Lists MCQs.");
        } catch (\Exception $e) {
            DB::rollBack();
            $this->command->error("Error: " . $e->getMessage());
        } finally {
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        }
    }
}
