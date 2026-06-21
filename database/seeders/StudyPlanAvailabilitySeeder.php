<?php

namespace Database\Seeders;

use App\Models\StudyPlan;
use App\Models\StudyPlanAvailability;
use Illuminate\Database\Seeder;

class StudyPlanAvailabilitySeeder extends Seeder
{
    public function run(): void
    {
        $studyPlans = StudyPlan::where('status', 'active')->get();

        if ($studyPlans->isEmpty()) {
            $this->command->warn('No active study plans found. Skipping StudyPlanAvailabilitySeeder.');
            return;
        }

        // Sample availability schedules
        $availabilitySchedules = [
            [
                // Monday evening
                ['day_of_week' => 1, 'start_time' => '18:00', 'end_time' => '20:00'],
                // Wednesday evening
                ['day_of_week' => 3, 'start_time' => '19:00', 'end_time' => '21:00'],
                // Saturday morning
                ['day_of_week' => 6, 'start_time' => '08:00', 'end_time' => '11:00'],
            ],
            [
                // Tuesday evening
                ['day_of_week' => 2, 'start_time' => '17:00', 'end_time' => '19:00'],
                // Thursday evening
                ['day_of_week' => 4, 'start_time' => '18:30', 'end_time' => '20:30'],
                // Sunday afternoon
                ['day_of_week' => 0, 'start_time' => '14:00', 'end_time' => '17:00'],
            ],
            [
                // Monday evening
                ['day_of_week' => 1, 'start_time' => '19:00', 'end_time' => '21:00'],
                // Friday evening
                ['day_of_week' => 5, 'start_time' => '18:00', 'end_time' => '20:00'],
                // Saturday afternoon
                ['day_of_week' => 6, 'start_time' => '10:00', 'end_time' => '13:00'],
            ],
        ];

        foreach ($studyPlans as $index => $studyPlan) {
            $schedule = $availabilitySchedules[$index % count($availabilitySchedules)];

            foreach ($schedule as $availability) {
                StudyPlanAvailability::create([
                    'study_plan_id' => $studyPlan->id,
                    'day_of_week' => $availability['day_of_week'],
                    'start_time' => $availability['start_time'],
                    'end_time' => $availability['end_time'],
                ]);
            }
        }

        $this->command->info('Study plan availabilities seeded successfully.');
    }
}
