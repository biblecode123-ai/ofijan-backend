<?php

namespace Database\Seeders;

use App\Models\Exam;
use App\Models\Question;
use App\Models\Topic;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TopicSeeder extends Seeder
{
    public function run()
    {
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

        $demoExam = Exam::firstOrCreate(
            ['exam_title' => 'General Demo Exam'],
            [
                'category_id' => 1,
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

            if ($topic->questions()->count() === 0) {
                for ($i = 1; $i <= 5; $i++) {
                    $question = Question::create([
                        'topic_id' => $topic->id,
                        'question_text' => 'Demo question '.$i.' for '.$topic->topic_name,
                        'question_type' => 'multiple_choice',
                        'approved' => true,
                        'points' => 1,
                        'created_by' => $admin->id,
                    ]);

                    $question->exams()->attach($demoExam->id, [
                        'order_number' => $i,
                        'points' => 1
                    ]);
                }
            }
        }

        $this->command->info('Topics seeded successfully!');
    }
}
