<?php

namespace Database\Seeders;

use Database\Seeders\Academic\InformationSystemsModelExitExamSeeder as AcademicInformationSystemsModelExitExamSeeder;
use Illuminate\Database\Seeder;

class InformationSystemsModelExitExamSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(AcademicInformationSystemsModelExitExamSeeder::class);
    }
}
