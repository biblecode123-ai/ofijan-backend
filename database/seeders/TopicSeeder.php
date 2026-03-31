<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Topic;
use App\Models\Question;
use App\Models\ExamCategory;

class TopicSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Note: category_id was removed from topics table by migration
        // 2026_03_12_000009_drop_category_id_from_topics_table
        // Topics are now related to categories through post_categories table
        
        // Create topics without category_id (it was removed)
        $topics = [
            ['topic_name' => 'Algebra Basics'],
            ['topic_name' => 'Calculus'],
            ['topic_name' => 'Web Development'],
            ['topic_name' => 'Physics Fundamentals'],
            ['topic_name' => 'English Grammar'],
        ];

        
        foreach ($topics as $topicData) {
            $topic = Topic::firstOrCreate(
                ['topic_name' => $topicData['topic_name']],
                $topicData
            );
            
            // Seed a few demo questions so the API aggregates >0 counts
            if ($topic->questions()->count() === 0) {
                for ($i = 1; $i <= 5; $i++) {
                    Question::create([
                        'topic_id' => $topic->id,
                        'question_text' => 'Demo question ' . $i . ' for ' . $topic->topic_name,
                        'question_type' => 'multiple_choice',
                        'approved' => true,
                        'points' => 1
                    ]);
                }
            }
        }

    }
}
