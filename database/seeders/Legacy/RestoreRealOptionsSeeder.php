<?php

namespace Database\Seeders\Legacy;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\QuestionOption;

class RestoreRealOptionsSeeder extends Seeder
{
    /**
     * This seeder removes the placeholder "Option A/B/C for question X" data
     * and restores the real medical content from the SQL dump.
     */
    public function run(): void
    {
        $this->command->info('Starting restoration of real question options...');

        // 1. Clear existing options to avoid conflicts and remove placeholders
        DB::beginTransaction();
        try {
            DB::statement('SET FOREIGN_KEY_CHECKS=0;');
            DB::table('question_options')->delete();
            $this->command->info('Table cleared successfully.');
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        } finally {
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        }

        // 2. Run the proper SQL migration seeder
        $this->command->info('Running SqlQuestionsOptionsSeeder...');
        $this->call(SqlQuestionsOptionsSeeder::class);

        $this->command->info('Restoration complete!');
    }
}
