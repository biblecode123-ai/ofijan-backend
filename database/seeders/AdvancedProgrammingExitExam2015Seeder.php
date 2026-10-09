<?php

namespace Database\Seeders;

use Database\Seeders\Academic\AdvancedProgrammingExitExam2015Seeder as AcademicAdvancedProgrammingExitExam2015Seeder;
use Illuminate\Database\Seeder;

class AdvancedProgrammingExitExam2015Seeder extends Seeder
{
    public function run(): void
    {
        $this->call(AcademicAdvancedProgrammingExitExam2015Seeder::class);
    }
}
