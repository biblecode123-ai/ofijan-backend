<?php

namespace Database\Seeders;

use App\Models\EssayAnswer;
use Illuminate\Database\Seeder;

class EssayAnswerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $essayAnswers = [
            [
                'question_id' => 1,
                'reference_answer' => 'The main theme of the poem is the transience of beauty and life, symbolized by the decaying society and wasted spring.',
            ],
            [
                'question_id' => 2,
                'reference_answer' => 'The poet uses personification to give human qualities to natural elements, making the imagery more vivid and relatable.',
            ],
            [
                'question_id' => 3,
                'reference_answer' => 'The rhyme scheme follows the traditional Shakespearean sonnet form with ABAB CDCD EFEF GG pattern.',
            ],
        ];

        foreach ($essayAnswers as $answer) {
            EssayAnswer::create($answer);
        }
    }
}
