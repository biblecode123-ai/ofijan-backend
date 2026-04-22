<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends LegacyBaseSeeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        // 1. Core System Users
        User::updateOrCreate(
            ['email' => 'admin@ofijan.com'],
            [
                'name' => 'Asfaw Tenagash',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'is_active' => true,
            ]
        );

        // 2. Legacy Migration chunk
        $this->parseSqlStream('users.sql', [
            'users' => function ($data) {
                $email = $this->cleanFieldValue($data['email']);
                if (!$email || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    return; // Skip invalid emails
                }

                // Merge fname and lname if both exist, otherwise use name
                $name = trim(($data['fname'] ?? '') . ' ' . ($data['lname'] ?? ''));
                if (empty($name)) {
                    $name = $data['name'] ?? 'Legacy User ' . $data['id'];
                }

                User::updateOrCreate(
                    ['email' => $email],
                    [
                        'name' => $name,
                        'password' => $data['password'] ?? Hash::make('password123'),
                        'role' => $this->mapRole($data['role'] ?? 'student'),
                        'phone_number' => $data['phone'] ?? null,
                        'is_active' => ($data['status'] ?? 1) == 1,
                        'created_at' => $this->parseDate($data['created_at']),
                        'updated_at' => $this->parseDate($data['updated_at']),
                    ]
                );
            }
        ]);

        // 3. Fallback Sample Users (if sql_splits/users.sql was missing)
        if (User::count() <= 1) { // Only admin exists
            User::create([
                'name' => 'Sample Teacher',
                'email' => 'teacher@ofijan.com',
                'password' => Hash::make('password123'),
                'role' => 'teacher',
                'is_active' => true,
            ]);

            User::create([
                'name' => 'Sample Student',
                'email' => 'student@ofijan.com',
                'password' => Hash::make('password123'),
                'role' => 'student',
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
            'student' => 'student'
        ];
        return $roleMap[strtolower($legacyRole)] ?? 'student';
    }
}
