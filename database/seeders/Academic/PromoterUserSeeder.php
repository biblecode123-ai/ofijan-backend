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

        // Create promoter user — never create known-password accounts on production.
        $promoterUser = User::where('email', 'promoter@ofijan.com')->withTrashed()->first();
        if (! $promoterUser && app()->environment('production')) {
            $this->command->info('Promoter user does not exist — skipped creation on production.');
            return;
        }
        if (! $promoterUser) {
            $promoterUser = User::create([
                'name' => 'Promoter User',
                'email' => 'promoter@ofijan.com',
                'password' => Hash::make('Password@123'),
                'role_id' => $promoterRole->id,
                'is_active' => 1,
                'email_verified' => 1,
            ]);
            $this->command->info('Created promoter user: promoter@ofijan.com');
        } else {
            if ($promoterUser->trashed()) {
                $promoterUser->restore();
            }
            $promoterUser->update([
                'role_id' => $promoterRole->id,
                'is_active' => 1,
                'email_verified' => 1,
            ]);
            $this->command->info('Promoter user already exists, role verified.');
        }

        $userId = $promoterUser->id;

        // Create promoter profile
        if ($userId && !DB::table('promoter_profiles')->where('user_id', $userId)->exists()) {
            // Generate a unique promoter code
            $code = 'PROMO-' . strtoupper(substr(md5(uniqid()), 0, 6));

            DB::table('promoter_profiles')->insert([
                'user_id' => $userId,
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
