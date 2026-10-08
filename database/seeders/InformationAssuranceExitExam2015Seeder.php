<?php

namespace Database\Seeders;

use Database\Seeders\Academic\InformationAssuranceExitExam2015Seeder as AcademicInformationAssuranceExitExam2015Seeder;
use Illuminate\Database\Seeder;

class InformationAssuranceExitExam2015Seeder extends Seeder
{
    public function run(): void
    {
        $this->call(AcademicInformationAssuranceExitExam2015Seeder::class);
    }
}
