<?php

namespace Database\Seeders;

use Database\Seeders\Academic\InternetProgrammingIIExitExam2015Seeder as AcademicInternetProgrammingIIExitExam2015Seeder;
use Illuminate\Database\Seeder;

class InternetProgrammingIIExitExam2015Seeder extends Seeder
{
    public function run(): void
    {
        $this->call(AcademicInternetProgrammingIIExitExam2015Seeder::class);
    }
}
