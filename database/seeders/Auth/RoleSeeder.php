<?php

namespace Database\Seeders\Auth;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            [
                'name' => 'Admin',
                'slug' => 'admin',
                'description' => 'Full system access with all permissions',
            ],
            [
                'name' => 'Encoder',
                'slug' => 'encoder',
                'description' => 'Can create and manage exam content and questions',
            ],
            [
                'name' => 'Teacher',
                'slug' => 'teacher',
                'description' => 'Can manage students and view analytics',
            ],
            [
                'name' => 'Student',
                'slug' => 'student',
                'description' => 'Default role for learners',
            ],
        ];

        foreach ($roles as $role) {
            Role::updateOrCreate(
                ['slug' => $role['slug']],
                $role
            );
        }

        $this->command->info('Roles seeded successfully!');
    }
}
