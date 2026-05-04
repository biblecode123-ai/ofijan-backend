<?php

namespace Database\Seeders\Content;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PostMediaSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['id' => '1', 'post_id' => '1', 'media_type' => 'image', 'media_url' => 'https://example.com/posts/media/post-1-image-0.jpg', 'caption' => 'Featured image for: Breaking: Latest Technology Trends in 2026', 'order' => '0', 'created_at' => '2026-04-25 03:49:54', 'updated_at' => '2026-04-25 03:49:54', 'deleted_at' => null],
            ['id' => '2', 'post_id' => '1', 'media_type' => 'file', 'media_url' => 'https://example.com/posts/media/post-1-doc-1.pdf', 'caption' => 'Reference material for: Breaking: Latest Technology Trends in 2026', 'order' => '1', 'created_at' => '2026-04-25 03:49:54', 'updated_at' => '2026-04-25 03:49:54', 'deleted_at' => null],
            ['id' => '3', 'post_id' => '1', 'media_type' => 'video', 'media_url' => 'https://example.com/posts/media/post-1-video-2.mp4', 'caption' => 'Video demonstration for: Breaking: Latest Technology Trends in 2026', 'order' => '2', 'created_at' => '2026-04-25 03:49:54', 'updated_at' => '2026-04-25 03:49:54', 'deleted_at' => null],
            ['id' => '4', 'post_id' => '1', 'media_type' => 'image', 'media_url' => 'https://example.com/posts/media/post-1-image-3.jpg', 'caption' => 'Featured image for: Breaking: Latest Technology Trends in 2026', 'order' => '3', 'created_at' => '2026-04-25 03:49:54', 'updated_at' => '2026-04-25 03:49:54', 'deleted_at' => null],
            ['id' => '5', 'post_id' => '2', 'media_type' => 'video', 'media_url' => 'https://example.com/posts/media/post-2-video-0.mp4', 'caption' => 'Video content for: Top 10 High-Paying Jobs in Technology Sector', 'order' => '0', 'created_at' => '2026-04-25 03:49:54', 'updated_at' => '2026-04-25 03:49:54', 'deleted_at' => null],
            ['id' => '6', 'post_id' => '2', 'media_type' => 'image', 'media_url' => 'https://example.com/posts/media/post-2-image-1.jpg', 'caption' => 'Additional visual content for: Top 10 High-Paying Jobs in Technology Sector', 'order' => '1', 'created_at' => '2026-04-25 03:49:54', 'updated_at' => '2026-04-25 03:49:54', 'deleted_at' => null],
            ['id' => '7', 'post_id' => '2', 'media_type' => 'image', 'media_url' => 'https://example.com/posts/media/post-2-image-2.jpg', 'caption' => 'Featured image for: Top 10 High-Paying Jobs in Technology Sector', 'order' => '2', 'created_at' => '2026-04-25 03:49:54', 'updated_at' => '2026-04-25 03:49:54', 'deleted_at' => null],
            ['id' => '8', 'post_id' => '3', 'media_type' => 'video', 'media_url' => 'https://example.com/posts/media/post-3-video-0.mp4', 'caption' => 'Tutorial video related to: Business Strategy: How to Scale Your Startup in 2026', 'order' => '0', 'created_at' => '2026-04-25 03:49:54', 'updated_at' => '2026-04-25 03:49:54', 'deleted_at' => null],
            ['id' => '9', 'post_id' => '3', 'media_type' => 'file', 'media_url' => 'https://example.com/posts/media/post-3-doc-1.pdf', 'caption' => 'Reference material for: Business Strategy: How to Scale Your Startup in 2026', 'order' => '1', 'created_at' => '2026-04-25 03:49:54', 'updated_at' => '2026-04-25 03:49:54', 'deleted_at' => null],
            ['id' => '10', 'post_id' => '3', 'media_type' => 'image', 'media_url' => 'https://example.com/posts/media/post-3-image-2.jpg', 'caption' => 'Additional visual content for: Business Strategy: How to Scale Your Startup in 2026', 'order' => '2', 'created_at' => '2026-04-25 03:49:54', 'updated_at' => '2026-04-25 03:49:54', 'deleted_at' => null],
            ['id' => '11', 'post_id' => '4', 'media_type' => 'image', 'media_url' => 'https://example.com/posts/media/post-4-image-0.jpg', 'caption' => 'Illustration for: Personal Finance Tips: How to Build Wealth in Your 20s', 'order' => '0', 'created_at' => '2026-04-25 03:49:54', 'updated_at' => '2026-04-25 03:49:54', 'deleted_at' => null],
            ['id' => '12', 'post_id' => '4', 'media_type' => 'image', 'media_url' => 'https://example.com/posts/media/post-4-image-1.jpg', 'caption' => 'Additional visual content for: Personal Finance Tips: How to Build Wealth in Your 20s', 'order' => '1', 'created_at' => '2026-04-25 03:49:54', 'updated_at' => '2026-04-25 03:49:54', 'deleted_at' => null],
            ['id' => '13', 'post_id' => '4', 'media_type' => 'video', 'media_url' => 'https://example.com/posts/media/post-4-video-2.mp4', 'caption' => 'Video content for: Personal Finance Tips: How to Build Wealth in Your 20s', 'order' => '2', 'created_at' => '2026-04-25 03:49:54', 'updated_at' => '2026-04-25 03:49:54', 'deleted_at' => null],
            ['id' => '14', 'post_id' => '5', 'media_type' => 'file', 'media_url' => 'https://example.com/posts/media/post-5-doc-0.pdf', 'caption' => 'Supporting document for: Scientific Breakthrough: New Cancer Treatment Shows Promise', 'order' => '0', 'created_at' => '2026-04-25 03:49:54', 'updated_at' => '2026-04-25 03:49:54', 'deleted_at' => null],
            ['id' => '15', 'post_id' => '5', 'media_type' => 'file', 'media_url' => 'https://example.com/posts/media/post-5-doc-1.pdf', 'caption' => 'Reference material for: Scientific Breakthrough: New Cancer Treatment Shows Promise', 'order' => '1', 'created_at' => '2026-04-25 03:49:54', 'updated_at' => '2026-04-25 03:49:54', 'deleted_at' => null],
            ['id' => '16', 'post_id' => '5', 'media_type' => 'file', 'media_url' => 'https://example.com/posts/media/post-5-doc-2.pdf', 'caption' => 'Additional resources for: Scientific Breakthrough: New Cancer Treatment Shows Promise', 'order' => '2', 'created_at' => '2026-04-25 03:49:54', 'updated_at' => '2026-04-25 03:49:54', 'deleted_at' => null],
            ['id' => '17', 'post_id' => '6', 'media_type' => 'file', 'media_url' => 'https://example.com/posts/media/post-6-doc-0.pdf', 'caption' => 'Supporting document for: Research Study: Impact of Remote Work on Productivity', 'order' => '0', 'created_at' => '2026-04-25 03:49:54', 'updated_at' => '2026-04-25 03:49:54', 'deleted_at' => null],
            ['id' => '18', 'post_id' => '6', 'media_type' => 'video', 'media_url' => 'https://example.com/posts/media/post-6-video-1.mp4', 'caption' => 'Tutorial video related to: Research Study: Impact of Remote Work on Productivity', 'order' => '1', 'created_at' => '2026-04-25 03:49:54', 'updated_at' => '2026-04-25 03:49:54', 'deleted_at' => null],
            ['id' => '19', 'post_id' => '6', 'media_type' => 'file', 'media_url' => 'https://example.com/posts/media/post-6-doc-2.pdf', 'caption' => 'Supporting document for: Research Study: Impact of Remote Work on Productivity', 'order' => '2', 'created_at' => '2026-04-25 03:49:54', 'updated_at' => '2026-04-25 03:49:54', 'deleted_at' => null],
            ['id' => '20', 'post_id' => '7', 'media_type' => 'file', 'media_url' => 'https://example.com/posts/media/post-7-doc-0.pdf', 'caption' => 'Supporting document for: Exam Preparation: 10 Study Tips That Actually Work', 'order' => '0', 'created_at' => '2026-04-25 03:49:55', 'updated_at' => '2026-04-25 03:49:55', 'deleted_at' => null],
            ['id' => '21', 'post_id' => '8', 'media_type' => 'image', 'media_url' => 'https://example.com/posts/media/post-8-image-0.jpg', 'caption' => 'Illustration for: Breaking: Championship Finals Results 2026', 'order' => '0', 'created_at' => '2026-04-25 03:49:55', 'updated_at' => '2026-04-25 03:49:55', 'deleted_at' => null],
            ['id' => '22', 'post_id' => '8', 'media_type' => 'file', 'media_url' => 'https://example.com/posts/media/post-8-doc-1.pdf', 'caption' => 'Additional resources for: Breaking: Championship Finals Results 2026', 'order' => '1', 'created_at' => '2026-04-25 03:49:55', 'updated_at' => '2026-04-25 03:49:55', 'deleted_at' => null],
            ['id' => '23', 'post_id' => '9', 'media_type' => 'image', 'media_url' => 'https://example.com/posts/media/post-9-image-0.jpg', 'caption' => 'Supporting image 0 for: Top 10 Productivity Apps for 2026', 'order' => '0', 'created_at' => '2026-04-25 03:49:55', 'updated_at' => '2026-04-25 03:49:55', 'deleted_at' => null],
        ];

        foreach (array_chunk($data, 200) as $chunk) {
<<<<<<< HEAD
            DB::table('post_media')->insert($chunk);
=======
            DB::table('post_media')->insertOrIgnore($chunk);
>>>>>>> 46cf8ccff3f81434b860da1e8fbf6b2f11669e01
        }
        $this->command->info("Seeded " . count($data) . " records into 'post_media'.");
    }
}
