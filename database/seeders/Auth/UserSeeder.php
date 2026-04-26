<?php

namespace Database\Seeders\Auth;

use Database\Seeders\Base\LegacyBaseSeeder;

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
        $studentRoleId = $roleIds['student'] ?? 4;

        // 1. Core System Users (Protected)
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

        $batch = [];
        $batchSize = 500;
        $total = 0;

        // 2. Legacy Migration chunk
        $this->parseSqlStream('ofijancom_meeas.sql', [
            'users' => function ($data) use ($studentRoleId, &$batch, &$total, $batchSize) {
                // Use email or if registration number, use it as is
                $identifier = $this->cleanFieldValue($data['email'] ?? $data['id']);
                if (empty($identifier)) return;

                // Merge fname and lname if both exist, otherwise use name
                $name = trim(($data['fname'] ?? '').' '.($data['lname'] ?? ''));
                if (empty($name)) {
                    $name = $data['name'] ?? 'Legacy User '.$data['id'];
                }

                $batch[] = [
                    'id'            => (int) $data['id'],
                    'email'         => $identifier,
                    'name'          => $name,
                    'password'      => $data['password'] ?? Hash::make('password123'),
                    'role_id'       => $studentRoleId, // FORCED to student as requested
                    'phone_number'  => $data['phone'] ?? null,
                    'is_active'     => true,
                    'created_at'    => $this->parseDate($data['created_at']),
                    'updated_at'    => $this->parseDate($data['updated_at']),
                ];

                if (count($batch) >= $batchSize) {
                    \App\Models\User::upsert($batch, ['id'], ['email', 'name', 'password', 'role_id', 'phone_number', 'is_active', 'updated_at']);
                    $total += count($batch);
                    $batch = [];
                }
            },
        ]);

        // Flush remaining
        if (!empty($batch)) {
            \App\Models\User::upsert($batch, ['id'], ['email', 'name', 'password', 'role_id', 'phone_number', 'is_active', 'updated_at']);
            $total += count($batch);
        }

        // 3. Fallback Sample Users (if sql_splits/users.sql was missing)
        if (User::count() <= 2) { // Only admin and encoder exist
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
                'role_id' => $studentRoleId,
                'is_active' => true,
            ]);
        }

        $this->command->info("Users migrated successfully! Total: {$total}");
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
