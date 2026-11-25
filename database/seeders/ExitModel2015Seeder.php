<?php

namespace Database\Seeders;

use Database\Seeders\Academic\ExitModel2015Seeder as AcademicExitModel2015Seeder;
use Illuminate\Database\Seeder;

class ExitModel2015Seeder extends Seeder
{
    public function run(): void
    {
        $this->call(AcademicExitModel2015Seeder::class);
    }
}
