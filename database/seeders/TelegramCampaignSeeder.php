<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TelegramCampaign;
use App\Models\Topic;
use App\Models\User;
use App\Models\ExamCategory;

class TelegramCampaignSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Get admin users for campaign creators
        $creators = User::where('role', 'admin')->get();
        
        if ($creators->isEmpty()) {
            $this->command->warn('No admin users found. Please run UserSeeder first.');
            return;
        }

        $categories = ExamCategory::all();
        
        if ($categories->isEmpty()) {
            $this->command->warn('No exam categories found. Please run ExamCategorySeeder first.');
            return;
        }

        $topics = Topic::all();
        $campaigns = [];
        
        foreach ($creators as $creator) {
            $randomCategories = $categories->random(min(3, $categories->count()));
            foreach ($randomCategories as $category) {
                $topicId = null;
                if ($topics->isNotEmpty() && rand(0, 1) == 1) {
                    $randomTopic = $topics->random();
                    $topicId = $randomTopic->id;
                }
                $campaigns[] = [
                    'admin_id' => $creator->id,
                    'category_id' => $category->id,
                    'topic_id' => $topicId,
                    'number_of_questions' => rand(5, 20),
                    'message_text' => "Daily quiz for {$category->name}! Test your knowledge.",
                    'created_at' => now()->subDays(rand(1, 60)),
                    'updated_at' => now()->subDays(rand(1, 60)),
                ];
            }
        }

        // Insert campaigns in batches
        foreach (array_chunk($campaigns, 50) as $chunk) {
            TelegramCampaign::insert($chunk);
        }
    }

    private function getCampaignMessage($type)
    {
        $messages = [
            'announcement' => '📢 Important Announcement: We have exciting news to share with our community!',
            'promotion' => '🎉 Special Offer: Limited time promotion available for selected users!',
            'scholarship_alert' => '🎓 New Scholarship Alert: Check out these amazing scholarship opportunities!',
            'exam_reminder' => '📚 Exam Reminder: Your upcoming exam schedule and preparation tips.',
            'system_update' => '🔧 System Update: Important updates and maintenance notifications.',
        ];

        return $messages[$type] ?? '📢 General announcement from our platform.';
    }
}
