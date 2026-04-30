<?php

namespace Database\Seeders\Refactored;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RolesSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('roles')->truncate();
        $this->seedPart1();
    }

    private function seedPart1(): void
    {
        $data = [
            ['id' => 1, 'title' => 'Administrator (can create other users)'],
            ['id' => 2, 'title' => 'Student'],
            ['id' => 3, 'title' => 'Teacher'],
        ];
        DB::table('roles')->insertOrIgnore($data);
    }

}
