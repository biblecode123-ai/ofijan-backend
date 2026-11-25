<?php

namespace Database\Seeders\Refactored;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PersonalAccessTokensSeeder extends Seeder
{
    public function run(): void
    {
        DB::beginTransaction();
        try {
            DB::statement('SET FOREIGN_KEY_CHECKS=0;');
            DB::table('personal_access_tokens')->delete();

            // Find how many chunks there are
            $numChunks = count(glob(database_path('seeders/Refactored/PersonalAccessTokensSeederChunk*.php')));
            
            for ($i = 1; $i <= $numChunks; $i++) {
                $class = "\\Database\\Seeders\\Refactored\\PersonalAccessTokensSeederChunk{$i}";
                if (class_exists($class)) {
                    $this->call($class);
                }
            }
            
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        } finally {
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        }
    }
}
