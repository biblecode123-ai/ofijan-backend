<?php

namespace Database\Seeders\Auth;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['id' => '1', 'name' => 'Admin', 'slug' => 'admin', 'description' => 'Full system access with all permissions', 'created_by' => null, 'created_at' => '2026-04-22 21:24:48', 'updated_at' => '2026-04-22 21:24:48'],
            ['id' => '2', 'name' => 'Encoder', 'slug' => 'encoder', 'description' => 'Can create and manage exam content and questions', 'created_by' => null, 'created_at' => '2026-04-22 21:24:48', 'updated_at' => '2026-04-22 21:24:48'],
            ['id' => '3', 'name' => 'Teacher', 'slug' => 'teacher', 'description' => 'Can manage students and view analytics', 'created_by' => null, 'created_at' => '2026-04-22 21:24:48', 'updated_at' => '2026-04-22 21:24:48'],
            ['id' => '4', 'name' => 'Student', 'slug' => 'student', 'description' => 'Default role for learners', 'created_by' => null, 'created_at' => '2026-04-22 21:24:48', 'updated_at' => '2026-04-22 21:24:48'],
        ];

        foreach (array_chunk($data, 200) as $chunk) {
            DB::table('roles')->insertOrIgnore($chunk);
        }
        $this->command->info("Seeded " . count($data) . " records into 'roles'.");
    }
}
