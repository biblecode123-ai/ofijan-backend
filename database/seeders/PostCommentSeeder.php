<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\PostComment;
use App\Models\User;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class PostCommentSeeder extends Seeder
{
    public function run()
    {
        $faker = Faker::create();
        $users = User::all();
        $posts = Post::all();

        foreach ($posts as $post) {
            $numComments = rand(2, 5);
            for ($i = 0; $i < $numComments; $i++) {
                PostComment::create([
                    'post_id' => $post->id,
                    'user_id' => $users->random()->id,
                    'comment' => $faker->paragraph,
                ]);
            }
        }
    }
}
