<?php

namespace Database\Seeders;

use App\Models\User;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create();

        User::updateOrCreate(
            ['email' => 'admin@ofijan.com'],
            [
                'name' => 'Asfaw Tenagash',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'telegram_username' => 'admin',
                'telegram_chat_id' => 123456789,
                'is_active' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'encoder@ofijan.com'],
            [
                'name' => 'Enkodedu Tekelu',
                'password' => Hash::make('password123'),
                'role' => 'encoder',
                'telegram_username' => 'encoder',
                'telegram_chat_id' => 123456790,
                'is_active' => true,
            ]
        );

        $dagem = User::updateOrCreate(
            ['email' => 'dagem@ofijan.com'],
            [
                'name' => 'Dagem',
                'password' => Hash::make('password123'),
                'role' => 'student',
                'telegram_username' => 'ofijan',
                'telegram_chat_id' => '1387664408',
                'is_premium' => false,
                'is_active' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'teacher@ofijan.com'],
            [
                'name' => 'Memhir Alemu',
                'password' => Hash::make('password123'),
                'role' => 'teacher',
                'telegram_username' => 'teacher',
                'telegram_chat_id' => 123456791,
                'is_active' => true,
            ]
        );

        $sampleStudents = [
            ['email' => 'john@ofijan.com', 'name' => 'Yohannes Demis'],
            ['email' => 'jane@ofijan.com', 'name' => 'Jane Demis'],
            ['email' => 'bob@ofijan.com', 'name' => 'Bob Simizu'],
        ];

        foreach ($sampleStudents as $student) {
            $userData = [
                'name' => $student['name'],
                'password' => Hash::make('password123'),
                'role' => 'student',
                'telegram_username' => strtolower(str_replace(' ', '.', $student['name'])),
                'telegram_chat_id' => $faker->numberBetween(100000000, 999999999),
                'avatar' => 'https://i.pravatar.cc/150?u='.md5($student['email']),
                'is_active' => true,
            ];

            if (Schema::hasColumn('users', 'phone_number')) {
                $userData['phone_number'] = $faker->phoneNumber;
            }

            User::updateOrCreate(
                ['email' => $student['email']],
                $userData
            );
        }

        $ethiopianNames = [
            'Amsalu Negash', 'Tamirat Tesfaye', 'Yidiro Mamo', 'Mikale Getachew', 'Abraham Warku',
            'GebreNzikzy Denyaznik', 'Solomon Temsge', 'Negerom Bekele', 'Hayimat Kasa', 'Dereje Alema',
            'Tsegaye Asmate', 'Negus Giyorgis', 'Amanuel Zetale', 'Berhan Gorkio', 'Seyif Arigay',
            'Nikus Nasirt', 'Girmay Teklehayiman', 'Wendimna Agena', 'Adis Gebriel', 'Tensai Demsu',
            'Alemu Almaderged', 'Mulugeta Kebede', 'Werkuhegn Nguse', 'Gezahign Birhane', 'Asfaw Gemtuch',
            'Zerihun Teshome', 'Mariam Getahun', 'Sisay Alemu', 'Tomas Asmare', 'Kara Alema',
            'Fetaw Addisu', 'Tansi Warku', 'Ismail Amine', 'Luz Bright', 'Hamba Negash',
            'Aznet Yihun', 'Mahin Amheir', 'Ermyas Aduna', 'Denkel Amelak', 'Mesganaw Tesfaye',
            'Semen Warku', 'Alemnew Gerji', 'Nasirt Warku', 'Saymawird Almad', 'Bihutesh Negaru',
            'Iyasu Abeab', 'Kalisa Smet', 'Agenagn Demisu', 'Asmare Denkulu', 'Turuwon Beqele',
        ];

        for ($i = 0; $i < 50; $i++) {
            $email = $faker->unique()->safeEmail;
            $ethiopianName = $ethiopianNames[$i % count($ethiopianNames)];
            $userData = [
                'name' => $ethiopianName.' '.($i + 1),
                'password' => Hash::make('password123'),
                'role' => 'student',
                'telegram_username' => $faker->userName,
                'telegram_chat_id' => $faker->boolean(80) ? $faker->numberBetween(100000000, 999999999) : null,
                'avatar' => $faker->boolean(50) ? 'https://i.pravatar.cc/150?u='.md5($email) : null,
                'is_premium' => false,
            ];

            if (Schema::hasColumn('users', 'phone_number')) {
                $userData['phone_number'] = $faker->boolean(70) ? $faker->phoneNumber : null;
            }
            if (Schema::hasColumn('users', 'is_active')) {
                $userData['is_active'] = $faker->boolean(95);
            }

            User::updateOrCreate(
                ['email' => $email],
                $userData
            );
        }

        $this->command->info('Admin: admin@ofijan.com / password123');
        $this->command->info('Encoder: encoder@ofijan.com / password123');
        $this->command->info('Teacher: teacher@ofijan.com / password123');
        $this->command->info('Premium Dagem: dagem@ofijan.com / password123');
        $this->command->info('Sample Students: john@ofijan.com, jane@ofijan.com, bob@ofijan.com / password123');
        $this->command->info('50 random extra students seeded successfully!');
        $this->command->info('Users seeded successfully!');
    }
}
