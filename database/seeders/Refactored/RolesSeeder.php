<?php

namespace Database\Seeders\Refactored;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RolesSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('roles')->truncate();
        $this->seedPart1();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }

    private function seedPart1(): void
    {
        $data = [
            ['id' => 1, 'name' => 'Administrator', 'slug' => 'admin', 'description' => 'Administrator (can create other users)'],
            ['id' => 2, 'name' => 'Student', 'slug' => 'student', 'description' => 'Student'],
            ['id' => 3, 'name' => 'Teacher', 'slug' => 'teacher', 'description' => 'Teacher'],
            ['id' => 4, 'name' => 'Encoder', 'slug' => 'encoder', 'description' => 'Data Encoder'],
        ];
        DB::table('roles')->insertOrIgnore($data);
    }
}

    private function seedPart1(): void
    {
        $data = [
            ['id' => 1, 'name' => 'Administrator', 'slug' => 'admin', 'description' => 'Administrator (can create other users)'],
            ['id' => 2, 'name' => 'Student', 'slug' => 'student', 'description' => 'Student'],
            ['id' => 3, 'name' => 'Teacher', 'slug' => 'teacher', 'description' => 'Teacher'],
            ['id' => 4, 'name' => 'Encoder', 'slug' => 'encoder', 'description' => 'Data Encoder'],
        ];
        DB::table('roles')->insertOrIgnore($data);
    }
}

}
