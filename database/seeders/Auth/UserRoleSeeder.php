<?php

namespace Database\Seeders\Auth;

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
            $adminUser->update(['role_id' => $adminRole->id]);
        }

        if ($encoderUser && $encoderRole) {
            $encoderUser->update(['role_id' => $encoderRole->id]);
        }

        if ($teacherUser && $teacherRole) {
            $teacherUser->update(['role_id' => $teacherRole->id]);
        }

        if ($dagemUser && $studentRole) {
            $dagemUser->update(['role_id' => $studentRole->id]);
        }

        // Assign student role to all legacy users with role_id = 3 in old DB
        $students = User::whereHas('role', fn ($q) => $q->where('slug', 'student'))->get();
        if ($studentRole) {
            foreach ($students as $student) {
                $student->update(['role_id' => $studentRole->id]);
            }
        }

        $this->command->info('User roles assigned successfully! No accounts are created by this seeder.');
    }
}
