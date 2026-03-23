<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TelegramScholarshipNotification;
use App\Models\Scholarship;
use App\Models\ScholarshipType;
use App\Models\User;

class TelegramScholarshipNotificationSeeder extends Seeder
{
    public function run()
    {
        $students = User::where('role', 'student')->get();
        $scholarships = Scholarship::all();
        
        if ($students->isEmpty()) {
            $this->command->warn('No student users found. Please run UserSeeder first.');
            return;
        }

        if ($scholarships->isEmpty()) {
            $this->command->warn('No scholarships found. Please run ScholarshipSeeder first.');
            return;
        }

        $creators = User::where('role', 'admin')->get();
        $notifications = [];
        
        foreach ($scholarships as $scholarship) {
            $type = ['new_scholarship', 'deadline_reminder', 'deadline_alert'][rand(0, 2)];
            $status = ['pending', 'sent', 'failed'][rand(0, 2)];
            
            $notifications[] = [
                'scholarship_id' => $scholarship->id,
                'scholarship_type_id' => $scholarship->scholarship_type_id,
                'notification_type' => $type,
                'message_template' => "Notification for scholarship: {$scholarship->title}",
                'target_audience' => 'all',
                'priority' => ['low', 'normal', 'high'][rand(0, 2)],
                'status' => $status,
                'sent_by' => $creators->random()->id,
                'sent_at' => $status === 'sent' ? now()->subHours(rand(1, 48)) : null,
                'created_at' => now()->subDays(rand(1, 10)),
                'updated_at' => now()->subDays(rand(1, 10)),
            ];
        }

        foreach (array_chunk($notifications, 50) as $chunk) {
            TelegramScholarshipNotification::insert($chunk);
        }
    }
}
