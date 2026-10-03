<?php

namespace Database\Seeders;

use Database\Seeders\Academic\ITExitExam2023Seeder as AcademicITExitExam2023Seeder;
use Illuminate\Database\Seeder;

class ITExitExam2023Seeder extends Seeder
{
    public function run(): void
    {
        $this->call(AcademicITExitExam2023Seeder::class);
    }
}
