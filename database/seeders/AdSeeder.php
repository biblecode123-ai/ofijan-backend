<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Ad;
use App\Models\User; // assuming the User model is in the same namespace
use Faker\Factory;
use Carbon\Carbon;

class AdSeeder extends Seeder
{
    public function run()
    {
        $creators = User::where('role', 'admin')->get();

        if ($creators->isEmpty()) {
            $this->command->warn('No admin users found. Please run UserSeeder first.');
            return;
        }

        $faker = Factory::create();
        $ads = [];

        // Use predefined video URLs for a bit more realism
        $videoUrls = [
            'https://www.w3schools.com/html/mov_bbb.mp4',
            'https://interactive-examples.mdn.mozilla.net/media/cc0-videos/flower.mp4'
        ];

        foreach ($creators as $creator) {
            for ($i = 1; $i <= 30; $i++) { // Increased from 20 to 30
                $type = $faker->randomElement(['banner', 'popup', 'video', 'text']);

                $mediaUrl = $type === 'video'
                    ? $faker->randomElement($videoUrls)
                    : 'https://picsum.photos/seed/' . $faker->uuid() . '/800/600';

                $ads[] = [
                    'title' => rtrim($faker->sentence(rand(4, 8)), '.'),
                    'description' => $faker->realText(rand(100, 250)),
                    'ad_type' => $type,
                    'media_url' => $mediaUrl,
                    'placement' => $faker->randomElement(['header', 'sidebar', 'footer', 'content']),
                    'start_date' => Carbon::now()->subDays(rand(1, 60)),
                    'expiration_date' => Carbon::now()->addDays(rand(30, 365)),
                    'created_by' => $creator->id,
                    'created_at' => Carbon::now()->subDays(rand(1, 90)),
                    'updated_at' => Carbon::now()->subDays(rand(1, 90)),
                ];
            }
        }

        foreach (array_chunk($ads, 50) as $chunk) {
            Ad::insert($chunk);
        }
    }
}
