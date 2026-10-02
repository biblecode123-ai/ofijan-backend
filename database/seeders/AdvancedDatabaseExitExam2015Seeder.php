<?php

namespace Database\Seeders;

use Database\Seeders\Academic\AdvancedDatabaseExitExam2015Seeder as AcademicAdvancedDatabaseExitExam2015Seeder;
use Illuminate\Database\Seeder;

class AdvancedDatabaseExitExam2015Seeder extends Seeder
{
    public function run(): void
    {
        $this->call(AcademicAdvancedDatabaseExitExam2015Seeder::class);
    }
}
