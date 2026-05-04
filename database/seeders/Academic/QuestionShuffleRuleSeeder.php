<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class QuestionShuffleRuleSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['id' => '1', 'exam_id' => '1', 'question_id' => '1', 'shuffle_options' => '1', 'option_groups' => null, 'keep_correct_position' => '0', 'shuffle_notes' => 'Advanced shuffle using random strategy', 'created_by' => '1', 'created_at' => '2026-04-24 23:30:14', 'updated_at' => '2026-04-24 23:30:14', 'deleted_at' => null, 'choice_positions' => null, 'position_constraints' => '{"0":{"is_correct":false},"3":{"exclude_from_last":true}}', 'shuffle_strategy' => 'random', 'shuffle_weights' => null, 'position_patterns' => null, 'preserve_relative_order' => '0', 'fixed_positions' => '{"101":0}', 'enable_adaptive_shuffling' => '0', 'adaptive_rules' => null],
            ['id' => '2', 'exam_id' => '1', 'question_id' => '2', 'shuffle_options' => '1', 'option_groups' => null, 'keep_correct_position' => '0', 'shuffle_notes' => 'Advanced shuffle using weighted strategy', 'created_by' => '1', 'created_at' => '2026-04-24 23:30:15', 'updated_at' => '2026-04-24 23:30:15', 'deleted_at' => null, 'choice_positions' => null, 'position_constraints' => '{"1":{"min_position":1}}', 'shuffle_strategy' => 'weighted', 'shuffle_weights' => '{"111":3,"112":2,"113":1,"114":4}', 'position_patterns' => null, 'preserve_relative_order' => '0', 'fixed_positions' => null, 'enable_adaptive_shuffling' => '0', 'adaptive_rules' => null],
            ['id' => '3', 'exam_id' => '1', 'question_id' => '3', 'shuffle_options' => '1', 'option_groups' => null, 'keep_correct_position' => '0', 'shuffle_notes' => 'Advanced shuffle using pattern strategy', 'created_by' => '1', 'created_at' => '2026-04-24 23:30:15', 'updated_at' => '2026-04-24 23:30:15', 'deleted_at' => null, 'choice_positions' => null, 'position_constraints' => null, 'shuffle_strategy' => 'pattern', 'shuffle_weights' => null, 'position_patterns' => '{"0":{"style":"bold"},"2":{"prefix":"\\u2605"}}', 'preserve_relative_order' => '1', 'fixed_positions' => null, 'enable_adaptive_shuffling' => '0', 'adaptive_rules' => null],
            ['id' => '4', 'exam_id' => '1', 'question_id' => '4', 'shuffle_options' => '1', 'option_groups' => null, 'keep_correct_position' => '0', 'shuffle_notes' => 'Advanced shuffle using fixed strategy', 'created_by' => '1', 'created_at' => '2026-04-24 23:30:15', 'updated_at' => '2026-04-24 23:30:15', 'deleted_at' => null, 'choice_positions' => '{"131":0,"132":2,"133":null,"134":3}', 'position_constraints' => null, 'shuffle_strategy' => 'fixed', 'shuffle_weights' => null, 'position_patterns' => null, 'preserve_relative_order' => '0', 'fixed_positions' => null, 'enable_adaptive_shuffling' => '0', 'adaptive_rules' => null],
            ['id' => '5', 'exam_id' => '1', 'question_id' => '5', 'shuffle_options' => '1', 'option_groups' => null, 'keep_correct_position' => '0', 'shuffle_notes' => 'Advanced shuffle using random strategy', 'created_by' => '1', 'created_at' => '2026-04-24 23:30:15', 'updated_at' => '2026-04-24 23:30:15', 'deleted_at' => null, 'choice_positions' => null, 'position_constraints' => '{"0":{"is_correct":false},"3":{"exclude_from_last":true}}', 'shuffle_strategy' => 'random', 'shuffle_weights' => null, 'position_patterns' => null, 'preserve_relative_order' => '0', 'fixed_positions' => '{"141":0}', 'enable_adaptive_shuffling' => '0', 'adaptive_rules' => null],
        ];

        foreach (array_chunk($data, 200) as $chunk) {
<<<<<<< HEAD
            DB::table('question_shuffle_rules')->insert($chunk);
=======
            DB::table('question_shuffle_rules')->insertOrIgnore($chunk);
>>>>>>> 46cf8ccff3f81434b860da1e8fbf6b2f11669e01
        }
        $this->command->info("Seeded " . count($data) . " records into 'question_shuffle_rules'.");
    }
}
