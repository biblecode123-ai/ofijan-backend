<?php

namespace Database\Seeders\Academic;

use App\Models\Exam;
use App\Models\ExamCategory;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\Topic;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EconomicsQuestionsSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        
        try {
            $this->command->info('Seeding Economics questions...');
            
            // Find or create grade 12 social exam category
            $category = ExamCategory::where('name', 'Grade 12-social')->first();
            if (!$category) {
                $category = ExamCategory::create([
                    'name' => 'grade 12 social',
                    'slug' => 'grade-12-social',
                    'description' => 'Grade 12 Social Studies Examinations',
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
            
            // Find or create Economics topic
            $economicsTopic = Topic::where('topic_name', 'Economics')->first();
            if (!$economicsTopic) {
                $economicsTopic = Topic::create([
                    'topic_name' => 'Economics',
                ]);
            }
            
            // Find or create Economics exam
            $exam = Exam::where('exam_title', 'Economics Examination')->first();
            if (!$exam) {
                $exam = Exam::create([
                    'exam_title' => 'Economics Examination',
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
                        'topic_id' => $economicsTopic->id,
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
                $this->command->info("Successfully seeded " . count($questions) . " Economics questions.");
                
            } catch (\Exception $e) {
                DB::rollBack();
                throw $e;
            }
            
        } catch (\Exception $e) {
            $this->command->error('Error seeding Economics: ' . $e->getMessage());
        } finally {
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        }
    }
    
    private function getQuestions(): array
    {
        return [
            [
                'question_text' => 'Which one of the following is a determinant of aggregate demand?',
                'options' => [
                    'Availability of credit',
                    'Cost of inputs',
                    'State of technology',
                    'Change in productivity'
                ],
                'correct_answer' => 0
            ],
            [
                'question_text' => 'What is the effect of an exogenous increase in government spending?',
                'options' => [
                    'Aggregate demand shifts to the right increasing both output and price level.',
                    'Aggregate demand shifts to the left increasing both output and price level',
                    'Aggregate demand shifts to the left decreasing output and increasing price level.',
                    'Aggregate demand shifts to the right increasing output but decreasing price level.'
                ],
                'correct_answer' => 0
            ],
            [
                'question_text' => 'Which one of the following is correct about factors affecting aggregate supply?',
                'options' => [
                    'Higher price of imported raw materials leads to firms to produce more.',
                    'Lower demand for commodities in the market initiates firms to produce more.',
                    'Subsidizing domestic industry in technology leads to decrease production.',
                    'Qualified high managerial ability leads to firms to produce more production.'
                ],
                'correct_answer' => 3
            ],
            [
                'question_text' => 'Among the following statements, which one is correct about the short-run aggregate supply curve?',
                'options' => [
                    'It shows the quantity demanded at different price levels, ceteris paribus.',
                    'It reveals that as price level rises, firms decrease the quantity supplied of goods.',
                    'It shows the quantity supplied of output at various price levels, ceteris paribus.',
                    'It reveals that as price level drops, firms increase the quantity supplied of goods.'
                ],
                'correct_answer' => 2
            ],
            [
                'question_text' => 'Which one of the following is true about short-run equilibrium in the economy?',
                'options' => [
                    'The occurrence of a shortage of goods leads to firms decrease output and consumption decrease consumption.',
                    'It is the intersection of aggregate demand and aggregate supply.',
                    'The occurrence of a surplus of goods leads to firms decrease output and consumption increase consumption.',
                    'It is the intersection of long-run and short-run aggregate supply curves.'
                ],
                'correct_answer' => 1
            ],
            [
                'question_text' => 'Suppose the price level changed from equilibrium of AD and SRAS. Which is correct?',
                'options' => [
                    'At a lower price level, there will be surplus, and price level decreases.',
                    'At a higher price level there will be shortage, and price level increases.',
                    'At a lower price level, there will be shortage and price level rises.',
                    'At a higher price level there will be surplus, and price level increases'
                ],
                'correct_answer' => 2
            ],
            [
                'question_text' => 'Solution for market failure caused by pollution?',
                'options' => [
                    'Taxing the polluting firm',
                    'Subsidizing the polluting firm',
                    'Encouraging the polluting firm',
                    'Renting the polluted river'
                ],
                'correct_answer' => 0
            ],
            [
                'question_text' => 'Free rider problem explanation',
                'options' => [
                    'Free ridership is due to excludable public goods',
                    'Individuals benefit without contributing cost',
                    'All individuals pay for public goods',
                    'Markets operate efficiently for public goods'
                ],
                'correct_answer' => 1
            ],
            [
                'question_text' => 'Example of positive externality',
                'options' => [
                    'Loud music',
                    'Smoking',
                    'Vaccination program',
                    'Overgrazing'
                ],
                'correct_answer' => 2
            ],
            [
                'question_text' => 'Asymmetric information is a situation when',
                'options' => [
                    'buyers and sellers have different types of information',
                    'same information',
                    'free riding occurs',
                    'no agreement on price'
                ],
                'correct_answer' => 0
            ],
            [
                'question_text' => 'When an individual builds on their skills by acquiring more education/training, the individual is trying to',
                'options' => [
                    'free ride the employer.',
                    'screen the employer.',
                    'create externality for the employer.',
                    'signal to the employer.'
                ],
                'correct_answer' => 3
            ],
            [
                'question_text' => 'Why is it necessary the need for consumer protection?',
                'options' => [
                    'Consumers often do not exercise their rights.',
                    'Sellers compete with each other aggressively.',
                    'Consumers\' interest and business survival are unrelated.',
                    'Consumers have the same information as sellers.'
                ],
                'correct_answer' => 0
            ],
            [
                'question_text' => 'Which one is among the general objectives of macroeconomic policy?',
                'options' => [
                    'Cost minimization',
                    'Income inequality',
                    'Healthy balance of payment',
                    'Profit maximization'
                ],
                'correct_answer' => 2
            ],
            [
                'question_text' => 'Which one is a monetary policy tool?',
                'options' => [
                    'Taxation',
                    'Discount rate',
                    'Transfer payments',
                    'Grants in aid'
                ],
                'correct_answer' => 1
            ],
            [
                'question_text' => 'NOT a financial sector reform component of Home Grown Economic Reforms?',
                'options' => [
                    'Reduce the supply of credit to the private sector',
                    'Promote market based interest rate',
                    'Strengthen the National Bank of Ethiopia',
                    'Establish and expand capital markets'
                ],
                'correct_answer' => 0
            ],
            [
                'question_text' => 'Advantage of fiscal decentralization',
                'options' => [
                    'Local externalities',
                    'Inefficient tax system',
                    'Ineffectiveness of redistributing program',
                    'Fostering intergovernmental competition'
                ],
                'correct_answer' => 3
            ],
            [
                'question_text' => 'Link between population growth and environment',
                'options' => [
                    'Reduces unemployment',
                    'Leads to urban pollution due to migration',
                    'Increases savings and capital formation',
                    'Improves land-to-man ratio'
                ],
                'correct_answer' => 1
            ],
            [
                'question_text' => 'Rural development is a strategy focused on',
                'options' => [
                    'capital intensive resources',
                    'technology intensive resources',
                    'increasing rural-urban migration',
                    'utilization of natural resources'
                ],
                'correct_answer' => 3
            ],
            [
                'question_text' => 'Best description of climate change',
                'options' => [
                    'Persistent variation in mean climate state',
                    'Short-lived weather change',
                    'Deforestation',
                    'Greenhouse gas release'
                ],
                'correct_answer' => 0
            ],
            [
                'question_text' => 'Income policy is true about',
                'options' => [
                    'Stabilizes wages and prices',
                    'Facilitates money supply',
                    'Stabilizes interest rate',
                    'Encourages tax reduction'
                ],
                'correct_answer' => 0
            ],
            [
                'question_text' => 'Effect of price floor in teff market',
                'options' => [
                    'Below equilibrium → shortage',
                    'Above equilibrium → shortage',
                    'Below equilibrium → surplus',
                    'Above equilibrium → surplus'
                ],
                'correct_answer' => 3
            ],
            [
                'question_text' => 'Free market labor wage determination',
                'options' => [
                    'Demand > supply',
                    'Perfect information',
                    'Government sets wage',
                    'Supply > demand'
                ],
                'correct_answer' => 1
            ],
            [
                'question_text' => 'Disadvantage of floating exchange rate',
                'options' => [
                    'Corrects balance of payments',
                    'Protection from shocks',
                    'Policy freedom',
                    'Instability and uncertainty'
                ],
                'correct_answer' => 3
            ],
            [
                'question_text' => 'Decrease in exchange rate due to market forces',
                'options' => [
                    'Depreciation',
                    'Devaluation',
                    'Appreciation',
                    'Revaluation'
                ],
                'correct_answer' => 0
            ],
            [
                'question_text' => 'Correct statement about taxation',
                'options' => [
                    'Payment for direct benefit',
                    'Compulsory unrequited payment',
                    'Optional payment',
                    'Only revenue for personal use'
                ],
                'correct_answer' => 1
            ],
            [
                'question_text' => 'Which one of the following is the main objective of taxation?',
                'options' => [
                    'Stabilizing the economy',
                    'Minimizing income equalities',
                    'Encouraging import',
                    'Reducing regional balance'
                ],
                'correct_answer' => 1
            ],
            [
                'question_text' => 'In United Kingdom, what is the main objective of a "sin tax" on tobacco?',
                'options' => [
                    'Encouraging administrative efficiency',
                    'Encouraging consumption',
                    'Reducing consumption',
                    'Stabilizing the economy'
                ],
                'correct_answer' => 2
            ],
            [
                'question_text' => 'Which one correctly states tax incidence?',
                'options' => [
                    'Distribution of tax burden among economic units',
                    'Legal responsibility of tax payment',
                    'High taxes on high-income earners',
                    'Discouraging low-income earners'
                ],
                'correct_answer' => 0
            ],
            [
                'question_text' => 'Characteristic feature of a good tax system',
                'options' => [
                    'Creates inequality',
                    'Complex and inelastic',
                    'Optimum resource allocation',
                    'Narrow-based income tax only'
                ],
                'correct_answer' => 2
            ],
            [
                'question_text' => 'Focus area of macroeconomics',
                'options' => [
                    'Firm profit maximization',
                    'Growth of a firm',
                    'Cost minimization of company',
                    'Inflation caused by different factors'
                ],
                'correct_answer' => 3
            ],
            [
                'question_text' => 'Macroeconomics differs from microeconomics because it studies',
                'options' => [
                    'Individual firms',
                    'Aggregate economy behavior',
                    'Individual company actions',
                    'Product prices'
                ],
                'correct_answer' => 1
            ],
            [
                'question_text' => 'Key challenge of macroeconomics',
                'options' => [
                    'Household consumption',
                    'Industry labor hiring',
                    'Firm profit',
                    'Unemployment in a country'
                ],
                'correct_answer' => 3
            ],
            [
                'question_text' => 'Balance of trade is the difference between',
                'options' => [
                    'GDP and GNP',
                    'Private and public transfers',
                    'Trade surplus and deficit',
                    'Export and import earnings'
                ],
                'correct_answer' => 3
            ],
            [
                'question_text' => 'School dominant before Great Depression',
                'options' => [
                    'Monetarist',
                    'Classical',
                    'Keynesian',
                    'New Keynesian'
                ],
                'correct_answer' => 1
            ],
            [
                'question_text' => 'Classical theory view',
                'options' => [
                    'Fiscal policy influences output',
                    'Recession is temporary',
                    'Monetary policy influences output',
                    'Reduce government spending'
                ],
                'correct_answer' => 1
            ],
            [
                'question_text' => 'School stressing nominal wage rigidities',
                'options' => [
                    'New Classical',
                    'Keynesian',
                    'Classical',
                    'Monetarist'
                ],
                'correct_answer' => 1
            ],
            [
                'question_text' => 'Difference between monetarist and Keynesian',
                'options' => [
                    'AD always high (Keynesians)',
                    'Fiscal policy solves problems (Monetarists)',
                    'Monetary policy stimulates AD (Keynesians)',
                    'Monetary policy solves macro problems (Monetarists)'
                ],
                'correct_answer' => 3
            ],
            [
                'question_text' => 'Aggregate demand definition',
                'options' => [
                    'Government + household spending',
                    'Total willingness to spend by households and firms',
                    'Demand by households, firms, government',
                    'Government and firm spending'
                ],
                'correct_answer' => 1
            ],
            [
                'question_text' => 'Factor affecting consumption expenditure',
                'options' => [
                    'Lower future income increases consumption',
                    'Decrease in wealth increases consumption',
                    'Higher interest rate increases consumption',
                    'Higher taxes decrease consumption'
                ],
                'correct_answer' => 3
            ],
            [
                'question_text' => 'Policy that changes government spending',
                'options' => [
                    'Exchange rate policy',
                    'Monetary policy',
                    'Fiscal policy',
                    'Property rights policy'
                ],
                'correct_answer' => 2
            ],
            [
                'question_text' => 'In a situation when an economy is facing the problem of deficient demand, what will happen to the economy?',
                'options' => [
                    'Depression marked by a decline in unemployment',
                    'Depression marked by underproduction',
                    'Depression marked by fall in incomes',
                    'Enjoyment marked by a fall in prices'
                ],
                'correct_answer' => 2
            ],
            [
                'question_text' => 'Important role of fiscal policy in an economy',
                'options' => [
                    'Increasing people\'s income by increasing taxes',
                    'Increasing government expenditure to solve recession',
                    'Solving trade deficit by increasing imports',
                    'Increasing government expenditure to control inflation'
                ],
                'correct_answer' => 1
            ],
            [
                'question_text' => 'Impact of monetary policy on aggregate demand',
                'options' => [
                    'Lowering interest rate decreases AD',
                    'Increasing discount rate increases AD',
                    'Increase in money supply decreases AD',
                    'Increase in money supply increases AD'
                ],
                'correct_answer' => 3
            ],
            [
                'question_text' => 'Main issue of macroeconomic policy',
                'options' => [
                    'Firm profit maximization',
                    'Controlling inflation',
                    'Firm competition',
                    'Market restructuring'
                ],
                'correct_answer' => 1
            ],
            [
                'question_text' => 'Objective of national long-term plan (2021–2030 reform)',
                'options' => [
                    'Expanding education and health services',
                    'Agricultural Development Led Industrialization',
                    'Macroeconomic stability and job creation',
                    'Strengthening private sector transformation'
                ],
                'correct_answer' => 2
            ],
            [
                'question_text' => 'Second five-year plan during monarchy regime',
                'options' => [
                    'Technical and vocational education enhancement',
                    'Overvalued currency and pricing policies',
                    'Agricultural to agro-industry transition',
                    'Political administrative justice system'
                ],
                'correct_answer' => 2
            ],
            [
                'question_text' => 'Objective of Home Grown Economic Reform',
                'options' => [
                    'Encouraging debt vulnerabilities',
                    'Creating inadequate jobs',
                    'Public sector-led growth',
                    'Maintaining macroeconomic stability'
                ],
                'correct_answer' => 3
            ],
            [
                'question_text' => 'Correct description of weather',
                'options' => [
                    'Unpredictable atmospheric conditions',
                    'Short-term atmospheric conditions',
                    'Long rainy season',
                    'Long-term atmospheric conditions'
                ],
                'correct_answer' => 1
            ],
            [
                'question_text' => 'Link between global warming and climate change',
                'options' => [
                    'Greenhouse gases raise temperature and change climate system',
                    'Global warming unrelated to human activity',
                    'No link between economic activity and emissions'
                ],
                'correct_answer' => 0
            ],
            [
                'question_text' => 'Example of mitigation strategy',
                'options' => [
                    'Subsidizing fossil fuels',
                    'Reducing indigenous role',
                    'Destabilizing greenhouse gases',
                    'Reducing CO₂ emissions'
                ],
                'correct_answer' => 3
            ],
            [
                'question_text' => 'Responsible for global warming economic link',
                'options' => [
                    'Green growth strategies',
                    'Mitigation policies',
                    'Greenhouse gases',
                    'Carbon taxes'
                ],
                'correct_answer' => 2
            ],
            [
                'question_text' => 'Correct statement about mitigation strategy',
                'options' => [
                    'Adjusts to climate impacts',
                    'Equal pollution across countries',
                    'Long-term emission limits',
                    'Immediate adaptation response'
                ],
                'correct_answer' => 2
            ],
            [
                'question_text' => 'NOT a renewable energy source',
                'options' => [
                    'Solar energy',
                    'Fossil fuel energy',
                    'Wind energy',
                    'Thermal energy'
                ],
                'correct_answer' => 1
            ],
            [
                'question_text' => 'Correct about green growth',
                'options' => [
                    'Erodes natural capital',
                    'Carbon intensive strategy',
                    'Uses renewable and low-carbon energy',
                    'Increases environmental risks'
                ],
                'correct_answer' => 2
            ],
            [
                'question_text' => 'NOT cause of Ethiopia\'s climate vulnerability',
                'options' => [
                    'High population growth',
                    'Rain-fed agriculture dependence',
                    'Carbon emission from industrialization',
                    'Poor water resource development'
                ],
                'correct_answer' => 2
            ],
            [
                'question_text' => 'Tax approach linking equity with expenditure side',
                'options' => [
                    'Benefits approach',
                    'Ability to pay approach',
                    'Vertical equity approach'
                ],
                'correct_answer' => 0
            ],
            [
                'question_text' => 'In Ethiopia, turnover tax refers to:',
                'options' => [
                    'A tax levied on persons unregistered for VAT',
                    'A tax on hazardous goods',
                    'A tax on value added at each stage',
                    'A tax on employment income'
                ],
                'correct_answer' => 0
            ],
            [
                'question_text' => 'Correct definition of tax evasion',
                'options' => [
                    'Falsifying tax returns to reduce tax liability',
                    'Legal tax avoidance using provisions',
                    'Equal tax payment regardless of income',
                    'Complexity of tax system'
                ],
                'correct_answer' => 0
            ],
            [
                'question_text' => 'Comparison with others in economy refers to:',
                'options' => [
                    'Poverty headcount index',
                    'Absolute poverty',
                    'Relative poverty',
                    'Multidimensional poverty'
                ],
                'correct_answer' => 2
            ],
            [
                'question_text' => 'Absolute poverty refers to:',
                'options' => [
                    'Comparison with others',
                    'Inability to meet basic needs',
                    'Distributive justice issue',
                    'Having sufficient resources'
                ],
                'correct_answer' => 1
            ],
            [
                'question_text' => 'Household income distribution regardless of source refers to:',
                'options' => [
                    'Social inequality',
                    'Size distribution of income',
                    'Functional distribution of income',
                    'Factor share distribution'
                ],
                'correct_answer' => 1
            ],
            [
                'question_text' => 'Poverty in Sub-Saharan Africa',
                'options' => [
                    'Majority of extreme poor live there',
                    'Significant reduction in poverty',
                    'Poverty eliminated',
                    'Millions lifted out recently'
                ],
                'correct_answer' => 0
            ],
            [
                'question_text' => 'Advantage of cottage industries in poverty reduction',
                'options' => [
                    'Capital intensive',
                    'Insignificant role',
                    'Women-only benefit',
                    'Labor intensive'
                ],
                'correct_answer' => 3
            ],
            [
                'question_text' => 'Goal of SDPRP in Ethiopia',
                'options' => [
                    'Building implementation capacity',
                    'Capacity building in sectors'
                ],
                'correct_answer' => 0
            ]
        ];
    }
}
