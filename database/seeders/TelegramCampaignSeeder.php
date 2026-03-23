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
            for ($i = 0; $i < 5; $i++) {
                $type = ['announcement', 'promotional', 'reminder', 'notification', 'survey'][rand(0, 4)];
                $audience = ['all', 'students', 'teachers', 'admins'][rand(0, 3)];
                
                $campaigns[] = [
                    'campaign_name' => "Campaign " . ($i + 1) . " for " . $creator->name,
                    'campaign_type' => $type,
                    'target_audience' => $audience,
                    'message_content' => $this->getCampaignMessage($type),
                    'is_active' => (bool)rand(0, 1),
                    'created_by' => $creator->id,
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
