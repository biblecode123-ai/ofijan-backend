<?php

namespace Database\Seeders;

use App\Models\ScholarshipType;
use App\Models\StudentScholarshipPreference;
use App\Models\User;
use Illuminate\Database\Seeder;

class StudentScholarshipPreferenceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Get students
        $students = User::whereHas('role', fn ($q) => $q->where('slug', 'student'))->get();

        if ($students->isEmpty()) {
            $this->command->warn('No student users found. Please run UserSeeder first.');

            return;
        }

        // Get scholarship types
        $scholarshipTypes = ScholarshipType::all();

        if ($scholarshipTypes->isEmpty()) {
            $this->command->warn('No scholarship types found. Please run ScholarshipTypeSeeder first.');

            return;
        }

        $preferences = [];

        $educationLevels = ['high_school', 'undergraduate', 'graduate', 'postgraduate', 'phd'];
        $deadlineRanges = ['immediate', '1_month', '3_months', '6_months', '1_year', 'flexible'];
        $locations = ['Ethiopia', 'USA', 'Germany', 'Canada', 'UK', 'China', 'Kenya'];
        $studyFields = ['Engineering', 'Medicine', 'Computer Science', 'Business', 'Arts', 'Social Sciences'];

        foreach ($students as $student) {
            $randomTypes = $scholarshipTypes->random(min(2, $scholarshipTypes->count()));
            foreach ($randomTypes as $type) {
                $preferences[] = [
                    'student_id' => $student->id,
                    'scholarship_type_id' => $type->id,
                    'preferred_amount_min' => rand(1000, 10000),
                    'preferred_amount_max' => rand(10001, 50000),
                    'preferred_currency' => (rand(0, 1) === 1 ? 'USD' : 'ETB'),
                    'preferred_deadline_range' => $deadlineRanges[array_rand($deadlineRanges)],
                    'preferred_location' => $locations[array_rand($locations)],
                    'preferred_study_field' => $studyFields[array_rand($studyFields)],
                    'preferred_education_level' => $educationLevels[array_rand($educationLevels)],
                    'application_reminder_enabled' => true,
                    'deadline_alert_enabled' => true,
                    'new_scholarship_alert_enabled' => true,
                    'auto_apply_enabled' => (rand(0, 1) === 1),
                    'created_at' => now()->subDays(rand(1, 30)),
                    'updated_at' => now()->subDays(rand(1, 30)),
                ];
            }
        }

        // Insert preferences in batches
        foreach (array_chunk($preferences, 100) as $chunk) {
            StudentScholarshipPreference::insert($chunk);
        }
    }
}
