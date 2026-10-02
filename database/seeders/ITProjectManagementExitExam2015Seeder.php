<?php

namespace Database\Seeders;

use Database\Seeders\Academic\ITProjectManagementExitExam2015Seeder as AcademicITProjectManagementExitExam2015Seeder;
use Illuminate\Database\Seeder;

class ITProjectManagementExitExam2015Seeder extends Seeder
{
    public function run(): void
    {
        $this->call(AcademicITProjectManagementExitExam2015Seeder::class);
    }
}
