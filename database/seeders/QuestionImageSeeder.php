<?php

namespace Database\Seeders;

use App\Models\QuestionImage;
use Illuminate\Database\Seeder;

class QuestionImageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $questionImages = [
            ['question_id' => 1, 'image_url' => '/images/questions/poem-analysis-1.jpg'],
            ['question_id' => 1, 'image_url' => '/images/questions/poem-analysis-2.jpg'],
            ['question_id' => 5, 'image_url' => '/images/questions/math-problem-1.png'],
            ['question_id' => 15, 'image_url' => '/images/questions/graph-analysis.png'],
            ['question_id' => 25, 'image_url' => '/images/questions/diagram-label.png'],
        ];

        foreach ($questionImages as $image) {
            QuestionImage::create($image);
        }
    }
}
