<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\PostMedia;
use Illuminate\Database\Seeder;

class PostMediaSeeder extends Seeder
{
    public function run()
    {
        $posts = Post::all();

        foreach ($posts as $post) {
            if (rand(0, 1)) {
                PostMedia::firstOrCreate([
                    'post_id' => $post->id,
                    'media_url' => 'https://example.com/posts/media/sample' . rand(1, 5) . '.jpg',
                    'media_type' => 'image',
                    'caption' => 'Sample media for ' . $post->title,
                    'order' => rand(0, 5),
                ]);
            }
        }
        
        $this->command->info('Post media seeded successfully!');
    }
}
