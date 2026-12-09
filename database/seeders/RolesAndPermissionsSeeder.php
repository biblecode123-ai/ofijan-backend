<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

/**
 * Seeds the canonical roles used across the application (auth middleware,
 * UserFactory, role-based route protection). Safe to run repeatedly.
 */
class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            ['slug' => 'admin', 'name' => 'Admin', 'description' => 'Full system access'],
            ['slug' => 'encoder', 'name' => 'Encoder', 'description' => 'Content entry and editing'],
            ['slug' => 'teacher', 'name' => 'Teacher', 'description' => 'Exam and student management'],
            ['slug' => 'student', 'name' => 'Student', 'description' => 'Student access'],
            ['slug' => 'promoter', 'name' => 'Promoter', 'description' => 'Affiliate promoter'],
        ];

        foreach ($roles as $role) {
            Role::firstOrCreate(['slug' => $role['slug']], $role);
        }
    }
}
