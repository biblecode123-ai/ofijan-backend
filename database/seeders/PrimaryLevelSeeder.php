<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PrimaryLevelSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Primary Level...');

        $this->seedRegions();
        $this->seedCollegeAndCourses();

        $this->command->info('Primary Level seeded successfully.');
    }

    private function seedRegions(): void
    {
        $regions = [
            ['id' => 1,  'name' => 'Oromia',       'slug' => 'oromia',       'created_at' => now(), 'updated_at' => now()],
            ['id' => 2,  'name' => 'Amhara',        'slug' => 'amhara',       'created_at' => now(), 'updated_at' => now()],
            ['id' => 3,  'name' => 'SNNPR',         'slug' => 'snnpr',        'created_at' => now(), 'updated_at' => now()],
            ['id' => 4,  'name' => 'Tigray',        'slug' => 'tigray',       'created_at' => now(), 'updated_at' => now()],
            ['id' => 5,  'name' => 'Somali',        'slug' => 'somali',       'created_at' => now(), 'updated_at' => now()],
            ['id' => 6,  'name' => 'Benishangul-Gumuz', 'slug' => 'benishangul-gumuz', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 7,  'name' => 'Gambela',       'slug' => 'gambela',      'created_at' => now(), 'updated_at' => now()],
            ['id' => 8,  'name' => 'Harari',        'slug' => 'harari',       'created_at' => now(), 'updated_at' => now()],
            ['id' => 9,  'name' => 'Dire Dawa',     'slug' => 'dire-dawa',    'created_at' => now(), 'updated_at' => now()],
            ['id' => 10, 'name' => 'Sidama',        'slug' => 'sidama',       'created_at' => now(), 'updated_at' => now()],
            ['id' => 11, 'name' => 'Central Ethiopia Regional State', 'slug' => 'central-ethiopia', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 12, 'name' => 'South Ethiopia Regional State',   'slug' => 'south-ethiopia',   'created_at' => now(), 'updated_at' => now()],
            ['id' => 13, 'name' => 'South West Ethiopia Regional State', 'slug' => 'south-west-ethiopia', 'created_at' => now(), 'updated_at' => now()],
        ];

        DB::table('regions')->insertOrIgnore($regions);
        $this->command->info('Seeded ' . count($regions) . ' regions.');
    }

    private function seedCollegeAndCourses(): void
    {
        $college = DB::table('colleges')->insertGetId([
            'name'       => 'College of Primary Level',
            'abbreviation' => 'PRI',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $this->command->info("College: College of Primary Level (id: {$college})");

        $grades = ['Grade 6', 'Grade 7', 'Grade 8'];

        // Common subjects (region_id = null) — same across all regions
        $commonSubjects = [
            ['name' => 'English',                        'code' => 'ENG'],
            ['name' => 'Amharic',                        'code' => 'AMH'],
            ['name' => 'Mathematics',                    'code' => 'MATH'],
            ['name' => 'General Science',                'code' => 'GSCI'],
            ['name' => 'Social Studies',                 'code' => 'SOST'],
            ['name' => 'Citizenship Education',          'code' => 'CITE'],
            ['name' => 'Career and Technical Education', 'code' => 'CTE'],
            ['name' => 'Performing and Visual Arts',     'code' => 'PVA'],
            ['name' => 'Health and Physical Education',  'code' => 'HPE'],
        ];

        // Region-specific Mother Tongue courses
        $motherTongues = [
            ['region_id' => 1,  'name' => 'Afaan Oromoo',        'code' => 'AFOO'],
            ['region_id' => 2,  'name' => 'Amharic',             'code' => 'AMHT'],
            ['region_id' => 3,  'name' => 'Wolaytta',            'code' => 'WLTT'],
            ['region_id' => 4,  'name' => 'Tigrinya',            'code' => 'TGRN'],
            ['region_id' => 5,  'name' => 'Somali',              'code' => 'SOMA'],
            ['region_id' => 6,  'name' => 'Benshangul',          'code' => 'BNSH'],
            ['region_id' => 7,  'name' => 'Nuer',                'code' => 'NUER'],
            ['region_id' => 8,  'name' => 'Harari',              'code' => 'HARI'],
            ['region_id' => 9,  'name' => 'Somali',              'code' => 'SOMD'],
            ['region_id' => 10, 'name' => 'Sidama',              'code' => 'SIDA'],
            ['region_id' => 11, 'name' => 'Xamtanga',            'code' => 'XAMT'],
            ['region_id' => 12, 'name' => 'Wolaytta',            'code' => 'WLAS'],
            ['region_id' => 13, 'name' => 'Me'en',               'code' => 'MEEN'],
        ];

        foreach ($grades as $gi => $grade) {
            $dept = DB::table('departments')->insertGetId([
                'name'       => $grade,
                'college_id' => $college,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $this->command->info("  Department: {$grade} (id: {$dept})");

            $courseCount = 0;

            // Insert common subjects (region_id = null)
            foreach ($commonSubjects as $i => $subject) {
                $slug = strtolower(str_replace([' ', '(', ')'], ['-', '', ''], $subject['name']))
                     . '-' . strtolower(str_replace(' ', '', $grade));

                $courseId = DB::table('courses')->insertGetId([
                    'name'        => $subject['name'],
                    'code'        => $subject['code'] . ($gi + 1),
                    'slug'        => $slug,
                    'description' => $subject['name'] . ' for ' . $grade,
                    'credit_hours'=> 1,
                    'region_id'   => null,
                    'created_at'  => now(),
                    'updated_at'  => now(),
                ]);

                DB::table('course_department')->insert([
                    'course_id'     => $courseId,
                    'department_id' => $dept,
                    'created_at'    => now(),
                    'updated_at'    => now(),
                ]);
                $courseCount++;
            }

            // Insert region-specific Mother Tongue courses
            foreach ($motherTongues as $mt) {
                $slug = strtolower(str_replace([' ', '(', ')'], ['-', '', ''], $mt['name']))
                     . '-' . strtolower(str_replace(' ', '', $grade));

                $courseId = DB::table('courses')->insertGetId([
                    'name'        => 'Mother Tongue (' . $mt['name'] . ')',
                    'code'        => $mt['code'] . ($gi + 1),
                    'slug'        => $slug,
                    'description' => $mt['name'] . ' Mother Tongue for ' . $grade,
                    'credit_hours'=> 1,
                    'region_id'   => $mt['region_id'],
                    'created_at'  => now(),
                    'updated_at'  => now(),
                ]);

                DB::table('course_department')->insert([
                    'course_id'     => $courseId,
                    'department_id' => $dept,
                    'created_at'    => now(),
                    'updated_at'    => now(),
                ]);
                $courseCount++;
            }

            $this->command->info("    -> {$courseCount} courses created");
        }
    }
}
