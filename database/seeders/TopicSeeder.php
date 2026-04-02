<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Topic;
use App\Models\Question;
use App\Models\ExamCategory;
use App\Models\User;
use App\Models\Exam;
use App\Models\ExamQuestion;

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

        $admin = User::where('role', 'admin')->first() ?: User::first();
        
        // Ensure a demo exam exists to link questions to
        $demoExam = Exam::firstOrCreate(
            ['exam_title' => 'General Demo Exam'],
            [
                'category_id' => ExamCategory::first()->id ?? 1,
                'created_by' => $admin->id,
                'total_time' => 60,
                'status' => 'published',
                'approved' => true
            ]
        );

        foreach ($topics as $topicData) {
            $topic = Topic::firstOrCreate(
                ['topic_name' => $topicData['topic_name']],
                $topicData
            );
            
            // Seed a few demo questions so the API aggregates >0 counts
            if ($topic->questions()->count() === 0) {
                for ($i = 1; $i <= 5; $i++) {
                    $question = Question::create([
                        'topic_id' => $topic->id,
                        'question_text' => 'Demo question ' . $i . ' for ' . $topic->topic_name,
                        'question_type' => 'multiple_choice',
                        'approved' => true,
                        'points' => 1,
                        'created_by' => $admin->id
                    ]);

                    // Link question to the demo exam
                    ExamQuestion::create([
                        'exam_id' => $demoExam->id,
                        'question_id' => $question->id,
                        'points' => $question->points,
                        'order_number' => $i
                    ]);
                }
            }
        }

    }
}
