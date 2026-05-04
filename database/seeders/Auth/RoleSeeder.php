<?php

namespace Database\Seeders\Auth;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
<<<<<<< HEAD
        $data = [
            ['id' => '1', 'name' => 'Admin', 'slug' => 'admin', 'description' => 'Full system access with all permissions', 'created_by' => null, 'created_at' => '2026-04-22 21:24:48', 'updated_at' => '2026-04-22 21:24:48'],
            ['id' => '2', 'name' => 'Encoder', 'slug' => 'encoder', 'description' => 'Can create and manage exam content and questions', 'created_by' => null, 'created_at' => '2026-04-22 21:24:48', 'updated_at' => '2026-04-22 21:24:48'],
            ['id' => '3', 'name' => 'Teacher', 'slug' => 'teacher', 'description' => 'Can manage students and view analytics', 'created_by' => null, 'created_at' => '2026-04-22 21:24:48', 'updated_at' => '2026-04-22 21:24:48'],
            ['id' => '4', 'name' => 'Student', 'slug' => 'student', 'description' => 'Default role for learners', 'created_by' => null, 'created_at' => '2026-04-22 21:24:48', 'updated_at' => '2026-04-22 21:24:48'],
        ];

        foreach (array_chunk($data, 200) as $chunk) {
            DB::table('roles')->insert($chunk);
        }
        $this->command->info("Seeded " . count($data) . " records into 'roles'.");
    }
=======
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

>>>>>>> 46cf8ccff3f81434b860da1e8fbf6b2f11669e01
}
