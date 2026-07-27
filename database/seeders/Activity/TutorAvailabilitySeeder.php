<?php

namespace Database\Seeders\Activity;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TutorAvailabilitySeeder extends Seeder
{
    public function run(): void
    {
        $activeTutors = DB::table('tutor_profiles')
            ->where('status', 'active')
            ->whereNull('deleted_at')
            ->get();

        if ($activeTutors->isEmpty()) {
            $this->command->warn('No active tutor profiles found. Skipping TutorAvailabilitySeeder.');
            return;
        }

        $days = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'];
        $now = now();
        $rows = [];

        foreach ($activeTutors as $tutor) {
            $availableDays = array_slice($days, 0, rand(3, 6));

            foreach ($availableDays as $day) {
                $startHour = rand(8, 15);
                $rows[] = [
                    'tutor_profile_id' => $tutor->id,
                    'day' => $day,
                    'start_time' => sprintf('%02d:00:00', $startHour),
                    'end_time' => sprintf('%02d:00:00', min($startHour + rand(2, 4), 20)),
                    'is_active' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
        }

        foreach (array_chunk($rows, 100) as $chunk) {
            DB::table('tutor_availability')->insertOrIgnore($chunk);
        }

        $this->command->info('Seeded ' . count($rows) . ' tutor availability records.');
    }
}
