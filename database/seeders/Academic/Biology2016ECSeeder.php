<?php

namespace Database\Seeders\Academic;

use App\Models\Exam;
use App\Models\ExamCategory;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\Topic;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Biology2016ECSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        
        try {
            $this->command->info('Seeding 2016 E.C. Biology Entrance Exam questions...');
            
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
            
            // Find or create 2016 E.C. Biology exam
            $exam = Exam::where('exam_title', '2016 E.C. Biology Entrance Examination')->first();
            if (!$exam) {
                $exam = Exam::create([
                    'exam_title' => '2016 E.C. Biology Entrance Examination',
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
                $this->command->info("Successfully seeded " . count($questions) . " 2016 E.C. Biology Entrance Exam questions.");
                
            } catch (\Exception $e) {
                DB::rollBack();
                throw $e;
            }
            
        } catch (\Exception $e) {
            $this->command->error('Error seeding 2016 E.C. Biology Entrance Exam: ' . $e->getMessage());
        } finally {
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        }
    }
    
    private function getQuestions(): array
    {
        return [
            [
                'question_text' => 'Gene flow is the movement of genetic material',
                'options' => [
                    'without altering the allele frequencies.',
                    'that drives a population towards perfection.',
                    'without affecting the balance of gene pool of a population.',
                    'where organisms either join or leave a population.'
                ],
                'correct_answer' => 3
            ],
            [
                'question_text' => 'Which one of the following options is a constituent of peripheral nervous system?',
                'options' => [
                    'Afferent nerves, brain and automatic motor nerves',
                    'Somatic sensory nerves, spinal cord and efferent nerves',
                    'Afferent nerves, efferent nerves and somatic motor nerves',
                    'Spinal cord, afferent nerves and somatic sensory nerves'
                ],
                'correct_answer' => 2
            ],
            [
                'question_text' => 'Which one of the following structures of neurons is correctly paired with its function?',
                'options' => [
                    'Axon - receives signal from muscle.',
                    'Cell body maintains structure and supply energy',
                    'Dendrites - protects the neuron and insulate it',
                    'Myelin sheath - reduces nerve impulse transmission'
                ],
                'correct_answer' => 1
            ],
            [
                'question_text' => 'Which one of the following statements explain how nerve impulse is occurred? It occurs as a result of',
                'options' => [
                    'charge difference across the membrane of axon.',
                    'the movement of neurotransmitters across synapse.',
                    'the action potential traveling along dendrites.',
                    'the opening of sodium channels only.'
                ],
                'correct_answer' => 0
            ],
            [
                'question_text' => 'Which one of the following plant species is endemic to Ethiopia?',
                'options' => [
                    'Percica papaya',
                    'Araucaria baramueta',
                    'Eucaliptus globulose',
                    'Guizotia abyssinica'
                ],
                'correct_answer' => 3
            ],
            [
                'question_text' => 'Which one of the following national parks of Ethiopia is declared as the world\'s heritage site and comprises endemic animals like Walia ibex?',
                'options' => [
                    'Yangudi Rassa National Park',
                    'Simien Mountain National Park',
                    'Rift Valley National Park',
                    'Bale Mountain National Park'
                ],
                'correct_answer' => 1
            ],
            [
                'question_text' => 'A drug efficacy test was conducted... group A were the control whereas group B were experimental group... group B got better. Which one of the following is true about the result?',
                'options' => [
                    'Conclusion cannot be reached.',
                    'Placebo has better effect.',
                    'The drug has an effect.',
                    'The experiment was wrong.'
                ],
                'correct_answer' => 2
            ],
            [
                'question_text' => 'Which one of the following organic molecules has ester bonds in its molecular structure?',
                'options' => [
                    'Triglyceride',
                    'Glycogen',
                    'Amino acid',
                    'Cellulose'
                ],
                'correct_answer' => 0
            ],
            [
                'question_text' => 'Which one of the following statement is correct about the structural organization of hemoglobin? It is formed',
                'options' => [
                    'when a polypeptide chain folds itself during protein synthesis.',
                    'through the association of two or more polypeptide chains.',
                    'through folding of secondary structure of a polypeptide chain.',
                    'by hydrogen bonding between quaternary and tertiary structures.'
                ],
                'correct_answer' => 1
            ],
            [
                'question_text' => 'The presence of large amount of lipid reduces the density of an animal. Which function of triglycerides is related to this fact?',
                'options' => [
                    'Thermal insulation',
                    'Buoyancy',
                    'Waterproofing',
                    'Respiratory substrate'
                ],
                'correct_answer' => 1
            ],
            [
                'question_text' => 'The missing number represented by the letter "n" in the formula of maltose ($C_{12}H_nO_{11}$) is',
                'options' => [
                    '12',
                    '11',
                    '24',
                    '22'
                ],
                'correct_answer' => 3
            ],
            [
                'question_text' => 'What was the main objective of the United Nations Framework Convention on Climate Change (UNFCCC)?',
                'options' => [
                    'Reduction of the monopole utilization...',
                    'Prevention of dangerous man-made interference with the climate system',
                    'Donation of high carbon projects...',
                    'Prohibition of developing countries from setting up big industries...'
                ],
                'correct_answer' => 1
            ],
            [
                'question_text' => 'Which one of the following research activities has been conducted at Armauer Hansen Research Institute (AHRI)?',
                'options' => [
                    'Improving crop production through genetic engineering',
                    'Conserving the genes of endemic plants and animals',
                    'Assessing the nutritional status of mothers and babies',
                    'Developing drugs for leishmaniasis and tuberculosis'
                ],
                'correct_answer' => 3
            ],
            [
                'question_text' => 'Which one of the following alternatives contains only protein rich cereals?',
                'options' => [
                    'Red kidney beans, maize and white pea',
                    'White kidney beans, red kidney beans and chickpea',
                    'Barley, chickpea and groundnut',
                    'Wheat, red kidney beans and sesame'
                ],
                'correct_answer' => 1
            ],
            [
                'question_text' => 'Which one of the following statements is correct about the process of digestion in the stomach?',
                'options' => [
                    'Pepsin hydrolyzes protein molecules into amino acids.',
                    'Lipase hydrolyzes fat molecules into fatty acids and glycerol.',
                    'Amylase hydrolyzes starch molecules into maltose.',
                    'Bile hydrolyzes bigger fat molecules into smaller droplets.'
                ],
                'correct_answer' => 0
            ],
            [
                'question_text' => 'Which one of the following is a characteristic of the lysogenic cycle of a virus?',
                'options' => [
                    'The host cell is destroyed immediately.',
                    'Viral DNA integrates into the host genome as a prophage.',
                    'New viral particles are assembled and released rapidly.',
                    'The virus replicates independently of the host DNA.'
                ],
                'correct_answer' => 1
            ],
            [
                'question_text' => 'The term "Bacteriophage" refers to a virus that infects:',
                'options' => [
                    'Plants',
                    'Animals',
                    'Bacteria',
                    'Fungi'
                ],
                'correct_answer' => 2
            ],
            [
                'question_text' => 'Which of the following is a DNA virus?',
                'options' => [
                    'HIV',
                    'Influenza',
                    'Hepatitis B',
                    'Tobacco Mosaic Virus'
                ],
                'correct_answer' => 2
            ],
            [
                'question_text' => 'The mutation that changes the triplet (GAG) in normal hemoglobin to another triplet (GTG) in sickle-cell hemoglobin is:',
                'options' => [
                    'Deletion mutation',
                    'Insertion mutation',
                    'Substitution',
                    'Non-disjunction'
                ],
                'correct_answer' => 2
            ],
            [
                'question_text' => 'Which one of the following statements correctly explains genetic drift? It is a change in allele frequency due to:',
                'options' => [
                    'Independent assortment of chromosomes.',
                    'Non-random mating of individuals.',
                    'Chance based sampling error.',
                    'Relocation of species into other areas.'
                ],
                'correct_answer' => 2
            ]
        ];
    }
}
