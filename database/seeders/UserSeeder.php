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

        // Create 30 random students
        for ($i = 0; $i < 30; $i++) {
            User::firstOrCreate(
                ['email' => $faker->unique()->safeEmail],
                [
                    'name' => $faker->name,
                    'password' => Hash::make('password123'),
                    'role' => 'student',
                    'telegram_username' => $faker->userName,
                    'telegram_chat_id' => $faker->numberBetween(100000000, 999999999),
                    'is_premium' => $faker->boolean(30), // 30% are premium
                    'premium_expires_at' => $faker->boolean(30) ? now()->addDays(rand(1, 90)) : null,
                ]
            );
        }

        $this->command->info('30 extra students seeded successfully!');
        $this->command->info('Admin: admin@ofijan.com / password123');
        $this->command->info('Encoder: encoder@ofijan.com / password123');
        $this->command->info('Sample Students: john@ofijan.com, jane@ofijan.com, bob@ofijan.com / password123');

        $this->command->info('Users seeded successfully!');
        $this->command->info('Admin: admin@ofijan.com / password123');
        $this->command->info('Encoder: encoder@ofijan.com / password123');
        $this->command->info('Students: john@ofijan.com, jane@ofijan.com, bob@ofijan.com / password123');
    }
}
