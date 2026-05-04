<?php

namespace Database\Seeders\Content;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PostLikeSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['id' => '1', 'post_id' => '1', 'user_id' => '2801', 'created_at' => '2026-04-25 03:49:46', 'updated_at' => '2026-04-25 03:49:46', 'deleted_at' => null],
            ['id' => '2', 'post_id' => '1', 'user_id' => '3585', 'created_at' => '2026-04-25 03:49:46', 'updated_at' => '2026-04-25 03:49:46', 'deleted_at' => null],
            ['id' => '3', 'post_id' => '1', 'user_id' => '6792', 'created_at' => '2026-04-25 03:49:46', 'updated_at' => '2026-04-25 03:49:46', 'deleted_at' => null],
            ['id' => '4', 'post_id' => '1', 'user_id' => '15316', 'created_at' => '2026-04-25 03:49:46', 'updated_at' => '2026-04-25 03:49:46', 'deleted_at' => null],
            ['id' => '5', 'post_id' => '1', 'user_id' => '26476', 'created_at' => '2026-04-25 03:49:46', 'updated_at' => '2026-04-25 03:49:46', 'deleted_at' => null],
            ['id' => '6', 'post_id' => '2', 'user_id' => '3050', 'created_at' => '2026-04-25 03:49:46', 'updated_at' => '2026-04-25 03:49:46', 'deleted_at' => null],
            ['id' => '7', 'post_id' => '2', 'user_id' => '3343', 'created_at' => '2026-04-25 03:49:46', 'updated_at' => '2026-04-25 03:49:46', 'deleted_at' => null],
            ['id' => '8', 'post_id' => '2', 'user_id' => '18685', 'created_at' => '2026-04-25 03:49:46', 'updated_at' => '2026-04-25 03:49:46', 'deleted_at' => null],
            ['id' => '9', 'post_id' => '2', 'user_id' => '19735', 'created_at' => '2026-04-25 03:49:46', 'updated_at' => '2026-04-25 03:49:46', 'deleted_at' => null],
            ['id' => '10', 'post_id' => '2', 'user_id' => '24563', 'created_at' => '2026-04-25 03:49:46', 'updated_at' => '2026-04-25 03:49:46', 'deleted_at' => null],
            ['id' => '11', 'post_id' => '3', 'user_id' => '7451', 'created_at' => '2026-04-25 03:49:46', 'updated_at' => '2026-04-25 03:49:46', 'deleted_at' => null],
            ['id' => '12', 'post_id' => '3', 'user_id' => '12455', 'created_at' => '2026-04-25 03:49:46', 'updated_at' => '2026-04-25 03:49:46', 'deleted_at' => null],
            ['id' => '13', 'post_id' => '3', 'user_id' => '19923', 'created_at' => '2026-04-25 03:49:46', 'updated_at' => '2026-04-25 03:49:46', 'deleted_at' => null],
            ['id' => '14', 'post_id' => '3', 'user_id' => '20809', 'created_at' => '2026-04-25 03:49:46', 'updated_at' => '2026-04-25 03:49:46', 'deleted_at' => null],
            ['id' => '15', 'post_id' => '3', 'user_id' => '24825', 'created_at' => '2026-04-25 03:49:46', 'updated_at' => '2026-04-25 03:49:46', 'deleted_at' => null],
            ['id' => '16', 'post_id' => '4', 'user_id' => '6581', 'created_at' => '2026-04-25 03:49:46', 'updated_at' => '2026-04-25 03:49:46', 'deleted_at' => null],
            ['id' => '17', 'post_id' => '4', 'user_id' => '7114', 'created_at' => '2026-04-25 03:49:46', 'updated_at' => '2026-04-25 03:49:46', 'deleted_at' => null],
            ['id' => '18', 'post_id' => '4', 'user_id' => '12992', 'created_at' => '2026-04-25 03:49:47', 'updated_at' => '2026-04-25 03:49:47', 'deleted_at' => null],
            ['id' => '19', 'post_id' => '4', 'user_id' => '18003', 'created_at' => '2026-04-25 03:49:47', 'updated_at' => '2026-04-25 03:49:47', 'deleted_at' => null],
            ['id' => '20', 'post_id' => '4', 'user_id' => '26248', 'created_at' => '2026-04-25 03:49:47', 'updated_at' => '2026-04-25 03:49:47', 'deleted_at' => null],
            ['id' => '21', 'post_id' => '5', 'user_id' => '3744', 'created_at' => '2026-04-25 03:49:47', 'updated_at' => '2026-04-25 03:49:47', 'deleted_at' => null],
            ['id' => '22', 'post_id' => '5', 'user_id' => '7630', 'created_at' => '2026-04-25 03:49:47', 'updated_at' => '2026-04-25 03:49:47', 'deleted_at' => null],
            ['id' => '23', 'post_id' => '5', 'user_id' => '8357', 'created_at' => '2026-04-25 03:49:47', 'updated_at' => '2026-04-25 03:49:47', 'deleted_at' => null],
            ['id' => '24', 'post_id' => '5', 'user_id' => '15054', 'created_at' => '2026-04-25 03:49:47', 'updated_at' => '2026-04-25 03:49:47', 'deleted_at' => null],
            ['id' => '25', 'post_id' => '5', 'user_id' => '19446', 'created_at' => '2026-04-25 03:49:47', 'updated_at' => '2026-04-25 03:49:47', 'deleted_at' => null],
            ['id' => '26', 'post_id' => '6', 'user_id' => '1118', 'created_at' => '2026-04-25 03:49:47', 'updated_at' => '2026-04-25 03:49:47', 'deleted_at' => null],
            ['id' => '27', 'post_id' => '6', 'user_id' => '13452', 'created_at' => '2026-04-25 03:49:47', 'updated_at' => '2026-04-25 03:49:47', 'deleted_at' => null],
            ['id' => '28', 'post_id' => '6', 'user_id' => '13819', 'created_at' => '2026-04-25 03:49:47', 'updated_at' => '2026-04-25 03:49:47', 'deleted_at' => null],
            ['id' => '29', 'post_id' => '6', 'user_id' => '16055', 'created_at' => '2026-04-25 03:49:47', 'updated_at' => '2026-04-25 03:49:47', 'deleted_at' => null],
            ['id' => '30', 'post_id' => '6', 'user_id' => '17820', 'created_at' => '2026-04-25 03:49:47', 'updated_at' => '2026-04-25 03:49:47', 'deleted_at' => null],
            ['id' => '31', 'post_id' => '7', 'user_id' => '4435', 'created_at' => '2026-04-25 03:49:47', 'updated_at' => '2026-04-25 03:49:47', 'deleted_at' => null],
            ['id' => '32', 'post_id' => '7', 'user_id' => '4840', 'created_at' => '2026-04-25 03:49:47', 'updated_at' => '2026-04-25 03:49:47', 'deleted_at' => null],
            ['id' => '33', 'post_id' => '7', 'user_id' => '5129', 'created_at' => '2026-04-25 03:49:47', 'updated_at' => '2026-04-25 03:49:47', 'deleted_at' => null],
            ['id' => '34', 'post_id' => '7', 'user_id' => '16845', 'created_at' => '2026-04-25 03:49:47', 'updated_at' => '2026-04-25 03:49:47', 'deleted_at' => null],
            ['id' => '35', 'post_id' => '7', 'user_id' => '24670', 'created_at' => '2026-04-25 03:49:47', 'updated_at' => '2026-04-25 03:49:47', 'deleted_at' => null],
            ['id' => '36', 'post_id' => '8', 'user_id' => '9178', 'created_at' => '2026-04-25 03:49:47', 'updated_at' => '2026-04-25 03:49:47', 'deleted_at' => null],
            ['id' => '37', 'post_id' => '8', 'user_id' => '15926', 'created_at' => '2026-04-25 03:49:47', 'updated_at' => '2026-04-25 03:49:47', 'deleted_at' => null],
            ['id' => '38', 'post_id' => '8', 'user_id' => '16583', 'created_at' => '2026-04-25 03:49:47', 'updated_at' => '2026-04-25 03:49:47', 'deleted_at' => null],
            ['id' => '39', 'post_id' => '8', 'user_id' => '18352', 'created_at' => '2026-04-25 03:49:47', 'updated_at' => '2026-04-25 03:49:47', 'deleted_at' => null],
            ['id' => '40', 'post_id' => '8', 'user_id' => '21613', 'created_at' => '2026-04-25 03:49:48', 'updated_at' => '2026-04-25 03:49:48', 'deleted_at' => null],
            ['id' => '41', 'post_id' => '9', 'user_id' => '7486', 'created_at' => '2026-04-25 03:49:48', 'updated_at' => '2026-04-25 03:49:48', 'deleted_at' => null],
            ['id' => '42', 'post_id' => '9', 'user_id' => '11663', 'created_at' => '2026-04-25 03:49:48', 'updated_at' => '2026-04-25 03:49:48', 'deleted_at' => null],
            ['id' => '43', 'post_id' => '9', 'user_id' => '20821', 'created_at' => '2026-04-25 03:49:48', 'updated_at' => '2026-04-25 03:49:48', 'deleted_at' => null],
            ['id' => '44', 'post_id' => '9', 'user_id' => '21509', 'created_at' => '2026-04-25 03:49:48', 'updated_at' => '2026-04-25 03:49:48', 'deleted_at' => null],
            ['id' => '45', 'post_id' => '9', 'user_id' => '21815', 'created_at' => '2026-04-25 03:49:48', 'updated_at' => '2026-04-25 03:49:48', 'deleted_at' => null],
        ];

        foreach (array_chunk($data, 200) as $chunk) {
<<<<<<< HEAD
            DB::table('post_likes')->insert($chunk);
=======
            DB::table('post_likes')->insertOrIgnore($chunk);
>>>>>>> 46cf8ccff3f81434b860da1e8fbf6b2f11669e01
        }
        $this->command->info("Seeded " . count($data) . " records into 'post_likes'.");
    }
}
