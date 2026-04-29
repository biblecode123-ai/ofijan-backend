<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class CreateTestUsersSeeder extends Seeder
{
    /**
     * Create 9 test users (3 admin, 3 teacher, 3 encoder).
     * Uses raw DB inserts to avoid model/trait complications.
     * Role assignments via role_id foreign key (many-to-one relationship).
     */
    public function run(): void
    {
        // Fetch role IDs from roles table for admin, teacher, encoder
        $roleSlugs = ['admin', 'teacher', 'encoder'];
        $roles = DB::table('roles')
            ->whereIn('slug', $roleSlugs)
            ->pluck('id', 'slug');

        if ($roles->count() !== 3) {
            $this->command->error('Expected roles (admin, teacher, encoder) not found. Run RoleSeeder first.');
            return;
        }

        // Users to create per role
        $usersToCreate = [
            // Admins
            ['name' => 'Ahmed Al-Farsi',    'email' => 'ahmed.admin@ofijan.com',    'phone_number' => '+971501234567', 'role_id' => $roles['admin']],
            ['name' => 'Fatima Al-Mansoori','email' => 'fatima.admin@ofijan.com',  'phone_number' => '+971502345678', 'role_id' => $roles['admin']],
            ['name' => 'Omar Al-Hashimi',   'email' => 'omar.admin@ofijan.com',     'phone_number' => '+971503456789', 'role_id' => $roles['admin']],
            // Teachers
            ['name' => 'Sara Al-Nuaimi',    'email' => 'sara.teacher@ofijan.com',   'phone_number' => '+971504567890', 'role_id' => $roles['teacher']],
            ['name' => 'Khalid Al-Busaidi', 'email' => 'khalid.teacher@ofijan.com', 'phone_number' => '+971505678901', 'role_id' => $roles['teacher']],
            ['name' => 'Layla Al-Kharji',   'email' => 'layla.teacher@ofijan.com',  'phone_number' => '+971506789012', 'role_id' => $roles['teacher']],
            // Encoders
            ['name' => 'Yusuf Al-Saeed',    'email' => 'yusuf.encoder@ofijan.com',  'phone_number' => '+971507890123', 'role_id' => $roles['encoder']],
            ['name' => 'Noura Al-Darman',   'email' => 'noura.encoder@ofijan.com',  'phone_number' => '+971508901234', 'role_id' => $roles['encoder']],
            ['name' => 'Rashed Al-Mazrouei','email' => 'rashed.encoder@ofijan.com', 'phone_number' => '+971509012345', 'role_id' => $roles['encoder']],
        ];

        $now = now();

        foreach ($usersToCreate as &$user) {
            $user['password']   = Hash::make('Password@123');
            $user['is_active']  = 1;
            $user['email_verified'] = 1;
            $user['created_at'] = $now;
            $user['updated_at'] = $now;
        }
        unset($user);

        // Insert all at once
        DB::table('users')->insertOrIgnore($usersToCreate);

        $this->command->info('9 test users created: 3 admin, 3 teacher, 3 encoder.');
    }
}
