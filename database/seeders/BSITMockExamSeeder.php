<?php

namespace Database\Seeders;

use Database\Seeders\Academic\BSITMockExamSeeder as AcademicBSITMockExamSeeder;
use Illuminate\Database\Seeder;

class BSITMockExamSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(AcademicBSITMockExamSeeder::class);
    }
}
