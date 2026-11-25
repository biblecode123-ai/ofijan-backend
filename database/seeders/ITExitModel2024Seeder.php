<?php

namespace Database\Seeders;

use Database\Seeders\Academic\ITExitModel2024Seeder as AcademicITExitModel2024Seeder;
use Illuminate\Database\Seeder;

class ITExitModel2024Seeder extends Seeder
{
    public function run(): void
    {
        $this->call(AcademicITExitModel2024Seeder::class);
    }
}
