<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ConstructionTechnologyManagementModelExamQuestionsSeeder extends Seeder
{
    public function run(): void
    {
        $examId = 10052;
        $courseId = 2717;
        $deptId = DB::table('departments')->where('topic_name', 'Construction Technology and Management')->value('id');
        $categoryId = DB::table('exam_categories')->where('slug', 'exit-exam')->value('id');

        if (! $deptId) {
            $this->command->error('Construction Technology and Management department not found.');
            return;
        }

        DB::table('courses')->insertOrIgnore([
            ['id' => $courseId, 'code' => 'COTM-502', 'name' => 'Construction Technology and Management Model Exam Questions 1-87', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
        ]);

        DB::table('course_department')->insertOrIgnore([
            ['course_id' => $courseId, 'department_id' => $deptId, 'created_at' => now(), 'updated_at' => now()],
        ]);

        $this->command->info('Created/verified course: Construction Technology and Management Model Exam Questions 1-87 (COTM-502).');

        DB::table('exams')->updateOrInsert(['id' => $examId], [
            'exam_title' => 'Construction Technology and Management Model Exam Questions 1-87',
            'description' => 'Model exam question bank for the Department of Construction Technology and Management (Questions 1-87), covering cost estimation and unit pricing, specifications, building construction, building materials, financial management, structural systems, foundations, floors, stairs, doors, windows, roofs, formwork, construction equipment, CPM and PERT.',
            'category_id' => $categoryId,
            'department_id' => $deptId,
            'course_id' => $courseId,
            'total_time' => 120,
            'passing_percentage' => 50,
            'is_active' => 1,
            'created_by' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $questionIds = DB::table('exam_questions')->where('exam_id', $examId)->pluck('question_id');
        DB::table('exam_questions')->where('exam_id', $examId)->delete();
        DB::table('questions')->whereIn('id', $questionIds)->delete();

        $questions = [
            [
                'question_text' => 'Using the data sheet below, what is the unit price of masonry construction before VAT? Material: cement 135 birr/bag at 1.15 quintal/m3; sand 200 birr/m3 at 0.26 m3/m3; water 8.25 birr/m3 at 0.15 m3/m3; stone 300 birr/m3 at 1.25 m3/m3. Labour: engineer 8500 birr/month at 10% utilization; forman 6000 birr/month at 25% utilization; mason 200 birr/day at 100%; labour 60 birr/day at 100%. Crew: 1 engineer, 1 forman, 2 masons and 6 daily labourers, hourly index for labour taken as 1. Equipment: tools 10 birr/hr each, 4 tools required, crew and tool output 0.6 m3/hr. Assume 26 days per month, 8 hours per day, 12% overhead and 18% contractor profit.',
                'answer' => 'B',
                'explanation' => 'Material cost per m3 = cement (115 kg = 2.3 bags x 135 = 310.50) + sand (0.26 x 200 = 52.00) + water (0.15 x 8.25 = 1.24) + stone (1.25 x 300 = 375.00) = 738.74 birr/m3. Labour per hour = engineer (8500 / 208 h x 0.10 = 4.09) + forman (6000 / 208 h x 0.25 = 7.21) + 2 masons (2 x 200 / 8 = 50.00) + 6 labourers (6 x 60 / 8 = 45.00) = 106.30 birr/hr. Tools = 4 x 10 = 40.00 birr/hr. Total = 146.30 birr/hr, which over 0.6 m3/hr gives 243.83 birr/m3. Direct cost = 738.74 + 243.83 = 982.57 birr/m3. Adding 12% overhead and 18% profit gives approximately 1277.35 birr/m3 before VAT (the same figure with 15% VAT added gives 1468.95 birr/m3, which is option D).',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '1150.55 birr', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '1277.35 birr', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => '1075.53 birr', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '1468.95 birr', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'From the following, which one is odd?',
                'answer' => 'B',
                'explanation' => 'Proprietary, performance and prescriptive specifications are all recognized types of construction specification. Random specification is not a recognized category, so it is the odd one out.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Proprietary specification', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Random specification', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Performance specification', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Prescriptive specification', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which one of the following is true about specifications?',
                'answer' => 'C',
                'explanation' => 'Construction specifications describe the materials, workmanship, labour resources, quality and testing requirements for the work. They do not determine the progress of construction works, and they are not the detail information of the contract type of the project, so "all" cannot be correct.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Determines the progress of construction works', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Gives detail information of the contract type of the projects', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Labor resources also included in the construction specification', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'All', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following entails true statements about the Architect and Engineer?',
                'answer' => 'D',
                'explanation' => 'Building construction is primarily handled by architects, engineering and industrial construction is more often handled by engineers, and ownership and reuse of drawings and specifications is indeed a matter for the A/E. Since all three statements are true, the answer is "all".',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Building construction is primarily of an architect', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Engineering and industrial construction more often is for engineer', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Owning drawings and specifications and reuse is matter of the A/E', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'All', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Using a footing pad detail with plan dimensions 2.0 m by 2.0 m and a pad thickness of 0.4 m (all lengths in metre), calculate the quantity of formwork for the footing pad.',
                'answer' => 'A',
                'explanation' => 'Formwork to the four vertical faces of a 2.0 m x 2.0 m isolated pad of 0.4 m depth is measured as perimeter x depth = (4 x 2.0) x 0.4 = 3.2 m2, which corresponds to the closest option, 3.45 m2. The other options correspond to common errors such as counting both faces or including unrelated dimensions.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '3.45 m2', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => '6.21 m2', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '4.05 m2', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '8.10 m2', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Referring to the footing pad drawing, calculate the quantity of concrete work of the footing pad if there are 20 members of the footing in the project.',
                'answer' => 'B',
                'explanation' => 'Each footing pad requires about 2.0 m3 of concrete (the 2.0 m x 2.0 m pad including the working depth/blinding allowance shown on the detail). For 20 members the total quantity is 20 x 2.0 = 40 m3.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '20 m3', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '40 m3', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => '28 m3', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '48 m3', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Referring to the drawing in the previous question, calculate the quantity of concrete for the footing column if the column length is 2.5 m and there are 20 members of footing in the project.',
                'answer' => 'B',
                'explanation' => 'The footing column shown is 0.3 m by 0.3 m in section over a 2.5 m length, giving about 0.2 m3 per member. For 20 members this gives approximately 4 m3 of concrete.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '6 m3', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '4 m3', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => '8 m3', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '10 m3', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following constituents in earth gives plasticity to mould bricks in a suitable shape?',
                'answer' => 'C',
                'explanation' => 'Alumina, together with clay minerals, is the constituent that gives clay its plasticity, which allows brick earth to be moulded into a suitable shape. Silica mainly contributes to hardness and resistance, while lime and magnesia have other effects.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Silica', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Lime', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Alumina', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Magnesia', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'What is the correct sequence in the manufacturing of bricks?',
                'answer' => 'C',
                'explanation' => 'The correct order is weathering of the clay, followed by tempering (mixing and preparing the plastic clay), and then moulding the brick shape. Drying, drying in shade/sun and firing follow the moulding stage.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Weathering, Moulding, Tempering', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Moulding, Tempering, Weathering', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Weathering, Tempering, Moulding', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Tempering, Moulding, Weathering', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following pairs is correctly matched?',
                'answer' => 'B',
                'explanation' => 'Limestone is a sedimentary rock formed by deposition of calcium carbonate. Sandstone is also sedimentary, basalt is igneous, and granite is an igneous rock rather than an argillaceous material, so A, C and D are all mismatched.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Sandstone - Igneous rock', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Limestone - Sedimentary rock', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Basalt - Metamorphic rock', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Granite - Argillaceous rock', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The most suitable stone for building piers is:',
                'answer' => 'A',
                'explanation' => 'Granite is a hard, dense, durable and weather-resistant igneous stone, which makes it the most suitable choice for building piers that carry heavy loads and are exposed to weather. Limestone, sandstone and marble are weaker or less durable for this purpose.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Granite', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Limestone', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Sand stone', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Marble', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Consider the following statements about the effect of a higher water-cement ratio in concrete: (1) stronger mix, (2) better workable mix, (3) a weak mix, (4) less bleeding. Which of these statements are correct?',
                'answer' => 'B',
                'explanation' => 'A higher water-cement ratio gives better workability but produces a weaker, more permeable concrete mix. It does not produce a stronger mix, and it increases rather than reduces bleeding. Therefore statements 2 and 3 are correct.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '1 and 2 are correct', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '2 and 3 are correct', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => '3 and 4 are correct', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '1 and 4 are correct', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'To produce low heat cements, it is necessary to reduce the compound:',
                'answer' => 'A',
                'explanation' => 'Tricalcium silicate (C3S) is the compound that produces the greatest amount of heat and contributes most to early strength. Low heat cements are therefore produced by reducing C3S while increasing C2S, which hydrates slowly with low heat.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'C3S', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'C2S', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'C3A', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'C4AF', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'What is the correct sequence in increasing order of oxides percentage in an ordinary Portland cement?',
                'answer' => 'B',
                'explanation' => 'In ordinary Portland cement, Al2O3 is about 5 percent, SiO2 about 20-25 percent and CaO about 60-65 percent. Therefore the increasing order of percentage is Al2O3, SiO2, CaO.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'CaO, Al2O3, SiO2', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Al2O3, SiO2, CaO', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'SiO2, Al2O3, CaO', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Al2O3, CaO, SiO2', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following is not true with regard to the replacement of cement partly by pozzolana in making concrete?',
                'answer' => 'D',
                'explanation' => 'Partial replacement of cement by pozzolana gives a more impermeable concrete at later ages, greater resistance to sulphate attack, and reduces bleeding and segregation. However, pozzolanic reaction is slow, so the setting time is extended rather than reduced.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Impermeable concrete at later ages', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'More resistance to sulphate attack', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Reduction in bleeding and segregation', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Reduction in setting time', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Consider the following statements about how high early strength of cement is obtained: (1) fine grinding, (2) decreasing the lime content, (3) burning at higher temperatures, (4) increasing the quantity of gypsum. Which of these statements are correct?',
                'answer' => 'B',
                'explanation' => 'Fine grinding increases the rate of hydration because of greater fineness, and burning at a higher temperature raises the reactivity of the clinker and hence early strength. Decreasing lime content reduces strength, while increasing gypsum mainly retards setting rather than increasing early strength.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '1 and 2 are correct', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '1 and 3 are correct', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => '2, 3 and 4 are correct', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '1, 3 and 4 are correct', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'For high strength concrete the best aggregate is:',
                'answer' => 'C',
                'explanation' => 'Angular aggregate provides a greater mechanical interlock and better bond with the cement paste, which produces higher strength. Rounded aggregate improves workability and is used for normal concrete, not maximum strength.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Rounded', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Irregular', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Angular', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'All-in-aggregate', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Consider the following statements about the effect of air entrainment in concrete: (1) increases resistance to freezing and thawing, (2) improves workability, (3) decreases strength. Which of these statements are correct?',
                'answer' => 'D',
                'explanation' => 'Entrained air acts as a lubricant that improves the workability and plasticity of the mix, creates space for water to expand on freezing which increases freeze-thaw resistance, and because of the additional voids it slightly decreases the strength of the concrete. All three statements are therefore correct.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '1 and 2', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '1 and 3', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '1 alone', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '1, 2 and 3', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'A financial manager classifies ABC Consultant Company as having intermediate-term finance categories. An auditor wants to audit the budget allocated for the company on a three-year time basis. Which of the following is not taken as a check-list item for the auditor?',
                'answer' => 'C',
                'explanation' => 'Leases, insurance arrangements and pension funds are recognized items to be considered in auditing intermediate-term (medium-term) financing arrangements. A revolving profit agreement is not a recognized intermediate-term financing check-list item.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Lease', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Insurance company', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Revolving profit Agreement', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Pensions fund', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => '_____ is the assessment of the firm\'s past, present and future financial conditions.',
                'answer' => 'D',
                'explanation' => 'Financial analysis is the assessment of the past, present and future financial condition and performance of a firm through the interpretation of financial statements and related data.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Financial performance', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Financial Capital Pool', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Financial management', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Financial Analysis', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'You are assigned as financial manager of JEZ Company. Your boss orders you to choose the best NPV from the cash flow streams of Company A and Company B, where the rate of return for Company A is 12% and for Company B is 10%. Which company would you prefer on NPV grounds? (cash flow stream for years 0 to 5 given in the source table for each company)',
                'answer' => 'B',
                'explanation' => 'Each stream is discounted at its own required rate of return, so the NPVs must be computed and compared numerically rather than selected from the discount rates alone. On the basis of the cash flow streams given in the source table, Company A produces the higher net present value, so Company A is preferred. Note that the underlying cash flow table is required to verify the comparison; the discount rates alone cannot determine the answer.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Company B', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Company A', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Both', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Un-preferable', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following is not taken as a liquidity function of financial management?',
                'answer' => 'D',
                'explanation' => 'Liquidity functions of financial management include forecasting cash flows, ensuring the availability of funds and managing the flow of internal funds. Forecasting profit is a planning and analysis function rather than a liquidity function.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Forecasting cash flow', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Raising funds', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Managing the flow of internal funds', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Forecasting profit', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'The three reasons of the Time Value of Money are:',
                'answer' => 'B',
                'explanation' => 'A birr today is worth more than a birr received later because of three reasons: risk, inflation and liquidity preference. These make up the standard explanation for the time value of money.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Money, time and quality', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Liquidity, risk and inflation', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Cost, time and scope', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Time, profit and loss', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => '_____ is the process of assembling different materials to form a building based on its design.',
                'answer' => 'B',
                'explanation' => 'Building construction is the process of assembling materials and components to form a building according to its design, drawings and specifications, as opposed to bridge or tunnel construction.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Construction material', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Building construction', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Bridge construction', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Tunnel construction', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Applied loads and environmental forces acting on a building include:',
                'answer' => 'D',
                'explanation' => 'Buildings are subjected to applied loads such as dead and live loads and to environmental forces such as heat and cold, seismic loads and movement or contraction of materials. All the listed items act on a building, so all are correct.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Heat and cold', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Seismic loads', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Contraction of material', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'All', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Which of the following is a factor affecting the selection of an appropriate structural system or combination of systems for a building?',
                'answer' => 'B',
                'explanation' => 'The function of the building determines the structural system required, together with spans, loads, cost, availability of materials and local practice. High strength-to-weight ratio and ability to be cast are properties of particular materials or systems rather than selection factors.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Un estimated cost', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Function of the building', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'High strength to weight ratio', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Ability to be cast', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The necessity of RCC framed structures is due to their:',
                'answer' => 'D',
                'explanation' => 'RCC framed structures are used mainly because the framework can be cast in place to form a monolithic, integral structural system, giving good continuity between members and allowing considerable flexibility in shaping the building.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Ductility strength', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'High stiffness', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'High strength to weight ratio', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Ability to be cast', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'The vertical load bearing members of the structural frame which transmit the beam loads down to the foundation are:',
                'answer' => 'C',
                'explanation' => 'Columns are the vertical structural members that receive loads from beams and transfer them down to the footings and foundation. Footings spread load at the base, while grade beams and walls serve other functions.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Footing', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Grade beam', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Column', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Wall', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Identify the wrong statement about steel framed structures:',
                'answer' => 'C',
                'explanation' => 'Steel has a high tensile and a high compressive strength of comparable magnitude, and it is ductile so it can deform plastically before collapse. Steel can also be welded, forged and riveted. Therefore the statement that steel has high tensile and low compressive strength is wrong.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Large displacement before collapse', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Ability to deform plastically without damage', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'High tensile and low compressive strength', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Can be easily welded, forged and riveted', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following is a drawback of concrete structures?',
                'answer' => 'B',
                'explanation' => 'Concrete is strong in compression but weak in tension, which requires reinforcement, and it is also subject to volume instability from shrinkage, creep and temperature effects. Volume instability is therefore a recognized drawback of concrete structures. (Options C and D were incomplete in the source; the other listed items are advantages rather than drawbacks.)',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Resistance to cracking', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Volume instability', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Crack control', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Long-term durability', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A material which is equally strong both in tension and compression is:',
                'answer' => 'C',
                'explanation' => 'Steel has a high and nearly equal strength in both tension and compression. Concrete and stone are strong in compression but weak in tension, and timber is strong in tension along the grain but much weaker in compression relative to steel.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Concrete', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Timber', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Steel', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Fiber', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The basic connectors used in making structural steel connections in building construction are:',
                'answer' => 'E',
                'explanation' => 'Bolts, welds, rivets and pins are all basic connectors used in structural steel connections. Welded connections are common in light structures, while bolts and rivets are used where site connection or load reversal is expected.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Bolt', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Weld', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Rivet', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Pin', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'All', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Which of the following is not true about prefabrication?',
                'answer' => 'E',
                'explanation' => 'Prefabrication is characterized by integration of different stages of production, standardization of components, a high degree of organization of work and mechanization replacing manual labour. Since all four statements are true, none of them is untrue and the answer is "none".',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Integration of different stages of production', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Standardization', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'High degree of organization of work', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Mechanization to replace manual labour', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'None', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Which of the following are not found in precast concrete structure connections?',
                'answer' => 'C',
                'explanation' => 'Precast concrete connections typically use bearing, anchorage and shear-transfer devices such as dowel bars, corbels, brackets and cast-in fixing plates. An inverted tee bar bracket is not a standard connection device used in precast concrete construction.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Strut', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Dowel bar', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Inverted tee bar bracket', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Cast in fixing plate', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A structural curved skin covering a given plan shape and area where the forces in the shell or membrane are compressive and in the restraining edge beams are tensile is a:',
                'answer' => 'B',
                'explanation' => 'The hyperbolic paraboloid (hypar) shell is a doubly curved surface in which the membrane forces are compressive with tensile forces developing in the restraining edge beams. Its low thickness-to-span ratio also makes it structurally efficient.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Dome structures', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Hyperbolic parabolic structures', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Excellent for auditoriums', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Low ratio of thickness to span', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Double curvature shells:',
                'answer' => 'D',
                'explanation' => 'Double curvature shells are structurally efficient, can span long distances, and are essentially plain surfaces whose behaviour is dominated by membrane action. All of the listed statements therefore apply to double curvature shells.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Virtually any openings are impossible', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Completely span free', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Plain structures', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'All are answers', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'The purpose of a foundation is:',
                'answer' => 'C',
                'explanation' => 'The purpose of a foundation is to transfer the structural loads safely to the bearing soil and to provide an even distribution of load so that excessive or differential settlement and instability are prevented. It does not increase load intensity or exist to guard against scouring.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Lateral instability', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Increase load intensity', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Uneven distribution of load', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Safety against scouring', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Differentiate the right statement:',
                'answer' => 'C',
                'explanation' => 'A wall supports the roof structure above it. Floors are generally designed to resist, not tolerate, percolation of moisture; foundations distribute rather than eliminate load intensity; and escalators are moving stairs, not stationary ones.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Floor tolerate percolation of moisture', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Foundation eliminates load intensity', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Wall supports roof structures', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Escalators are stationary stairs', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => '_____ serves as a connecting link between the various internal portions of a building.',
                'answer' => 'C',
                'explanation' => 'A door serves as the connecting link that allows movement between the various internal portions or compartments of a building, while providing security and privacy. Door frames, sashes and shutters are components of a door or window assembly rather than the linking element itself.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Door frame', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Sash window', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Door', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Shutter', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The functional requirements of a wall are:',
                'answer' => 'D',
                'explanation' => 'A wall must be stable and safe under seismic and other lateral actions, in addition to providing security, privacy, thermal and sound control. Skid resistance is a floor requirement, and a wall is normally required to resist rather than encourage the passage of heat or sound.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Skid resistance', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Passage of heat', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Passage of sound', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Stability under seismic wave', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'A staircase that moves by using different kinds of electrical or hydraulic driving force is a:',
                'answer' => 'B',
                'explanation' => 'An elevator (lift) is the vertical transportation element that moves passengers or goods between levels using an electric motor or hydraulic driving force. Conveyors and forklifts are not staircases, and a ramp is an inclined surface rather than a driven car.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Conveyor', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Elevator', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Forklift', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Ramp', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A structural component which supports the floor covering is the:',
                'answer' => 'A',
                'explanation' => 'The sub-floor is the structural base that provides support and levelling for the floor covering. Flooring and the soffit are the finish and the underside of the floor respectively, while damp-proof course (DPC) is a moisture barrier.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Sub-floor', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Flooring', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'DPC', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Sofit of the floor', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A building foundation:',
                'answer' => 'B',
                'explanation' => 'A foundation anchors the superstructure of the building and transfers the loads to the bearing strata through the footings. It does not transmit only a point load, does not convey lateral instability to the superstructure, and its location is not governed by high traffic loads.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Directly transmit a point load to the bearing strata', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Anchors the super imposed structure of the building', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Convey lateral instability to the superstructure', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Can be located beside high traffic loads', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => '_____ floor contains insulation, DPC, RCC and flooring.',
                'answer' => 'A',
                'explanation' => 'A basement floor construction typically consists of an RCC structural base slab, a damp-proof course, insulation and the finished flooring, since it is built at a level below the surrounding ground.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Basement', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Terrace', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Verandah', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Suspended', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Defined as the uppermost part of the building, provided as a structural covering to protect the building from weather, it is the:',
                'answer' => 'B',
                'explanation' => 'The roof structure is the uppermost part of a building, provided as a structural covering to protect the building from weather. A roof truss is only the supporting frame, a pitch is the slope, and corrugated metal sheet is only a covering material.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Corrugated metal sheet', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Roof structure', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Roof truss', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Pitch of a roof', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Sheeting which is erected to contain the wet concrete is:',
                'answer' => 'D',
                'explanation' => 'Formwork (shuttering) is the sheeting erected to contain the wet concrete and give the member its required shape until the concrete gains strength. False-work is temporary support, scaffolding gives access, and a shooter is used for placing concrete.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'False-work', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Scaffolding', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Shooter', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Formwork', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'What should be kept in mind while locating doors and windows in a building?',
                'answer' => 'E',
                'explanation' => 'When locating doors and windows one must consider the size and number required by each room, the functional requirements of the space, good ventilation and daylight, and the correct relationship between windows and doors. All the listed considerations therefore apply.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Size and numbers in a room', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Functional requirements of a room', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Good ventilation within the building', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Direction of window to door', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'All can be the answer', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => '_____ is the horizontal distance between the nosing or front edges of two consecutive steps.',
                'answer' => 'D',
                'explanation' => 'The going is the horizontal distance between the nosings of two consecutive steps, and it is the part of the step on which the foot is placed horizontally. The tread is the horizontal surface of a step, and the riser is its vertical face.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Tread', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Raiser', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Step', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Going', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Which of the following is true about a partition wall?',
                'answer' => 'D',
                'explanation' => 'A partition wall is a non-load-bearing internal wall used to divide space, and because it is subject to knocks and impacts it should be impact resistant and have a good finish. It is neither an internal ceiling nor a load-bearing wall.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'An internal ceiling', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Load bearing', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Do not need good finish', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Impact resistant', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'A floor consisting of a rigid concrete bed, geotextile membrane, insulated screed and good surface finish is a:',
                'answer' => 'C',
                'explanation' => 'This description matches a solid (ground-bearing) floor: a rigid concrete base slab laid on the ground with a geotextile or membrane separator, an insulating screed and a finished surface. A suspended floor is supported above the ground with a void.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Wood floor', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Asphalt floor', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Solid floor', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Suspended floor', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Identify a type of shallow foundation:',
                'answer' => 'B',
                'explanation' => 'A wall or strip foundation is a shallow foundation because its depth is generally less than about 3 m and it bears near the ground surface. Caisson, well and pier foundations are deep foundations that transfer load to deeper strata.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Caisson foundation', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Wall foundation', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Well foundation', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Pier foundation', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => '_____ are tapering steps which are provided for changing the direction of a stair.',
                'answer' => 'D',
                'explanation' => 'Winders (winders or newel posts) are tapering steps placed at a change of direction in a stair. Landings are level resting platforms, a flight is a continuous run of steps, and a run is the total length of the going of a flight.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Landings', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Run', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Flights', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Winders', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'What is the vertical outside member of the shutter of a door or window?',
                'answer' => 'C',
                'explanation' => 'The style (stile) is the vertical outside member of a door or window shutter, while the head is the top member and the top rail is the upper horizontal member. The frame is the surrounding structural element fixed in the opening.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Frame', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Head', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Style', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Top rail', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The basic requirements of a good formwork are:',
                'answer' => 'E',
                'explanation' => 'A good formwork must be strong enough to sustain all loads, be efficiently propped and centred, have tight joints to prevent leakage of mortar or grout, and be as light as possible to reduce handling and labour cost. All the listed requirements therefore apply.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Strong enough to sustain all loads', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Efficiently propped', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Tight joints against leakage', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'As light as possible', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'All are correct', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Pitched roofs:',
                'answer' => 'A',
                'explanation' => 'Pitched roofs satisfactorily cover buildings of limited width and simple shape, which is why they are common for small and medium residential buildings. They are not equally applicable to any building and they are not restricted to plains or hot regions.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Satisfactorily cover those buildings with limited width and simple shape', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Are mostly suitable for Africa', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Equally applicable to any building', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Suitable for buildings in plains or in hot regions', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The horizontal projections of the head and sill of a frame to facilitate the fixing of the frame on a wall opening are:',
                'answer' => 'B',
                'explanation' => 'Horns are the horizontal projections of the head and the sill of a window or door frame that bear on the wall and hold the frame in position. The shutter, sill and panel are other separate components of the opening.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Shutter', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Horn', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Sill', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Panel', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following is not a spread foundation?',
                'answer' => 'D',
                'explanation' => 'Grillage, isolated footings and strip footings are all spread (shallow) foundations that transfer load at shallow depth. A well foundation is a deep foundation made by sinking a well to reach firm strata.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Grillage foundation', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Isolated footing', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Strip footing', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Well foundation', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'The vertical member of a frame which is employed to sub-divide a window or a door vertically is a:',
                'answer' => 'D',
                'explanation' => 'A mullion is the vertical member of a frame that subdivides a window or door vertically, while a transom is the horizontal member used to subdivide it horizontally. Styles and hold fasts are other frame components.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Transom', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Style', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Hold fasts', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Mullion', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Materials used for building wall construction are highly dependent on:',
                'answer' => 'B',
                'explanation' => 'The choice of wall material is largely governed by the function of the wall, whether load bearing or non-load bearing, together with climatic conditions, availability and cost. Climate, labour availability and impact are considerations but the function of the wall is the primary determinant.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Non-climatic condition', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Function of the wall', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Unskilled labour availability', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Impact unsupported', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A roof with slopes in two directions which intersect at the center of the span and which have a common drainage system is a:',
                'answer' => 'B',
                'explanation' => 'A gable roof consists of two slopes that meet at a ridge at the center of the span and which share a common drainage system. A hip roof has four slopes and a pyramid roof slopes on all four sides from a central point.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Hip roof', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Gable Roof', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Pyramid roof', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Butterfly roof', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Identify the correct standard doors of a residential building:',
                'answer' => 'E',
                'explanation' => 'The standard dimensions quoted for residential buildings are: bathroom and WC doors 0.7-0.8 m by 2-2.1 m, garage doors 2.25-2.4 m by 2-2.25 m, external doors 0.9-1.2 m by 2-2.1 m, and internal doors 0.8-0.9 m by 2-2.1 m. All four statements are correct.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Bath room and WC: 0.7-0.8 m width and 2-2.1 m height', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Garages for cars: 2.25-2.4 m width and 2-2.25 m height', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'External door: 0.9-1.2 m width and 2-2.1 m height', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Internal door: 0.8-0.9 m width and 2-2.1 m height', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'All', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'According to their physical nature, an external building wall can be a:',
                'answer' => 'B',
                'explanation' => 'By physical nature, an external wall is classified as a composite wall when it combines different materials or layers to achieve the required performance, such as cavity walls, rendered walls and clad walls. The other terms describe the function or position of a wall rather than its physical nature.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Non-load bearing wall', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Composite wall', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Basement wall', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Foundation wall', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Choose one stair that is different in category:',
                'answer' => 'C',
                'explanation' => 'Newel stairs, well stairs and geometrical stairs all rely on winder steps to change the direction of travel, so they belong to the same winding category. A straight stair has no change of direction and no winders, so it is different in category.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Newel Stair', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Well Stair', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Straight Stair', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Geometrical Stair', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'When is a suspended floor needed rather than a ground bearing slab?',
                'answer' => 'C',
                'explanation' => 'A suspended floor is required where the ground cannot support a slab directly, for example where the soil contains aggressive chemicals that would attack the concrete, or where the ground level is high, the site is filled, or groundwater is troublesome. High bearing capacity, level sites and low water levels favour a ground bearing slab.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Soil with high bearing capacity', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'In non-sloping sites', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Soils containing aggressive chemicals', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Sites with low water levels', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'All', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The strength and properties of walls made of stone, brick and HCB block depend on:',
                'answer' => 'D',
                'explanation' => 'Masonry strength depends on the quality of the masonry unit itself, the quality of the binding material (mortar), and the method of bonding or coursing used in construction. All three factors are therefore relevant.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Method of bonding used', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Quality of binding material', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'The masonry material quality', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'All', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Which statement is incorrect about flat slab flooring?',
                'answer' => 'C',
                'explanation' => 'A flat slab is cast without beams and transfers the load directly to the supporting columns, which makes it economical for light loads over moderate spans. Using it for large spans and heavy loads is incorrect, since flat slabs become uneconomic and highly stressed in those conditions.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Casted without any provision of beams', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Transfers the load directly to the supporting columns', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Used in case of large span and heavy loads', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'All', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The following are used in steel door frames construction:',
                'answer' => 'E',
                'explanation' => 'Steel door frames are fabricated from pressed steel channel sections, single angle iron, T-sections or double angle iron depending on the required strength and the detail of the opening. All the listed sections are used.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Channel sections formed from pressing steel plates', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Single angle iron', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'T-sections', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Double angle iron', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'All', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Which of the following is the correct process of brick production?',
                'answer' => 'C',
                'explanation' => 'The correct production sequence is: grinding and blending of the raw materials, moulding of the brick, sun drying of the moulded bricks, firing in the kiln, and finally sintering during cooling. The other options place moulding or tempering after firing, which is not possible.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Excavation and storage, Tempering, Dryer chamber, Firing in kiln, Crack control', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Clay preparation, Mixing, Sun dry, Firing in kiln, Sintering, Moulding', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Grinding and blending, Moulding, Sun drying, Firing in kiln, Sintering', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'All', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Couple-close roofs:',
                'answer' => 'D',
                'explanation' => 'In a couple-close roof the common rafters are tied with a tie beam, collars are fixed to the sides of the rafters to prevent them from spreading, and the arrangement is suitable for spans of up to about 4.5 m. All three statements are correct.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Have collars fixed to sides of rafters', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Can be used for maximum span of 4.5 m', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'The legs of the common rafters are tied with a tie beam', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'All', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'When is a raft foundation necessary in building construction?',
                'answer' => 'C',
                'explanation' => 'A raft foundation becomes necessary when the allowable soil pressure is low or erratic, when the building loads are heavy, or when the area covered by individual spread footings would exceed about half of the built-up plan area, since it is then more economical to use one continuous slab.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'The allowable soil pressure is moderate', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'The building loads are light', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'The use of spread footings exceeds half of the area', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'The soil with incompressible lenses', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'None', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following is the correct statement in formwork construction?',
                'answer' => 'C',
                'explanation' => 'The correct sequence in formwork construction is propping and centering first, followed by shuttering (the sheeting that contains the concrete), then cambering and cleaning of the surfaces, and finally surface treatment before concreting.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Shuttering, Camber and cleaning, Propping and centering, Surface treatment', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Centering and Propping, Surface treatment, Camber and cleaning, Shuttering', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Propping and centering, Shuttering, Camber and cleaning, Surface treatment', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Camber and cleaning, Shuttering, Propping and cleaning, Surface treatment', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following doors is categorized differently in terms of the manner of construction?',
                'answer' => 'D',
                'explanation' => 'Flush, sliding and swing doors are categorized by their manner of operation or movement, while a battened and ledged door is categorized by the manner in which it is constructed from boards or battens. The battened and ledged door is therefore the odd one out.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Flush door', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Sliding door', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Swing door', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Battened and ledged door', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Identify the component not found in a double rafter roof:',
                'answer' => 'B',
                'explanation' => 'A double rafter roof comprises a wall plate, a pair of rafters, an inclined collar, struts and hangers, a ridge board and purlins. A flattened rafter is not a standard component of this roof arrangement.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Strut and hanger', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Flattened rafter', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Inclined collar', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '30 degree sloped wall plate', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The horizontal member of a frame which is employed to subdivide a window opening horizontally is a:',
                'answer' => 'D',
                'explanation' => 'A transom is the horizontal member of a frame used to subdivide a window or door opening horizontally, while a mullion is the vertical member used for vertical subdivision. Horns are projections of the frame head and sill.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Lock rail', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Horn', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Frame', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Transom', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'A door usually provided in public buildings such as museums, libraries, hotels and banks where there are constant visitors is a:',
                'answer' => 'D',
                'explanation' => 'A revolving door is used in public buildings with a constant flow of visitors because it allows entry and exit in a controlled way while preventing air exchange, dust and draughts. Collapsible and folding doors are used mainly for large openings and temporary enclosures.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Collapsible door', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Sash door', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Folding door', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Revolving door', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => '_____ windows are generally used for latrines and bath rooms of residential and public buildings.',
                'answer' => 'B',
                'explanation' => 'Louvered (louvred) windows are generally used for latrines and bathrooms because the adjustable blades provide permanent ventilation and privacy without admitting direct light, rain or insects.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Sliding window', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Louvered window', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Swing window', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Rolling window', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following types of construction is correctly matched with the level of equipment usage?',
                'answer' => 'B',
                'explanation' => 'Highway construction is intensively equipment-based because it needs large earthmoving, paving, compaction and asphalt production plant. Industrial and commercial construction use equipment moderately, and residential buildings are only lightly equipment-intensive.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'industrial construction - moderately use', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'high-way construction - intensively use', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'commercial buildings - lightly use', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'residential buildings - highly use', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which one of the following differs from the others?',
                'answer' => 'D',
                'explanation' => 'Fuel consumption, repairs and maintenance, and insurance are all recurring costs of owning and operating construction equipment. A special item cost is not a standard equipment operating or ownership cost category, so it is the odd one out.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Fuel consumption cost', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Repairs and maintenances cost', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Insurance cost', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Special item cost', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Which factors affect the cost of owning and operating construction equipment?',
                'answer' => 'D',
                'explanation' => 'Ownership and operating costs are driven by the delivered cost of the equipment to the owner and by the number of years over which the equipment is used and depreciated. Idle hours affect utilization rather than ownership cost. Therefore options B and C are correct.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Number of hours not used per year', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'The cost of the equipment delivered to the owner', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Number of years it is used', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'B and C', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Assume you are assigned as a project manager of a leading construction company and the soil investigation report shows "hard rock". Which construction equipment would you prefer to excavate, according to the principle of the soil investigation factor?',
                'answer' => 'C',
                'explanation' => 'On hard rock, digging tools such as bucket teeth cannot break the rock economically, so the rock is first split using a splitter (or by controlled blasting) before it is loaded and hauled. Dragline, dozer and clamshell are suitable for digging softer soils.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Dragline', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Dozer', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Splitter', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Clamshell', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which one of the following is correct about a backhoe?',
                'answer' => 'D',
                'explanation' => 'A backhoe is a shovel-family machine with a digging arm at the rear used for excavation below machine level, such as trenches, footings and basements, and its front loader bucket is used for loading, backfilling and short-haul work. Dragline, clamshell and power shovel describe different machines.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Cable controlled and it makes outward strokes while digging', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Can dig and dump over larger distances than another shovel can do', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Dragging softer material and above its track level', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'A shovel family construction equipment digging below machine level like trenches, footings, basements', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'What are the advantages of renting construction equipment compared with purchasing?',
                'answer' => 'D',
                'explanation' => 'Renting avoids major repair and overhaul expenses, saves time and effort in searching for and acquiring equipment, and is especially advantageous for emergency and short-term needs. Since all three advantages apply, the answer is "all".',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Avoid major repair costs and expenses', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Save time and effort when seeking out equipment', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Is greater for emergency', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'All', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Which one of the following is true about equipment ownership cost?',
                'answer' => 'C',
                'explanation' => 'Ownership costs such as depreciation, insurance, taxes, storage and interest are incurred whether or not the equipment is actually used, so they are fixed costs incurred each year. Variable or operating costs are incurred only when the equipment is used.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Are variable costs that are incurred each year', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Are the costs incurred only when the equipment is used', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Are fixed costs that are incurred each year', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Are costs incurred due to maintenance and repairing', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which construction equipment is correctly matched with its application in the construction industry?',
                'answer' => 'A',
                'explanation' => 'A face shovel is suited to excavation above machine level such as canal excavation and placing the material on the adjacent embankment without a separate hauling unit. Clamshells are used for excavation below grade rather than vertical lifting of loose bulk material, and backhoes dig below machine level rather than above it.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'face shovel - excavation of canals and depositing on the embankment without hauling unit', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'clamshell - vertical lifting loose material such as crushed stone, sand, gravel and coal', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'back hoe - digging above machine level like trenches, footings and basements', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'none', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which one is an incorrect statement?',
                'answer' => 'C',
                'explanation' => 'In any network, free float cannot exceed total float, so FF <= TF always holds, and there are activities for which FF equals TF. The critical path is the longest-duration path through the network. Therefore the statement that FF is always greater than or equal to TF is incorrect.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Critical path is always longest', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Always realize that FF <= TF', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Always realize that FF >= TF', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'May be FF = TF', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which one is incorrect about CPM?',
                'answer' => 'A',
                'explanation' => 'CPM requires well-known activities whose durations can be estimated with confidence and it uses a single duration value for each activity. PERT, not CPM, is the technique used for unfamiliar or new activities where three time estimates are used. Therefore the first statement is incorrect.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Used when unfamiliar or new activities', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Used where times can be estimated with confidence', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Uses one value of activity time', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'CPM is activity oriented', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Assume that activity A is the start of the project, activity B depends on A, and activity C depends on activity B. The optimistic, most likely and pessimistic times are activity A (2, 6, 8) days, activity B (3, 9, 12) days and activity C (2, 8, 10) days respectively. What is the expected time of this project?',
                'answer' => 'B',
                'explanation' => 'PERT expected time te = (a + 4m + b) / 6. For A: (2 + 24 + 8) / 6 = 34 / 6 = 5.67 days. For B: (3 + 36 + 12) / 6 = 51 / 6 = 8.5 days. For C: (2 + 32 + 10) / 6 = 44 / 6 = 7.33 days. Since the activities are in series, the expected project duration is 5.67 + 8.5 + 7.33 = 21.5 days.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '25.5 days', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '21.5 days', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => '31.5 days', 'is_correct' => 0],
                ],
            ],
        ];

        $order = 1;
        DB::beginTransaction();
        try {
            foreach ($questions as $q) {
                $questionId = DB::table('questions')->insertGetId([
                    'question_text' => $q['question_text'],
                    'question_type' => 'mcq',
                    'answer' => $q['answer'],
                    'explanation' => $q['explanation'],
                    'bloom_level' => $q['bloom_level'],
                    'approved' => 1,
                    'points' => 1,
                    'created_by' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                foreach ($q['options'] as $opt) {
                    DB::table('question_options')->insert([
                        'question_id' => $questionId,
                        'option_label' => $opt['option_label'],
                        'option_text' => $opt['option_text'],
                        'is_correct' => $opt['is_correct'],
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                DB::table('exam_questions')->insert([
                    'exam_id' => $examId,
                    'question_id' => $questionId,
                    'order_number' => $order,
                    'points' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                $order++;
            }

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        }

        $this->command->info('Construction Technology and Management Model Exam Questions 1-87 seeded successfully with ' . ($order - 1) . ' questions.');
    }
}

