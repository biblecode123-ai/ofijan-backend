<?php

namespace Database\Seeders\Auth;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            [
                'name' => 'Manage Users',
                'slug' => 'manage_users',
                'description' => 'Create, edit, delete and manage user accounts',
            ],
            [
                'name' => 'Create Questions',
                'slug' => 'create_questions',
                'description' => 'Create and manage exam questions',
            ],
            [
                'name' => 'Create Exams',
                'slug' => 'create_exams',
                'description' => 'Create and manage exams',
            ],
            [
                'name' => 'View Analytics',
                'slug' => 'view_analytics',
                'description' => 'View student performance and analytics',
            ],
            [
                'name' => 'Publish Posts',
                'slug' => 'publish_posts',
                'description' => 'Publish blog posts and social content',
            ],
            [
                'name' => 'Manage Scholarships',
                'slug' => 'manage_scholarships',
                'description' => 'Create and manage scholarship listings',
            ],
            [
                'name' => 'Take Exams',
                'slug' => 'take_exams',
                'description' => 'Take exams and view results',
            ],
            [
                'name' => 'Manage Settings',
                'slug' => 'manage_settings',
                'description' => 'Manage system settings and configurations',
            ],
        ];

        foreach ($permissions as $permission) {
            Permission::updateOrCreate(
                ['slug' => $permission['slug']],
                $permission
            );
        }

        $adminRole = Role::where('slug', 'admin')->first();
        $encoderRole = Role::where('slug', 'encoder')->first();
        $teacherRole = Role::where('slug', 'teacher')->first();
        $studentRole = Role::where('slug', 'student')->first();

        if ($adminRole) {
            $allPermissions = Permission::all();
            $adminRole->permissions()->sync($allPermissions->pluck('id'));
        }

        if ($encoderRole) {
            $encoderPermissions = Permission::whereIn('slug', [
                'create_questions',
                'create_exams',
                'publish_posts',
                'manage_scholarships',
            ])->get();
            $encoderRole->permissions()->sync($encoderPermissions->pluck('id'));
        }

        if ($teacherRole) {
            $teacherPermissions = Permission::whereIn('slug', [
                'create_exams',
                'view_analytics',
                'publish_posts',
            ])->get();
            $teacherRole->permissions()->sync($teacherPermissions->pluck('id'));
        }

        if ($studentRole) {
            $studentPermissions = Permission::where('slug', 'take_exams')->get();
            $studentRole->permissions()->sync($studentPermissions->pluck('id'));
        }

        $this->command->info('Permissions seeded successfully!');
    }
}
