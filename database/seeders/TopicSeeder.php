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
        // Get exam categories - they should be seeded by ExamCategorySeeder
        $categories = ExamCategory::all();
        
        if ($categories->isEmpty()) {
            $this->command->warn('No exam categories found. Please run ExamCategorySeeder first.');
            return;
        }

        // Create topics with relationships using actual category IDs
        $topics = [
            [
                'subject' => 'Mathematics',
                'topic_name' => 'Algebra Basics',
                'category_id' => $categories->where('name', 'Mathematics')->first()?->id ?? 1,
            ],
            [
                'subject' => 'Mathematics',
                'topic_name' => 'Calculus',
                'category_id' => $categories->where('name', 'Mathematics')->first()?->id ?? 1,
            ],
            [
                'subject' => 'Computer Science',
                'topic_name' => 'Web Development',
                'category_id' => $categories->where('name', 'Computer Science')->first()?->id ?? 3,
            ],
            [
                'subject' => 'Science',
                'topic_name' => 'Physics Fundamentals',
                'category_id' => $categories->where('name', 'Science')->first()?->id ?? 2,
            ],
            [
                'subject' => 'Languages',
                'topic_name' => 'English Grammar',
                'category_id' => $categories->where('name', 'Languages')->first()?->id ?? 4,
            ],
        ];

        foreach ($topics as $topic) {
            if ($topic['category_id']) {
                Topic::firstOrCreate(
                    ['topic_name' => $topic['topic_name']],
                    $topic
                );
            }
        }
    }
}
