<?php

namespace Database\Seeders\Content;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PostCategorySeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['id' => '1', 'post_id' => '1', 'category_id' => '15', 'created_at' => null, 'updated_at' => null],
            ['id' => '2', 'post_id' => '1', 'category_id' => '10', 'created_at' => null, 'updated_at' => null],
            ['id' => '3', 'post_id' => '2', 'category_id' => '11', 'created_at' => null, 'updated_at' => null],
            ['id' => '4', 'post_id' => '2', 'category_id' => '15', 'created_at' => null, 'updated_at' => null],
            ['id' => '5', 'post_id' => '4', 'category_id' => '16', 'created_at' => null, 'updated_at' => null],
            ['id' => '6', 'post_id' => '5', 'category_id' => '12', 'created_at' => null, 'updated_at' => null],
            ['id' => '7', 'post_id' => '5', 'category_id' => '10', 'created_at' => null, 'updated_at' => null],
            ['id' => '8', 'post_id' => '8', 'category_id' => '9', 'created_at' => null, 'updated_at' => null],
        ];

        foreach (array_chunk($data, 200) as $chunk) {
<<<<<<< HEAD
            DB::table('post_categories')->insert($chunk);
=======
            DB::table('post_categories')->insertOrIgnore($chunk);
>>>>>>> 46cf8ccff3f81434b860da1e8fbf6b2f11669e01
        }
        $this->command->info("Seeded " . count($data) . " records into 'post_categories'.");
    }
}
