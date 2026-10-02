<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ConstructionTechnologyManagementQuestionsSeeder extends Seeder
{
    public function run(): void
    {
        $examId = 10051;
        $courseId = 2716;
        $deptId = DB::table('departments')->where('topic_name', 'Construction Technology and Management')->value('id');
        $categoryId = DB::table('exam_categories')->where('slug', 'exit-exam')->value('id');

        if (! $deptId) {
            $this->command->error('Construction Technology and Management department not found.');
            return;
        }

        DB::table('courses')->insertOrIgnore([
            ['id' => $courseId, 'code' => 'COTM-501', 'name' => 'Construction Technology and Management Exam Questions 5-100', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
        ]);

        DB::table('course_department')->insertOrIgnore([
            ['course_id' => $courseId, 'department_id' => $deptId, 'created_at' => now(), 'updated_at' => now()],
        ]);

        $this->command->info('Created/verified course: Construction Technology and Management Exam Questions 5-100 (COTM-501).');

        DB::table('exams')->updateOrInsert(['id' => $examId], [
            'exam_title' => 'Construction Technology and Management Exam Questions 5-100',
            'description' => 'Corrected Construction Technology and Management question bank (Questions 5-100) with answers, explanations and Bloom\'s Taxonomy levels, covering Construction Engineering, Construction Technology, Planning/Estimating/Controlling, Supervision and Contract Administration.',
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
                'question_text' => 'In a ribbed slab, what is the typical thickness of the topping slab used in wet areas?',
                'answer' => 'B',
                'explanation' => 'A topping layer of about 5-8 cm is commonly used over ribbed slabs, although the actual thickness must be determined from structural design and applicable building requirements. Wet areas may also require additional consideration for waterproofing, finishes, and service loads.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '3-5 cm', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '5-8 cm', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => '8-10 cm', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '12-15 cm', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The portion of a dam that is in contact with the ground at the downstream side is called the:',
                'answer' => 'B',
                'explanation' => 'The toe is the downstream end or portion of a dam where the dam body meets the foundation. The heel is normally associated with the upstream side.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Crest', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Toe', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Foot', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Heel', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Based on their primary function, dams can be classified into how many major types?',
                'answer' => 'B',
                'explanation' => 'In many civil engineering classifications, dams are grouped according to functions such as storage, diversion, detention/flood control, debris control, and related specialized purposes. However, the exact number depends on the textbook or classification system used.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '4', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '5', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => '6', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '8', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following is a primary function of a storage dam?',
                'answer' => 'A',
                'explanation' => 'A storage dam impounds water so that it can be used later for purposes such as domestic supply, irrigation, hydropower generation, or other water-resource needs.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'To store water for future use', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'To increase traffic capacity', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'To support building foundations', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'To prevent soil compaction', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which equation correctly represents the electrical power available from flowing water in a hydroelectric system?',
                'answer' => 'B',
                'explanation' => 'Hydroelectric power depends on water density (rho), gravitational acceleration (g), discharge (Q), hydraulic head (H), and overall system efficiency (eta).',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'P = rho QH', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'P = rho g Q H eta', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'P = Q / H', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'P = rho g H / Q', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following is a major factor considered when selecting a suitable highway route?',
                'answer' => 'D',
                'explanation' => 'Highway route selection considers terrain, drainage, geology, existing infrastructure, environmental impacts, land acquisition, construction cost, and other economic and social factors.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Terrain and topography', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Availability of natural and man-made features', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Environmental and economic considerations', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'All of the above', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Which of the following is not normally part of the highway route-selection process?',
                'answer' => 'D',
                'explanation' => 'Route selection establishes a suitable corridor. Detailed horizontal and vertical curve dimensions are primarily determined during detailed geometric design after the route has been selected.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Examination of natural and man-made features', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Identification of feasible alternative routes', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Preliminary economic and environmental studies', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Final determination of vertical and horizontal curve dimensions', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Which of the following is not normally a primary geometric design control in highway design?',
                'answer' => 'D',
                'explanation' => 'Traffic, terrain, road classification, design speed, vehicle characteristics, and safety requirements influence geometric design. The color of nearby buildings does not constitute a normal geometric design control.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Traffic volume', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Terrain classification', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Road functional classification', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Color of roadside buildings', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Which statement about horizontal and vertical road alignment is correct?',
                'answer' => 'C',
                'explanation' => 'Horizontal and vertical alignments interact to determine sight distance, vehicle operating conditions, safety, drainage, and driver comfort. They should therefore be coordinated during road design.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Only vertical alignment affects sight distance.', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Only horizontal alignment affects road safety.', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Both horizontal and vertical alignment influence sight distance, safety, and driving comfort.', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Neither horizontal nor vertical alignment significantly affects safety.', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'What is the main purpose of providing superelevation on a horizontal curve?',
                'answer' => 'B',
                'explanation' => 'Superelevation is the transverse slope provided on a horizontal curve. It helps counteract the lateral acceleration experienced by vehicles and reduces the tendency for vehicles to skid or overturn.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'To increase pavement thickness', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'To counteract the centrifugal effect and improve vehicle stability', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'To increase sight distance', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'To improve pavement drainage only', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'During road earthwork, under what condition may excavated soil need to be hauled away and suitable fill material imported?',
                'answer' => 'D',
                'explanation' => 'Earthwork may require disposal of unsuitable or excess excavation and importation of suitable borrow material. Material quality, earthwork balance, haul distance, and project economics all influence this decision.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'When the excavated material is unsuitable for use as fill', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'When the required fill volume exceeds the available suitable excavation', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'When hauling the available material is economically impractical', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'All of the above', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Which of the following is not normally classified as an unbound pavement material?',
                'answer' => 'D',
                'explanation' => 'Cement stabilization creates a bound or cement-treated material. Crushed stone and gravel can function as unbound granular pavement materials when they are not chemically bound.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Crushed stone', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Natural gravel', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Mechanically stabilized aggregate', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Cement-stabilized material', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Which asphalt binder property is most directly associated with its ability to undergo tensile deformation without cracking?',
                'answer' => 'D',
                'explanation' => 'Ductility measures the ability of an asphalt binder to deform or stretch under specified conditions before breaking. Adequate ductility contributes to resistance against cracking caused by deformation.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Absolute viscosity', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Dynamic viscosity', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Softening point', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Ductility', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'As the asphalt content of an asphalt concrete mix generally increases, which parameter normally decreases?',
                'answer' => 'B',
                'explanation' => 'Increasing asphalt content generally fills more of the void spaces within the aggregate structure, reducing the percentage of air voids. Other Marshall mix parameters respond differently to increasing binder content.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Stability', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Air voids', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Flow', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Voids filled with asphalt', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'In pavement design, which percentile of measured subgrade CBR values is commonly used by the Ethiopian Roads Administration as the design CBR, subject to the applicable ERA pavement-design procedure?',
                'answer' => 'A',
                'explanation' => 'This question should be interpreted according to the specific ERA pavement-design procedure being taught. The terminology is important because CBR design values are commonly selected conservatively from the lower-strength portion of the measured distribution; therefore, the source manual should be identified when this question is used in an examination.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '90th percentile', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => '80th percentile', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '85th percentile', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '95th percentile', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following is not a direct factor contributing to pavement deterioration?',
                'answer' => 'E',
                'explanation' => 'Traffic, environmental conditions, construction quality, and pavement structure influence deterioration. Fatigue cracking is itself a pavement distress or deterioration mechanism rather than a primary input factor.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Traffic loading', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Weather and environmental conditions', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Construction quality', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Pavement thickness', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'Fatigue cracking', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'For a cohesionless soil with an angle of internal friction of 30 degrees, what is the coefficient of passive earth pressure according to Rankine\'s theory?',
                'answer' => 'C',
                'explanation' => 'For Rankine passive earth pressure, Kp = (1 + sin phi) / (1 - sin phi). For phi = 30 degrees, sin phi = 0.5, so Kp = (1 + 0.5) / (1 - 0.5) = 1.5 / 0.5 = 3. The result does not depend on wall height.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '1', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '2', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '3', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => '4', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The soil material retained behind a retaining wall is commonly called:',
                'answer' => 'B',
                'explanation' => 'Backfill is the soil or other material placed behind a retaining structure. Its properties strongly influence the lateral earth pressure acting on the wall.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Surcharge', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Backfill', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Foundation soil', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Bearing soil', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'In the design of a retaining wall, which lateral action of the retained soil must primarily be considered?',
                'answer' => 'A',
                'explanation' => 'Retaining walls are primarily designed to resist lateral earth pressure generated by the retained soil. Additional loads such as surcharge and groundwater pressure may also need to be considered.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Lateral earth pressure', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Soil erosion only', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Vertical surcharge only', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Pavement pressure', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A conventional cantilever retaining wall is generally considered economical for retaining heights up to approximately:',
                'answer' => 'B',
                'explanation' => 'Reinforced-concrete cantilever retaining walls are commonly used for moderate retaining heights. The economical limit is not absolute and depends on soil conditions, structural requirements, groundwater, available space, and project economics.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '3 m', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '5-7.5 m', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => '10-12 m', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '15 m', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The load imposed on the retained soil by material, traffic, structures, or other loads located above the backfill surface is called:',
                'answer' => 'B',
                'explanation' => 'A surcharge is an additional load applied to the soil behind a retaining wall. It increases the lateral pressure that the retaining structure must resist.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Active earth pressure', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Surcharge', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Slip line', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Plasticity', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which term describes the maximum stress a material can sustain before failure?',
                'answer' => 'C',
                'explanation' => 'Ultimate strength is the maximum stress reached by a material during a strength test before the material undergoes failure or, for ductile materials, proceeds toward fracture after reaching its maximum load.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Elastic stress', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Yield stress', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Ultimate strength', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Working stress', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which physical property of a construction material is most closely related to its susceptibility to freeze-thaw damage?',
                'answer' => 'C',
                'explanation' => 'Higher porosity generally provides more space for water to enter and become trapped. When that water freezes and expands, it can generate internal stresses and contribute to freeze-thaw deterioration.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Density', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Specific gravity', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Porosity', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Color', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which type of material is generally preferred where significant tensile deformation or tensile loading must be accommodated?',
                'answer' => 'B',
                'explanation' => 'Ductile materials can undergo substantial deformation before failure and can absorb significant energy. This behavior is desirable where sudden brittle failure must be avoided.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Brittle material', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Ductile material', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Porous material', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Permeable material', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which impurity in water is particularly harmful because chloride ions can break down the passive protective film on reinforcing steel?',
                'answer' => 'A',
                'explanation' => 'Chloride ions can penetrate concrete and depassivate reinforcing steel, initiating corrosion when sufficient moisture and electrochemical conditions are present.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Chloride', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Silt', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Sugar', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Clay', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which compound of Portland cement is most susceptible to sulfate attack?',
                'answer' => 'D',
                'explanation' => 'Tricalcium aluminate (C3A) reacts with sulfate-bearing environments and can contribute to expansive products such as ettringite, making high C3A cement more susceptible to sulfate attack.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'C4AF', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'C2S', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'C3S', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'C3A', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Which impurity in mixing water is particularly associated with corrosion of reinforcing steel?',
                'answer' => 'A',
                'explanation' => 'Chloride ions can penetrate concrete and destroy the passive layer protecting reinforcement, increasing the likelihood of corrosion.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Chloride salts', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Silt', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Sugar', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Organic fibers', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which substance in concrete mixing water can significantly delay the setting of cement?',
                'answer' => 'B',
                'explanation' => 'Small quantities of sugar can significantly retard cement hydration and delay setting. The effect depends strongly on dosage.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Chloride salts', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Sugar', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Clean sand', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Coarse aggregate', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'In aggregate sieve analysis, what does a uniformly graded aggregate mean?',
                'answer' => 'A',
                'explanation' => 'Uniformly graded aggregate contains particles concentrated within a relatively narrow size range. It differs from well-graded aggregate, which contains a broader range of particle sizes.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Aggregate particles are predominantly of one size range', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Aggregate contains all particle sizes in equal proportions', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Aggregate contains no coarse particles', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Aggregate contains only fine particles', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which type of aggregate generally requires a greater amount of cement paste because of its relatively high void content?',
                'answer' => 'B',
                'explanation' => 'Uniformly graded aggregates tend to leave more void space between particles. More cement paste may therefore be required to fill those voids and produce a workable concrete mixture.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Well-graded aggregate', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Uniformly graded aggregate', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Continuously graded aggregate', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Dense-graded aggregate', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which type of concrete admixture is generally added in relatively small quantities to modify specific properties of fresh or hardened concrete?',
                'answer' => 'A',
                'explanation' => 'Chemical admixtures are added in relatively small quantities to modify properties such as setting time, workability, water demand, air entrainment, or strength development.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Chemical admixture', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Coarse aggregate', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Fine aggregate', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Cement', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following is not a primary purpose of a building foundation?',
                'answer' => 'D',
                'explanation' => 'Foundations transfer structural loads to the ground and provide stability. Increasing usable floor area is not a structural function of a foundation.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Transfer structural loads safely to the ground', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Distribute loads to limit excessive or differential settlement', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Provide stability against sliding and overturning where required', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Increase the usable floor area of the building', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Which foundation type is generally suitable for a load-bearing wall or a retaining wall extending continuously along its length?',
                'answer' => 'A',
                'explanation' => 'Strip foundations are continuous footings designed to support continuous loads, such as those from load-bearing walls. The actual foundation type must be confirmed by structural and geotechnical design.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Strip foundation', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Isolated footing', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Pile cap only', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Combined footing', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following can be used to construct a load-bearing wall when properly designed and constructed?',
                'answer' => 'D',
                'explanation' => 'Reinforced concrete, engineered timber, and properly designed masonry can all form load-bearing wall systems when their structural capacity and applicable code requirements are satisfied.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Reinforced concrete', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Timber', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Brick masonry', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'All of the above', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'A wall constructed from individual units such as bricks, blocks, or stones joined with mortar is called a:',
                'answer' => 'B',
                'explanation' => 'Masonry walls are constructed using individual masonry units such as bricks, concrete blocks, or stones, usually joined with mortar.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Monolithic wall', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Masonry wall', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Shear wall', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Curtain wall', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A building site has weak bearing soil, high groundwater, and swampy conditions. Which foundation-floor arrangement is generally more appropriate than a conventional ground-supported slab, subject to geotechnical and structural design?',
                'answer' => 'C',
                'explanation' => 'A suspended floor can be supported by a structural system rather than relying directly on weak near-surface soil. The final solution depends on the geotechnical investigation and structural design.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Ground-supported slab', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Basement floor slab', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Suspended floor slab', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Unreinforced ground slab', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following is not normally a primary functional requirement of a door?',
                'answer' => 'D',
                'explanation' => 'Doors provide access, security, privacy, weather protection, fire separation, and other functions. They are not normally intended to support the entire building structure.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Privacy and security', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Weather resistance where exposed', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Fire resistance where required', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Structural support for the entire building', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Which type of door is generally suitable for wet areas because of its resistance to moisture?',
                'answer' => 'C',
                'explanation' => 'uPVC is resistant to moisture and does not readily absorb water, making it suitable for many wet-area applications. Appropriate detailing and hardware are still required.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Unprotected solid timber door', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Paper-faced door', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'uPVC door', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Untreated plywood door', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'What is the primary purpose of providing vertical circulation in a building?',
                'answer' => 'D',
                'explanation' => 'Stairs, ramps, lifts, and other vertical circulation systems enable people and sometimes goods to move safely and conveniently between different levels.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'To provide movement between different floor levels', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'To provide a safe means of travel between floor levels', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'To facilitate convenient movement between floor levels', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'All of the above', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Which staircase material is generally preferred for permanent emergency escape stairs because of its good fire resistance and structural reliability?',
                'answer' => 'B',
                'explanation' => 'Reinforced concrete is non-combustible and can provide good fire resistance when properly designed and detailed. Steel stairs can also be used when suitable fire protection is provided.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Untreated timber', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Reinforced concrete', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Plastic', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Paper-based composite', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following is not normally classified as a primary functional requirement of a roof system?',
                'answer' => 'D',
                'explanation' => 'Roofs must provide structural stability, weather protection, drainage, and where required thermal and fire performance. Interior decoration is not a primary functional requirement of the roof system itself.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Fire safety', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Strength and stability', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Weather resistance', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Interior decoration only', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Which construction system is commonly used for high-rise buildings?',
                'answer' => 'A',
                'explanation' => 'Reinforced concrete frame and structural systems are widely used in high-rise construction. Steel structural systems are also widely used, depending on project requirements.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Reinforced concrete frame', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Adobe construction', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Unreinforced stone masonry', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Traditional mud-wall construction only', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'What is Building Information Modeling (BIM)?',
                'answer' => 'B',
                'explanation' => 'BIM involves creating and managing digital information about a facility throughout relevant project and asset-life stages. It is broader than simply creating a 3D model.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Only a 3D modeling software', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'A digital process for creating, managing, and coordinating information about a built asset', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'A method of manufacturing concrete', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'A system used only for construction-site security', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'What is prefabrication in construction?',
                'answer' => 'A',
                'explanation' => 'Prefabrication involves producing components away from their final installation location and then transporting and assembling them at the project site.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Manufacturing building components in a controlled location before transporting them to the construction site', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Constructing a building only from recycled materials', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Constructing a building without drawings', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Using only traditional construction methods', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following is a major purpose of BIM?',
                'answer' => 'D',
                'explanation' => 'BIM supports coordinated information management and collaboration across design, construction, operation, and maintenance activities.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Creating and managing coordinated building information', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Improving coordination among project participants', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Supporting planning, design, construction, and facility management', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'All of the above', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Which software is widely used for BIM authoring and building modeling?',
                'answer' => 'B',
                'explanation' => 'Autodesk Revit is a widely used BIM authoring platform for architectural, structural, and building-services modeling and information management.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Microsoft Excel', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Autodesk Revit', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Adobe Photoshop', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Microsoft Paint', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following is normally specified in written specifications rather than being fully defined by drawings?',
                'answer' => 'B',
                'explanation' => 'Drawings primarily communicate graphical and dimensional information, while specifications describe material standards, workmanship, quality, testing, and other technical requirements.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Exact location of a wall', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Type, quality, standards, and workmanship requirements of materials', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Building dimensions', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Geometric layout of rooms', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which type of specification is issued or standardized by a recognized authority for general use in construction projects?',
                'answer' => 'C',
                'explanation' => 'Standard specifications provide standardized technical requirements developed or adopted by recognized authorities or organizations.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Manufacturer\'s specification', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Project specification', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Standard specification', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Shop drawing', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which type of technical specification identifies a product by its manufacturer\'s trade name, model number, or other specific product designation?',
                'answer' => 'C',
                'explanation' => 'A brand-name specification identifies a particular manufacturer\'s product or an equivalent product using a trade name, model, or product designation.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Performance specification', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Descriptive specification', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Brand-name specification', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Reference specification', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which type of technical specification refers to requirements established by recognized standards or testing organizations?',
                'answer' => 'D',
                'explanation' => 'A reference specification identifies applicable standards, codes, or established technical requirements, such as those published by recognized standards organizations.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Performance specification', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Descriptive specification', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Brand-name specification', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Reference specification', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'A detailed document showing the measured quantities and descriptions of work items required for a construction project is called a:',
                'answer' => 'C',
                'explanation' => 'A Bill of Quantities (BOQ) provides itemized descriptions and measured quantities of work used for tendering, pricing, valuation, and contract administration.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Drawing', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Specification', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Bill of quantities', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Site diary', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'What is the quantity-surveying process of measuring and listing the quantities of work required from drawings and specifications called?',
                'answer' => 'A',
                'explanation' => 'Taking-off is the process of extracting and recording dimensions and quantities of work from drawings and specifications before further processing for the bill of quantities.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Taking-off', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Squaring', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Abstracting', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Final account preparation', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'When a wall or foundation has symmetrical offsets, which method uses the wall centerline as the basis for calculating quantities?',
                'answer' => 'A',
                'explanation' => 'The centre-line method calculates quantities using the total length of the centerline of walls or foundations, with appropriate adjustments for junctions and changes in dimensions.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Centre-line method', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Crossing method', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'In-to-in and out-to-out method', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Segment method', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'What is the primary objective of financial management in a business organization?',
                'answer' => 'A',
                'explanation' => 'Financial management focuses on making investment, financing, and working-capital decisions that support the long-term value of the organization and its shareholders.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Maximizing shareholder wealth while considering risk and long-term financial sustainability', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Maximizing only preference shareholders\' wealth', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Maximizing only debenture holders\' wealth', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Maximizing total liabilities', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'In financial management, net working capital is defined as:',
                'answer' => 'D',
                'explanation' => 'Net Working Capital = Current Assets - Current Liabilities. It indicates the amount by which short-term assets exceed short-term obligations.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Fixed assets', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Total assets', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Current assets', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Current assets minus current liabilities', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Capital structure refers primarily to the composition of a firm\'s:',
                'answer' => 'A',
                'explanation' => 'Capital structure describes the long-term sources used to finance a firm\'s assets and operations, including debt and owners\' equity.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Long-term debt, preferred equity, and common equity', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Current assets only', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Current liabilities only', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Total assets only', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'XYZ Construction Company has current liabilities of 30,000 ETB and a current ratio of 2:5. What is the company\'s net working capital?',
                'answer' => 'C',
                'explanation' => 'Current ratio = CA / CL = 2 / 5, so CA = 30,000 x 0.4 = 12,000 ETB. Net working capital = 12,000 - 30,000 = -18,000 ETB. Thus the company has negative net working capital.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '18,000 ETB', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '30,000 ETB', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '-18,000 ETB', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => '45,000 ETB', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following is a working-capital management decision?',
                'answer' => 'D',
                'explanation' => 'Working-capital management concerns short-term assets and liabilities. Decisions involving cash, inventory, receivables, and short-term credit are therefore working-capital decisions.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Deciding whether to accept a long-term construction project', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Determining the size of a new building', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Determining the amount of long-term debt required for a project', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Deciding whether to pay cash for a purchase or use supplier credit', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Which statement about construction equipment downtime and idle time is correct?',
                'answer' => 'C',
                'explanation' => 'Downtime generally refers to periods when equipment is unavailable for operation, such as during breakdown or maintenance. Idle time refers to equipment being available but not productively utilized. Both statements are correct.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Downtime occurs when equipment cannot operate because of breakdown or other equipment-related problems.', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Idle time occurs when equipment is available but cannot be used productively because of interruptions.', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Both A and B are correct.', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Neither A nor B is correct.', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following would generally be classified as supportive construction equipment rather than primary earthmoving equipment?',
                'answer' => 'C',
                'explanation' => 'A concrete vibrator supports concrete placement by removing entrapped air and improving consolidation. Excavators, graders, and bulldozers are primarily earthmoving or site-development equipment.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Motor grader', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Excavator', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Concrete vibrator', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Bulldozer', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which project is generally the most equipment-intensive?',
                'answer' => 'C',
                'explanation' => 'Major highway projects typically require extensive use of excavators, graders, bulldozers, rollers, asphalt plants, pavers, trucks, and other heavy equipment.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Small residential building', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Small office renovation', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Major highway construction', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Small masonry building', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'When selecting construction equipment, which factors should receive primary consideration?',
                'answer' => 'A',
                'explanation' => 'Equipment selection should consider the type and quantity of work, required production, site conditions, equipment capacity, availability, cost, and project schedule.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Type and scope of work and required production', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Paint color and manufacturer logo', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Operator\'s personal preference only', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Office furniture and building layout', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'An excavator has a bucket capacity of 1.5 cubic meters and a cycle time of 30 seconds. Assuming the bucket is fully loaded, how long will it take to load a 15 cubic meter dump truck?',
                'answer' => 'C',
                'explanation' => 'Number of bucket loads required = 15 / 1.5 = 10 loads. Total loading time = 10 x 30 = 300 seconds, which is 5 minutes, excluding delays and loading-efficiency factors.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '30 seconds', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '150 seconds', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '300 seconds', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => '450 seconds', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'When estimating project costs, how should indirect costs be handled?',
                'answer' => 'A',
                'explanation' => 'Indirect costs such as project administration, supervision, temporary facilities, and other overheads must be accounted for in the project cost estimate at an appropriate level.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'They should be included at an appropriate level of the cost estimate.', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'They must always be assigned only to individual activities.', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'They should be excluded from the project cost estimate.', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'They should be included only in earned-value calculations.', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'What is the process of developing an approximate estimate of the monetary resources required to complete a project called?',
                'answer' => 'C',
                'explanation' => 'Cost estimation is the process of developing an approximation of the financial resources required to complete project activities or the project as a whole.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Cost planning', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Cost control', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Cost estimation', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Procurement closing', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which type of cost considers the total cost of owning, operating, maintaining, and eventually disposing of an asset over its useful life?',
                'answer' => 'B',
                'explanation' => 'Life-cycle cost considers costs throughout an asset\'s life, including acquisition, operation, maintenance, rehabilitation, and disposal.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Sunk cost', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Life-cycle cost', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Direct cost', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Variable cost', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which theory states that unit costs generally decrease as workers or organizations gain experience through repetitive production?',
                'answer' => 'A',
                'explanation' => 'Learning-curve theory recognizes that productivity tends to improve as workers gain experience, which can reduce the time and cost required per unit of repetitive work.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Learning curve theory', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Earned value theory', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Critical path theory', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Budget variance theory', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which reserve is generally used in project management to address known-unknown risks for which a response may be required?',
                'answer' => 'C',
                'explanation' => 'Contingency reserves are generally allocated for identified risks whose probability and/or impact can be estimated. Management reserve is generally associated with unforeseen work within the project scope or unknown-unknown situations, depending on the project-management framework.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Direct cost', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Management reserve', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Contingency reserve', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Sunk cost', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The critical path of a project network is:',
                'answer' => 'B',
                'explanation' => 'In the Critical Path Method, the critical path is the longest-duration path through the network and determines the minimum project duration under the given logic and activity durations.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Always the only path through the network', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'The longest-duration path through the network', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Always the shortest path', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'The path containing the greatest number of activities', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'What is the primary purpose of the project-crashing technique?',
                'answer' => 'B',
                'explanation' => 'Crashing is a schedule-compression technique in which additional resources or other measures are considered to reduce activity durations, usually while evaluating additional cost.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Network diagramming', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Duration compression', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Increasing project duration', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Eliminating project activities', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following is not a valid basic rule for developing a project network?',
                'answer' => 'D',
                'explanation' => 'Network diagrams must represent logical relationships between activities. Random connections would produce an invalid representation of the project sequence.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Activities and events should have appropriate identification.', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'The network should have a defined beginning and completion point.', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'The network should not contain loops.', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Activities should be connected randomly without regard to logical relationships.', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Which statement about a dummy activity in an activity-on-arrow network is correct?',
                'answer' => 'D',
                'explanation' => 'A dummy activity is used in activity-on-arrow networks to represent logical relationships that cannot otherwise be represented. It normally has zero duration and consumes no resources, and is usually drawn as a dashed arrow. All three statements are correct.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'It has zero duration and normally consumes no resources.', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'It is usually represented by a dashed arrow.', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'It can be used to preserve the correct logical relationships between activities.', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'All of the above', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'In a precedence network diagram, connecting lines between activities primarily represent:',
                'answer' => 'A',
                'explanation' => 'Connecting lines or dependency relationships indicate the logical sequence or dependency between activities, such as finish-to-start or other relationship types.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Logical relationships between activities', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'The quantity of construction materials', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Equipment fuel consumption', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'The cost of each activity', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Before developing a detailed project schedule, which fundamental project definition structure should normally be established?',
                'answer' => 'A',
                'explanation' => 'The WBS decomposes the project scope into manageable components. Activities and schedule information can then be developed from the work packages.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Work Breakdown Structure', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Final cost report', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Final risk register', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Final payment certificate', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following statements about the critical path is correct?',
                'answer' => 'D',
                'explanation' => 'The critical path is the longest-duration path and establishes the project\'s minimum duration under the stated assumptions. Critical activities generally have zero total float, although scheduling conventions can affect this. All three statements are correct.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'It is the longest-duration path through the project network.', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'It determines the minimum project completion duration under the given logic and durations.', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Activities on the critical path generally have zero total float.', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'All of the above', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Which statement about the construction industry is correct?',
                'answer' => 'A',
                'explanation' => 'Construction is a major economic sector involving substantial employment, investment, infrastructure development, and economic activity. The other statements make overly broad claims that are not generally valid.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Construction is an economically significant sector in many countries.', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Construction is generally less fragmented than manufacturing.', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Construction productivity is always higher than manufacturing productivity.', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Construction productivity has no relationship to project management practices.', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which action would not contribute to improving construction performance?',
                'answer' => 'D',
                'explanation' => 'Construction performance can be improved through better planning, design, procurement, productivity, quality, safety, technology, and site management. Maintaining inefficient practices works against improvement.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Improving design and engineering processes', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Improving procurement and supply-chain management', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Improving site execution', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Deliberately maintaining inefficient construction practices', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Which statement about construction performance-improvement tools is correct?',
                'answer' => 'D',
                'explanation' => 'These approaches support different aspects of organizational and project performance. Balanced Scorecard focuses on performance perspectives, EVM integrates cost and schedule performance, while TQM, benchmarking, lean, and Kaizen support continuous improvement. All statements are correct.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Balanced Scorecard can be used for performance measurement and management.', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Earned Value Management can be used to monitor cost and schedule performance.', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'TQM, benchmarking, lean construction, and Kaizen can support performance improvement.', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'All of the above', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Which of the following statements about project risk is correct?',
                'answer' => 'D',
                'explanation' => 'Risk management includes strategies for both threats and opportunities. Avoidance can eliminate a threat, exploitation can maximize an opportunity, and proactive risk management attempts to identify and address uncertainty before it becomes a problem. All three statements are correct.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Avoidance is one strategy for dealing with a negative risk.', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Positive risks or opportunities can be exploited to increase their potential benefits.', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Project risk should be managed proactively.', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'All of the above', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'If actual construction productivity is higher than planned, while other cost factors remain unchanged, what is the likely effect on project cost?',
                'answer' => 'A',
                'explanation' => 'Higher productivity means more output can be produced per unit of labor input. If the same scope can be completed with fewer labor hours and other factors remain unchanged, labor cost may decrease.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'The project cost may decrease because fewer labor hours are required for the same amount of work.', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'The project cost must increase.', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Productivity has no possible effect on project cost.', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Project cost must become zero.', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'In the construction industry, safety and health primarily involve:',
                'answer' => 'D',
                'explanation' => 'Occupational safety and health address hazards that can cause injuries, illnesses, and other adverse effects on workers. Effective construction safety therefore covers both immediate physical hazards and occupational health risks. All three are included.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Protection of workers from physical injury', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Protection of workers from occupational illness and health hazards', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Protection of workers\' physical and mental well-being within the occupational context', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'All of the above', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Which of the following can contribute to accidents in construction?',
                'answer' => 'D',
                'explanation' => 'Construction sites change continuously and involve multiple workers, machines, materials, and activities. Poor planning, inadequate communication, unsafe methods, and changing site conditions can increase accident risk. All three are contributing factors.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Unplanned or unsafe work methods', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Improper use of safety signs and signals', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'The changing and dynamic nature of construction activities', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'All of the above', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Which of the following is generally considered a direct cost rather than an indirect cost of a construction accident?',
                'answer' => 'D',
                'explanation' => 'Medical treatment directly resulting from an accident is generally classified as a direct accident cost. Lost productivity, idle equipment, and disruption to other workers are commonly treated as indirect costs.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Lost supervisory time', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Lost time of other workers', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Idle equipment', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Medical treatment costs', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Which of the following is an important responsibility of a client regarding construction safety and health?',
                'answer' => 'D',
                'explanation' => 'Clients can influence safety through project design, procurement, contractual requirements, and selection of competent contractors. Day-to-day worker supervision, however, normally belongs to the contractor\'s management structure, so option C is not a client responsibility. A and B are both correct.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Consider safety and health risks during the design and procurement stages.', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Ensure that the contractor fulfills all statutory and contractual safety requirements.', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Personally supervise every worker on the construction site.', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'A and B', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'In construction project management, risk is best defined as:',
                'answer' => 'A',
                'explanation' => 'In standard project-management terminology, risk is an uncertain event or condition that, if it occurs, can have a positive or negative effect on project objectives. Probability and impact are characteristics used to analyze risk, rather than the definition itself.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'An uncertain event or condition that may affect project objectives', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'The combination of probability and impact associated with an uncertain event', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'A situation that is always negative', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'A and B', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A public authority wants to construct a major highway but lacks sufficient public funds and wishes to involve private financing and operation. Which procurement/delivery model can incorporate private financing, design, construction, operation, and transfer?',
                'answer' => 'C',
                'explanation' => 'FDBOT is a form of public-private delivery in which private-sector participation can include financing, design, construction, operation, and eventual transfer of the facility to the public authority.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Force account', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Design-Bid-Build', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Finance-Design-Build-Operate-Transfer (FDBOT)', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Traditional direct labor', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which contract-management process primarily deals with administering the contract, including claims and changes during contract execution?',
                'answer' => 'B',
                'explanation' => 'Contract administration includes monitoring compliance, processing variations and claims, managing correspondence, evaluating performance, and administering contractual obligations during execution.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Procurement planning', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Contract administration', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Contract closing', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Bid evaluation', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which sequence represents a commonly recognized order of precedence among the listed contract documents, subject to the specific conditions of contract?',
                'answer' => 'A',
                'explanation' => 'The exact order of precedence is determined by the particular contract conditions. A contract should therefore expressly establish which document takes precedence if inconsistencies occur. The listed sequence in option A is the commonly recognized order.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Letter of Acceptance, then Signed Contract Agreement, then Conditions of Contract, then Specifications', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Specifications, then Letter of Acceptance, then Signed Contract Agreement, then Conditions of Contract', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Conditions of Contract, then Specifications, then Letter of Acceptance, then Signed Contract Agreement', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Specifications, then Conditions of Contract, then Signed Contract Agreement, then Letter of Acceptance', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'What normally occurs after the Final Acceptance Certificate is issued, subject to the applicable contract conditions?',
                'answer' => 'A',
                'explanation' => 'Final acceptance generally occurs after the required works and contractual obligations have been satisfactorily completed. Release of retention and final payment is then handled according to the contract, including settlement of outstanding claims and accounts.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'The contractor becomes entitled to release of applicable retention and final payments after required conditions are satisfied.', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'The construction contract automatically becomes a new contract.', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'The defect liability period begins for the first time.', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'All contractual obligations immediately disappear without settlement of outstanding accounts.', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which statement is correct regarding construction contracts?',
                'answer' => 'A',
                'explanation' => 'Formation of a contract generally involves agreement between the parties through offer and acceptance, together with the other legal requirements applicable to the jurisdiction and type of contract.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Offer and acceptance are fundamental elements in contract formation.', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'A claim automatically becomes a dispute whenever it is settled.', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'A procurement committee must always contain exactly two professionals.', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'A contract can never be changed after signing.', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following can constitute a typical contractor claim, depending on the contract conditions and circumstances?',
                'answer' => 'C',
                'explanation' => 'Depending on the contractual provisions and cause of the event, a contractor may claim additional time, additional payment, or both. Liquidated damages are generally a contractual remedy against the contractor rather than a contractor claim.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Extension of time', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Compensation for additional costs', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Both A and B', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Liquidated damages imposed on the contractor', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which statement about contracts is incorrect?',
                'answer' => 'D',
                'explanation' => 'Depending on the contract and applicable law, serious non-performance or breach can provide grounds for termination or other contractual remedies. Therefore, the absolute statement that non-performance can never result in termination is incorrect.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'A contract entered into by a legally incapacitated person may be subject to invalidity under applicable law.', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Contract termination and contract invalidation can have different legal effects.', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'A valid contract requires more than merely having parties agree; applicable legal requirements must also be satisfied.', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Contract cancellation or termination can never result from non-performance by a contracting party.', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Which combination of skills is important for an effective construction site supervisor?',
                'answer' => 'D',
                'explanation' => 'A site supervisor must understand construction methods and quality requirements while also communicating with workers, managing documentation, coordinating activities, and understanding relevant contractual requirements.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Technical skills', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Contractual and administrative skills', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Interpersonal and communication skills', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'All of the above', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Which of the following is not normally a routine responsibility of a construction site supervisor?',
                'answer' => 'C',
                'explanation' => 'Site supervisors monitor construction, quality, safety, progress, labor, and site activities. Detailed structural analysis and design are normally responsibilities of qualified design professionals.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Quality inspection', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Safety inspection', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Structural analysis and design of the entire project', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Monitoring construction activities', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following does not describe a project?',
                'answer' => 'C',
                'explanation' => 'A project is temporary and undertaken to create a unique product, service, or result. A continuous repetitive process without a defined end is normally considered an operation rather than a project.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'It has a defined beginning and end.', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'It consumes resources.', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'It is a continuous repetitive process with no defined end.', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'It produces a unique product, service, or result.', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following can constitute a variation in a construction contract?',
                'answer' => 'E',
                'explanation' => 'A contractual variation may involve changes to quantities, materials, additions, omissions, or other changes to the originally agreed scope, provided the change is authorized and treated as a variation under the applicable contract conditions.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Change in material type', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Change in quantities of work', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Addition of new work', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Omission of work', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'All of the above', 'is_correct' => 1],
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

        $this->command->info('Construction Technology and Management Questions 5-100 seeded successfully with ' . ($order - 1) . ' questions.');
    }
}

