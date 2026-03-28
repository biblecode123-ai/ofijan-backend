<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\Topic;
use App\Models\User;

class QuestionSeeder extends Seeder
{
    public function run()
    {
        $topics = Topic::all();
        $admin = User::where('role', 'admin')->first();
        
        if ($topics->isEmpty()) {
            $this->command->warn('No topics found. Please run TopicSeeder first.');
            return;
        }

        if (!$admin) {
            $this->command->warn('No admin user found. Please run UserSeeder first.');
            return;
        }

        $questionTypes = ['multiple_choice', 'true_false', 'matching', 'essay', 'blank'];
        
        $questions = [];
        
        foreach ($topics as $topic) {
            foreach ($questionTypes as $typeIndex => $questionType) {
                for ($i = 1; $i <= 3; $i++) {
                    $questions[] = [
                        'question_text' => "Sample {$questionType} question $i for {$topic->topic_name}",
                        'question_type' => $questionType,
                        'topic_id' => $topic->id,
                        'created_by' => $admin->id,
                        'approved' => true,
                        'created_at' => now()->subDays(rand(1, 90)),
                        'updated_at' => now()->subDays(rand(1, 90)),
                    ];
                }
            }
        }

        // Create questions
        foreach ($questions as $questionData) {
            Question::create($questionData);
        }
        
        $this->command->info('Questions seeded successfully!');
    }
}
