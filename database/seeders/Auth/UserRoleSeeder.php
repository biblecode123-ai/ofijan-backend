<?php

namespace Database\Seeders\Auth;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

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

        // Create 3 test users per role (admin, teacher, encoder) if they don't exist
        $this->createTestUsers($adminRole, $teacherRole, $encoderRole);

        $this->command->info('User roles assigned successfully!');
    }

    private function createTestUsers($adminRole, $teacherRole, $encoderRole): void
    {
        if (!$adminRole || !$teacherRole || !$encoderRole) {
            return;
        }

        $testUsers = [
            // Admins
            ['name' => 'Ahmed Al-Farsi',    'email' => 'ahmed.admin@ofijan.com',    'phone_number' => '+971501234567', 'role_id' => $adminRole->id],
            ['name' => 'Fatima Al-Mansoori','email' => 'fatima.admin@ofijan.com',  'phone_number' => '+971502345678', 'role_id' => $adminRole->id],
            ['name' => 'Omar Al-Hashimi',   'email' => 'omar.admin@ofijan.com',     'phone_number' => '+971503456789', 'role_id' => $adminRole->id],
            // Teachers
            ['name' => 'Sara Al-Nuaimi',    'email' => 'sara.teacher@ofijan.com',   'phone_number' => '+971504567890', 'role_id' => $teacherRole->id],
            ['name' => 'Khalid Al-Busaidi', 'email' => 'khalid.teacher@ofijan.com', 'phone_number' => '+971505678901', 'role_id' => $teacherRole->id],
            ['name' => 'Layla Al-Kharji',   'email' => 'layla.teacher@ofijan.com',  'phone_number' => '+971506789012', 'role_id' => $teacherRole->id],
            // Encoders
            ['name' => 'Yusuf Al-Saeed',    'email' => 'yusuf.encoder@ofijan.com',  'phone_number' => '+971507890123', 'role_id' => $encoderRole->id],
            ['name' => 'Noura Al-Darman',   'email' => 'noura.encoder@ofijan.com',  'phone_number' => '+971508901234', 'role_id' => $encoderRole->id],
            ['name' => 'Rashed Al-Mazrouei','email' => 'rashed.encoder@ofijan.com', 'phone_number' => '+971509012345', 'role_id' => $encoderRole->id],
        ];

        $now = now();

        foreach ($testUsers as $user) {
            $existing = User::where('email', $user['email'])->first();
            if (!$existing) {
<<<<<<< HEAD
                DB::table('users')->insert(array_merge($user, [
=======
                DB::table('users')->insertOrIgnore(array_merge($user, [
>>>>>>> 46cf8ccff3f81434b860da1e8fbf6b2f11669e01
                    'password' => Hash::make('Password@123'),
                    'is_active' => 1,
                    'email_verified' => 1,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]));
            }
        }

        $this->command->info('Test users ensured: 3 admin, 3 teacher, 3 encoder.');
    }
}
