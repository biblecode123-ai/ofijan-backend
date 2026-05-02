<?php

namespace Database\Seeders\Refactored;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class QuestionsOptionsSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('question_options')->truncate();
        
        // Split into parts to avoid memory/autoloader issues
        if (class_exists(QuestionsOptionsSeederPart1::class)) {
            $this->call(QuestionsOptionsSeederPart1::class);
        }
        
        if (class_exists(QuestionsOptionsSeederPart2::class)) {
            $this->call(QuestionsOptionsSeederPart2::class);
        }
    }
}
