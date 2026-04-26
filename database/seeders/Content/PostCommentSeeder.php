<?php

namespace Database\Seeders\Content;

use App\Models\Post;
use App\Models\PostComment;
use App\Models\User;
use Illuminate\Database\Seeder;
use Faker\Factory;

class PostCommentSeeder extends Seeder
{
    public function run()
    {
        $faker = Factory::create();
        $users = User::all();
        $posts = Post::all();

        foreach ($posts as $post) {
            $numComments = rand(2, 5);
            for ($i = 0; $i < $numComments; $i++) {
                PostComment::firstOrCreate([
                    'post_id' => $post->id,
                    'user_id' => $users->random()->id,
                    'comment' => $faker->paragraph,
                ]);
            }
        }
        
        $this->command->info('Post comments seeded successfully!');
    }
}
