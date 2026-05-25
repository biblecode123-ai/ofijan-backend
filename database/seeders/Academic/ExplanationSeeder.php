<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ExplanationSeeder extends Seeder
{
    public function run(): void
    {
        // Pre-generated explanations for all questions
        $explanations = include __DIR__ . '/explanations_data.php';
        
        $count = 0;
        foreach ($explanations as $qid => $explanation) {
            DB::table('questions')
                ->where('id', $qid)
                ->where(function ($q) {
                    $q->whereNull('answer_description')
                      ->orWhere('answer_description', '');
                })
                ->update(['answer_description' => $explanation]);
            $count++;
        }

        echo "Updated explanations for {$count} questions.\n";
    }
}
