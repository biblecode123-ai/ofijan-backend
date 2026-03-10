<?php

namespace Database\Seeders;

use App\Models\BlankAnswer;
use Illuminate\Database\Seeder;

class BlankAnswerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $blankAnswers = [
            [
                'question_id' => 10,
                'correct_answer' => 'Mitochondria',
            ],
            [
                'question_id' => 11,
                'correct_answer' => 'H2O',
            ],
            [
                'question_id' => 12,
                'correct_answer' => 'Isaac Newton',
            ],
        ];

        foreach ($blankAnswers as $answer) {
            BlankAnswer::create($answer);
        }
    }
}
