<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\StudentScholarshipPreference;
use App\Models\ScholarshipType;
use App\Models\User;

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
        $students = User::where('role', 'student')->get();
        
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
        
        foreach ($students as $student) {
            $randomTypes = $scholarshipTypes->random(min(2, $scholarshipTypes->count()));
            foreach ($randomTypes as $type) {
                $preferences[] = [
                    'student_id' => $student->id,
                    'scholarship_type_id' => $type->id,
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
