<?php

namespace Database\Seeders\Affiliate;

use App\Models\Role;
use Illuminate\Database\Seeder;

class PromoterRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Role::firstOrCreate(
            ['slug' => 'promoter'],
            [
                'name' => 'Promoter',
                'description' => 'Affiliate marketing promoter who can earn commissions by referring users',
                'created_by' => 1,
            ]
        );

        $this->command->info('✅ Promoter role created/verified.');
    }
}
