<?php

namespace Database\Seeders\Academic;

use App\Models\QuestionImage;
use App\Models\Question;
use Illuminate\Database\Seeder;

class QuestionImageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get actual question IDs from the database
        $questions = Question::pluck('id');
        
        if ($questions->isEmpty()) {
            $this->command->warn('No questions found. Please run QuestionSeeder first.');
            return;
        }
        
        // Create question images using first few question IDs
        $questionImages = [
            ['question_id' => $questions->get(0), 'image_url' => '/images/questions/poem-analysis-1.jpg'],
            ['question_id' => $questions->get(0), 'image_url' => '/images/questions/poem-analysis-2.jpg'],
        ];
        
        // Add more images if we have enough questions
        if ($questions->count() >= 5) {
            $questionImages[] = ['question_id' => $questions->get(4), 'image_url' => '/images/questions/math-problem-1.png'];
        }
        
        if ($questions->count() >= 15) {
            $questionImages[] = ['question_id' => $questions->get(14), 'image_url' => '/images/questions/graph-analysis.png'];
        }
        
        if ($questions->count() >= 25) {
            $questionImages[] = ['question_id' => $questions->get(24), 'image_url' => '/images/questions/diagram-label.png'];
        }

        foreach ($questionImages as $image) {
            QuestionImage::create($image);
        }
    }
}
