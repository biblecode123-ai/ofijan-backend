<?php

namespace Database\Seeders\Activity;

use App\Models\TutorProfile;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TutorProfileSeeder extends Seeder
{
    public function run(): void
    {
        $students = User::whereHas('role', fn ($q) => $q->where('slug', 'student'))
            ->whereNull('deleted_at')
            ->take(20)
            ->get();

        if ($students->isEmpty()) {
            $this->command->warn('No students found. Skipping TutorProfileSeeder.');
            return;
        }

        $bios = [
            'Experienced math tutor with 5 years of teaching experience. I love helping students understand complex concepts.',
            'Science enthusiast specializing in physics and chemistry. Patient and dedicated to student success.',
            'English literature graduate. Helps students improve writing and comprehension skills.',
            'History buff passionate about making the past come alive for students.',
            'Computer science expert helping students master programming and digital skills.',
            'Dedicated biology tutor with a passion for life sciences and exam preparation.',
            'Professional accounting tutor with industry experience. Makes numbers simple.',
            'Geography and environmental science tutor. Brings the world to the classroom.',
            'Economics graduate specializing in micro and macroeconomics for all levels.',
            'Civil engineering tutor. Structural analysis and construction management expert.',
        ];

        $genders = ['male', 'female'];
        $universities = [
            'Addis Ababa University', 'Bahir Dar University', 'Jimma University',
            'Hawassa University', 'Mekelle University', 'Arba Minch University',
        ];
        $educationLevels = ['bachelor', 'master', 'diploma'];
        $fieldsOfStudy = [
            'Mathematics', 'Physics', 'Computer Science', 'Biology', 'Chemistry',
            'English Literature', 'History', 'Economics', 'Accounting', 'Civil Engineering',
        ];
        $teachingModes = ['online', 'physical', 'both'];
        $cities = ['Addis Ababa', 'Bahir Dar', 'Hawassa', 'Jimma', 'Mekelle', 'Dire Dawa'];
        $areas = ['Bole', 'Merkato', 'Piassa', 'Kazanchis', 'CMC', 'Entoto'];

        $now = now();

        foreach ($students as $index => $student) {
            $gender = $genders[$index % 2];
            $city = $cities[array_rand($cities)];

            $data = [
                'student_id' => $student->id,
                'bio' => $bios[$index % count($bios)],
                'status' => $index < 8 ? 'active' : 'inactive',
                'phone' => '+2519' . str_pad(mt_rand(10000000, 99999999), 8, '0', STR_PAD_LEFT),
                'date_of_birth' => now()->subYears(rand(20, 35))->format('Y-m-d'),
                'gender' => $gender,
                'university' => $universities[array_rand($universities)],
                'education_level' => $educationLevels[array_rand($educationLevels)],
                'field_of_study' => $fieldsOfStudy[$index % count($fieldsOfStudy)],
                'graduation_year' => now()->subYears(rand(0, 5))->year,
                'teaching_mode' => $teachingModes[array_rand($teachingModes)],
                'country' => 'Ethiopia',
                'region' => 'Addis Ababa',
                'city' => $city,
                'area' => $areas[array_rand($areas)],
                'hourly_rate' => round(rand(150, 500) / 10) * 10,
                'currency' => 'ETB',
                'min_session_duration_minutes' => collect([30, 60, 90])->random(),
                'average_rating' => 0,
                'total_reviews' => 0,
                'total_sessions' => 0,
                'years_experience' => rand(0, 8),
                'created_at' => $now,
                'updated_at' => $now,
                'deleted_at' => null,
            ];

            if (rand(1, 3) === 1) {
                $data['gps_latitude'] = 9.0 + (rand(-50, 50) / 1000);
                $data['gps_longitude'] = 38.7 + (rand(-50, 50) / 1000);
                $data['travel_radius_km'] = rand(3, 15);
            }

            TutorProfile::updateOrCreate(
                ['student_id' => $student->id],
                $data
            );
        }

        $this->command->info('Seeded ' . $students->count() . ' tutor profiles with marketplace fields.');
    }
}
