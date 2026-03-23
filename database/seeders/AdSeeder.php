<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Ad;
use App\Models\User; // assuming the User model is in the same namespace

class AdSeeder extends Seeder
{
    public function run()
    {
        $creators = User::where('role', 'admin')->get();
        
        if ($creators->isEmpty()) {
            $this->command->warn('No admin users found. Please run UserSeeder first.');
            return;
        }

        $ads = [];
        foreach ($creators as $creator) {
            for ($i = 1; $i <= 5; $i++) {
                $ads[] = [
                    'title' => "Advertisement $i",
                    'description' => "This is advertisement $i for promotion",
                    'ad_type' => ['banner', 'popup', 'video', 'text'][rand(0, 3)],
                    'media_url' => 'https://example.com/ad' . $i . '.jpg',
                    'placement' => ['header', 'sidebar', 'footer', 'content'][rand(0, 3)],
                    'start_date' => now()->subDays(rand(1, 30)),
                    'expiration_date' => now()->addDays(rand(30, 90)),
                    'created_by' => $creator->id,
                    'created_at' => now()->subDays(rand(1, 60)),
                    'updated_at' => now()->subDays(rand(1, 60)),
                ];
            }
        }

        foreach (array_chunk($ads, 50) as $chunk) {
            Ad::insert($chunk);
        }
    }
}
