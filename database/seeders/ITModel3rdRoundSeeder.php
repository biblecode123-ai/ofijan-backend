<?php

namespace Database\Seeders;

use Database\Seeders\Academic\ITModel3rdRoundSeeder as AcademicITModel3rdRoundSeeder;
use Illuminate\Database\Seeder;

class ITModel3rdRoundSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(AcademicITModel3rdRoundSeeder::class);
    }
}
