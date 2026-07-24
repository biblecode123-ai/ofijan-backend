<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PrimaryLevelSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Primary Level...');

        $this->cleanupDuplicates();
        $this->seedRegions();
        $this->seedCollegeAndCourses();

        $this->command->info('Primary Level seeded successfully.');
    }

    private function cleanupDuplicates(): void
    {
        $this->command->info('Cleaning up duplicate courses...');
        
        $duplicates = DB::select("
            SELECT slug, MIN(id) as keep_id, COUNT(*) as cnt
            FROM courses
            WHERE slug IS NOT NULL
            GROUP BY slug
            HAVING COUNT(*) > 1
        ");

        foreach ($duplicates as $dup) {
            $keepId = $dup->keep_id;
            $removeIds = DB::table('courses')
                ->where('slug', $dup->slug)
                ->where('id', '!=', $keepId)
                ->pluck('id');

            DB::table('course_department')
                ->whereIn('course_id', $removeIds)
                ->delete();

            DB::table('courses')
                ->whereIn('id', $removeIds)
                ->delete();

            $this->command->info("  Removed " . count($removeIds) . " duplicate(s) for slug: {$dup->slug}");
        }

        $this->command->info('Cleanup complete.');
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
            ['id' => 14, 'name' => 'Addis Ababa',  'slug' => 'addis-ababa',   'created_at' => now(), 'updated_at' => now()],
        ];

        DB::table('regions')->insertOrIgnore($regions);
        $this->command->info('Seeded ' . count($regions) . ' regions.');
    }

    private function seedCollegeAndCourses(): void
    {
        $existingCollege = DB::table('colleges')->where('abbreviation', 'PRI')->first();
        $college = $existingCollege ? $existingCollege->id : DB::table('colleges')->insertGetId([
            'name'         => 'College of Primary Level',
            'abbreviation' => 'PRI',
            'created_at'   => now(),
            'updated_at'   => now(),
        ]);
        $this->command->info("College: College of Primary Level (id: {$college})");

        // Shared departments (Grade 6, 7, 8)
        $departments = [];
        foreach (['Grade 6', 'Grade 7', 'Grade 8'] as $gradeName) {
            $existingDept = DB::table('departments')
                ->where('name', $gradeName)
                ->where('college_id', $college)
                ->first();
            
            $departments[$gradeName] = $existingDept ? $existingDept->id : DB::table('departments')->insertGetId([
                'name'       => $gradeName,
                'college_id' => $college,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $this->command->info("  Department: {$gradeName} (id: {$departments[$gradeName]})");
        }

        // All regional course data
        $regionalData = $this->getOromiaCourses()
            + $this->getAmharaCourses()
            + $this->getTigrayCourses()
            + $this->getSomaliCourses()
            + $this->getAddisAbabaCourses()
            + $this->getDireDawaCourses()
            + $this->getCentralEthiopiaCourses()
            + $this->getSouthEthiopiaCourses();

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

                    $existingCourse = DB::table('courses')->where('slug', $slug)->first();

                    if ($existingCourse) {
                        $courseId = $existingCourse->id;
                    } else {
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
                    }

                    $existingPivot = DB::table('course_department')
                        ->where('course_id', $courseId)
                        ->where('department_id', $deptId)
                        ->first();

                    if (!$existingPivot) {
                        DB::table('course_department')->insert([
                            'course_id'     => $courseId,
                            'department_id' => $deptId,
                            'created_at'    => now(),
                            'updated_at'    => now(),
                        ]);
                    }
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

    private function getTigrayCourses(): array
    {
        $regionId = 4;

        $grade6 = [
            ['tigrinya',          'ትግርኛ'],
            ['amharic',           'ኣማርኛ'],
            ['english',           'English'],
            ['mathematics',       'ሕሳብ'],
            ['environmental_science', 'ከባቢያዊ ሳይንስ'],
            ['social_studies',    'ማሕበራዊ ጥናት'],
            ['civics',            'ስነ ዜጋን ስነ ምግባርን'],
            ['arts',              'ስነ-ጥበብ'],
            ['pe',                'ትምህርቲ ጥዕናን ስፖርትን'],
        ];

        $grade7 = [
            ['tigrinya',          'ትግርኛ'],
            ['amharic',           'ኣማርኛ'],
            ['english',           'English'],
            ['mathematics',       'ሕሳብ'],
            ['general_science',   'ሓፈሻዊ ሳይንስ'],
            ['social_studies',    'ማሕበራዊ ጥናት'],
            ['civics',            'ስነ ዜጋ'],
            ['ict',               'ቴክኖሎጂ ሓበሬታ'],
            ['cte',               'ስራሕን ቴክኒክን ትምህርቲ'],
            ['arts',              'ስነ-ጥበብ'],
            ['pe',                'ትምህርቲ ጥዕናን ስፖርትን'],
        ];

        $grade8 = [
            ['tigrinya',          'ትግርኛ'],
            ['amharic',           'ኣማርኛ'],
            ['english',           'English'],
            ['mathematics',       'ሕሳብ'],
            ['general_science',   'ሓፈሻዊ ሳይንስ'],
            ['social_studies',    'ማሕበራዊ ጥናት'],
            ['civics',            'ስነ ዜጋ'],
            ['ict',               'ቴክኖሎጂ ሓበሬታ'],
            ['cte',               'ስራሕን ቴክኒክን ትምህርቲ'],
            ['arts',              'ስነ-ጥበብ'],
            ['pe',                'ትምህርቲ ጥዕናን ስፖርትን'],
        ];

        return [$regionId => [$grade6, $grade7, $grade8]];
    }

    private function getSomaliCourses(): array
    {
        $regionId = 5;

        $grade6 = [
            ['somali',            'Af-Soomaali'],
            ['amharic',           'Af-Amxaari'],
            ['english',           'English'],
            ['mathematics',       'Xisaab'],
            ['environmental_science', 'Cilmiga Deegaanka'],
            ['social_studies',    'Barashada Bulshada'],
            ['civics',            'Waxbarashada Muwaadinka'],
            ['arts',              'Farshaxan'],
            ['pe',                'Caafimaad iyo Jimicsi'],
        ];

        $grade7 = [
            ['somali',            'Af-Soomaali'],
            ['amharic',           'Af-Amxaari'],
            ['english',           'English'],
            ['mathematics',       'Xisaab'],
            ['general_science',   'Saynis Guud'],
            ['social_studies',    'Barashada Bulshada'],
            ['civics',            'Waxbarashada Muwaadinka'],
            ['ict',               'Tiknoolajiyada Macluumaadka'],
            ['cte',               'Waxbarashada Farsamada'],
            ['arts',              'Farshaxan'],
            ['pe',                'Caafimaad iyo Jimicsi'],
        ];

        $grade8 = [
            ['somali',            'Af-Soomaali'],
            ['amharic',           'Af-Amxaari'],
            ['english',           'English'],
            ['mathematics',       'Xisaab'],
            ['general_science',   'Saynis Guud'],
            ['social_studies',    'Barashada Bulshada'],
            ['civics',            'Waxbarashada Muwaadinka'],
            ['ict',               'Tiknoolajiyada Macluumaadka'],
            ['cte',               'Waxbarashada Farsamada'],
            ['arts',              'Farshaxan'],
            ['pe',                'Caafimaad iyo Jimicsi'],
        ];

        return [$regionId => [$grade6, $grade7, $grade8]];
    }

    private function getAddisAbabaCourses(): array
    {
        $regionId = 14;

        $grade6 = [
            ['amharic',           'አማርኛ'],
            ['english',           'English'],
            ['mathematics',       'ሂሳብ'],
            ['environmental_science', 'አካባቢ ሳይንስ'],
            ['social_studies',    'ማህበራዊ ጥናት'],
            ['civics',            'የዜግነት ትምህርት'],
            ['pe',                'ጤናና አካል ማሰልጠኛ'],
            ['arts',              'የሙዚቃና ስነ ጥበብ'],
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
            ['arts',              'የሙዚቃና ስነ ጥበብ'],
            ['pe',                'ጤናና አካል ማሰልጠኛ'],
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
            ['arts',              'የሙዚቃና ስነ ጥበብ'],
            ['pe',                'ጤናና አካል ማሰልጠኛ'],
        ];

        return [$regionId => [$grade6, $grade7, $grade8]];
    }

    private function getDireDawaCourses(): array
    {
        $regionId = 9;

        $grade6 = [
            ['amharic',           'አማርኛ'],
            ['english',           'English'],
            ['mathematics',       'ሂሳብ'],
            ['environmental_science', 'አካባቢ ሳይንስ'],
            ['social_studies',    'ማህበራዊ ጥናት'],
            ['civics',            'የዜግነት ትምህርት'],
            ['pe',                'ጤናና ስፖርት'],
            ['arts',              'ስነ ጥበብ'],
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
            ['arts',              'ስነ ጥበብ'],
            ['pe',                'ጤናና ስፖርት'],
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
            ['arts',              'ስነ ጥበብ'],
            ['pe',                'ጤናና ስፖርት'],
        ];

        return [$regionId => [$grade6, $grade7, $grade8]];
    }

    private function getCentralEthiopiaCourses(): array
    {
        $regionId = 11;

        $grade6 = [
            ['first_language',    'ሀዲይሳ / ከምባታ / ስልጥኛ / ጉራጊኛ'],
            ['second_language',   'አማርኛ'],
            ['english',           'English'],
            ['mathematics',       'ሂሳብ'],
            ['environmental_science', 'አካባቢ ሳይንስ'],
            ['social_studies',    'ማህበራዊ ጥናት'],
            ['civics',            'የዜግነት ትምህርት'],
            ['pe',                'ጤናና አካል ማሰልጠኛ'],
            ['arts',              'የኪነ-ጥበብ ትምህርት'],
        ];

        $grade7 = [
            ['first_language',    'ሀዲይሳ / ከምባታ / ስልጥኛ / ጉራጊኛ'],
            ['second_language',   'አማርኛ'],
            ['english',           'English'],
            ['mathematics',       'ሂሳብ'],
            ['general_science',   'አጠቃላይ ሳይንስ'],
            ['social_studies',    'ማህበራዊ ጥናት'],
            ['civics',            'የዜግነት ትምህርት'],
            ['ict',               'መረጃ ቴክኖሎጂ'],
            ['cte',               'የሙያና ቴክኒክ ትምህርት'],
            ['arts',              'የኪነ-ጥበብ ትምህርት'],
            ['pe',                'ጤናና አካል ማሰልጠኛ'],
        ];

        $grade8 = [
            ['first_language',    'ሀዲይሳ / ከምባታ / ስልጥኛ / ጉራጊኛ'],
            ['second_language',   'አማርኛ'],
            ['english',           'English'],
            ['mathematics',       'ሂሳብ'],
            ['general_science',   'አጠቃላይ ሳይንስ'],
            ['social_studies',    'ማህበራዊ ጥናት'],
            ['civics',            'የዜግነት ትምህርት'],
            ['ict',               'መረጃ ቴክኖሎጂ'],
            ['cte',               'የሙያና ቴክኒክ ትምህርት'],
            ['arts',              'የኪነ-ጥበብ ትምህርት'],
            ['pe',                'ጤናና አካል ማሰልጠኛ'],
        ];

        return [$regionId => [$grade6, $grade7, $grade8]];
    }

    private function getSouthEthiopiaCourses(): array
    {
        $regionId = 12;

        $grade6 = [
            ['first_language',    'Wolayttatto / Gamo / Gedeo / Gofa / Dawro'],
            ['second_language',   'አማርኛ'],
            ['english',           'English'],
            ['mathematics',       'ሂሳብ'],
            ['environmental_science', 'አካባቢ ሳይንስ'],
            ['social_studies',    'ማህበራዊ ጥናት'],
            ['civics',            'የዜግነት ትምህርት'],
            ['pe',                'ጤናና አካል ማሰልጠኛ'],
            ['arts',              'የኪነ-ጥበብ ትምህርት'],
        ];

        $grade7 = [
            ['first_language',    'Wolayttatto / Gamo / Gedeo / Gofa / Dawro'],
            ['second_language',   'አማርኛ'],
            ['english',           'English'],
            ['mathematics',       'ሂሳብ'],
            ['general_science',   'አጠቃላይ ሳይንስ'],
            ['social_studies',    'ማህበራዊ ጥናት'],
            ['civics',            'የዜግነት ትምህርት'],
            ['ict',               'መረጃ ቴክኖሎጂ'],
            ['cte',               'የሙያና ቴክኒክ ትምህርት'],
            ['arts',              'የኪነ-ጥበብ ትምህርት'],
            ['pe',                'ጤናና አካል ማሰልጠኛ'],
        ];

        $grade8 = [
            ['first_language',    'Wolayttatto / Gamo / Gedeo / Gofa / Dawro'],
            ['second_language',   'አማርኛ'],
            ['english',           'English'],
            ['mathematics',       'ሂሳብ'],
            ['general_science',   'አጠቃላይ ሳይንስ'],
            ['social_studies',    'ማህበራዊ ጥናት'],
            ['civics',            'የዜግነት ትምህርት'],
            ['ict',               'መረጃ ቴክኖሎጂ'],
            ['cte',               'የሙያና ቴክኒክ ትምህርት'],
            ['arts',              'የኪነ-ጥበብ ትምህርት'],
            ['pe',                'ጤናና አካል ማሰልጠኛ'],
        ];

        return [$regionId => [$grade6, $grade7, $grade8]];
    }
}
