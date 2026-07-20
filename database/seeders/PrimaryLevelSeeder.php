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

        // Shared departments (Grade 6, 7, 8)
        $departments = [];
        foreach (['Grade 6', 'Grade 7', 'Grade 8'] as $gradeName) {
            $departments[$gradeName] = DB::table('departments')->insertGetId([
                'name'       => $gradeName,
                'college_id' => $college,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $this->command->info("  Department: {$gradeName} (id: {$departments[$gradeName]})");
        }

        // All regional course data
        $regionalData = $this->getOromiaCourses()
            + $this->getAmharaCourses();

        foreach ($regionalData as $regionId => $regionGrades) {
            $regionName = DB::table('regions')->where('id', $regionId)->value('name');
            $this->command->info("  Seeding {$regionName} courses...");

            foreach ($regionGrades as $gradeIndex => $gradeCourses) {
                $gradeName = ['Grade 6', 'Grade 7', 'Grade 8'][$gradeIndex];
                $deptId = $departments[$gradeName];

                foreach ($gradeCourses as $course) {
                    [$subjectCode, $displayName] = $course;

                    $slug = strtolower(str_replace([' ', '(', ')'], ['-', '', ''], $displayName))
                         . '-' . strtolower(str_replace(' ', '', $gradeName));

                    $courseId = DB::table('courses')->insertGetId([
                        'name'        => $displayName,
                        'code'        => strtoupper($subjectCode) . ($gradeIndex + 1),
                        'slug'        => $slug,
                        'description' => $displayName . ' for ' . $gradeName,
                        'credit_hours'=> 1,
                        'region_id'   => $regionId,
                        'created_at'  => now(),
                        'updated_at'  => now(),
                    ]);

                    DB::table('course_department')->insert([
                        'course_id'     => $courseId,
                        'department_id' => $deptId,
                        'created_at'    => now(),
                        'updated_at'    => now(),
                    ]);
                }
                $this->command->info("    -> {$gradeName}: " . count($gradeCourses) . " courses");
            }
        }
    }

    private function getOromiaCourses(): array
    {
        $regionId = 1;

        $grade6 = [
            ['afaan_oromoo',      'Afaan Oromoo'],
            ['amharic',           'Afaan Amaaraa'],
            ['english',           'English'],
            ['mathematics',       'Herrega'],
            ['environmental_science', 'Saayinsii Naannoo'],
            ['social_studies',    "Qo'annoo Hawaasaa"],
            ['civics',            'Barnoota Lammummaa fi Naamusa'],
            ['pe',                'Barnoota Qaamaa'],
            ['arts',              'Og-Aartiiwwan'],
            ['ict',               'Teknooloojii Odeeffannoo fi Qunnamtii'],
        ];

        $grade7 = [
            ['afaan_oromoo',      'Afaan Oromoo'],
            ['amharic',           'Afaan Amaaraa'],
            ['english',           'English'],
            ['mathematics',       'Herrega'],
            ['general_science',   'Saayinsii Waliigalaa'],
            ['social_studies',    'Barnoota Hawaasaa'],
            ['civics',            'Barnoota Lammummaa'],
            ['cte',               'Barnoota Ogummaa fi Teekinikaa'],
            ['ict',               'Teknooloojii Odeeffannoo'],
            ['arts',              'Og-Aartiiwwan'],
            ['pe',                'Barnoota Fayyaa fi Jabeenya Qaamaa'],
        ];

        $grade8 = [
            ['afaan_oromoo',      'Afaan Oromoo'],
            ['amharic',           'Afaan Amaaraa'],
            ['english',           'English'],
            ['mathematics',       'Herrega'],
            ['general_science',   'Saayinsii Waliigalaa'],
            ['social_studies',    'Barnoota Hawaasaa'],
            ['civics',            'Barnoota Lammummaa'],
            ['cte',               'Barnoota Ogummaa fi Teekinikaa'],
            ['ict',               'Teknooloojii Odeeffannoo'],
            ['arts',              'Og-Aartiiwwan'],
            ['pe',                'Barnoota Fayyaa fi Jabeenya Qaamaa'],
        ];

        return [$regionId => [$grade6, $grade7, $grade8]];
    }

    private function getAmharaCourses(): array
    {
        $regionId = 2;

        $grade6 = [
            ['amharic',           'አማርኛ'],
            ['english',           'English'],
            ['mathematics',       'ሂሳብ'],
            ['environmental_science', 'አካባቢ ሳይንስ'],
            ['social_studies',    'ማህበራዊ ጥናት'],
            ['civics',            'የዜግነት እና ሥነ ምግባር ትምህርት'],
            ['pe',                'የጤናና አካል ማሰልጠኛ'],
            ['arts',              'የኪነ-ጥበብ ትምህርት'],
        ];

        $grade7 = [
            ['amharic',           'አማርኛ'],
            ['english',           'English'],
            ['mathematics',       'ሂሳብ'],
            ['general_science',   'አጠቃላይ ሳይንስ'],
            ['social_studies',    'ማህበራዊ ጥናት'],
            ['civics',            'የዜግነት ትምህርት'],
            ['ict',               'መረጃ ቴክኖሎጂ'],
            ['cte',               'የሙያና ቴክኒክ ትምህርት'],
            ['arts',              'የኪነ-ጥበብ ትምህርት'],
            ['pe',                'የጤናና አካል ማሰልጠኛ'],
        ];

        $grade8 = [
            ['amharic',           'አማርኛ'],
            ['english',           'English'],
            ['mathematics',       'ሂሳብ'],
            ['general_science',   'አጠቃላይ ሳይንስ'],
            ['social_studies',    'ማህበራዊ ጥናት'],
            ['civics',            'የዜግነት ትምህርት'],
            ['ict',               'መረጃ ቴክኖሎጂ'],
            ['cte',               'የሙያና ቴክኒክ ትምህርት'],
            ['arts',              'የኪነ-ጥበብ ትምህርት'],
            ['pe',                'የጤናና አካል ማሰልጠኛ'],
        ];

        return [$regionId => [$grade6, $grade7, $grade8]];
    }
}
