<?php

namespace Database\Seeders\Legacy;

use Database\Seeders\Base\LegacyBaseSeeder;

use App\Models\Post;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Support\Str;

class SqlPostsSeeder extends LegacyBaseSeeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->parseSqlStream('ofijancom_meeas.sql', [
            'blogs' => function (array $data) {
                $post = Post::withTrashed()->updateOrCreate(
                    ['id' => $data['id']],
                    [
                        'title' => empty($data['title']) ? 'Untitled Post' : $data['title'],
                        'slug' => Str::slug(empty($data['title']) ? 'Untitled Post ' . $data['id'] : $data['title']),
                        'content' => empty($data['body']) ? '[No Content]' : $data['body'],
                        'featured_image' => empty($data['image']) ? null : $data['image'],
                        'author_id' => 1, // Defaulting to Admin as requested
                        'status' => 'published',
                        'published_at' => $data['created_at'] ?? now(),
                        'created_at' => $data['created_at'] ?? now(),
                        'updated_at' => $data['updated_at'] ?? now(),
                    ]
                );

                // Handle Categories
                if (!empty($data['categories'])) {
                    $categoryNames = explode(',', $data['categories']);
                    $categoryIds = [];
                    foreach ($categoryNames as $name) {
                        $name = trim($name);
                        if (empty($name)) continue;
                        
                        $category = Category::firstOrCreate(
                            ['name' => $name],
                            ['slug' => Str::slug($name)]
                        );
                        $categoryIds[] = $category->id;
                    }
                    $post->categories()->sync($categoryIds);
                }

                // Handle Tags
                if (!empty($data['tags'])) {
                    $tagNames = explode(',', $data['tags']);
                    $tagIds = [];
                    foreach ($tagNames as $name) {
                        $name = trim($name, " #\t\n\r\0\x0B"); // Strip '#' and whitespace
                        if (empty($name)) continue;

                        $tag = Tag::firstOrCreate(
                            ['name' => $name],
                            ['slug' => Str::slug($name)]
                        );
                        $tagIds[] = $tag->id;
                    }
                    $post->tags()->sync($tagIds);
                }
            }
        ]);

        $this->command->info("Blogs migrated successfully!");
    }
}
