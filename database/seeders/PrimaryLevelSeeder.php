<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PrimaryLevelSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Primary Level College & Departments...');

        $college = DB::table('colleges')->insertGetId([
            'name' => 'College of Primary Level',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $this->command->info("College: College of Primary Level (id: {$college})");

        $grades = ['Grade 6', 'Grade 7', 'Grade 8'];
        $subjects = [
            'Mother Tongue',
            'English',
            'Amharic',
            'Mathematics',
            'General Science',
            'Social Studies',
            'Citizenship Education',
            'Career and Technical Education',
            'Performing and Visual Arts',
            'Health and Physical Education',
        ];

        foreach ($grades as $gi => $grade) {
            $dept = DB::table('departments')->insertGetId([
                'name' => $grade,
                'college_id' => $college,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $this->command->info("  Department: {$grade} (id: {$dept})");

            foreach ($subjects as $i => $subject) {
                $code = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $subject), 0, 4));
                $slug = strtolower(str_replace([' ', '(', ')'], ['-', '', ''], $subject)) . '-' . strtolower(str_replace(' ', '', $grade));

                $courseId = DB::table('courses')->insertGetId([
                    'name' => $subject,
                    'code' => $code . ($gi + 1) . ($i + 1),
                    'slug' => $slug,
                    'description' => $subject . ' for ' . $grade,
                    'credit_hours' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                DB::table('course_department')->insert([
                    'course_id' => $courseId,
                    'department_id' => $dept,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
            $this->command->info("    -> " . count($subjects) . " courses created");
        }

        $this->command->info('Primary Level seeded successfully.');
    }
}
