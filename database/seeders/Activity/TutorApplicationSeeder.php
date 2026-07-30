<?php

namespace Database\Seeders\Activity;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TutorApplicationSeeder extends Seeder
{
    public function run(): void
    {
        $tutorProfiles = DB::table('tutor_profiles')->whereNull('deleted_at')->get();

        if ($tutorProfiles->isEmpty()) {
            $this->command->warn('No tutor profiles found. Skipping TutorApplicationSeeder.');
            return;
        }

        $subjects = [
            ['Mathematics', 'Algebra', 'Calculus'],
            ['Physics', 'Chemistry'],
            ['English', 'Literature'],
            ['History', 'Civics'],
            ['Computer Science', 'Programming'],
            ['Biology', 'Environmental Science'],
            ['Accounting', 'Economics'],
            ['Geography'],
            ['Economics', 'Management'],
            ['Civil Engineering', 'Surveying'],
        ];

        $gradeLevels = [
            ['6', '7', '8'],
            ['9', '10'],
            ['11', '12'],
            ['6', '7', '8', '9', '10'],
            ['9', '10', '11', '12'],
        ];

        $days = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'];
        $now = now();

        $rows = [];

        foreach ($tutorProfiles as $index => $profile) {
            $user = DB::table('users')->where('id', $profile->student_id)->first();
            if (!$user) continue;

            $subjectIndex = $index % count($subjects);
            $status = $index < 8 ? 'approved' : ($index < 15 ? 'pending' : 'rejected');

            $availability = [];
            $availableDays = array_slice($days, 0, rand(2, 5));
            foreach ($availableDays as $day) {
                $startHour = rand(8, 14);
                $availability[] = [
                    'day' => $day,
                    'start_time' => sprintf('%02d:00:00', $startHour),
                    'end_time' => sprintf('%02d:00:00', $startHour + rand(2, 4)),
                ];
            }

            $rows[] = [
                'user_id' => $profile->student_id,
                'status' => $status,
                'full_name' => $user->name,
                'phone' => $profile->phone ?? '+2519' . str_pad(mt_rand(10000000, 99999999), 8, '0', STR_PAD_LEFT),
                'email' => $user->email,
                'gender' => $profile->gender,
                'date_of_birth' => $profile->date_of_birth,
                'university' => $profile->university,
                'education_level' => $profile->education_level,
                'field_of_study' => $profile->field_of_study,
                'graduation_year' => $profile->graduation_year,
                'subjects' => json_encode($subjects[$subjectIndex]),
                'grade_levels' => json_encode($gradeLevels[$index % count($gradeLevels)]),
                'teaching_mode' => $profile->teaching_mode,
                'gps_latitude' => $profile->gps_latitude,
                'gps_longitude' => $profile->gps_longitude,
                'country' => $profile->country,
                'region' => $profile->region,
                'city' => $profile->city,
                'area' => $profile->area,
                'travel_radius_km' => $profile->travel_radius_km,
                'availability' => json_encode($availability),
                'hourly_rate' => $profile->hourly_rate,
                'currency' => $profile->currency,
                'min_session_duration_minutes' => $profile->min_session_duration_minutes,
                'admin_notes' => $status === 'approved' ? 'Approved after review.' : ($status === 'rejected' ? 'Does not meet requirements.' : null),
                'reviewed_by' => $status !== 'pending' ? 1 : null,
                'reviewed_at' => $status !== 'pending' ? $now : null,
                'created_at' => $now,
                'updated_at' => $now,
                'deleted_at' => null,
            ];
        }

        foreach (array_chunk($rows, 50) as $chunk) {
            DB::table('tutor_applications')->insertOrIgnore($chunk);
        }

        $approved = collect($rows)->where('status', 'approved')->count();
        $this->command->info("Seeded " . count($rows) . " tutor applications ({$approved} approved).");
    }
}
