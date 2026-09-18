<?php

namespace Database\Seeders\Academic;

use App\Models\Exam;
use App\Models\ExamCategory;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\Topic;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Biology2014Seeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        try {
            $this->command->info('Seeding 2014 Biology Exam questions...');

            // Find or create grade 12 natural exam category
            $category = ExamCategory::where('name', 'Grade 12-natural')->first();
            if (!$category) {
                $category = ExamCategory::create([
                    'name' => 'grade 12 natural',
                    'slug' => 'grade-12-natural',
                    'description' => 'Grade 12 Natural Sciences Examinations',
                    'time_limit_minutes' => null,
                    'has_countdown' => '0',
                    'countdown_type' => null,
                    'is_real_exam' => '0',
                    'encrypted_name' => null,
                    'encrypted_description' => null,
                    'created_at' => now(),
                    'updated_at' => now(),
                    'deleted_at' => null,
                ]);
            }

            // Find or create Biology topic
            $biologyTopic = Topic::where('topic_name', 'Biology')->first();
            if (!$biologyTopic) {
                $biologyTopic = Topic::create([
                    'topic_name' => 'Biology',
                ]);
            }

            // Find or create 2014 Biology exam
            $exam = Exam::where('exam_title', '2014 Biology Examination')->first();
            if (!$exam) {
                $exam = Exam::create([
                    'exam_title' => '2014 Biology Examination',
                    'category_id' => $category->id,
                    'total_time' => 120,
                    'created_by' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            // Seed questions
            $questions = $this->getQuestions();

            DB::beginTransaction();
            try {
                foreach ($questions as $index => $questionData) {
                    $question = Question::create([
                                                'created_by' => 1,
                        'question_text' => $questionData['question_text'],
                        'question_type' => 'multiple_choice',
                        'topic_id' => $biologyTopic->id,
                        'answer' => $questionData['answer'] ?? null,
                        'explanation' => $questionData['explanation'] ?? null,
                        'points' => 1,
                        'approved' => true,
                        'order_number' => $index + 1,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);

                    DB::table('exam_questions')->insert([
                        'exam_id' => $exam->id,
                        'question_id' => $question->id,
                        'order_number' => $index + 1,
                        'points' => 1,
                    ]);

                    // Create options
                    foreach ($questionData['options'] as $optionIndex => $optionText) {
                        QuestionOption::create([
                            'question_id' => $question->id,
                            'option_text' => $optionText,
                            'is_correct' => $optionIndex === $questionData['correct_answer'],
                        ]);
                    }
                }

                DB::commit();
                $this->command->info("Successfully seeded " . count($questions) . " 2014 Biology Exam questions.");

            } catch (\Exception $e) {
                DB::rollBack();
                throw $e;
            }

        } catch (\Exception $e) {
            $this->command->error('Error seeding 2014 Biology Exam: ' . $e->getMessage());
        } finally {
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        }
    }

    private function getQuestions(): array
    {
        return [
            [
                'question_text' => 'Bacterial cell wall is unique due to its',
                'options' => [
                    'chemical composition.',
                    'freely permeability.',
                    'selective permeability.',
                    'mechanical support.'
                ],
                'correct_answer' => 0,
                'answer' => 'A',
                'explanation' => 'The bacterial cell wall is unique because it contains peptidoglycan (murein), a polymer consisting of sugars and amino acids that is not found in the cell walls of archaea or eukaryotes.'
            ],
            [
                'question_text' => 'Which genus of bacteria oxidize hydrogen sulphide to sulphate and make sulphate ions available to be taken by plant roots from soil?',
                'options' => [
                    'Klebsiella',
                    'Desulfovibrio',
                    'Azotobacter',
                    'Thiobacillus'
                ],
                'correct_answer' => 3,
                'answer' => 'D',
                'explanation' => 'Thiobacillus is a genus of sulfur-oxidizing bacteria that plays a key role in the sulfur cycle by converting hydrogen sulfide ($H_2S$) into sulfates ($SO_4^{2-}$), which plants can then absorb.'
            ],
            [
                'question_text' => 'Which one of the following diseases is caused by food poisoning bacteria?',
                'options' => [
                    'Candidiasis',
                    'Salmonellosis',
                    'Tuberculosis',
                    'Pneumonia'
                ],
                'correct_answer' => 1,
                'answer' => 'B',
                'explanation' => 'Salmonellosis is caused by Salmonella bacteria, which are typically contracted through contaminated food or water, leading to gastrointestinal distress.'
            ],
            [
                'question_text' => 'Which one of the following is correct concerning the reproductive cycles of viruses?',
                'options' => [
                    'Both lytic and lysogenic life cycles release new viruses without the genetic alteration of the host cell.',
                    'In lysogenic life cycle, the DNA of the virus integrates with the host cell\'s DNA.',
                    'Both lytic and lysogenic life cycles undergo the same life cycle but ending with different results.',
                    'In lytic life cycle, viruses are released without killing the host cell.'
                ],
                'correct_answer' => 1,
                'answer' => 'B',
                'explanation' => 'In the lysogenic cycle, the viral genome (prophage) integrates into the host\'s chromosome and replicates along with it without destroying the cell immediately.'
            ],
            [
                'question_text' => 'Unlike free living cells, viruses are completely',
                'options' => [
                    'pathogenic to a living cell.',
                    'mutual to a living cell.',
                    'parasitic to a living cell.',
                    'harmful to a living cell.'
                ],
                'correct_answer' => 2,
                'answer' => 'C',
                'explanation' => 'Viruses are "obligate intracellular parasites," meaning they cannot reproduce or carry out metabolic processes outside of a host cell.'
            ],
            [
                'question_text' => 'Why are vaccines important? Because they help to',
                'options' => [
                    'trigger the immune system.',
                    'kill pathogens.',
                    'prevent functional diseases.',
                    'heal wounds.'
                ],
                'correct_answer' => 0,
                'answer' => 'A',
                'explanation' => 'Vaccines contain weakened or inactive parts of a particular organism (antigen) that trigger an immune response within the body, allowing the immune system to "remember" the pathogen for future encounters.'
            ],
            [
                'question_text' => 'Assume you wanted to demonstrate compatibility of blood groups. You took four test tubes labeled O, A, B, and AB based on the blood group that each test tube contains. Then you added unknown blood sample into each test tube and no agglutination was observed in each test tube. From this, you can conclude that the unknown blood sample was',
                'options' => [
                    'blood group B.',
                    'blood group O.',
                    'blood group A.',
                    'blood group AB.'
                ],
                'correct_answer' => 1,
                'answer' => 'B',
                'explanation' => 'Blood group O is the universal donor because it lacks A and B antigens on the red blood cell surface. Therefore, when added to tubes containing antibodies of other groups (A, B, or AB), no agglutination (clumping) will occur.'
            ],
            [
                'question_text' => 'During gas exchange between the alveoli and blood capillaries, oxygen is absorbed by the blood while carbon dioxide is removed. This opposite direction of gas exchange occurs due to',
                'options' => [
                    'difference in the concentration gradient of oxygen and carbon dioxide.',
                    'difference in the molecular size of oxygen and carbon dioxide.',
                    'thicker layer of the capillaries.',
                    'small surface area of the alveoli.'
                ],
                'correct_answer' => 0,
                'answer' => 'A',
                'explanation' => 'Gas exchange in the lungs happens via passive diffusion following the partial pressure gradient.'
            ],
            [
                'question_text' => 'Which one of the following is a correct order of blood components responsible for: 1. Transport of oxygen, 2. Fight against diseases, 3. Cause blood clotting?',
                'options' => [
                    'White blood cells, platelets, red blood cells',
                    'Platelets, white blood cells, red blood cells',
                    'Red blood cells, white blood cells, platelets',
                    'Red blood cells, platelets, white blood cells'
                ],
                'correct_answer' => 2
            ],
            [
                'question_text' => 'What is the cause of the back flow of blood into the atria from the ventricles? It could be damage of the',
                'options' => [
                    'aorta.',
                    'pulmonary artery.',
                    'valves.',
                    'pulmonary vein.'
                ],
                'correct_answer' => 2
            ],
            [
                'question_text' => 'The capillaries are blood vessels that have thin wall and large surface area since their function is',
                'options' => [
                    'transport of oxygenated blood.',
                    'exchange of substances.',
                    'to return blood to the heart.',
                    'transport of deoxygenated blood.'
                ],
                'correct_answer' => 1
            ],
            [
                'question_text' => 'During image formation, light is refracted twice before it is focused on the retina. This phenomenon happens at the',
                'options' => [
                    'aqueous humour and lens.',
                    'iris and lens.',
                    'lens and vitreous humour.',
                    'cornea and lens.'
                ],
                'correct_answer' => 3
            ],
            [
                'question_text' => 'Short-sightedness is corrected by a concave lens because the problem arises due to a',
                'options' => [
                    'weak eye lens that converges light slightly.',
                    'powerful eye lens that diverges light.',
                    'weak eye lens that diverges light.',
                    'strong eye lens that converges light too soon.'
                ],
                'correct_answer' => 2
            ],
            [
                'question_text' => 'Secretions of endocrine glands require receptors on the cell membrane to be picked by their targets while exocrine secretions do not. This is because',
                'options' => [
                    'exocrine glands secrete hormone directly to the blood stream.',
                    'endocrine glands are controlled by the nervous system.',
                    'endocrine glands are ductless.',
                    'endocrine glands produce protein-based hormones.'
                ],
                'correct_answer' => 2
            ],
            [
                'question_text' => 'Nerve impulses transmit via neurotransmitters at the',
                'options' => [
                    'axon.',
                    'cell body.',
                    'synapse.',
                    'myelin sheath.'
                ],
                'correct_answer' => 2
            ],
            [
                'question_text' => 'Currently, natural resources are being depleted at an increasing rate and waste materials are accumulated and discharged freely into water bodies. What is the best strategy to overcome these problems?',
                'options' => [
                    'Decomposition',
                    'Succession',
                    'Fossilization',
                    'Recycling'
                ],
                'correct_answer' => 3
            ],
            [
                'question_text' => 'Which stage of the nitrogen cycle needs the role of Rhizobium?',
                'options' => [
                    'Decomposition',
                    'Denitrification',
                    'Nitrogen fixation',
                    'Nitrification'
                ],
                'correct_answer' => 2
            ],
            [
                'question_text' => 'A key aspect in the process of recovery of an ecosystem through succession is that',
                'options' => [
                    'pioneer species always make the environment better.',
                    'higher organisms colonize the environment first.',
                    'a climax community of lichens and mosses is established at the end.',
                    'pioneer species always tend to be lower animals.'
                ],
                'correct_answer' => 0
            ],
            [
                'question_text' => 'If you are asked to draw a pyramid of biomass of an aquatic habitat that contains zooplankton, herrings, sea lions and phytoplankton, which organisms should be placed at the top of the pyramid?',
                'options' => [
                    'Phytoplankton',
                    'Zooplankton',
                    'Herrings',
                    'Sea lions'
                ],
                'correct_answer' => 3
            ],
            [
                'question_text' => 'What are the common plants of the boreal forest?',
                'options' => [
                    'Deciduous trees',
                    'Conifers',
                    'Mosses',
                    'Epiphytes'
                ],
                'correct_answer' => 1
            ],
            [
                'question_text' => 'Actions such as protection of individual species, reduction of pollution, and biodiversity conservation can collectively be taken as methods of:',
                'options' => [
                    'agricultural expansion.',
                    'biodiversity conservation.',
                    'fighting global warming.',
                    'fighting soil erosion.'
                ],
                'correct_answer' => 1
            ],
            [
                'question_text' => 'Which one of the following plants is NOT endemic to Ethiopia?',
                'options' => [
                    'Mango',
                    'Zigba',
                    'Noug',
                    'Enset'
                ],
                'correct_answer' => 0
            ],
            [
                'question_text' => 'Which one of the following is an adaptation to reduce water loss in plants?',
                'options' => [
                    'a single layered epidermis in leaves',
                    'thin broad leaves',
                    'large and wide stomata',
                    'leaves covered with waxy cuticle'
                ],
                'correct_answer' => 3
            ],
            [
                'question_text' => 'Which one of the following is neo-Darwinian idea of evolution?',
                'options' => [
                    'inheritance of acquired characteristics.',
                    'natural selection through genetics and behavior.',
                    'use and disuse of anatomical structures.',
                    'competitions between living organisms.'
                ],
                'correct_answer' => 1
            ],
            [
                'question_text' => 'What is the significance of Australopithecus afarensis?',
                'options' => [
                    'evolution of bipedalism before large brains',
                    'divergent evolution from Homo habilis',
                    'true common ancestor of chimpanzees and humans',
                    'convergent evolution of Homo neanderthalensis and Homo erectus'
                ],
                'correct_answer' => 0
            ]
        ];
    }
}
