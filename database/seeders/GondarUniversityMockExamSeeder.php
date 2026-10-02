<?php

namespace Database\Seeders;

use Database\Seeders\Academic\GondarUniversityMockExamSeeder as AcademicGondarUniversityMockExamSeeder;
use Illuminate\Database\Seeder;

class GondarUniversityMockExamSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(AcademicGondarUniversityMockExamSeeder::class);
    }
}
