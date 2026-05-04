<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class QuestionImageSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['id' => '1', 'question_id' => '1', 'image_url' => '/images/questions/poem-analysis-1.jpg', 'created_at' => '2026-04-22 21:34:16', 'updated_at' => '2026-04-22 21:34:16', 'deleted_at' => null],
            ['id' => '2', 'question_id' => '1', 'image_url' => '/images/questions/poem-analysis-2.jpg', 'created_at' => '2026-04-22 21:34:16', 'updated_at' => '2026-04-22 21:34:16', 'deleted_at' => null],
            ['id' => '3', 'question_id' => '5', 'image_url' => '/images/questions/math-problem-1.png', 'created_at' => '2026-04-22 21:34:16', 'updated_at' => '2026-04-22 21:34:16', 'deleted_at' => null],
            ['id' => '4', 'question_id' => '15', 'image_url' => '/images/questions/graph-analysis.png', 'created_at' => '2026-04-22 21:34:16', 'updated_at' => '2026-04-22 21:34:16', 'deleted_at' => null],
            ['id' => '5', 'question_id' => '1', 'image_url' => '/images/questions/poem-analysis-1.jpg', 'created_at' => '2026-04-24 19:02:27', 'updated_at' => '2026-04-24 19:02:27', 'deleted_at' => null],
            ['id' => '6', 'question_id' => '1', 'image_url' => '/images/questions/poem-analysis-2.jpg', 'created_at' => '2026-04-24 19:02:27', 'updated_at' => '2026-04-24 19:02:27', 'deleted_at' => null],
            ['id' => '7', 'question_id' => '5', 'image_url' => '/images/questions/math-problem-1.png', 'created_at' => '2026-04-24 19:02:27', 'updated_at' => '2026-04-24 19:02:27', 'deleted_at' => null],
            ['id' => '8', 'question_id' => '15', 'image_url' => '/images/questions/graph-analysis.png', 'created_at' => '2026-04-24 19:02:27', 'updated_at' => '2026-04-24 19:02:27', 'deleted_at' => null],
            ['id' => '9', 'question_id' => '25', 'image_url' => '/images/questions/diagram-label.png', 'created_at' => '2026-04-24 19:02:27', 'updated_at' => '2026-04-24 19:02:27', 'deleted_at' => null],
            ['id' => '10', 'question_id' => '1', 'image_url' => '/images/questions/poem-analysis-1.jpg', 'created_at' => '2026-04-24 19:04:32', 'updated_at' => '2026-04-24 19:04:32', 'deleted_at' => null],
            ['id' => '11', 'question_id' => '1', 'image_url' => '/images/questions/poem-analysis-2.jpg', 'created_at' => '2026-04-24 19:04:32', 'updated_at' => '2026-04-24 19:04:32', 'deleted_at' => null],
            ['id' => '12', 'question_id' => '5', 'image_url' => '/images/questions/math-problem-1.png', 'created_at' => '2026-04-24 19:04:32', 'updated_at' => '2026-04-24 19:04:32', 'deleted_at' => null],
            ['id' => '13', 'question_id' => '15', 'image_url' => '/images/questions/graph-analysis.png', 'created_at' => '2026-04-24 19:04:32', 'updated_at' => '2026-04-24 19:04:32', 'deleted_at' => null],
            ['id' => '14', 'question_id' => '25', 'image_url' => '/images/questions/diagram-label.png', 'created_at' => '2026-04-24 19:04:32', 'updated_at' => '2026-04-24 19:04:32', 'deleted_at' => null],
            ['id' => '15', 'question_id' => '1', 'image_url' => '/images/questions/poem-analysis-1.jpg', 'created_at' => '2026-04-24 19:06:33', 'updated_at' => '2026-04-24 19:06:33', 'deleted_at' => null],
            ['id' => '16', 'question_id' => '1', 'image_url' => '/images/questions/poem-analysis-2.jpg', 'created_at' => '2026-04-24 19:06:33', 'updated_at' => '2026-04-24 19:06:33', 'deleted_at' => null],
            ['id' => '17', 'question_id' => '5', 'image_url' => '/images/questions/math-problem-1.png', 'created_at' => '2026-04-24 19:06:34', 'updated_at' => '2026-04-24 19:06:34', 'deleted_at' => null],
            ['id' => '18', 'question_id' => '15', 'image_url' => '/images/questions/graph-analysis.png', 'created_at' => '2026-04-24 19:06:34', 'updated_at' => '2026-04-24 19:06:34', 'deleted_at' => null],
            ['id' => '19', 'question_id' => '25', 'image_url' => '/images/questions/diagram-label.png', 'created_at' => '2026-04-24 19:06:34', 'updated_at' => '2026-04-24 19:06:34', 'deleted_at' => null],
            ['id' => '20', 'question_id' => '1', 'image_url' => '/images/questions/poem-analysis-1.jpg', 'created_at' => '2026-04-24 19:16:30', 'updated_at' => '2026-04-24 19:16:30', 'deleted_at' => null],
            ['id' => '21', 'question_id' => '1', 'image_url' => '/images/questions/poem-analysis-2.jpg', 'created_at' => '2026-04-24 19:16:30', 'updated_at' => '2026-04-24 19:16:30', 'deleted_at' => null],
            ['id' => '22', 'question_id' => '5', 'image_url' => '/images/questions/math-problem-1.png', 'created_at' => '2026-04-24 19:16:30', 'updated_at' => '2026-04-24 19:16:30', 'deleted_at' => null],
            ['id' => '23', 'question_id' => '15', 'image_url' => '/images/questions/graph-analysis.png', 'created_at' => '2026-04-24 19:16:30', 'updated_at' => '2026-04-24 19:16:30', 'deleted_at' => null],
            ['id' => '24', 'question_id' => '25', 'image_url' => '/images/questions/diagram-label.png', 'created_at' => '2026-04-24 19:16:31', 'updated_at' => '2026-04-24 19:16:31', 'deleted_at' => null],
            ['id' => '25', 'question_id' => '1', 'image_url' => '/images/questions/poem-analysis-1.jpg', 'created_at' => '2026-04-24 23:30:12', 'updated_at' => '2026-04-24 23:30:12', 'deleted_at' => null],
            ['id' => '26', 'question_id' => '1', 'image_url' => '/images/questions/poem-analysis-2.jpg', 'created_at' => '2026-04-24 23:30:13', 'updated_at' => '2026-04-24 23:30:13', 'deleted_at' => null],
            ['id' => '27', 'question_id' => '5', 'image_url' => '/images/questions/math-problem-1.png', 'created_at' => '2026-04-24 23:30:13', 'updated_at' => '2026-04-24 23:30:13', 'deleted_at' => null],
            ['id' => '28', 'question_id' => '15', 'image_url' => '/images/questions/graph-analysis.png', 'created_at' => '2026-04-24 23:30:13', 'updated_at' => '2026-04-24 23:30:13', 'deleted_at' => null],
            ['id' => '29', 'question_id' => '25', 'image_url' => '/images/questions/diagram-label.png', 'created_at' => '2026-04-24 23:30:13', 'updated_at' => '2026-04-24 23:30:13', 'deleted_at' => null],
        ];

        foreach (array_chunk($data, 200) as $chunk) {
<<<<<<< HEAD
            DB::table('question_images')->insert($chunk);
=======
            DB::table('question_images')->insertOrIgnore($chunk);
>>>>>>> 46cf8ccff3f81434b860da1e8fbf6b2f11669e01
        }
        $this->command->info("Seeded " . count($data) . " records into 'question_images'.");
    }
}
