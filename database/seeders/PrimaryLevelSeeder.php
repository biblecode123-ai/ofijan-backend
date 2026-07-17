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

        // ===== Grade 12 College =====
        $g12College = DB::table('colleges')->insertGetId([
            'name' => 'Grade 12 College',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $this->command->info("College: Grade 12 College (id: {$g12College})");

        $grade12Streams = [
            'Natural Science Stream' => [
                ['name' => 'English', 'code' => 'G12-NS-ENG'],
                ['name' => 'Mathematics (Natural Science stream focus)', 'code' => 'G12-NS-MATH'],
                ['name' => 'Physics', 'code' => 'G12-NS-PHY'],
                ['name' => 'Chemistry', 'code' => 'G12-NS-CHEM'],
                ['name' => 'Biology', 'code' => 'G12-NS-BIO'],
                ['name' => 'General Scholastic Aptitude Test (SAT)', 'code' => 'G12-NS-SAT'],
            ],
            'Social Science Stream' => [
                ['name' => 'English', 'code' => 'G12-SS-ENG'],
                ['name' => 'Mathematics (Social Science stream focus)', 'code' => 'G12-SS-MATH'],
                ['name' => 'Geography', 'code' => 'G12-SS-GEO'],
                ['name' => 'History', 'code' => 'G12-SS-HIST'],
                ['name' => 'Economics', 'code' => 'G12-SS-ECON'],
                ['name' => 'General Scholastic Aptitude Test (SAT)', 'code' => 'G12-SS-SAT'],
            ],
        ];

        foreach ($grade12Streams as $streamName => $courses) {
            $dept = DB::table('departments')->insertGetId([
                'name' => $streamName,
                'college_id' => $g12College,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $this->command->info("  Department: {$streamName} (id: {$dept})");

            foreach ($courses as $course) {
                $slug = strtolower(str_replace([' ', '(', ')', '/'], ['-', '', '', ''], $course['name'])) . '-grade12';

                $courseId = DB::table('courses')->insertGetId([
                    'name' => $course['name'],
                    'code' => $course['code'],
                    'slug' => $slug,
                    'description' => $course['name'] . ' for Grade 12',
                    'credit_hours' => 4,
                    'is_active' => true,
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
            $this->command->info("    -> " . count($courses) . " courses created");
        }

        $this->command->info('Grade 12 College seeded successfully.');
        $this->command->info('Primary Level seeded successfully.');
    }
}
