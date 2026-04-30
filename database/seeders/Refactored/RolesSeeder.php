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
            ['id' => 1, 'title' => 'Administrator (can create other users)', 'created_at' => ' NULL', 'updated_at' => ' NULL', 'deleted_at' => ' NULL'],
            ['id' => 2, 'title' => 'Student', 'created_at' => ' NULL', 'updated_at' => ' NULL', 'deleted_at' => ' NULL'],
            ['id' => 3, 'title' => 'Teacher', 'created_at' => ' NULL', 'updated_at' => ' NULL', 'deleted_at' => ' NULL'],
        ];
        DB::table('roles')->insertOrIgnore($data);
    }

}
