<?php

namespace Database\Seeders\Auth;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class NewUsersSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding new student and admin accounts...');

        $studentRole = Role::where('slug', 'student')->first();
        $adminRole = Role::where('slug', 'admin')->first();

        // 1. Admin
        $this->createUser('System Admin', 'admin@ofijan.com', 'Admin@123', $adminRole->id);

        // 2. Students
        $this->createStudent('Hayat Hussen', 'hayathussen@gmail.com', 'Hayat@123', 'Computer Science', $studentRole->id);
        $this->createStudent('Anteneh', 'anteneh@gmail.com', 'Anteneh@123', 'Management', $studentRole->id);
        $this->createStudent('Eyob Eshiferaw', 'eyobeshiferaw@gmail.com', 'Eyob@123', 'Construction Technology Management', $studentRole->id);
    }

    private function createUser($name, $email, $password, $roleId)
    {
        $user = User::updateOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'password' => Hash::make($password),
                'role_id' => $roleId,
                'is_active' => 1,
                'email_verified' => 1,
            ]
        );
        $this->command->info("Created/Updated admin: {$email}");
        return $user;
    }

    private function createStudent($name, $email, $password, $departmentName, $roleId)
    {
        $departmentId = DB::table('departments')->where('name', $departmentName)->value('id');

        $user = User::updateOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'password' => Hash::make($password),
                'role_id' => $roleId,
                'is_active' => 1,
                'email_verified' => 1,
            ]
        );

        if ($departmentId) {
            DB::table('student_department')->updateOrInsert(
                ['user_id' => $user->id],
                ['department_id' => $departmentId, 'updated_at' => now()]
            );
            $this->command->info("Created student: {$email} and linked to {$departmentName}");
        } else {
            $this->command->error("Department {$departmentName} not found for student {$email}");
        }

        return $user;
    }
}
