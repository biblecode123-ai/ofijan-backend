<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Create admin user
        User::firstOrCreate(
            ['email' => 'admin@ofijan.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'telegram_username' => 'admin_telegram',
                'telegram_chat_id' => '123456789',
            ]
        );

        // Create encoder user
        User::firstOrCreate(
            ['email' => 'encoder@ofijan.com'],
            [
                'name' => 'Encoder User',
                'password' => Hash::make('password123'),
                'role' => 'encoder',
                'telegram_username' => 'encoder_telegram',
                'telegram_chat_id' => '987654321',
            ]
        );

        // Create student users
        $students = [
            [
                'name' => 'John Student',
                'email' => 'john@ofijan.com',
                'password' => Hash::make('password123'),
                'role' => 'student',
                'telegram_username' => 'john_telegram',
                'telegram_chat_id' => '111111111',
            ],
            [
                'name' => 'Jane Student',
                'email' => 'jane@ofijan.com',
                'password' => Hash::make('password123'),
                'role' => 'student',
                'telegram_username' => 'jane_telegram',
                'telegram_chat_id' => '222222222',
            ],
            [
                'name' => 'Bob Student',
                'email' => 'bob@ofijan.com',
                'password' => Hash::make('password123'),
                'role' => 'student',
                'telegram_username' => 'bob_telegram',
                'telegram_chat_id' => '333333333',
            ],
        ];

        foreach ($students as $student) {
            User::firstOrCreate(
                ['email' => $student['email']],
                $student
            );
        }

        $this->command->info('Users seeded successfully!');
        $this->command->info('Admin: admin@ofijan.com / password123');
        $this->command->info('Encoder: encoder@ofijan.com / password123');
        $this->command->info('Students: john@ofijan.com, jane@ofijan.com, bob@ofijan.com / password123');
    }
}
