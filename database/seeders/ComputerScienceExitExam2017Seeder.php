<?php

namespace Database\Seeders;

use Database\Seeders\Academic\ComputerScienceExitExam2017Seeder as AcademicComputerScienceExitExam2017Seeder;
use Illuminate\Database\Seeder;

class ComputerScienceExitExam2017Seeder extends Seeder
{
    public function run(): void
    {
        $this->call(AcademicComputerScienceExitExam2017Seeder::class);
    }
}
