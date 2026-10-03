<?php

namespace Database\Seeders;

use Database\Seeders\Academic\CSModelExamOSSECompilerAOCSeeder as AcademicCSModelExamOSSECompilerAOCSeeder;
use Illuminate\Database\Seeder;

class CSModelExamOSSECompilerAOCSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(AcademicCSModelExamOSSECompilerAOCSeeder::class);
    }
}
