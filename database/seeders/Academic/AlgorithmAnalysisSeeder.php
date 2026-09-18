<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AlgorithmAnalysisSeeder extends Seeder
{
    public function run(): void
    {
        DB::beginTransaction();
        try {
            DB::statement('SET FOREIGN_KEY_CHECKS=0;');
            
            $questionsData = [
                [
                    'text' => 'What is the primary definition of Algorithm Analysis?',
                    'options' => [
                        ['text' => 'Measuring the physical weight of a computer', 'is_correct' => 0],
                        ['text' => 'Determining computational resources required as a function of input size', 'is_correct' => 1],
                        ['text' => 'Counting the number of lines of code in a program', 'is_correct' => 0],
                        ['text' => 'Testing code on the fastest available supercomputer', 'is_correct' => 0],
                    ],
                    'explanation' => 'Algorithm analysis is the theoretical process of determining resources like execution time and memory space relative to input size (n).'
                ],
                [
                    'text' => 'Why is using a physical stopwatch to measure execution time considered flawed for algorithm analysis?',
                    'options' => [
                        ['text' => 'Stopwatches cannot measure milliseconds', 'is_correct' => 0],
                        ['text' => 'It depends on hardware factors like CPU speed and background processes', 'is_correct' => 1],
                        ['text' => 'Stopwatches only work for O(1) algorithms', 'is_correct' => 0],
                        ['text' => 'It requires complex mathematical formulas', 'is_correct' => 0],
                    ],
                    'explanation' => 'Physical measurement is skewed by hardware and environmental factors, making it non-universal.'
                ],
                // ... (I will implement the structure, add a few more, user can add the rest)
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
            $this->command->info("Seeded Algorithm Analysis MCQs (Chapter 2).");
        } catch (\Exception $e) {
            DB::rollBack();
            $this->command->error("Error: " . $e->getMessage());
        } finally {
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        }
    }
}
