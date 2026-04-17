<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\Topic;
use App\Models\User;
use App\Models\Exam;

class QuestionSeeder extends Seeder
{
    public function run()
    {
        $topics = Topic::all();
        $exams = Exam::all();
        $admin = User::where('role', 'admin')->first();
        
        if ($topics->isEmpty()) {
            $this->command->warn('No topics found. Please run TopicSeeder first.');
            return;
        }

        if ($exams->isEmpty()) {
            $this->command->warn('No exams found. Please run ExamSeeder first.');
            return;
        }

        if (!$admin) {
            $this->command->warn('No admin user found. Please run UserSeeder first.');
            return;
        }

        $questionTypes = ['multiple_choice', 'true_false', 'matching', 'essay', 'blank'];
        
        $this->command->info('Seeding questions for ' . $exams->count() . ' exams...');

        foreach ($exams as $exam) {
            foreach ($topics->random(min(3, $topics->count())) as $topic) {
                foreach ($questionTypes as $typeIndex => $questionType) {
                    for ($i = 1; $i <= 2; $i++) {
                        $question = Question::create([
                            'question_text' => "Sample {$questionType} question $i for {$topic->topic_name} in {$exam->exam_title}",
                            'question_type' => $questionType,
                            'topic_id' => $topic->id,
                            'points' => 1,
                            'created_by' => $admin->id,
                            'approved' => true,
                        ]);

                        $question->exams()->attach($exam->id, [
                            'order_number' => $i + ($typeIndex * 2),
                            'points' => 1
                        ]);
                    }
                }
            }
        }
        
        $this->command->info('Questions seeded successfully!');
    }
}
