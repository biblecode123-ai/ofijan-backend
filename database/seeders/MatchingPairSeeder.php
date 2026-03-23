<?php

namespace Database\Seeders;

use App\Models\MatchingPair;
use App\Models\Question;
use Illuminate\Database\Seeder;

class MatchingPairSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get actual matching type questions from the database
        $matchingQuestions = Question::where('question_type', 'matching')->get();
        
        if ($matchingQuestions->isEmpty()) {
            $this->command->warn('No matching type questions found. Please run QuestionSeeder first.');
            return;
        }

        $matchingPairs = [];
        
        // Use first two matching questions if available
        if ($matchingQuestions->count() >= 1) {
            $q1 = $matchingQuestions->get(0);
            $matchingPairs[] = ['question_id' => $q1->id, 'left_item' => 'Capital of France', 'right_item' => 'Paris'];
            $matchingPairs[] = ['question_id' => $q1->id, 'left_item' => 'Capital of Japan', 'right_item' => 'Tokyo'];
            $matchingPairs[] = ['question_id' => $q1->id, 'left_item' => 'Capital of Germany', 'right_item' => 'Berlin'];
            $matchingPairs[] = ['question_id' => $q1->id, 'left_item' => 'Capital of Italy', 'right_item' => 'Rome'];
        }
        
        if ($matchingQuestions->count() >= 2) {
            $q2 = $matchingQuestions->get(1);
            $matchingPairs[] = ['question_id' => $q2->id, 'left_item' => 'Author of Romeo and Juliet', 'right_item' => 'William Shakespeare'];
            $matchingPairs[] = ['question_id' => $q2->id, 'left_item' => 'Author of Harry Potter', 'right_item' => 'J.K. Rowling'];
            $matchingPairs[] = ['question_id' => $q2->id, 'left_item' => 'Author of 1984', 'right_item' => 'George Orwell'];
            $matchingPairs[] = ['question_id' => $q2->id, 'left_item' => 'Author of Pride and Prejudice', 'right_item' => 'Jane Austen'];
        }

        foreach ($matchingPairs as $pair) {
            MatchingPair::create($pair);
        }
    }
}
