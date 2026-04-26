<?php

namespace Database\Seeders\Content;

use App\Models\Post;
use App\Models\PostMedia;
use Illuminate\Database\Seeder;

class PostMediaSeeder extends Seeder
{
    public function run()
    {
        $posts = Post::all();

        foreach ($posts as $post) {
            // Create multiple media items for each post
            // Only use valid enum values: ['image', 'video', 'file']
            $mediaTypes = ['image', 'video', 'file'];
            $mediaCount = rand(1, 4); // 1-4 media items per post

            for ($i = 0; $i < $mediaCount; $i++) {
                $mediaType = $mediaTypes[array_rand($mediaTypes)];
                
                // Double-check we're using a valid enum value
                if (!in_array($mediaType, ['image', 'video', 'file'])) {
                    $mediaType = 'file'; // fallback to safe default
                }
                
                $mediaUrl = $this->generateMediaUrl($mediaType, $post->id, $i);
                
                PostMedia::firstOrCreate([
                    'post_id' => $post->id,
                    'media_url' => $mediaUrl,
                    'media_type' => $mediaType,
                    'caption' => $this->generateMediaCaption($mediaType, $post->title, $i),
                    'order' => $i,
                ]);
            }
        }
        
        $this->command->info('Post media seeded successfully with multiple media types!');
    }

    /**
     * Generate appropriate media URL based on type.
     */
    private function generateMediaUrl(string $type, int $postId, int $index): string
    {
        $baseUrl = 'https://example.com/posts/media';
        
        switch ($type) {
            case 'image':
                return "{$baseUrl}/post-{$postId}-image-{$index}.jpg";
            case 'video':
                return "{$baseUrl}/post-{$postId}-video-{$index}.mp4";
            case 'file':
                return "{$baseUrl}/post-{$postId}-doc-{$index}.pdf";
            default:
                return "{$baseUrl}/post-{$postId}-media-{$index}.jpg";
        }
    }

    /**
     * Generate appropriate caption based on media type.
     */
    private function generateMediaCaption(string $type, string $postTitle, int $index): string
    {
        $captions = [
            'image' => [
                "Featured image for: {$postTitle}",
                "Supporting image {$index} for: {$postTitle}",
                "Additional visual content for: {$postTitle}",
                "Illustration for: {$postTitle}",
            ],
            'video' => [
                "Video demonstration for: {$postTitle}",
                "Tutorial video related to: {$postTitle}",
                "Video content for: {$postTitle}",
            ],
            'file' => [
                "Supporting document for: {$postTitle}",
                "Additional resources for: {$postTitle}",
                "Reference material for: {$postTitle}",
            ],
        ];

        $typeCaptions = $captions[$type] ?? $captions['image'];
        return $typeCaptions[array_rand($typeCaptions)];
    }
}
