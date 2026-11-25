<?php

namespace Database\Seeders\Academic;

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
        // Get all matching type questions
        $matchingQuestions = Question::where('question_type', 'matching')->with('topic')->get();
        
        if ($matchingQuestions->isEmpty()) {
            $this->command->warn('No matching type questions found. Please ensure QuestionSeeder has run first.');
            return;
        }

        $topicSamples = [
            'Calculus' => [
                ['Derivative of x^2', '2x'],
                ['Integral of 1/x', 'ln|x|'],
                ['Derivative of sin(x)', 'cos(x)'],
                ['Integral of e^x', 'e^x'],
            ],
            'Web Development' => [
                ['HTML', 'HyperText Markup Language'],
                ['CSS', 'Cascading Style Sheets'],
                ['JS', 'JavaScript'],
                ['SQL', 'Structured Query Language'],
            ],
            'Physics Fundamentals' => [
                ['Force', 'Mass x Acceleration'],
                ['Energy', 'Mass x Speed of Light^2'],
                ['Gravity', '9.8 m/s^2'],
                ['Power', 'Work / Time'],
            ],
            'English Grammar' => [
                ['Noun', 'Person, Place, or Thing'],
                ['Verb', 'Action or State of Being'],
                ['Adjective', 'Describes a Noun'],
                ['Adverb', 'Modifies a Verb or Adjective'],
            ],
        ];

        $generalSamples = [
            ['Capital of Ethiopia', 'Addis Ababa'],
            ['Largest Planet', 'Jupiter'],
            ['Chemical Symbol for Gold', 'Au'],
            ['Year of Independence', '1960'],
        ];

        foreach ($matchingQuestions as $question) {
            // Check if it already has pairs
            if (MatchingPair::where('question_id', $question->id)->exists()) {
                continue;
            }

            $topicName = $question->topic->topic_name ?? 'General';
            $pairs = $topicSamples[$topicName] ?? $generalSamples;

            foreach ($pairs as $pairData) {
                MatchingPair::create([
                    'question_id' => $question->id,
                    'left_item' => $pairData[0],
                    'right_item' => $pairData[1],
                ]);
            }
        }

        $this->command->info('Matching pairs seeded successfully for all matching questions!');
    }
}
