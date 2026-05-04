<?php

namespace Database\Seeders\Content;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PostTagSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['id' => '1', 'post_id' => '1', 'tag_id' => '6', 'created_at' => null, 'updated_at' => null],
            ['id' => '2', 'post_id' => '2', 'tag_id' => '6', 'created_at' => null, 'updated_at' => null],
            ['id' => '3', 'post_id' => '3', 'tag_id' => '6', 'created_at' => null, 'updated_at' => null],
            ['id' => '4', 'post_id' => '4', 'tag_id' => '6', 'created_at' => null, 'updated_at' => null],
            ['id' => '5', 'post_id' => '5', 'tag_id' => '6', 'created_at' => null, 'updated_at' => null],
            ['id' => '6', 'post_id' => '6', 'tag_id' => '6', 'created_at' => null, 'updated_at' => null],
            ['id' => '7', 'post_id' => '7', 'tag_id' => '6', 'created_at' => null, 'updated_at' => null],
            ['id' => '8', 'post_id' => '7', 'tag_id' => '5', 'created_at' => null, 'updated_at' => null],
            ['id' => '9', 'post_id' => '8', 'tag_id' => '6', 'created_at' => null, 'updated_at' => null],
            ['id' => '10', 'post_id' => '9', 'tag_id' => '6', 'created_at' => null, 'updated_at' => null],
        ];

        foreach (array_chunk($data, 200) as $chunk) {
<<<<<<< HEAD
            DB::table('post_tags')->insert($chunk);
=======
            DB::table('post_tags')->insertOrIgnore($chunk);
>>>>>>> 46cf8ccff3f81434b860da1e8fbf6b2f11669e01
        }
        $this->command->info("Seeded " . count($data) . " records into 'post_tags'.");
    }
}
