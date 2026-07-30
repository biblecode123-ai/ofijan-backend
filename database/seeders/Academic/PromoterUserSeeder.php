<?php

namespace Database\Seeders\Academic;

use App\Models\User;
use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class PromoterUserSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding promoter user...');

        // Find or create the promoter role
        $promoterRole = Role::where('slug', 'promoter')->first();
        if (!$promoterRole) {
            $promoterRole = Role::create([
                'name' => 'Promoter',
                'slug' => 'promoter',
                'description' => 'Affiliate marketing promoter who can earn commissions by referring users',
                'created_by' => 1,
            ]);
            $this->command->info('Created promoter role.');
        }

        // Create promoter user
        $promoterUser = User::firstOrCreate(
            ['email' => 'promoter@ofijan.com'],
            [
                'name' => 'Promoter User',
                'password' => Hash::make('Password@123'),
                'role_id' => $promoterRole->id,
                'is_active' => 1,
                'email_verified' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        if ($promoterUser->wasRecentlyCreated) {
            $this->command->info('Created promoter user: promoter@ofijan.com');
        } else {
            // Update role in case it was wrong
            $promoterUser->update(['role_id' => $promoterRole->id]);
            $this->command->info('Promoter user already exists, role verified.');
        }

        // Create promoter profile
        if (!DB::table('promoter_profiles')->where('user_id', $promoterUser->id)->exists()) {
            // Generate a unique promoter code
            $code = 'PROMO-' . strtoupper(substr(md5(uniqid()), 0, 6));

            DB::table('promoter_profiles')->insert([
                'user_id' => $promoterUser->id,
                'promoter_code' => $code,
                'commission_rate' => 10.00,
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $this->command->info('Created promoter profile with code: ' . $code);
        } else {
            $this->command->info('Promoter profile already exists.');
        }

        $this->command->info('✅ Promoter user seeded successfully!');
        $this->command->info('   Email: promoter@ofijan.com');
        $this->command->info('   Password: Password@123');
    }
}
