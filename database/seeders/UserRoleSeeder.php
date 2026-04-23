<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserRoleSeeder extends Seeder
{
    public function run(): void
    {
        $adminRole = Role::where('slug', 'admin')->first();
        $encoderRole = Role::where('slug', 'encoder')->first();
        $teacherRole = Role::where('slug', 'teacher')->first();
        $studentRole = Role::where('slug', 'student')->first();

        $adminUser = User::where('email', 'admin@ofijan.com')->first();
        $encoderUser = User::where('email', 'encoder@ofijan.com')->first();
        $teacherUser = User::where('email', 'teacher@ofijan.com')->first();
        $dagemUser = User::where('email', 'dagem@ofijan.com')->first();

        if ($adminUser && $adminRole) {
            $adminUser->roles()->sync([$adminRole->id]);
        }

        if ($encoderUser && $encoderRole) {
            $encoderUser->roles()->sync([$encoderRole->id]);
        }

        if ($teacherUser && $teacherRole) {
            $teacherUser->roles()->sync([$teacherRole->id]);
        }

        if ($dagemUser && $studentRole) {
            $dagemUser->roles()->sync([$studentRole->id]);
        }

        $students = User::whereHas('role', fn ($q) => $q->where('slug', 'student'))->get();
        if ($studentRole) {
            foreach ($students as $student) {
                $student->roles()->sync([$studentRole->id]);
            }
        }

        $this->command->info('User roles assigned successfully!');
    }
}
