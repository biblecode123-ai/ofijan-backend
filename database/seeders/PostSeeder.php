<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PostSeeder extends LegacyBaseSeeder
{
    public function run(): void
    {
        // Get admin as fallback author
        $admin = User::whereHas('role', fn ($q) => $q->where('slug', 'admin'))->first();
        $adminId = $admin ? $admin->id : 1;

        // Pre-fetch all user IDs for fast lookup
        $validUserIds = User::pluck('id')->flip()->toArray();

        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        // ─── Phase 1: Seed Posts from legacy blogs ────────────────────────────
        $this->command->info('Seeding posts from legacy blogs...');

        $postBatch   = [];
        $batchSize   = 100;
        $totalPosts  = 0;

        $this->parseSqlStream('ofijancom_meeas.sql', [
            'blogs' => function (array $data) use ($adminId, $validUserIds, &$postBatch, &$totalPosts, $batchSize) {
                $title = $this->cleanFieldValue($data['title'] ?? '');
                if (empty($title)) return;

                $content = $data['body'] ?? $data['content'] ?? $data['description'] ?? '';
                $slug    = Str::slug($title) . '-' . $data['id'];
                $authorId = !empty($data['user_id']) && isset($validUserIds[(int)$data['user_id']])
                    ? (int) $data['user_id']
                    : $adminId;

                $postBatch[] = [
                    'id'            => (int) $data['id'],
                    'title'         => $title,
                    'slug'          => $slug,
                    'content'       => $content,
                    'excerpt'       => $data['excerpt'] ?? Str::limit(strip_tags($content), 200),
                    'featured_image'=> $data['image'] ?? $data['thumbnail'] ?? $data['cover_image'] ?? null,
                    'author_id'     => $authorId,
                    'status'        => ($data['status'] ?? 1) == 1 ? 'published' : 'draft',
                    'is_featured'   => (bool) ($data['is_featured'] ?? false),
                    'shares_count'  => (int) ($data['shares'] ?? $data['shares_count'] ?? 0),
                    'published_at'  => $this->parseDate($data['created_at']),
                    'created_at'    => $this->parseDate($data['created_at']),
                    'updated_at'    => $this->parseDate($data['updated_at']),
                ];

                if (count($postBatch) >= $batchSize) {
                    DB::table('posts')->insertOrIgnore($postBatch);
                    $totalPosts += count($postBatch);
                    $postBatch   = [];
                }
            },
        ]);

        // Flush remaining posts
        if (!empty($postBatch)) {
            DB::table('posts')->insertOrIgnore($postBatch);
            $totalPosts += count($postBatch);
        }

        $this->command->info("Posts seeded: {$totalPosts}");

        // ─── Phase 2: Seed Comments from legacy comments ──────────────────────
        $this->command->info('Seeding comments from legacy comments...');

        // Pre-fetch valid post IDs
        $validPostIds = DB::table('posts')->pluck('id')->flip()->toArray();

        $commentBatch   = [];
        $totalComments  = 0;

        $this->parseSqlStream('ofijancom_meeas.sql', [
            'comments' => function (array $data) use ($validUserIds, $validPostIds, $adminId, &$commentBatch, &$totalComments, $batchSize) {
                // Map to post_id — legacy may use blog_id or post_id
                $postId = !empty($data['blog_id'])  ? (int) $data['blog_id']
                        : (!empty($data['post_id']) ? (int) $data['post_id'] : null);

                if (!$postId || !isset($validPostIds[$postId])) return;

                $commentText = $this->cleanFieldValue($data['comment'] ?? $data['body'] ?? $data['content'] ?? '');
                if (empty($commentText)) return;

                $userId = !empty($data['user_id']) && isset($validUserIds[(int)$data['user_id']])
                    ? (int) $data['user_id']
                    : $adminId;

                $commentBatch[] = [
                    'id'         => (int) $data['id'],
                    'post_id'    => $postId,
                    'user_id'    => $userId,
                    'comment'    => $commentText,
                    'parent_id'  => !empty($data['parent_id']) ? (int) $data['parent_id'] : null,
                    'created_at' => $this->parseDate($data['created_at']),
                    'updated_at' => $this->parseDate($data['updated_at']),
                ];

                if (count($commentBatch) >= $batchSize) {
                    DB::table('post_comments')->insertOrIgnore($commentBatch);
                    $totalComments += count($commentBatch);
                    $commentBatch   = [];
                }
            },
        ]);

        // Flush remaining comments
        if (!empty($commentBatch)) {
            DB::table('post_comments')->insertOrIgnore($commentBatch);
            $totalComments += count($commentBatch);
        }

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $this->command->info("Comments seeded: {$totalComments}");
        $this->command->info('Posts total in DB: ' . DB::table('posts')->count());
        $this->command->info('Comments total in DB: ' . DB::table('post_comments')->count());
    }
}
