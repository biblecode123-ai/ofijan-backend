<?php

namespace Database\Seeders;

use Database\Seeders\Academic\ITModelExam2016Seeder as AcademicITModelExam2016Seeder;
use Illuminate\Database\Seeder;

class ITModelExam2016Seeder extends Seeder
{
    public function run(): void
    {
        $this->call(AcademicITModelExam2016Seeder::class);
    }
}
