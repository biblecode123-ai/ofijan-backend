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
        $faker = \Faker\Factory::create();

        // Create admin user (using updateOrCreate to ensure correct role is set)
        User::updateOrCreate(
            ['email' => 'admin@ofijan.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'telegram_username' => 'admin',
                'telegram_chat_id' => 123456789,
                'is_active' => true,
            ]
        );

        // Create encoder user (using updateOrCreate to ensure correct role is set)
        User::updateOrCreate(
            ['email' => 'encoder@ofijan.com'],
            [
                'name' => 'Encoder User',
                'password' => Hash::make('password123'),
                'role' => 'encoder',
                'telegram_username' => 'encoder',
                'telegram_chat_id' => 123456790,
                'is_active' => true,
            ]
        );

        // Create sample students
        $sampleStudents = [
            ['email' => 'john@ofijan.com', 'name' => 'John Doe'],
            ['email' => 'jane@ofijan.com', 'name' => 'Jane Doe'],
            ['email' => 'bob@ofijan.com', 'name' => 'Bob Smith'],
        ];

        foreach ($sampleStudents as $student) {
            User::updateOrCreate(
                ['email' => $student['email']],
                [
                    'name' => $student['name'],
                    'password' => Hash::make('password123'),
                    'role' => 'student',
                    'telegram_username' => strtolower(str_replace(' ', '.', $student['name'])),
                    'telegram_chat_id' => $faker->numberBetween(100000000, 999999999),
                    'is_active' => true,
                ]
            );
        }

        // Create 30 random students (using updateOrCreate to ensure correct role is set)
        for ($i = 0; $i < 30; $i++) {
            User::updateOrCreate(
                ['email' => $faker->unique()->safeEmail],
                [
                    'name' => $faker->name,
                    'password' => Hash::make('password123'),
                    'role' => 'student',
                    'telegram_username' => $faker->userName,
                    'telegram_chat_id' => $faker->numberBetween(100000000, 999999999),
                    'is_premium' => $faker->boolean(30), // 30% are premium
                    'premium_expires_at' => $faker->boolean(30) ? now()->addDays(rand(1, 90)) : null,
                    'is_active' => true,
                ]
            );
        }

        $this->command->info('Admin: admin@ofijan.com / password123');
        $this->command->info('Encoder: encoder@ofijan.com / password123');
        $this->command->info('Sample Students: john@ofijan.com, jane@ofijan.com, bob@ofijan.com / password123');
        $this->command->info('30 extra students seeded successfully!');
        $this->command->info('Users seeded successfully!');
    }
}
