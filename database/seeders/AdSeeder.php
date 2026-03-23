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

        $faker = \Faker\Factory::create();
        $ads = [];
        
        foreach ($creators as $creator) {
            for ($i = 1; $i <= 20; $i++) {
                $type = $faker->randomElement(['banner', 'popup', 'video', 'text']);
                $ads[] = [
                    'title' => $faker->catchPhrase,
                    'description' => $faker->paragraph(2),
                    'ad_type' => $type,
                    'media_url' => $type === 'video' ? 'https://example.com/video.mp4' : $faker->imageUrl(800, 600, 'business'),
                    'placement' => $faker->randomElement(['header', 'sidebar', 'footer', 'content']),
                    'start_date' => now()->subDays(rand(1, 60)),
                    'expiration_date' => now()->addDays(rand(30, 365)),
                    'created_by' => $creator->id,
                    'created_at' => now()->subDays(rand(1, 90)),
                    'updated_at' => now()->subDays(rand(1, 90)),
                ];
            }
        }

        foreach (array_chunk($ads, 50) as $chunk) {
            Ad::insert($chunk);
        }
    }
}
