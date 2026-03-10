<?php

namespace Database\Seeders;

use App\Models\MatchingPair;
use Illuminate\Database\Seeder;

class MatchingPairSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $matchingPairs = [
            // Question 20 - Matching Pairs
            ['question_id' => 20, 'left_item' => 'Capital of France', 'right_item' => 'Paris'],
            ['question_id' => 20, 'left_item' => 'Capital of Japan', 'right_item' => 'Tokyo'],
            ['question_id' => 20, 'left_item' => 'Capital of Germany', 'right_item' => 'Berlin'],
            ['question_id' => 20, 'left_item' => 'Capital of Italy', 'right_item' => 'Rome'],
            
            // Question 21 - Matching Pairs
            ['question_id' => 21, 'left_item' => 'Author of Romeo and Juliet', 'right_item' => 'William Shakespeare'],
            ['question_id' => 21, 'left_item' => 'Author of Harry Potter', 'right_item' => 'J.K. Rowling'],
            ['question_id' => 21, 'left_item' => 'Author of 1984', 'right_item' => 'George Orwell'],
            ['question_id' => 21, 'left_item' => 'Author of Pride and Prejudice', 'right_item' => 'Jane Austen'],
        ];

        foreach ($matchingPairs as $pair) {
            MatchingPair::create($pair);
        }
    }
}
