<?php

namespace Database\Seeders\Legacy;

use Database\Seeders\Base\LegacyBaseSeeder;

use App\Models\PostComment;

class SqlCommentsSeeder extends LegacyBaseSeeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->parseSqlStream('ofijancom_meeas.sql', [
            'comments' => function (array $data) {
                // Only migrate comments that belong to blogs
                if (isset($data['context_type']) && $data['context_type'] !== 'blog') {
                    return;
                }

                PostComment::withTrashed()->updateOrCreate(
                    ['id' => $data['id']],
                    [
                        'user_id' => $data['user_id'] ?? 1,
                        'post_id' => $data['context_id'] ?? null,
                        'parent_id' => empty($data['parent_id']) ? null : $data['parent_id'],
                        'comment' => empty($data['content']) ? '[Empty Comment]' : $data['content'],
                        'created_at' => $data['created_at'] ?? now(),
                        'updated_at' => $data['updated_at'] ?? now(),
                    ]
                );
            },
        ]);

        $this->command->info('Comments migrated successfully!');
    }
}
