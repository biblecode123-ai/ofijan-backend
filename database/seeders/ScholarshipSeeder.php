<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Scholarship;
use App\Models\ScholarshipType;
use App\Models\User;

class ScholarshipSeeder extends Seeder
{
    public function run()
    {
        $types = ScholarshipType::all();
        $admin = User::where('role', 'admin')->first();
        
        if ($types->isEmpty()) {
            $this->command->warn('No scholarship types found. Please run ScholarshipTypeSeeder first.');
            return;
        }

        if (!$admin) {
            $this->command->warn('No admin user found. Please run UserSeeder first.');
            return;
        }

        $scholarships = [];
        foreach ($types as $type) {
            for ($i = 1; $i <= 3; $i++) {
                $scholarships[] = [
                    'scholarship_type_id' => $type->id,
                    'title' => ucfirst($type->name) . " Award $i",
                    'description' => "Scholarship for outstanding " . strtolower($type->name) . " achievement",
                    'funding_type' => ['fully_funded', 'partially_funded', 'paid'][rand(0, 2)],
                    'target_countries' => 'Ethiopia, Kenya, USA, Germany',
                    'country' => 'USA',
                    'deadline' => now()->addMonths(rand(1, 12)),
                    'application_link' => 'https://example.com/apply',
                    'created_by' => $admin->id,
                    'is_active' => true,
                    'created_at' => now()->subDays(rand(1, 180)),
                    'updated_at' => now()->subDays(rand(1, 180)),
                ];
            }
        }

        foreach (array_chunk($scholarships, 50) as $chunk) {
            Scholarship::insert($chunk);
        }
    }
}
