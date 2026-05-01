<?php

namespace Database\Seeders\Refactored;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PersonalAccessTokensSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('personal_access_tokens')->truncate();
                (new PersonalAccessTokensSeederChunk1())->run();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }
}