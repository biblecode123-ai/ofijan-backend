<?php

namespace Database\Seeders\Activity;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TutorAssignmentSeeder extends Seeder
{
    public function run(): void
    {
        $matchedRequests = DB::table('tutor_requests')
            ->whereIn('status', ['matched', 'assigned', 'completed'])
            ->whereNull('deleted_at')
            ->get();

        $activeTutors = DB::table('tutor_profiles')
            ->where('status', 'active')
            ->whereNull('deleted_at')
            ->get();

        if ($matchedRequests->isEmpty() || $activeTutors->isEmpty()) {
            $this->command->warn('No matched requests or active tutors. Skipping TutorAssignmentSeeder.');
            return;
        }

        $statuses = ['active', 'completed', 'cancelled'];
        $now = now();
        $rows = [];

        foreach ($matchedRequests as $index => $request) {
            $tutor = $activeTutors[$index % $activeTutors->count()];
            $status = $index < 3 ? 'active' : ($index < 6 ? 'completed' : 'cancelled');

            $rows[] = [
                'tutor_request_id' => $request->id,
                'tutor_profile_id' => $tutor->id,
                'assigned_by' => 1,
                'agreed_hourly_rate' => rand(150, 400),
                'estimated_hours' => rand(4, 20),
                'start_date' => $now->subDays(rand(1, 30))->format('Y-m-d'),
                'status' => $status,
                'notes' => 'Assignment for ' . $request->subject . ' tutoring.',
                'cancelled_at' => $status === 'cancelled' ? $now->subDays(rand(1, 5)) : null,
                'cancelled_by' => $status === 'cancelled' ? 1 : null,
                'cancellation_reason' => $status === 'cancelled' ? 'Schedule conflict.' : null,
                'created_at' => $now,
                'updated_at' => $now,
                'deleted_at' => null,
            ];
        }

        foreach (array_chunk($rows, 50) as $chunk) {
            DB::table('tutor_assignments')->insertOrIgnore($chunk);
        }

        $this->command->info('Seeded ' . count($rows) . ' tutor assignments.');
    }
}
