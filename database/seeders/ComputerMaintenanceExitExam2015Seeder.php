<?php

namespace Database\Seeders;

use Database\Seeders\Academic\ComputerMaintenanceExitExam2015Seeder as AcademicComputerMaintenanceExitExam2015Seeder;
use Illuminate\Database\Seeder;

class ComputerMaintenanceExitExam2015Seeder extends Seeder
{
    public function run(): void
    {
        $this->call(AcademicComputerMaintenanceExitExam2015Seeder::class);
    }
}
