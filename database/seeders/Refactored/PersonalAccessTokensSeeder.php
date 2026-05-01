<?php

namespace Database\Seeders\Refactored;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class PersonalAccessTokensSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('personal_access_tokens')->truncate();
        
        $sqlDir = __DIR__ . '/../sql';
        $files = File::glob($sqlDir . '/personal_access_tokens_chunk*.sql');
        sort($files);
        
        foreach ($files as $file) {
            $sql = File::get($file);
            // Split by semicolon to handle multiple statements if needed
            $statements = array_filter(array_map('trim', explode(';', $sql)));
            foreach ($statements as $statement) {
                if (!empty($statement)) {
                    DB::statement($statement);
                }
            }
        }
        
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }
}