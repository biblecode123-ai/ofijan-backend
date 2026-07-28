<?php

namespace Database\Seeders\Activity;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TutorSessionSeeder extends Seeder
{
    public function run(): void
    {
        $assignments = DB::table('tutor_assignments')
            ->whereIn('status', ['active', 'completed'])
            ->whereNull('deleted_at')
            ->get();

        if ($assignments->isEmpty()) {
            $this->command->warn('No active/completed assignments. Skipping TutorSessionSeeder.');
            return;
        }

        $modes = ['online', 'physical'];
        $statuses = ['scheduled', 'ongoing', 'completed', 'cancelled'];
        $locations = ['Online', 'Bole, Addis Ababa', 'Merkato, Addis Ababa', 'CMC, Addis Ababa', 'Piassa, Addis Ababa'];
        $now = now();
        $rows = [];

        foreach ($assignments as $assignment) {
            $sessionCount = rand(1, 3);

            for ($i = 0; $i < $sessionCount; $i++) {
                $status = $assignment->status === 'completed' ? 'completed' : $statuses[array_rand($statuses)];
                $scheduledAt = $now->subDays(rand(1, 14))->addHours(rand(1, 12));
                $duration = collect([30, 60, 90, 120])->random();

                $rows[] = [
                    'tutor_assignment_id' => $assignment->id,
                    'tutor_profile_id' => $assignment->tutor_profile_id,
                    'user_id' => null,
                    'scheduled_at' => $scheduledAt->format('Y-m-d H:i:s'),
                    'started_at' => in_array($status, ['ongoing', 'completed']) ? $scheduledAt->format('Y-m-d H:i:s') : null,
                    'ended_at' => $status === 'completed' ? $scheduledAt->addMinutes($duration)->format('Y-m-d H:i:s') : null,
                    'duration_minutes' => $status === 'completed' ? $duration : null,
                    'mode' => $modes[array_rand($modes)],
                    'location' => $status !== 'scheduled' ? $locations[array_rand($locations)] : null,
                    'status' => $status,
                    'notes' => $status === 'completed' ? 'Session went well.' : null,
                    'cancellation_reason' => $status === 'cancelled' ? 'Student unavailable.' : null,
                    'created_at' => $now,
                    'updated_at' => $now,
                    'deleted_at' => null,
                ];
            }
        }

        foreach (array_chunk($rows, 100) as $chunk) {
            DB::table('tutor_sessions')->insertOrIgnore($chunk);
        }

        $this->command->info('Seeded ' . count($rows) . ' tutor sessions.');
    }
}
