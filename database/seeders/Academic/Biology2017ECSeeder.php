<?php

namespace Database\Seeders\Academic;

use App\Models\Exam;
use App\Models\ExamCategory;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\Topic;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Biology2017ECSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        
        try {
            $this->command->info('Seeding 2017 E.C. Biology Natural Science Entrance Exam questions...');
            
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
            
            // Find or create 2017 E.C. Biology exam
            $exam = Exam::where('exam_title', '2017 E.C. Biology Natural Science Entrance Examination')->first();
            if (!$exam) {
                $exam = Exam::create([
                    'exam_title' => '2017 E.C. Biology Natural Science Entrance Examination',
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
                $this->command->info("Successfully seeded " . count($questions) . " 2017 E.C. Biology Natural Science Entrance Exam questions.");
                
            } catch (\Exception $e) {
                DB::rollBack();
                throw $e;
            }
            
        } catch (\Exception $e) {
            $this->command->error('Error seeding 2017 E.C. Biology Natural Science Entrance Exam: ' . $e->getMessage());
        } finally {
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        }
    }
    
    private function getQuestions(): array
    {
        return [
            [
                'question_text' => 'Which one of the following Ethiopian biological research institutes is known for housing a major gene bank in Africa?',
                'options' => [
                    'Addis Ababa University Biology Department',
                    'Institute of Biodiversity Conservation',
                    'Aklilu Lemma Institute of Pathobiology',
                    'Armauer Hansen Research Institute'
                ],
                'correct_answer' => 1
            ],
            [
                'question_text' => 'A grade 12 student marked two dots close to each other using a pen on a piece of paper and observed them under a microscope. The two dots appeared well separated under the microscope. This was due to:',
                'options' => [
                    'resolution',
                    'magnification',
                    'staining',
                    'mounting'
                ],
                'correct_answer' => 0
            ],
            [
                'question_text' => 'From the following alternatives select the common features that are found both in animal and plant cells.',
                'options' => [
                    'Cell membrane, nucleus, cytoplasm, lysosome and Golgi apparatus',
                    'Cell membrane, nucleus, cytoplasm, mitochondria and endoplasmic reticulum',
                    'Cell membrane, nucleus, cytoplasm, chloroplast and Golgi apparatus',
                    'Cell membrane, nucleus, cytoplasm, large vacuole and Golgi apparatus'
                ],
                'correct_answer' => 1
            ],
            [
                'question_text' => 'A biology teacher grouped his students into two groups and ordered group I to place a slice of potato in hypertonic solution and group II in hypotonic solution. What will happen to the potato slice in group I and group II?',
                'options' => [
                    'turgid while for group II it will be flaccid.',
                    'haemolyzed while for group II it will be flaccid.',
                    'flaccid while for group II it will be turgid.',
                    'turgid while for group II there will be no change.'
                ],
                'correct_answer' => 2
            ],
            [
                'question_text' => 'A man eats only vegetables, beans, banana and orange for one week continuously in his lunch and dinner. For this man, what nutrients are most likely missed in his meal to be a balanced diet?',
                'options' => [
                    'Carbohydrates',
                    'Lipids',
                    'Proteins',
                    'Minerals'
                ],
                'correct_answer' => 1
            ],
            [
                'question_text' => 'Which of the following is correct about the process of digestion or absorption of food in the small intestine?',
                'options' => [
                    'Proteins are converted into amino acids by the action of hydrochloric acid and amylase.',
                    'Bile emulsifies fats to increase the surface area to make it easier for lipase.',
                    'Water is reabsorbed into the small intestine and metabolic wastes are excreted.',
                    'Glucose and non-hydrolyzed starch molecules are absorbed through the lacteal.'
                ],
                'correct_answer' => 1
            ],
            [
                'question_text' => 'In an experiment, students wanted to prove that enzymatic digestion begins in the mouth using certain chewed food coated with their own saliva. In order to get a positive result for their experiment, what type of food sample and testing solution should the students use?',
                'options' => [
                    'Potato and iodine solution',
                    'Meat and Benedict\'s solution',
                    'Fish and sodium hydroxide solution',
                    'Bread and copper sulphate solution'
                ],
                'correct_answer' => 0
            ],
            [
                'question_text' => 'Compared to the inhaled air, what are the percentage of nitrogen, oxygen and carbon dioxide gases in exhaled air, respectively?',
                'options' => [
                    '80%, 16% and 4%',
                    '80%, 4% and 16%',
                    '16%, 4% and 80%',
                    '4%, 16% and 80%'
                ],
                'correct_answer' => 0
            ],
            [
                'question_text' => 'Three students carried out different experiments in exhaled air as indicated below: Student I uses cold glass and blue cobalt chloride paper Student II uses ice cubes Student III uses tube containing lime solution and straw Based on their setup, which student plans to demonstrate the presence of water vapour and carbon dioxide, respectively?',
                'options' => [
                    'II and III',
                    'I and II',
                    'II and I',
                    'I and III'
                ],
                'correct_answer' => 3
            ],
            [
                'question_text' => 'If your body cannot make enough red blood cells, which one of the following mineral-rich foods can correct this problem?',
                'options' => [
                    'Iron-rich food',
                    'Calcium-rich food',
                    'Iodine-rich food',
                    'Sodium-rich food'
                ],
                'correct_answer' => 0
            ],
            [
                'question_text' => 'A biology teacher provided common names of three organisms: human being, dog and housefly, to his students to write the correct scientific names of each organism. In which of the following ways should the students write the correct scientific names, respectively?',
                'options' => [
                    'Homo Sapiens, Canis Familiaris and Musca Domestica',
                    'Homo sapiens, Canis familiaris and Musca domestica',
                    'homo sapiens, Canis familiaris and Musca domestica',
                    'Homo sapiens, Canis familiaris and musca domestica'
                ],
                'correct_answer' => 1
            ],
            [
                'question_text' => 'Identify the typical examples for division Gymnospermae and Angiospermae, respectively?',
                'options' => [
                    'Mosses and ferns',
                    'Liverworts and palm trees',
                    'Grasses and legumes',
                    'Juniper and roses'
                ],
                'correct_answer' => 3
            ],
            [
                'question_text' => 'A student made a collection of plants having flowers and seeds... single seed leaf embryo, long and thin leaves with parallel veins, and stems with scattered vascular bundles. Which option contains plants that can be categorized under his collection?',
                'options' => [
                    'Grasses, orchids, teff and roses',
                    'Grasses, orchids, teff and beans',
                    'Grasses, sunflowers, teff and maize',
                    'Grasses, orchids, teff and maize'
                ],
                'correct_answer' => 3
            ],
            [
                'question_text' => 'Food chain: Leaves → Grasshoppers → Rodents → Leopards. What will happen if the number of rodents significantly decreases?',
                'options' => [
                    'an increase in the number of leopards.',
                    'fewer grasshoppers in the chain.',
                    'no change in the number of leopard.',
                    'an increase in the number of grasshoppers.'
                ],
                'correct_answer' => 3
            ],
            [
                'question_text' => 'Which of the following is NOT a key process involved in the carbon cycle?',
                'options' => [
                    'Evaporation',
                    'Cellular respiration',
                    'Photosynthesis',
                    'Decomposition'
                ],
                'correct_answer' => 0
            ],
            [
                'question_text' => 'Which of the following is correct about mitosis? It is a division of:',
                'options' => [
                    'somatic cells to make daughter cells with half chromosome.',
                    'sex cells to make identical daughter cells with doubled chromosome.',
                    'somatic cells to make identical daughter cells.',
                    'sex cells to make different daughter cells.'
                ],
                'correct_answer' => 2
            ],
            [
                'question_text' => 'Which one of the following features is common for mitosis and meiosis? They both involve:',
                'options' => [
                    'replication of DNA and the formation of daughter cells.',
                    'production of daughter cells identical to the parent cell.',
                    'formation of cells with the same chromosome number as parent cell.',
                    'spermatogenesis and oogenesis processes in males and females.'
                ],
                'correct_answer' => 0
            ],
            [
                'question_text' => 'Which tissues of plant leaves are involved in waterproofing, major photosynthetic, and major gas exchange activities, respectively?',
                'options' => [
                    'Guard cells, palisade mesophyll and epidermis',
                    'Guard cells, palisade mesophyll and spongy mesophyll',
                    'Waxy cuticle, palisade mesophyll and spongy mesophyll',
                    'Waxy cuticle, palisade mesophyll and epidermis'
                ],
                'correct_answer' => 2
            ],
            [
                'question_text' => 'Which of the following is correct about the movement of water in plants? It moves:',
                'options' => [
                    'against a water potential gradient.',
                    'across the phloem tissue by diffusion.',
                    'across the tissues of a plant by osmosis.',
                    'by using energy until it reaches to the xylem.'
                ],
                'correct_answer' => 2
            ],
            [
                'question_text' => 'What will happen to the growth of the plant when you remove indole-acetic acid (IAA) from the main shoot part of the plant?',
                'options' => [
                    'The plant will bush out.',
                    'It stimulates dropping of leaves.',
                    'The main shoot of the plant elongates.',
                    'The growth of side shoots will slow down.'
                ],
                'correct_answer' => 0
            ],
            [
                'question_text' => 'Which of the following is correct about animals? They are:',
                'options' => [
                    'Respire, excrete, autotrophic and reproduce',
                    'Unicellular, excrete, heterotrophic and motility',
                    'Heterotrophic, excrete, motility and grow',
                    'Respire, multicellular, autotrophic and reproduce'
                ],
                'correct_answer' => 2
            ],
            [
                'question_text' => 'A grade 11 student observed and identified some animal groups having closed circulatory system, centralized nervous system with brain and sensory organs. Based on their identification, select one of the following animals that can belong to this group?',
                'options' => [
                    'Snails',
                    'Earthworm',
                    'Squid',
                    'Snake'
                ],
                'correct_answer' => 2
            ],
            [
                'question_text' => 'What does it mean if an animal is poikilothermic? It:',
                'options' => [
                    'changes its body temperature with environmental condition.',
                    'increases its metabolic rate during cold and hot conditions.',
                    'keeps its body temperature constant regardless of external changes.',
                    'produces heat when temperature falls by activating the hypothalamus.'
                ],
                'correct_answer' => 0
            ],
            [
                'question_text' => 'Which one of the following statements is correct about the catalytic activities of enzymes? They:',
                'options' => [
                    'change the overall nature of the products.',
                    'allow reactions in cells to take place quickly.',
                    'alter themselves at the end of biochemical reactions.',
                    'increase the energy required to start a reaction.'
                ],
                'correct_answer' => 1
            ],
            [
                'question_text' => 'Four students draw different protein structure posters: I: Polypeptide folded into α-helix and β-sheet II: Amino acid sequences and peptide bonds III: Multiple folded protein subunits in a multi-subunit complex IV: Side chain interaction and overall 3-D shape Which student drew secondary and quaternary structures, respectively?',
                'options' => [
                    'I and IV',
                    'II and III',
                    'I and III',
                    'II and IV'
                ],
                'correct_answer' => 2
            ],
            [
                'question_text' => 'How does the induced-fit model explain enzyme specificity? They:',
                'options' => [
                    'change the shape of active site slightly to fit substrates precisely.',
                    'have a rigid active site that can just bind to single substrate.',
                    'have multiple active sites that can fit to different substrates.',
                    'bind to whatever the shape of substrate that fits to allosteric site.'
                ],
                'correct_answer' => 0
            ],
            [
                'question_text' => 'What happens to the substrate molecule when a competitive inhibitor binds with an enzyme? It:',
                'options' => [
                    'undergoes conformational change.',
                    'cannot bind with the active site.',
                    'binds to the allosteric site temporarily.',
                    'easily binds with the active site.'
                ],
                'correct_answer' => 1
            ],
            [
                'question_text' => 'What will happen to the reaction if you add a certain inhibitor or activator to the substrate having allosteric enzyme set up?',
                'options' => [
                    'Inhibitor binds to active site to speed up the reaction.',
                    'Inhibitor binds to regulatory site to increase rate of reaction.',
                    'Activator binds to active site to initiate the reaction.',
                    'Activator binds to regulatory site to activate the reaction.'
                ],
                'correct_answer' => 3
            ],
            [
                'question_text' => 'Which one of the following classes of enzyme and type of reactions they catalyze is correctly matched?',
                'options' => [
                    'Oxidoreductases - transfer functional groups',
                    'Transferases - transfer of electrons',
                    'Ligases - join two molecules using energy (ATP)',
                    'Lyases - catalyze the hydrolysis of bonds'
                ],
                'correct_answer' => 2
            ],
            [
                'question_text' => 'If an enzyme works only between 20–45°C and pH 4–9, which works best during optimization?',
                'options' => [
                    'Temperature below 20°C makes it more active.',
                    'pH above 9 increases collisions.',
                    'Temperature between 20°C and 45°C results in little denaturation and increased collisions.',
                    'Optimum pH is below 4.'
                ],
                'correct_answer' => 2
            ],
            [
                'question_text' => 'All of the following features define a chromosome EXCEPT:',
                'options' => [
                    'contains hundreds to thousands of genes.',
                    'exists in pairs in diploid organisms.',
                    'made up of DNA and protein.',
                    'functional unit of inheritance.'
                ],
                'correct_answer' => 3
            ],
            [
                'question_text' => 'Which structural and functional difference is observed between DNA and RNA?',
                'options' => [
                    'Same bases but different sugars.',
                    'RNA produces DNA through transcription.',
                    'RNA stores genetic material while DNA involves in protein synthesis.',
                    'DNA is very stable molecule while RNA is degraded quickly.'
                ],
                'correct_answer' => 3
            ],
            [
                'question_text' => 'All of the following events occur during telophase I of meiosis I EXCEPT:',
                'options' => [
                    'crossing over takes place.',
                    'each of the spindle fibers disappears.',
                    'set of chromosomes come together.',
                    'nuclear envelope reforms.'
                ],
                'correct_answer' => 0
            ],
            [
                'question_text' => 'In a cross (AA x aa), F1 is Aa. What is the count of heterozygous dominant (Aa) if 1000 offspring are produced by self-crossing F1 (Aa x Aa)?',
                'options' => [
                    '200',
                    '750',
                    '500',
                    '250'
                ],
                'correct_answer' => 2
            ],
            [
                'question_text' => 'If a test cross of a green pod plant results in 100% green pod offspring, the parent genotype was:',
                'options' => [
                    'homozygous dominant.',
                    'homozygous recessive.',
                    'heterozygous dominant.',
                    'incomplete dominant.'
                ],
                'correct_answer' => 0
            ],
            [
                'question_text' => 'Which of the following are examples of non-Mendelian inheritance? Inflated pod dominant over pinched. Red cow + white bull = roan calf (codominance). AB blood type (codominance). Red + white roses = pink rose (incomplete dominance).',
                'options' => [
                    '1, 2, 3',
                    '1, 3, 4',
                    '1, 2, 4',
                    '2, 3, 4'
                ],
                'correct_answer' => 3
            ],
            [
                'question_text' => 'Farmers want to maintain sheep with long tails through breeding sheep from their own locality. This is:',
                'options' => [
                    'Inbreeding',
                    'Crossbreeding',
                    'Genetic engineering',
                    'Cloning'
                ],
                'correct_answer' => 0
            ],
            [
                'question_text' => 'If progesterone remains high after ovulation, what will be the most likely outcome?',
                'options' => [
                    'FSH will be produced rapidly.',
                    'Oestrogen will decrease, closing the lining.',
                    'Uterus lining will be maintained and prepared for pregnancy.',
                    'Corpus luteum will be regenerated.'
                ],
                'correct_answer' => 2
            ],
            [
                'question_text' => 'The most reliable contraceptive method requiring surgery that prevents ovum travel is:',
                'options' => [
                    'contraceptive injection.',
                    'spermicide.',
                    'intrauterine device.',
                    'sterilization.'
                ],
                'correct_answer' => 3
            ],
            [
                'question_text' => 'Which of the following increases the risk of being infected by STIs?',
                'options' => [
                    'No history of infections',
                    'Misuse of drugs that inhibit judgment',
                    'Protective sexual contact',
                    'Consistent use of condoms'
                ],
                'correct_answer' => 1
            ],
            [
                'question_text' => 'Two women used different contraceptives. Woman I had a device fitted in her uterus that blocked sperm. Woman II used a method that prevented ovulation via hormones. Which methods did they use?',
                'options' => [
                    'Sterilization and Injectable contraceptives',
                    'Post pill and copper-coated intrauterine device',
                    'Contraceptive injection and contraceptive implant',
                    'Copper-coated intrauterine device and contraceptive injection'
                ],
                'correct_answer' => 3
            ],
            [
                'question_text' => 'The study in village 1 showed harmful practices like forcing underage girls to get married based on norms. This practice is:',
                'options' => [
                    'Gender equality',
                    'Early marriage',
                    'Family planning',
                    'Sexual consent'
                ],
                'correct_answer' => 1
            ],
            [
                'question_text' => 'Which of the following is a benefit of family planning?',
                'options' => [
                    'Increasing the rate of population growth',
                    'Improving the health of the mother and child',
                    'Reducing the availability of resources',
                    'Encouraging early pregnancy'
                ],
                'correct_answer' => 1
            ],
            [
                'question_text' => 'Which part of the male reproductive system is responsible for the production of sperm and testosterone?',
                'options' => [
                    'Vas deferens',
                    'Prostate gland',
                    'Testes',
                    'Scrotum'
                ],
                'correct_answer' => 2
            ],
            [
                'question_text' => 'As a clinical microbiologist, suppose you want to collect microbes from a food sample and isolate them via serial dilution. How do you determine the isolated colonies that grow on artificial media?',
                'options' => [
                    'counting the number of strains on the plate',
                    'cross checking with other preserved specimens',
                    'observing their morphological features',
                    'inoculating them into other infected animals'
                ],
                'correct_answer' => 2
            ],
            [
                'question_text' => 'What is the main difference between anabolism and catabolism in cellular metabolic pathways?',
                'options' => [
                    'Anabolism absorbs energy while catabolism releases energy.',
                    'Anabolism is destructive while catabolism is constructive process.',
                    'Anabolism occurs during respiration while catabolism occurs in photosynthesis.',
                    'Anabolism breaks down macromolecules while catabolism buildups them.'
                ],
                'correct_answer' => 0
            ],
            [
                'question_text' => 'Which of the following molecules serves as the primary energy currency of the cell?',
                'options' => [
                    'DNA',
                    'Glucose',
                    'ATP',
                    'Protein'
                ],
                'correct_answer' => 2
            ],
            [
                'question_text' => 'In photosynthesis, what is the functional difference between the thylakoid and the stroma? The thylakoid is the site for:',
                'options' => [
                    'cyclic pathway while stroma is a site for non-cyclic pathway.',
                    'photolysis of water while stroma is a site for carbon fixation.',
                    'generation of sugar while stroma is a site for photolysis of water.',
                    'production of NADPH while stroma is a site for chemiosmosis.'
                ],
                'correct_answer' => 1
            ],
            [
                'question_text' => 'Which one of the following comparisons between cyclic and non-cyclic photophosphorylation is correct?',
                'options' => [
                    'Non-cyclic produces ATP, NADPH and O2, but cyclic produces ATP only.',
                    'Non-cyclic uses oxygen as the final electron acceptor.',
                    'Non-cyclic uses photosystem I only.',
                    'Non-cyclic involves only photosystem II.'
                ],
                'correct_answer' => 0
            ],
            [
                'question_text' => 'All of the following events happen in the reduction stages of the Calvin cycle EXCEPT:',
                'options' => [
                    'combining of CO2 with RuBP.',
                    'utilization of ATP and NADPH molecules.',
                    'conversion of 3-PGA into a sugar molecule.',
                    'donating of electrons to a 3C-intermediates to form G3P.'
                ],
                'correct_answer' => 0
            ],
            [
                'question_text' => 'What is the net gain of ATP molecules produced from one molecule of glucose during glycolysis?',
                'options' => [
                    '4 ATP',
                    '2 ATP',
                    '36 ATP',
                    '38 ATP'
                ],
                'correct_answer' => 1
            ],
            [
                'question_text' => 'Photosynthesis helps in reducing global warming by:',
                'options' => [
                    'releasing oxygen into the atmosphere',
                    'absorbing carbon dioxide from the atmosphere',
                    'constantly removing oxygen from the atmosphere',
                    'adding natural gas to the atmosphere'
                ],
                'correct_answer' => 1
            ],
            [
                'question_text' => 'What is the difference between substrate-level phosphorylation and oxidative phosphorylation?',
                'options' => [
                    'Substrate-level occurs in the mitochondria only.',
                    'Substrate-level occurs during glycolysis and Kreb\'s cycle while oxidative occurs during the electron transport chain.',
                    'They have the same source of energy.',
                    'Oxidative occurs in anaerobic respiration.'
                ],
                'correct_answer' => 1
            ],
            [
                'question_text' => 'Which one of the following is correct about the energy liberation phase of glycolysis? It:',
                'options' => [
                    'hydrolyses two ATP molecules.',
                    'breaks six carbon molecules into two G3P.',
                    'produces four ATP, two NADH and two molecules of pyruvate.',
                    'converts pyruvate into lactic acid.'
                ],
                'correct_answer' => 2
            ],
            [
                'question_text' => 'Where does the Krebs Cycle (Citric Acid Cycle) take place in eukaryotic cells?',
                'options' => [
                    'Cytoplasm',
                    'Mitochondrial matrix',
                    'Inner mitochondrial membrane',
                    'Ribosome'
                ],
                'correct_answer' => 1
            ],
            [
                'question_text' => 'In the absence of oxygen, yeast cells undergo fermentation to produce:',
                'options' => [
                    'Lactic acid and ATP',
                    'Ethanol, CO2, and ATP',
                    'Glucose and oxygen',
                    'Pyruvate and water'
                ],
                'correct_answer' => 1
            ],
            [
                'question_text' => 'What is the difference between aerobic and anaerobic respirations?',
                'options' => [
                    'Aerobic ends with different products while the same product results in anaerobic.',
                    'Proteins are the main respiratory substrate for both.',
                    'Aerobic respiration produces much more energy than anaerobic respiration.',
                    'Glycolysis is the first pathway for aerobic while Kreb\'s cycle is for anaerobic.'
                ],
                'correct_answer' => 2
            ],
            [
                'question_text' => 'Which one of the following statements disproves spontaneous generation theory based on stepwise experimental work?',
                'options' => [
                    'Life is an inherent property of the universe.',
                    'Life was created by a supreme being.',
                    'Both macro and micro-organisms arise from pre-existing organisms.',
                    'Life reached Earth via spores on meteorites.'
                ],
                'correct_answer' => 2
            ],
            [
                'question_text' => 'Based on comparative anatomy, chimpanzees are the closest relatives to humans because of similarities in their:',
                'options' => [
                    'DNA sequences',
                    'Skeletal structure and vestigial organs',
                    'Diet and habitat',
                    'Skin color'
                ],
                'correct_answer' => 1
            ],
            [
                'question_text' => 'What is the term for the formation of a new species due to a population being divided by a physical barrier like a mountain?',
                'options' => [
                    'Sympatric speciation',
                    'Allopatric speciation',
                    'Polyploidy',
                    'Genetic drift'
                ],
                'correct_answer' => 1
            ],
            [
                'question_text' => 'Which of the following is the correct order of the human evolutionary time line? Use of fire/tools | 2. Increase in brain size | 3. Homo sapiens | 4. Bipedal walking',
                'options' => [
                    '2, 1, 3, 4',
                    '1, 3, 4, 2',
                    '3, 2, 4, 1',
                    '4, 2, 1, 3'
                ],
                'correct_answer' => 3
            ],
            [
                'question_text' => 'Which of the following is NOT a common cause of genetic mutation?',
                'options' => [
                    'Exposure to UV radiation',
                    'Errors in DNA replication',
                    'Extensive physical exercise',
                    'Chemical substances'
                ],
                'correct_answer' => 2
            ],
            [
                'question_text' => 'Which genetic phenomenon is common for both bottleneck and founder effects?',
                'options' => [
                    'High mutation rate',
                    'Genetic drift that reduces diversity',
                    'Gene flow that increases resistance',
                    'Natural selection'
                ],
                'correct_answer' => 1
            ],
            [
                'question_text' => 'If a population of male black lions joins a white lion population on an island (Gene Flow), it will:',
                'options' => [
                    'Increase genetic variation in the island population.',
                    'Decrease mutation rates.',
                    'Lead to immediate extinction.',
                    'Change allele frequencies in the terrestrial population.'
                ],
                'correct_answer' => 0
            ],
            [
                'question_text' => 'Which of the following is an example of an anthropogenic (human-caused) driving factor that contributes to species extinction?',
                'options' => [
                    'Earthquake',
                    'Volcanic eruption',
                    'Expansion of agriculture',
                    'Outbreak of wildfire (natural)'
                ],
                'correct_answer' => 2
            ],
            [
                'question_text' => 'Which one of the following statements is correct about the nervous system?',
                'options' => [
                    'Takes air into and out of the body to supply oxygen.',
                    'Uses blood vessels to transport blood around the body.',
                    'Consists of cells that produce chemicals into the blood via ducts.',
                    'Receives and processes sensory information from internal and external parts of the body.'
                ],
                'correct_answer' => 3
            ],
            [
                'question_text' => 'What is the best justification for the role of voltage-gated ion channels in nerve impulse transmission?',
                'options' => [
                    'Actively respond to membrane potential changes, leading to depolarization.',
                    'Block the ions movement across the membrane to sustain neuron.',
                    'Allow potassium ions to diffuse to the inside of the cell.',
                    'Maintain a constant negative charge regardless of stimulus.'
                ],
                'correct_answer' => 0
            ],
            [
                'question_text' => 'Which neurotransmitter is primarily involved in transmitting signals across the neuromuscular junction?',
                'options' => [
                    'Dopamine',
                    'Acetylcholine',
                    'Serotonin',
                    'Adrenaline'
                ],
                'correct_answer' => 1
            ],
            [
                'question_text' => 'Identify the correct sequence of a reflex arc, such as the sudden touching of a hot plate.',
                'options' => [
                    'Interneuron → receptor → motor neuron → effector',
                    'Sensory neuron → motor neuron → spinal cord → effector',
                    'Sensory neuron → spinal cord → motor neuron → effector',
                    'Interneuron → spinal cord → motor neuron → effector'
                ],
                'correct_answer' => 2
            ],
            [
                'question_text' => 'Select the option that contains the correct match of human ear structure and its function.',
                'options' => [
                    'Eustachian tube - balancing air pressure of the middle ear and throat',
                    'Semicircular canals - concerned with production of nerve impulse for hearing',
                    'Ear ossicles - concerned with the detection of motion',
                    'Cochlea - transmits sound from the incus to the auditory nerve'
                ],
                'correct_answer' => 0
            ],
            [
                'question_text' => 'Which of the following describes the correct order of events during hearing? IV → I → II → III',
                'options' => [
                    'IV → I → II → III',
                    'I → IV → II → III',
                    'IV → II → I → III',
                    'II → I → IV → III'
                ],
                'correct_answer' => 0
            ],
            [
                'question_text' => 'Which of the following conditions is caused by a deficiency of thyroxine in adults?',
                'options' => [
                    'Extreme hypothyroidism (Myxedema)',
                    'Malfunction of adrenal cortex',
                    'Over production of parathyroid hormone',
                    'Lack of adrenalin production'
                ],
                'correct_answer' => 0
            ],
            [
                'question_text' => 'If a woman is admitted to hospital for giving birth, which hormone is helping her in the delivery of her baby and releasing of milk?',
                'options' => [
                    'Vasopressin',
                    'Aldosterone',
                    'Oxytocin',
                    'Progesterone'
                ],
                'correct_answer' => 2
            ],
            [
                'question_text' => 'How does ultrafiltration take place in the human kidney?',
                'options' => [
                    'Increasing concentration in the muscular sac.',
                    'Building pressure in the knot of blood vessels (glomerulus) in the Bowman\'s capsule.',
                    'Diffusing glucose into the microvilli.',
                    'Reabsorbing water in the second coiled tubule.'
                ],
                'correct_answer' => 1
            ],
            [
                'question_text' => 'How does insulin regulate the blood glucose level if it is high? It stimulates:',
                'options' => [
                    'glycolysis, which converts glucose into pyruvate.',
                    'glycogenesis, which converts glucose into glycogen in the liver.',
                    'gluconeogenesis, which makes glucose from fats.',
                    'the release of glucagon from the pancreas.'
                ],
                'correct_answer' => 1
            ],
            [
                'question_text' => 'When the body is dehydrated, the brain signals the:',
                'options' => [
                    'thyroid to increase metabolism.',
                    'hypothalamus to release aldosterone.',
                    'pituitary gland to release ADH to reabsorb water back into the blood.',
                    'kidneys to excrete more salt.'
                ],
                'correct_answer' => 2
            ],
            [
                'question_text' => 'What is the most likely responsible greenhouse gas for global warming and its major source?',
                'options' => [
                    'Methane - aluminum smelting',
                    'Carbon dioxide - fossil fuel combustion and deforestation',
                    'Sulphur hexafluoride - rice paddies',
                    'Perfluorocarbons - cattle digestive tracts'
                ],
                'correct_answer' => 1
            ],
            [
                'question_text' => 'The effect of increased climate change on agricultural productivity is associated with:',
                'options' => [
                    'expansion of monoculture.',
                    'shifts in rainfall patterns and increased frequency of extreme weather.',
                    'improved soil fertility.',
                    'decrease in pest populations.'
                ],
                'correct_answer' => 1
            ],
            [
                'question_text' => 'Which of the following is a primary consumer in an ecosystem?',
                'options' => [
                    'Grass',
                    'Lion',
                    'Zebra',
                    'Fungi'
                ],
                'correct_answer' => 2
            ],
            [
                'question_text' => 'What is the ecological role of fungi and bacteria in a food web?',
                'options' => [
                    'Producers',
                    'Decomposers',
                    'Tertiary consumers',
                    'Scavengers'
                ],
                'correct_answer' => 1
            ],
            [
                'question_text' => 'Consider a pyramid of biomass. Which statement is correct?',
                'options' => [
                    'All organisms at the first level are eaten by those above.',
                    'Most of the producer\'s materials are turned into secondary consumers.',
                    'Much of the biomass from stage II is used by stage III to release energy for living.',
                    'Biomass increases at each higher trophic level.'
                ],
                'correct_answer' => 2
            ],
            [
                'question_text' => 'In a diagram of the human heart, which part is used for forcing oxygenated blood out of the heart and around the body?',
                'options' => [
                    'Right Atrium',
                    'Right Ventricle',
                    'Left Atrium',
                    'Left Ventricle'
                ],
                'correct_answer' => 3
            ]
        ];
    }
}
