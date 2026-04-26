<?php

namespace Database\Seeders\Content;

use App\Models\Post;
use App\Models\PostLike;
use App\Models\User;
use Illuminate\Database\Seeder;

class PostLikeSeeder extends Seeder
{
    public function run()
    {
        $users = User::all();
        $posts = Post::all();

        foreach ($posts as $post) {
            $randomUsers = $users->random(min(5, $users->count()));
            foreach ($randomUsers as $user) {
                PostLike::firstOrCreate([
                    'post_id' => $post->id,
                    'user_id' => $user->id,
                ]);
            }
        }
        
        $this->command->info('Post likes seeded successfully!');
    }
}
