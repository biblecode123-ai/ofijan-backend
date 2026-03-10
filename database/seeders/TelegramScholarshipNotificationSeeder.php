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

        $notifications = [];
        foreach ($students as $student) {
            $randomScholarships = $scholarships->random(min(3, $scholarships->count()));
            foreach ($randomScholarships as $scholarship) {
                $notifications[] = [
                    'scholarship_id' => $scholarship->id,
                    'student_id' => $student->id,
                    'sent_at' => rand(0, 1) == 1 ? now()->subDays(rand(1, 15)) : null,
                ];
            }
        }
        
        foreach (array_chunk($notifications, 100) as $chunk) {
            TelegramScholarshipNotification::insert($chunk);
        }
    }
}
