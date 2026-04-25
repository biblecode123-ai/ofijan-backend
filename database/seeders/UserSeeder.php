<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends LegacyBaseSeeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        // 0. Pre-fetch role IDs
        $roleIds = \App\Models\Role::pluck('id', 'slug')->toArray();

        // 1. Core System Users
        User::withTrashed()->updateOrCreate(
            ['email' => 'admin@ofijan.com'],
            [
                'name' => 'Asfaw Tenagash',
                'password' => Hash::make('password123'),
                'role_id' => $roleIds['admin'] ?? 1,
                'is_active' => true,
            ]
        );

        User::withTrashed()->updateOrCreate(
            ['email' => 'encoder@ofijan.com'],
            [
                'name' => 'Data Encoder',
                'password' => Hash::make('password123'),
                'role_id' => $roleIds['encoder'] ?? 2,
                'is_active' => true,
            ]
        );

        // 2. Legacy Migration chunk
        $this->parseSqlStream('ofijancom_meeas.sql', [
            'users' => function ($data) use ($roleIds) {
                $email = $this->cleanFieldValue($data['email']);
                if (! $email || ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    return; // Skip invalid emails
                }

                // Merge fname and lname if both exist, otherwise use name
                $name = trim(($data['fname'] ?? '').' '.($data['lname'] ?? ''));
                if (empty($name)) {
                    $name = $data['name'] ?? 'Legacy User '.$data['id'];
                }

                // Map legacy role_id to new role slug
                $roleSlug = $this->mapRole($data['role_id'] ?? 'student');
                $roleId = $roleIds[$roleSlug] ?? ($roleIds['student'] ?? 4);

                User::withTrashed()->updateOrCreate(
                    ['email' => $email],
                    [
                        'name' => $name,
                        'password' => $data['password'] ?? Hash::make('password123'),
                        'role_id' => $roleId,
                        'phone_number' => $data['phone'] ?? null,
                        'is_active' => true,
                        'created_at' => $this->parseDate($data['created_at']),
                        'updated_at' => $this->parseDate($data['updated_at']),
                    ]
                );
            },
        ]);

        // 3. Fallback Sample Users (if sql_splits/users.sql was missing)
        if (User::count() <= 1) { // Only admin exists
            User::create([
                'name' => 'Sample Teacher',
                'email' => 'teacher@ofijan.com',
                'password' => Hash::make('password123'),
                'role_id' => $roleIds['teacher'] ?? 3,
                'is_active' => true,
            ]);

            User::create([
                'name' => 'Sample Student',
                'email' => 'student@ofijan.com',
                'password' => Hash::make('password123'),
                'role_id' => $roleIds['student'] ?? 4,
                'is_active' => true,
            ]);
        }

        $this->command->info('Users migrated successfully!');
    }

    private function mapRole($legacyRole)
    {
        $roleMap = [
            '1' => 'admin',
            '2' => 'teacher',
            '3' => 'student',
            'admin' => 'admin',
            'teacher' => 'teacher',
            'student' => 'student',
        ];

        return $roleMap[strtolower($legacyRole)] ?? 'student';
    }
}
