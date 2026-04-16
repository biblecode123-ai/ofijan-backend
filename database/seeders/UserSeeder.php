<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Faker\Factory as Faker;
use Carbon\Carbon;
use Illuminate\Support\Facades\Schema;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $faker = Faker::create();

        // Create admin user (using updateOrCreate to ensure correct role is set)
        User::updateOrCreate(
            ['email' => 'admin@ofijan.com'],
            [
                'name' => 'አስታዋቂ ተጠቃሚ',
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
                'name' => 'ኤንኮድር ተጠቃሚ',
                'password' => Hash::make('password123'),
                'role' => 'encoder',
                'telegram_username' => 'encoder',
                'telegram_chat_id' => 123456790,
                'is_active' => true,
            ]
        );

        // Create specific user Dagem (will become premium through subscription in SubscriptionSeeder)
        $dagem = User::updateOrCreate(
            ['email' => 'dagem@ofijan.com'],
            [
                'name' => 'ዳገም',
                'password' => Hash::make('password123'),
                'role' => 'student',
                'telegram_username' => 'ofijan',
                'telegram_chat_id' => '1387664408',
                'is_premium' => false, // Will be set true by SubscriptionSeeder only if has paid subscription
                'is_active' => true,
            ]
        );

        // Create teacher user
        User::updateOrCreate(
            ['email' => 'teacher@ofijan.com'],
            [
                'name' => 'መምህር',
                'password' => Hash::make('password123'),
                'role' => 'teacher',
                'telegram_username' => 'teacher',
                'telegram_chat_id' => 123456791,
                'is_active' => true,
            ]
        );

        // Create sample students
        $sampleStudents = [
            ['email' => 'john@ofijan.com', 'name' => 'ዮሐንስ ደምስ'],
            ['email' => 'jane@ofijan.com', 'name' => 'ጄን ደምስ'],
            ['email' => 'bob@ofijan.com', 'name' => 'ቦብ ስሚዝ'],
        ];

        foreach ($sampleStudents as $student) {
            $userData = [
                'name' => $student['name'],
                'password' => Hash::make('password123'),
                'role' => 'student',
                'telegram_username' => strtolower(str_replace(' ', '.', $student['name'])),
                'telegram_chat_id' => $faker->numberBetween(100000000, 999999999),
                'avatar' => 'https://i.pravatar.cc/150?u=' . md5($student['email']),
                'is_active' => true,
            ];
            
            // Only add columns that actually exist in users table
            if (Schema::hasColumn('users', 'phone_number')) {
                $userData['phone_number'] = $faker->phoneNumber;
            }
            
            User::updateOrCreate(
                ['email' => $student['email']],
                $userData
            );
        }

        // Create 50 random students (premium status will be set by SubscriptionSeeder)
        $ethiopianNames = [
            'አምስት ነጋሽ', 'ታምራት ተስፋዬ', 'ይድሮ ማሞ', 'ሚካኤል ጌታቸው', 'አብርሃም ወርቁ',
            'ገብረንጻዬድንጻይ', 'ሰሎምን ተመስገን', 'ነገሮም በቀለ', 'ሐይማኖት ካሣ', 'ደረጄ አለማ',
            'ፀጋዬ አስማት', 'ንጉሥ ጊዮርጊስ', 'አማኑኤል ዘለቀ', 'ብርሃን ጎርጊዮ', 'ሰይፍ አርጋይ',
            'ንኡስ ነፃነት', 'ግርማይ ተክለሃይም', 'ወንድምአገን', 'አዲስ ገብርኤል', 'ተንሳኤ ደምሴ',
            'አለምአደርግድን', 'ሙሉጌታዊት ከበደ', 'ወርቅነህ ነጋሲ', 'ገዛንያስ ብርሃኔ', 'አስፋው ገመቹ',
            'ዘርዐይት ተስፋማርያም', 'ማርያም ጌታሁን', 'ሲሳይ አለማ', 'ቶማስ አስማር', 'ካራ አለማ',
            'ፊታውራሪ አለማ', 'ታንሳይ ወርቅ', 'እስማኤል አሚን', 'ሎንዚ ብርሃን', 'ሃምባ ነጋሽ',
            'አዘነጋነህ ይንበረን', 'ማሕረን አምሓር', 'ኤርሚያስ አዱኛ', 'ደንግል አምላክ', 'ምስጋና ተስፋዬ',
            'ስሜን ወርቅ', 'ዓለምብርሃን ገርጂ', 'ነፃነት ወርቅ', 'ሰማያዊት አስገድ', 'ብሕተሰማ ነገሩ',
            'ኢያሱ አበበ', 'ካሊታ ስምዐት', 'አገናኝ ደምሴ', 'አስበርሃም ድንቁ', 'ጥሩነህ በቀለ',
        ];

        for ($i = 0; $i < 50; $i++) {
            $email = $faker->unique()->safeEmail;
            $ethiopianName = $ethiopianNames[$i % count($ethiopianNames)];
            $userData = [
                'name' => $ethiopianName . ' ' . ($i + 1),
                'password' => Hash::make('password123'),
                'role' => 'student',
                'telegram_username' => $faker->userName,
                'telegram_chat_id' => $faker->boolean(80) ? $faker->numberBetween(100000000, 999999999) : null,
                'avatar' => $faker->boolean(50) ? 'https://i.pravatar.cc/150?u=' . md5($email) : null,
                'is_premium' => false, // Premium only through paid subscriptions
            ];
            
            // Only add columns that actually exist in users table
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
