<?php

namespace Database\Seeders;

use Database\Seeders\Academic\ComputerScienceModelExitExam2015Seeder as AcademicComputerScienceModelExitExam2015Seeder;
use Illuminate\Database\Seeder;

class ComputerScienceModelExitExam2015Seeder extends Seeder
{
    public function run(): void
    {
        $this->call(AcademicComputerScienceModelExitExam2015Seeder::class);
    }
}
