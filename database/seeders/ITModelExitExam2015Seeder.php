<?php

namespace Database\Seeders;

use Database\Seeders\Academic\ITModelExitExam2015Seeder as AcademicITModelExitExam2015Seeder;
use Illuminate\Database\Seeder;

class ITModelExitExam2015Seeder extends Seeder
{
    public function run(): void
    {
        $this->call(AcademicITModelExitExam2015Seeder::class);
    }
}
