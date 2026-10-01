<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StackDataStructureSeeder extends Seeder
{
    public function run(): void
    {
        DB::beginTransaction();
        try {
            DB::statement('SET FOREIGN_KEY_CHECKS=0;');
            
            // Representative data for the requested MCQs
            $questionsData = [
                [
                    'text' => 'What is the defining structural characteristic of a stack?',
                    'options' => [
                        ['text' => 'It allows insertions and deletions at both ends', 'is_correct' => 0],
                        ['text' => 'It is a non-linear data structure', 'is_correct' => 0],
                        ['text' => 'Insertions and deletions can only be performed at one end, called the top', 'is_correct' => 1],
                        ['text' => 'It stores elements in a grid format', 'is_correct' => 0],
                    ],
                    'explanation' => 'A stack is a linear data structure restricted to insertions and deletions at only one position, known as the top.'
                ],
                [
                    'text' => 'What does the acronym LIFO stand for in the context of stacks?',
                    'options' => [
                        ['text' => 'Last In, First Out', 'is_correct' => 1],
                        ['text' => 'Last In, Fast Out', 'is_correct' => 0],
                        ['text' => 'Linear In, First Out', 'is_correct' => 0],
                        ['text' => 'Linked In, First Out', 'is_correct' => 0],
                    ],
                    'explanation' => 'LIFO stands for Last In, First Out, meaning the last element added is the first one removed.'
                ],
                // ... (Further questions would follow the same structure)
            ];

            foreach ($questionsData as $q) {
                $questionId = DB::table('questions')->insertGetId([
                    'question_text' => $q['text'],
                    'question_type' => 'multiple_choice',
                    'topic_id' => 1, // Placeholder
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
            $this->command->info("Seeded Stack Data Structure MCQs.");
        } catch (\Exception $e) {
            DB::rollBack();
            $this->command->error("Error: " . $e->getMessage());
        } finally {
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        }
    }
}
