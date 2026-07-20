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
            'name'         => 'College of Primary Level',
            'abbreviation' => 'PRI',
            'created_at'   => now(),
            'updated_at'   => now(),
        ]);
        $this->command->info("College: College of Primary Level (id: {$college})");

        // [subject_code, display_name, region_id]
        // region_id = 1 for Afaan Oromoo (Mother Tongue), null for common subjects
        $grade6 = [
            ['afaan_oromoo',      'Afaan Oromoo',                                  1],
            ['amharic',           'Afaan Amaaraa',                                 null],
            ['english',           'English',                                        null],
            ['mathematics',       'Herrega',                                        null],
            ['environmental_science', 'Saayinsii Naannoo',                          null],
            ['social_studies',    "Qo'annoo Hawaasaa",                              null],
            ['civics',            'Barnoota Lammummaa fi Naamusa',                  null],
            ['pe',                'Barnoota Qaamaa',                                null],
            ['arts',              'Og-Aartiiwwan',                                  null],
            ['ict',               'Teknooloojii Odeeffannoo fi Qunnamtii',          null],
        ];

        $grade7 = [
            ['afaan_oromoo',      'Afaan Oromoo',                                  1],
            ['amharic',           'Afaan Amaaraa',                                 null],
            ['english',           'English',                                        null],
            ['mathematics',       'Herrega',                                        null],
            ['general_science',   'Saayinsii Waliigalaa',                           null],
            ['social_studies',    'Barnoota Hawaasaa',                              null],
            ['civics',            'Barnoota Lammummaa',                             null],
            ['cte',               'Barnoota Ogummaa fi Teekinikaa',                 null],
            ['ict',               'Teknooloojii Odeeffannoo',                       null],
            ['arts',              'Og-Aartiiwwan',                                  null],
            ['pe',                'Barnoota Fayyaa fi Jabeenya Qaamaa',             null],
        ];

        $grade8 = [
            ['afaan_oromoo',      'Afaan Oromoo',                                  1],
            ['amharic',           'Afaan Amaaraa',                                 null],
            ['english',           'English',                                        null],
            ['mathematics',       'Herrega',                                        null],
            ['general_science',   'Saayinsii Waliigalaa',                           null],
            ['social_studies',    'Barnoota Hawaasaa',                              null],
            ['civics',            'Barnoota Lammummaa',                             null],
            ['cte',               'Barnoota Ogummaa fi Teekinikaa',                 null],
            ['ict',               'Teknooloojii Odeeffannoo',                       null],
            ['arts',              'Og-Aartiiwwan',                                  null],
            ['pe',                'Barnoota Fayyaa fi Jabeenya Qaamaa',             null],
        ];

        $grades = [
            ['name' => 'Grade 6', 'courses' => $grade6],
            ['name' => 'Grade 7', 'courses' => $grade7],
            ['name' => 'Grade 8', 'courses' => $grade8],
        ];

        foreach ($grades as $gi => $grade) {
            $dept = DB::table('departments')->insertGetId([
                'name'       => $grade['name'],
                'college_id' => $college,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $this->command->info("  Department: {$grade['name']} (id: {$dept})");

            foreach ($grade['courses'] as $course) {
                [$subjectCode, $displayName, $regionId] = $course;

                $slug = strtolower(str_replace([' ', '(', ')'], ['-', '', ''], $displayName))
                     . '-' . strtolower(str_replace(' ', '', $grade['name']));

                $courseId = DB::table('courses')->insertGetId([
                    'name'        => $displayName,
                    'code'        => strtoupper($subjectCode) . ($gi + 1),
                    'slug'        => $slug,
                    'description' => $displayName . ' for ' . $grade['name'],
                    'credit_hours'=> 1,
                    'region_id'   => $regionId,
                    'created_at'  => now(),
                    'updated_at'  => now(),
                ]);

                DB::table('course_department')->insert([
                    'course_id'     => $courseId,
                    'department_id' => $dept,
                    'created_at'    => now(),
                    'updated_at'    => now(),
                ]);
            }
            $this->command->info("    -> " . count($grade['courses']) . " courses created");
        }
    }
}
