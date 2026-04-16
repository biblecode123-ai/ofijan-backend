<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Topic;
use App\Models\Question;
use App\Models\ExamCategory;
use App\Models\User;
use App\Models\Exam;

class TopicSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Remove topics that don't have any questions (orphaned topics)
        $topicsWithQuestions = DB::table('questions')
            ->whereNotNull('topic_id')
            ->distinct()
            ->pluck('topic_id');
        
        Topic::whereNotIn('id', $topicsWithQuestions)->delete();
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
                'is_active' => true,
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
                    Question::create([
                        'topic_id' => $topic->id,
                        'exam_id' => $demoExam->id,
                        'question_text' => 'Demo question ' . $i . ' for ' . $topic->topic_name,
                        'question_type' => 'multiple_choice',
                        'approved' => true,
                        'points' => 1,
                        'order_number' => $i,
                        'created_by' => $admin->id
                    ]);
                }
            }
        }

    }
}
