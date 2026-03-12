<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Topic;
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

        foreach ($topics as $topic) {
            Topic::firstOrCreate(
                ['topic_name' => $topic['topic_name']],
                $topic
            );
        }
    }
}
