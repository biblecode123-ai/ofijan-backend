<?php

namespace Database\Seeders\Refactored;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Grade12BioQuestionsSeeder extends Seeder
{
    public function run(): void
    {
        $examTitle = 'ESSLCE 2026 /2018 Biology Exam';
        $examId = DB::table('exams')->where('exam_title', $examTitle)->value('id');
        if (! $examId) {
            $this->command->error("Exam '$examTitle' not found. Run Grade12BioExamSeeder first.");
            return;
        }

        $createdBy = 1;
        $now = now();

        $topicId = DB::table('topics')->where('topic_name', 'Biology')->value('id');
        if (! $topicId) {
            $topicId = DB::table('topics')->insertGetId([
                'topic_name' => 'Biology',
                'is_active' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        $questions = [
            [
                'text' => 'Which ions should enter the presynaptic and postsynaptic nerve cells in order for a nerve impulse to cross the synaptic cleft, respectively?',
                'type' => 'multiple_choice',
                'answer' => 'Calcium and sodium ions',
                'options' => [
                    ['text' => 'Calcium and sodium ions', 'correct' => true],
                    ['text' => 'Sodium and potassium ions', 'correct' => false],
                    ['text' => 'Sodium and calcium ions', 'correct' => false],
                    ['text' => 'Calcium and potassium ions', 'correct' => false],
                ],
            ],
            [
                'text' => 'While cooking a pancake, a girl accidentally touched the hot part of the plate and immediately withdrew her hand. Which one of the following impulse pathways shows the correct sequence of events during response to this stimulus?',
                'type' => 'multiple_choice',
                'answer' => 'Receptor \\rightarrow sensory neuron \\rightarrow spinal cord \\rightarrow motor neuron \\rightarrow effector',
                'options' => [
                    ['text' => 'Receptor \\rightarrow motor neuron \\rightarrow sensory neuron \\rightarrow brain \\rightarrow effector', 'correct' => false],
                    ['text' => 'Receptor \\rightarrow interneuron \\rightarrow spinal cord \\rightarrow motor neuron \\rightarrow effector', 'correct' => false],
                    ['text' => 'Receptor \\rightarrow interneuron \\rightarrow brain \\rightarrow motor neuron \\rightarrow effector', 'correct' => false],
                    ['text' => 'Receptor \\rightarrow sensory neuron \\rightarrow spinal cord \\rightarrow motor neuron \\rightarrow effector', 'correct' => true],
                ],
            ],
            [
                'text' => 'Which of the following is the main functions of hypodermis? It',
                'type' => 'multiple_choice',
                'answer' => 'serves as an insulation and energy storage',
                'options' => [
                    ['text' => 'protects entry of pathogenic microorganisms', 'correct' => false],
                    ['text' => 'serves as an insulation and energy storage', 'correct' => true],
                    ['text' => 'produces skin pigment known as melanin', 'correct' => false],
                    ['text' => 'provides a waterproof barrier and produces keratin', 'correct' => false],
                ],
            ],
            [
                'text' => 'Which of the following eye structure and its function is correctly matched?',
                'type' => 'multiple_choice',
                'answer' => 'Sclera physically supports the internal structures of the eyes',
                'options' => [
                    ['text' => 'Pupil controls the iris muscles to adjust the light into the eyes', 'correct' => false],
                    ['text' => 'Iris controls the diameter of the lens by attaching to its opposite ends', 'correct' => false],
                    ['text' => 'Sclera physically supports the internal structures of the eyes', 'correct' => true],
                    ['text' => 'Cornea provides nourishment to the inner parts of the eyes', 'correct' => false],
                ],
            ],
            [
                'text' => 'If you are spinning in a chair and instantly stop, you feel a sensation of imbalance. What does this explain?',
                'type' => 'multiple_choice',
                'answer' => 'Fluids in the semicircular canals continues to moving and the sensory hairs also bend for signaling',
                'options' => [
                    ['text' => 'Fluid in the ampullae continues to move but the sensory hairs signaling stops', 'correct' => false],
                    ['text' => 'Fluids in the semicircular canals stop moving, but the sensory hairs continue signaling', 'correct' => false],
                    ['text' => 'Fluids in the semicircular canals continues to moving and the sensory hairs also bend for signaling', 'correct' => true],
                    ['text' => 'Fluids in the sacculus and utriculus move irregularly leading to false motion', 'correct' => false],
                ],
            ],
            [
                'text' => 'Which of the following is necessarily correct about trophic levels in an ecosystem?',
                'type' => 'multiple_choice',
                'answer' => 'Cattles are herbivores positioned in the second trophic level',
                'options' => [
                    ['text' => 'Omnivores do not eat each other and trophic level doesn\'t work', 'correct' => false],
                    ['text' => 'Carnivores in the third trophic level do not eat each other', 'correct' => false],
                    ['text' => 'Cattles are herbivores positioned in the second trophic level', 'correct' => true],
                    ['text' => 'Herbivores are in the highest trophic levels in the ecosystem', 'correct' => false],
                ],
            ],
            [
                'text' => 'Which of the following is the correct order of energy flow in an ecosystem?',
                'type' => 'multiple_choice',
                'answer' => 'Sun \\rightarrow grass \\rightarrow sheep \\rightarrow decomposers',
                'options' => [
                    ['text' => 'Sun \\rightarrow grass \\rightarrow sheep \\rightarrow decomposers', 'correct' => true],
                    ['text' => 'Sun \\rightarrow decomposers \\rightarrow grass \\rightarrow sheep', 'correct' => false],
                    ['text' => 'Producer \\rightarrow herbivore \\rightarrow carnivore \\rightarrow sun', 'correct' => false],
                    ['text' => 'Producer \\rightarrow sun \\rightarrow carnivore \\rightarrow herbivore', 'correct' => false],
                ],
            ],
            [
                'text' => 'In an ecosystem, organism \'A\' is eaten by organism \'B\', organism \'B\' is eaten by organism \'C\', and organism \'C\' is eaten by organism \'D\'. Based on this hypothetical food chain, which of the following is correct about organism \'B\'? It is a/an:',
                'type' => 'multiple_choice',
                'answer' => 'herbivore',
                'options' => [
                    ['text' => 'omnivore', 'correct' => false],
                    ['text' => 'herbivore', 'correct' => true],
                    ['text' => 'producer', 'correct' => false],
                    ['text' => 'carnivore', 'correct' => false],
                ],
            ],
            [
                'text' => 'Which one of the following processes are involved in water cycle?',
                'type' => 'multiple_choice',
                'answer' => 'Evaporation, transpiration, condensation, precipitation and runoff',
                'options' => [
                    ['text' => 'Evaporation, transpiration, condensation, precipitation and runoff', 'correct' => true],
                    ['text' => 'Transpiration, combustion, percolation, precipitation and feeding', 'correct' => false],
                    ['text' => 'Transpiration, oxidation, condensation, sedimentation and weathering', 'correct' => false],
                    ['text' => 'Evaporation, combustion, assimilation, sedimentation and leaching', 'correct' => false],
                ],
            ],
            [
                'text' => 'Global warming is mainly related to which of the following cycles?',
                'type' => 'multiple_choice',
                'answer' => 'Carbon',
                'options' => [
                    ['text' => 'Water', 'correct' => false],
                    ['text' => 'Phosphorus', 'correct' => false],
                    ['text' => 'Nitrogen', 'correct' => false],
                    ['text' => 'Carbon', 'correct' => true],
                ],
            ],
        ];

        $order = 1;
        foreach ($questions as $q) {
            $questionId = DB::table('questions')->insertGetId([
                'topic_id' => $topicId,
                'question_text' => $q['text'],
                'question_type' => $q['type'],
                'answer' => $q['answer'],
                'approved' => 1,
                'points' => 1,
                'order_number' => $order,
                'created_by' => $createdBy,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            DB::table('exam_questions')->insertOrIgnore([
                'exam_id' => $examId,
                'question_id' => $questionId,
                'order_number' => $order,
                'points' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            foreach ($q['options'] as $opt) {
                DB::table('question_options')->insert([
                    'question_id' => $questionId,
                    'option_text' => $opt['text'],
                    'is_correct' => $opt['correct'],
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }

            $order++;
        }

        $this->command->info("Seeded " . count($questions) . " questions for '$examTitle'.");
    }
}
