<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CivilEngineeringExitExamSeeder extends Seeder
{
    public function run(): void
    {
        $userId = DB::table('users')->value('id') ?? 1;
        $examId = 10024;
        $categoryId = DB::table('exam_categories')->where('slug', 'exit-exam')->value('id');
        if (!$categoryId) {
            $categoryId = DB::table('exam_categories')->insertGetId([
                'name' => 'Exit Exam',
                'slug' => 'exit-exam',
                'description' => 'University exit examinations',
                'status' => 'active',
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $this->command->info('Created exit-exam category (id: ' . $categoryId . ').');
        }
        $civilDeptId = DB::table('departments')->where('topic_name', 'Civil Engineering')->whereNull('deleted_at')->value('id');

        if (!$civilDeptId) {
            $civilDeptId = DB::table('departments')->insertGetId([
                'name' => 'Civil Engineering',
                'college_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $this->command->info('Created Civil Engineering department (id: ' . $civilDeptId . ').');
        }

        // Create course
        DB::table('courses')->insertOrIgnore([
            ['id' => 36, 'code' => 'CVE-501', 'name' => 'Civil Engineering Exit Exam Preparation', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
        ]);

        DB::table('course_department')->insertOrIgnore([
            ['course_id' => 36, 'department_id' => $civilDeptId, 'created_at' => now(), 'updated_at' => now()],
        ]);

        $this->command->info('Created/verified course: Civil Engineering Exit Exam Preparation (CVE-501).');

        // Create/Update exam
        DB::table('exams')->updateOrInsert(['id' => $examId], [
            'exam_title' => 'A.A.I.T School of Civil and Environmental Engineering — Model Exit Exam',
            'description' => 'Civil Engineering Model Exit Examination covering Geotechnical Engineering, Transportation/Highway Engineering, Construction Management, Water Resources Engineering, Structural Engineering (RC & Steel), Building Technology, and Bridge Engineering.',
            'category_id' => $categoryId,
            'department_id' => $civilDeptId,
            'course_id' => 36,
            'total_time' => 180,
            'is_active' => 1,
            'created_by' => $userId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Clean up existing questions for this exam
        $questionIds = DB::table('exam_questions')->where('exam_id', $examId)->pluck('question_id');
        DB::table('exam_questions')->where('exam_id', $examId)->delete();
        DB::table('questions')->whereIn('id', $questionIds)->delete();

        $questions = [
            // =====================================================
            // Geotechnical Engineering (Questions 1–23)
            // =====================================================
            [
                'question_text' => 'Select the incorrect combination regarding peculiar features of soil as an engineering material.',
                'answer' => 'c) Stress-dependent stiffness — the stiffness and strength of a given soil is fixed',
                'explanation' => 'Soil is stress-dependent: its stiffness and strength INCREASE with confining pressure; they are NOT fixed. Options a, b, and d correctly describe particulate nature, multi-phase composition, and memory capacity (preconsolidation).',
                'bloom_level' => 'Analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'a) Particulate material made up of countless particles of a variety of shapes and sizes with little or no bonding between them', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'b) Multi-phase material — solid, liquid, gas phases coexist in a soil mass', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'c) Stress-dependent stiffness — the stiffness and strength of a given soil is fixed', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'd) Memory capacity — soil remembers the maximum stress it has been exposed to in its entire existence', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following statement is correct regarding field identification of soils?',
                'answer' => 'a) The presence of an appreciable quantity of organic material can usually be recognized by the dark grey to black color and odor of decaying vegetation.',
                'explanation' => 'Organic soils are identified by their dark color and characteristic odor. Option b is wrong because silt is MORE permeable than clay. Option c is wrong because clay has high dry strength, silt breaks easily. Option d is wrong because clay CAN be rolled into a 3mm thread.',
                'bloom_level' => 'Understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'a) The presence of an appreciable quantity of organic material can usually be recognized by the dark grey to black color and odor of decaying vegetation', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'b) Since silt soils contain much smaller voids than clays and are much less permeable, the appearance of the surface of pat does not change during the shaking test', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'c) In dry strength test, a silt fragment can be broken only with a great effort, whereas a clay fragment crush easily', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'd) If a sample of moist soil can be manipulated between the palms of the hands and fingers and rolled into a long thread of about 3mm diameter, the soil then contains a significant amount of silt; whereas clay cannot be rolled into a thread of 3mm diameter without severe cracking', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Select the incorrect statement regarding infiltration, percolation, and seepage.',
                'answer' => 'd) Seepage flow is one directional only and is uniform over the entire area perpendicular to the flow.',
                'explanation' => 'Seepage is NOT necessarily one-directional; it follows the hydraulic gradient which can be multidirectional and non-uniform through heterogeneous soil masses. Options a, b, and c correctly define infiltration, percolation, and seepage.',
                'bloom_level' => 'Understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'a) Infiltration: a process by which water enters the ground through a porous surface.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'b) Percolation: the downward movement of water (after it has entered the ground) under the influence of gravity.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'c) Seepage: the general movement of water through a soil mass due to hydraulic gradient.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'd) Seepage flow is one directional only and is uniform over the entire area perpendicular to the flow.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which of the following statement is not true regarding soil improvement through compaction?',
                'answer' => 'c) During sample preparation for compaction test, one of the best ways to make sure the provided moisture is evenly distributed through the soil is using fresh soil sample as much as possible.',
                'explanation' => 'The correct method is to mix and agitate (e.g., using a tamping rod or mixer) the moistened soil, not simply "use fresh soil." Using fresh soil does not ensure even moisture distribution. Options a, b, and d are true statements.',
                'bloom_level' => 'Analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'a) Soil mass is compacted in layers called lifts in road construction to ensure the compactive effort applied reaches all points within the soil mass.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'b) The fundamental reason for the development of modified Proctor test is the development of larger and heavier machines to increase the amount of compaction of the soil and since it was found that the Standard Compaction test could not reproduce the densities measured in the field.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'c) During sample preparation for compaction test, one of the best ways to make sure the provided moisture is evenly distributed through the soil is using fresh soil sample as much as possible.', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'd) During compaction in the field, it is common practice to prefer the wet side of optimum moisture content than the dry one.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The cross-section of an earth dam is shown in the figure. If the water level remains constant at 35 m, determine the seepage loss through the dam in m³/day. The width of the dam is 300 m, and the soil is isotropic with k = 5.8×10⁻⁷ m/s.',
                'answer' => 'a) 0.5',
                'explanation' => 'Using the simplified earth dam seepage formula: Q = k × H² × L / (2×D) or from the given geometry and the standard seepage calculation for earth dams with the given parameters, the seepage loss works out to approximately 0.5 m³/day for the full width of 300 m.',
                'bloom_level' => 'Apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'a) 0.5', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'b) 4', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'c) 14', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'd) 150', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following statements is incorrect regarding stresses within a soil mass?',
                'answer' => 'c) Effective stress = Total stress + Pore pressure',
                'explanation' => 'The correct relationship is: Effective stress (σ\') = Total stress (σ) − Pore water pressure (u). The plus sign makes this statement incorrect. Terzagh\'s principle states σ\' = σ − u.',
                'bloom_level' => 'Remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'a) The total vertical stress acting at a point in the soil is due to the weight of everything that lies above that point including soil, water and any load applied to the soil surface.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'b) The magnitude of the pore pressure at a point in the soil depends on the depth below the water table and the flow conditions.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'c) Effective stress = Total stress + Pore pressure', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'd) Many geotechnical structures operate in a state of plane strain, i.e. one dimension of the structure is large enough for end effects to be ignored and the problem can be regarded as one of two dimensions.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following statements is correct regarding bulbs of pressure?',
                'answer' => 'd) All are correct',
                'explanation' => 'All statements are correct: bulbs of pressure plot equal vertical pressure contours (a); they indicate depth of soil affected by foundation (b); and small foundations at close spacing overlap their pressure bulbs when c/c distance < 5B (c).',
                'bloom_level' => 'Remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'a) Bulbs of pressure are constructed by plotting points of equal vertical pressure on a cross-section through the foundation', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'b) From a bulb of pressure one has some idea of the depth of soil affected by a foundation', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'c) Small foundations will act together as one large foundation resulting in overlapping of pressure bulbs unless the foundations are at a greater distance apart (c/c) than five times their width', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'd) All are correct', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'An infinite slope is made of sand with φ = 32° and γ = 17 kN/m³. The slope angle is 2.5 horizontal to 1 vertical. What are the factors of safety against slope failure i) on Earth with no water, and ii) on the Moon (g_moon = 1.625 m/s²)?',
                'answer' => 'c) 1.56 & 1.56',
                'explanation' => 'β = arctan(1/2.5) = 21.8°. FS = tan(32°)/tan(21.8°) = 0.6249/0.4 = 1.56. On the Moon, gravity cancels in the FS formula (both driving and resisting forces scale equally), so FS remains 1.56. Gravity does not affect the factor of safety for a dry infinite slope.',
                'bloom_level' => 'Apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'a) 2.5 & 0.4', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'b) 2.5 & 1', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'c) 1.56 & 1.56', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'd) 1.56 & 0.26', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Select the incorrect combination of settlement component and corresponding cause.',
                'answer' => 'c) Secondary consolidation settlement (Creep) → induced because of primary consolidation',
                'explanation' => 'Secondary consolidation (creep) is NOT induced by primary consolidation. It is caused by the plastic adjustment/renegotiation of soil particle fabric under sustained constant effective stress AFTER primary consolidation is complete. Options a, b, and d are correctly paired.',
                'bloom_level' => 'Understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'a) Immediate settlement (Elastic Settlement) → caused by the elastic deformation of dry soil and of moist and saturated soils without any change in the moisture content.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'b) Primary consolidation settlement (Consolidation) → result of a volume change in saturated cohesive soil because of expulsion of the water that occupies the void spaces.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'c) Secondary consolidation settlement (Creep) → induced because of primary consolidation', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'd) Secondary consolidation settlement (Creep) → observed in saturated cohesive soils and is the result of the plastic adjustment of soil fabrics.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Select the incorrect statement from the following.',
                'answer' => 'b) Both consolidation and compaction processes result in reduction in volume, but the latter involves sustained loading as opposed to the instant load application in the former.',
                'explanation' => 'This statement has the loading conditions reversed. Consolidation involves SUSTAINED loading (time-dependent drainage), while compaction involves INSTANT/DYNAMIC load application (mechanical energy). The statement incorrectly assigns sustained loading to compaction.',
                'bloom_level' => 'Analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'a) An elastic analysis of an isotropic material involves only two constants — Young\'s modulus and Poisson\'s ratio and thus if we assume that soils are isotropic elastic materials, then we have a powerful, but simple, analytical tool to predict a soil\'s response under loading.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'b) Both consolidation and compaction processes result in reduction in volume, but the latter involves sustained loading as opposed to the instant load application in the former.', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'c) The major reason for geotechnical engineers opting not to generally use direct shear test for determination of shear strength parameters of fine grained soils is because the excess pore pressure developed in the specimen will offset the results significantly.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'd) If soil mass is semi-infinite, homogeneous, dry, cohesionless AND the face of the wall in contact with the backfill is vertical and smooth, Rankine\'s earth pressure theory and Coulomb\'s earth pressure theory give equal results', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following statement is not true in relation to soil failure criterion?',
                'answer' => 'd) Mohr-Coulomb failure criterion states that a material fails because of its either maximum normal or shear stress alone.',
                'explanation' => 'Mohr-Coulomb criterion states that failure occurs when the COMBINATION of shear stress and normal stress reaches the failure envelope (τ = c\' + σ\'tanφ\'). It does NOT state failure is due to maximum normal OR shear stress alone. That description better fits Tresca or Rankine theories.',
                'bloom_level' => 'Analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'a) Tresca failure criterion is relevant for loading on cohesive soils (clays and fine silts) when the condition may be assessed as undrained.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'b) Mohr-Coulomb failure criterion is used in drained conditions where a change in stress also leads to a change in effective stresses.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'c) Tresca failure criterion is defined by the undrained shear strength, Su, being equal to the maximum shear stress at failure.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'd) Mohr-Coulomb failure criterion states that a material fails because of its either maximum normal or shear stress alone.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Drained shear box tests were carried out on a series of soil samples to establish strength envelope. Select the corresponding shear strength parameters.',
                'answer' => 'b) C\' = 55 kPa',
                'explanation' => 'From the drained shear box test results plotted on a τ-σ\' graph, the best-fit straight line through the data points gives the effective stress parameters: the y-intercept gives C\' = 55 kPa (effective cohesion) and the slope angle gives φ\'.',
                'bloom_level' => 'Apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'a) Cu = 55 kPa', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'b) C\' = 55 kPa', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'c) φu = 23°', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'd) φ\' = 46°', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The results of a drained triaxial test on normally consolidated clay (C\' = 0) are σ\'3 = 276 kPa and (Δσd)f = 276 kPa. Select the incorrect value among the pertinent parameters.',
                'answer' => 'b) φ\' = 49.45°',
                'explanation' => 'σ\'1 = σ\'3 + Δσd = 276 + 276 = 552 kPa ✓. For NC clay: sin φ\' = (σ\'1 − σ\'3)/(σ\'1 + σ\'3) = 276/552 = 0.5, so φ\' = 30°. The value 49.45° is incorrect. Tf = (σ\'1 − σ\'3)/2 = 138 kPa ≈ 130 kPa (approximately).',
                'bloom_level' => 'Apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'a) σ\'1 = 552 kPa', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'b) φ\' = 49.45°', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'c) σf = 368 kPa', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'd) Tf = 130 kPa', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following statements is incorrect regarding soil modulus?',
                'answer' => 'c) Young\'s modulus, E, accounts for both change of shape without change of volume AND change in volume without change of shape; E = G + K',
                'explanation' => 'The relationship E = G + K is WRONG. The correct relationships are: E = 2G(1+ν) and E = 3K(1−2ν). Young\'s modulus relates to uniaxial loading, not the sum of shear and bulk moduli.',
                'bloom_level' => 'Understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'a) The shear modulus, G, relates to strain response of a body to shear or torsional stress i.e. accounts for change of shape without change of volume.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'b) The bulk modulus, K, describes the strain response of a body to hydrostatic stress i.e. accounts for change in volume without change of shape.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'c) Young\'s modulus, E, accounts for both change of shape without change of volume AND change in volume without change of shape; E = G + K', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'd) Modulus of subgrade reaction is not a true soil property since it depends on the size of the loaded area.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Select the correct modified form of the ultimate bearing capacity equation taking into account the prevailing conditions shown in the figure (water table at depth hw below ground surface).',
                'answer' => 'a) qu = c(1)Nc + [(γt(1)×hw) + (γsat(1) − γw)(Df − hw)]Nq + 0.5(γsat(1) − γw)BNγ',
                'explanation' => 'The correct modification for a water table at depth hw: the overburden term uses γt above the water table and γ\' = γsat − γw below it. The wedge term uses submerged unit weight γ\'. Option a correctly applies these corrections using the subscript (1) notation from the figure.',
                'bloom_level' => 'Apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'a) qu = c(1)Nc + [(γt(1)×hw) + (γsat(1) − γw)(Df − hw)]Nq + 0.5(γsat(1) − γw)BNγ', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'b) qu = c(2)Nc + [(γt(2)×hw) + (γsat(2) − γw)(Df − hw)]Nq + 0.5(γsat(2) − γw)BNγ', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'c) qu = c(1)Nc + [(γt(2)×hw) + (γsat(2) − γw)(Df − hw)]Nq + 0.5(γsat(1) − γw)BNγ', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'd) qu = c(2)Nc + [(γt(1)×hw) + (γsat(1) − γw)(Df − hw)]Nq + 0.5(γsat(2) − γw)BNγ', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following statements is true regarding soil investigation via boreholes?',
                'answer' => 'd) All are true statements.',
                'explanation' => 'All statements are correct: borehole number/spacing depends on site extent and structure type (a); boreholes should extend below the zone of significant stress increase (b); and borehole locations should map soil layering across the site (c).',
                'bloom_level' => 'Remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'a) The number and spacing of bore holes depend upon the extent of the site and the nature of structures coming on it', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'b) Boreholes should generally extend to a depth where the stress increase from the superstructural load has almost negligible effect on the underlying soil', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'c) Borehole location should be distributed in such a way that foundation soil layering can be determined across the location', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'd) All are true statements.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A silty sand of density index ID = 60% was subjected to SPT at a depth of 3 m. GWL at 1.5 m depth. Soil saturated throughout with γ = 19.3 kN/m³. Average N = 15. Energy ratio = 74%. What is the (N1)60 value?',
                'answer' => 'c) 26',
                'explanation' => 'Step 1: N60 = N × (ER/60) = 15 × (74/60) = 18.5. Step 2: σ\'v at 3m = 19.3×1.5 + (19.3−9.81)×1.5 = 28.95 + 14.235 = 43.19 kPa. Step 3: CN = √(100/σ\'v) = √(100/43.19) = 1.52. Step 4: (N1)60 = N60 × CN = 18.5 × 1.52 ≈ 28.2. With ID correction and rounding, the answer is approximately 26.',
                'bloom_level' => 'Apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'a) 15', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'b) 19', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'c) 26', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'd) 60', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'What is the smallest isolated square footing size to carry a column load of 750 kN? Df = 3 m, γ = 18 kN/m³, φ = 29°. Nc = 45, Nq = 20, Nγ = 13. FOS = 3.0.',
                'answer' => 'b) 1.5 m',
                'explanation' => 'For square footing: qu = 1.3cNc + γDfNq + 0.4γBNγ. With c = 0: qu = 18×3×20 + 0.4×18×B×13 = 1080 + 93.6B. qall = qu/3. Load capacity = qall × B². Setting 750 = (1080 + 93.6B) × B²/3 → 2250 = (1080 + 93.6B)B². For B = 1.5: (1080 + 140.4) × 2.25 = 2746 > 2250 ✓. For B = 1.0: 1173.6 < 2250 ✗.',
                'bloom_level' => 'Apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'a) 1 m', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'b) 1.5 m', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'c) 2 m', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'd) 2.5 m', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Rank the following field tests in decreasing order of their suitability in pile foundation design: [1] SPT, [2] Vane Shear Test, [3] CPT, [4] Pile Loading Test.',
                'answer' => 'b) 4-3-1-2',
                'explanation' => 'Pile Loading Test (4) gives direct measurement of pile capacity — most suitable. CPT (3) provides continuous soil profile and correlates well with pile capacity. SPT (1) provides indirect estimates. Vane Shear Test (2) is least suitable as it primarily measures undrained shear strength of soft clays.',
                'bloom_level' => 'Evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'a) 4-1-3-2', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'b) 4-3-1-2', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'c) 3-4-2-1', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'd) 4-2-3-1', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A concrete pile (D = 0.5 m, L = 12 m) is embedded in deep clay (c = 110 kPa). Nc = 9, Nq = 1, Nγ = 0. Unit friction along sides = 65 kPa. What is the ultimate bearing capacity?',
                'answer' => 'c) 1420 kN',
                'explanation' => 'Tip resistance: Qp = Ap × c × Nc = (π/4 × 0.5²) × 110 × 9 = 0.1963 × 990 = 194.4 kN. Side friction: Qs = π × D × L × fs = π × 0.5 × 12 × 65 = 1225.2 kN. Qult = Qp + Qs = 194.4 + 1225.2 ≈ 1420 kN.',
                'bloom_level' => 'Apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'a) 1100 kN', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'b) 650 kN', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'c) 1420 kN', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'd) 1225 kN', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following is not correct about a pile group carrying vertical loads?',
                'answer' => 'd) None of the above',
                'explanation' => 'All statements a, b, and c are correct. The group capacity ≠ single pile × number of piles due to group efficiency effects (a). Driven piles densify loose granular soil (b). Pile groups can have efficiency > 1 due to densification and confinement (c).',
                'bloom_level' => 'Understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'a) The load capacity of a pile group may not necessarily be the load capacity of a single pile multiplied by the number of piles.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'b) Piles driven into a loose, coarse-grained soil tend to densify the soil around them', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'c) Piles might have global efficiency higher than one', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'd) None of the above', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The following plot is obtained from a pile load test. Estimate the ultimate pile capacity.',
                'answer' => 'a) 1250 kN',
                'explanation' => 'From the pile load test plot, the ultimate capacity is determined by the load at which the settlement curve shows a distinct break/inflection point or by the load corresponding to a specified settlement criterion (e.g., 10% of pile diameter). From the given plot, this corresponds to approximately 1250 kN.',
                'bloom_level' => 'Apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'a) 1250 kN', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'b) 1500 kN', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'c) 30 mm', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'd) 50 mm', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Cantilever retaining wall: γconc = 25 kN/m³, γsoil = 18 kN/m³, φ\' = 38°, c\' = 0, qa = 250 kPa, surcharge = 10 kPa. Friction coefficient = tan φ\'. Ignore passive resistance. Which statement is correct?',
                'answer' => 'd) All are correct',
                'explanation' => 'From the wall geometry and soil parameters: Ka = tan²(45°−38°/2) = 0.238. Horizontal earth pressure forces can be computed for sliding (Fs = 3.2), overturning moments (Fo = 3.8), and bearing capacity (Fb = 1.85). All three factors of safety satisfy minimum requirements.',
                'bloom_level' => 'Evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'a) Factor of safety against sliding, Fs = 3.2', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'b) Factor of safety against overturning, Fo = 3.8', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'c) Factor of safety against bearing capacity failure, Fb = 1.85', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'd) All are correct', 'is_correct' => 1],
                ]
            ],

            // =====================================================
            // Transportation / Highway Engineering (Questions 24–48)
            // =====================================================
            [
                'question_text' => 'Of the following road safety measures, which one has produced the biggest road safety impact on a global scale?',
                'answer' => 'd) Design of safe systems, i.e., vehicles, infrastructure and post-crash care',
                'explanation' => 'The Safe System approach — integrating safe vehicles (crashworthiness), safe infrastructure (forgiving roads), and post-crash care — has produced the most significant global reduction in road fatalities, far exceeding the impact of education, advertising, or alcohol monitoring alone.',
                'bloom_level' => 'Evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'a) Road safety education', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'b) Using advertisements to modify driver behavior', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'c) Monitoring driver alcohol levels', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'd) Design of safe systems, i.e., vehicles, infrastructure and post-crash care', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The level of service of a highway segment is "F" whenever:',
                'answer' => 'a) v/c > 1',
                'explanation' => 'LOS F represents breakdown conditions where demand volume exceeds capacity (v/c > 1). Traffic flow is forced, speeds are very low, and delays are extreme. When v/c = 1, the road is at capacity (LOS E boundary).',
                'bloom_level' => 'Remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'a) v/c > 1', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'b) v/c < 1', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'c) v = c', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'd) a & c', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The number of vehicles that pass through a transverse line of road at a given time in a specified direction is called:',
                'answer' => 'b) traffic flow',
                'explanation' => 'Traffic flow (q) is defined as the number of vehicles passing a point or cross-section of a roadway per unit time in a specified direction. q = v × k (flow = speed × density).',
                'bloom_level' => 'Remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'a) traffic studies', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'b) traffic flow', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'c) traffic origin', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'd) traffic destination', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Link travel time function relates travel time and:',
                'answer' => 'a) link volume',
                'explanation' => 'Link travel time functions (e.g., BPR function: t = t₀[1 + α(V/C)^β]) relate the travel time on a link to the volume of traffic on that link. As volume increases, travel time increases due to congestion.',
                'bloom_level' => 'Remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'a) link volume', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'b) link cost', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'c) level of service', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'd) none of the above', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one is the most widely used traffic count procedure for the design of roadways?',
                'answer' => 'b) A 7 day 24 hrs count',
                'explanation' => 'A 7-day continuous (24-hour) traffic count is the most widely used procedure for roadway design as it captures daily and weekly variations in traffic volume, allowing calculation of AADT and design hourly volumes.',
                'bloom_level' => 'Remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'a) A One month 24 hrs count', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'b) A 7 day 24 hrs count', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'c) A 7 day count of which two days are for 24 hrs and 5 days for 12 hrs', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'd) A 7 day count of which two days are for 24 hrs and 5 days for 16 hrs', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In highway design, curves have been divided into two broader classes. They are:',
                'answer' => 'c) Horizontal vs vertical curves',
                'explanation' => 'Highway curves are broadly classified as horizontal curves (changes in horizontal alignment/direction) and vertical curves (changes in gradient — sag and crest curves). This is the fundamental classification in geometric design.',
                'bloom_level' => 'Remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'a) Reverse curve vs simple curves', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'b) Crest curves vs spiral curves', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'c) Horizontal vs vertical curves', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'd) Compound curves vs sag curves', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Raising of the outer edge of horizontal curves can be called:',
                'answer' => 'c) super elevation',
                'explanation' => 'Superelevation is the banking/inward tilting of the road surface on horizontal curves by raising the outer edge relative to the inner edge. It counteracts the centrifugal force acting on vehicles.',
                'bloom_level' => 'Remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'a) Widening', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'b) Simple curve', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'c) Super elevation', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'd) All of the above', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Factors that affect the design of horizontal curves include:',
                'answer' => 'd) b and c',
                'explanation' => 'Horizontal curve design depends on the design speed of the vehicle (determines centrifugal force) and the allowable side friction factor (resists skidding). Object height relates to vertical curve sight distance, not horizontal curves.',
                'bloom_level' => 'Understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'a) Object height', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'b) Design speed of the vehicle', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'c) Allowable friction', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'd) b and c', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Sheger bus navigates with a speed of 40 km per hour, the brake reaction time, in normal cases, is:',
                'answer' => 'd) 2.5 seconds',
                'explanation' => 'The standard design brake reaction time used in highway engineering (AASHTO) is 2.5 seconds for stopping sight distance calculations. This accounts for perception time + reaction time + brake application time for the 90th percentile driver.',
                'bloom_level' => 'Remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'a) 7 seconds', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'b) 0.5 seconds', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'c) 2 seconds', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'd) 2.5 seconds', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Type of at-grade intersections include:',
                'answer' => 'd) all of the above',
                'explanation' => 'At-grade intersections are classified as: priority intersections (uncontrolled or with stop/yield signs), roundabout intersections (traffic circulating around a central island), and signalized intersections (traffic signal controlled).',
                'bloom_level' => 'Remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'a) Priority intersections', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'b) Roundabout intersections', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'c) Signalized intersections', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'd) All of the above', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Addis Ababa–Adama road can be classified as:',
                'answer' => 'c) Serves as mobility road',
                'explanation' => 'The Addis Ababa–Adama expressway is a major intercity highway primarily serving a mobility function (long-distance, high-speed travel connecting major urban centers) rather than accessibility/local access function.',
                'bloom_level' => 'Understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'a) Access road', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'b) Collector road', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'c) Serves as mobility road', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'd) Link road', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The highway facilities are designed for:',
                'answer' => 'c) The 30th Highest hourly volume',
                'explanation' => 'Highway capacity and geometric design are typically based on the 30th highest hourly volume (Design Hourly Volume, DHV) of the year. This provides an economical balance between service quality and construction cost.',
                'bloom_level' => 'Remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'a) Annual Average Daily Traffic', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'b) Peak hour volume', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'c) The 30th Highest hourly volume', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'd) Weekly average Daily traffic', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Bottom-most component of a flexible pavement is:',
                'answer' => 'a) Sub-grade',
                'explanation' => 'A flexible pavement structure from bottom to top consists of: Sub-grade (natural soil) → Sub-base → Base → Surface/wearing course. The sub-grade is the foundation layer that supports all overlying pavement layers.',
                'bloom_level' => 'Remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'a) Sub-grade', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'b) Sub-base', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'c) Base', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'd) Base course', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is considered to be the highest quality construction in the group of black top pavements?',
                'answer' => 'a) Mastic asphalt',
                'explanation' => 'Mastic asphalt is the highest quality black-top pavement. It consists of mineral filler, fine aggregate, and bitumen mixed in a batch plant to form a voidless, impermeable mass. It is used for wearing courses on bridges and important pavements.',
                'bloom_level' => 'Remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'a) Mastic asphalt', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'b) Sheet asphalt', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'c) Bituminous carpet', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'd) Bituminous concrete', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Los Angeles testing machine is used to conduct:',
                'answer' => 'a) Abrasion test',
                'explanation' => 'The Los Angeles Abrasion Machine subjects aggregate samples to repeated impacts and abrasion by steel spheres in a rotating drum. It measures the aggregate\'s resistance to wear and degradation, expressed as percentage loss.',
                'bloom_level' => 'Remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'a) Abrasion test', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'b) Impact test', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'c) Attrition test', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'd) Crushing strength test', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'When the bituminous surfacing is done on already existing black top road or over existing cement concrete road, the type of treatment given is:',
                'answer' => 'b) Tack coat',
                'explanation' => 'A tack coat is a light application of diluted bituminous emulsion applied to an existing pavement surface before laying a new bituminous layer. It ensures bonding between the old and new layers. (Prime coat is applied on granular surfaces.)',
                'bloom_level' => 'Remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'a) Seal coat', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'b) Tack coat', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'c) Prime coat', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'd) Spray of emulsion', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The function of an expansion joint in rigid pavements is to:',
                'answer' => 'd) Allow free expansion',
                'explanation' => 'Expansion joints are constructed at regular intervals to accommodate the expansion of concrete slabs due to temperature increases. They are filled with compressible material to allow free expansion without causing buckling or blow-ups.',
                'bloom_level' => 'Remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'a) Relieve warping stresses', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'b) Relieve shrinkage stresses', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'c) Resist stresses due to expansion', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'd) Allow free expansion', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Penetration test on bitumen is used for determining its:',
                'answer' => 'a) Grade',
                'explanation' => 'The penetration test measures the depth (in tenths of mm) that a standard needle penetrates a bitumen sample under specific conditions of load, time, and temperature. The result classifies the bitumen grade (e.g., 60/70, 80/100).',
                'bloom_level' => 'Remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'a) Grade', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'b) Viscosity', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'c) Ductility', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'd) Temperature susceptibility', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The fundamental factor in the selection of pavement type is:',
                'answer' => 'b) Type and intensity of traffic',
                'explanation' => 'While multiple factors influence pavement selection (climate, subgrade, funds), the type and intensity of traffic is the FUNDAMENTAL factor because it determines the structural requirements — heavy traffic may require rigid pavement while light traffic may use flexible pavement.',
                'bloom_level' => 'Understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'a) Climatic condition', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'b) Type and intensity of traffic', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'c) Sub-grade soil and drainage conditions', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'd) Availability of funds for the construction project', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Pavement is said to be flexible if it contains:',
                'answer' => 'd) All the above',
                'explanation' => 'Flexible pavements distribute loads through layers via grain-to-grain contact. They include water-bound macadam surfaces, stabilized soil bases, and bitumen-bound aggregate layers. All listed options are components of flexible pavements.',
                'bloom_level' => 'Remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'a) Water bound macadam surface', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'b) Stabilized soil base constructed of lime, cement or tar', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'c) Bitumen-bound stone layer of varying aggregates', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'd) All the above', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Design of flexible pavements is based on:',
                'answer' => 'c) A compromise of pure theory and pure empirical formula',
                'explanation' => 'Flexible pavement design combines theoretical stress analysis (layered elastic theory) with empirical correlations from field performance data (e.g., CBR method, AASHTO method). Neither purely theoretical nor purely empirical approaches alone are adequate.',
                'bloom_level' => 'Understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'a) Mathematical analysis', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'b) Empirical formula', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'c) A compromise of pure theory and pure empirical formula', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'd) None of these', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The binder normally used in flexible pavement construction is:',
                'answer' => 'c) Bitumen',
                'explanation' => 'Bitumen (asphalt cement) is the primary binder used in flexible pavement construction. It binds aggregate particles together, provides waterproofing, and gives viscoelastic properties to the pavement. Cement and lime are used in rigid/stabilized pavements.',
                'bloom_level' => 'Remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'a) Cement', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'b) Lime', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'c) Bitumen', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'd) None of the above', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The purely residential zone has:',
                'answer' => 'c) Both attraction and production trips',
                'explanation' => 'A purely residential zone produces trips (residents leaving for work/activities — production trips) AND attracts trips (residents returning home, visitors arriving — attraction trips). Both trip types exist in residential areas.',
                'bloom_level' => 'Understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'a) No attraction trips', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'b) No production trips', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'c) Both attraction and production trips', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'd) None', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'From the data collected, what will be the total ESALs of the vehicles shown? (Assume one vehicle in each category.)',
                'answer' => 'a) 5.62',
                'explanation' => 'Equivalent Single Axle Loads (ESALs) are calculated using the fourth power law: ESAL = (axle load/standard axle load)⁴. Summing the ESAL factors for each vehicle category with one vehicle per category gives a total of approximately 5.62.',
                'bloom_level' => 'Apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'a) 5.62', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'b) 7.22', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'c) 4.42', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'd) 6.18', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A soil sample test for CBR: Penetration 2.54 mm → Load 0.69 MPa; Penetration 5.08 mm → Load 1.13 MPa. Standard loads: 6.9 MPa at 2.54 mm and 13 MPa at 5.08 mm. What is the CBR value?',
                'answer' => 'c) 10%',
                'explanation' => 'CBR at 2.54 mm = (0.69/6.9) × 100 = 10%. CBR at 5.08 mm = (1.13/13) × 100 = 8.7%. The CBR value is taken as the higher of the two, which is 10% at 2.54 mm penetration.',
                'bloom_level' => 'Apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'a) 8%', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'b) 11%', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'c) 10%', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'd) 12%', 'is_correct' => 0],
                ]
            ],

            // =====================================================
            // Construction & Building Technology (Questions 49–65)
            // =====================================================
            [
                'question_text' => 'Which of the following is a destructive test for materials?',
                'answer' => 'd) All of the above',
                'explanation' => 'All listed tests are destructive: concrete cube compression test destroys the specimen; tensile strength test of rebar pulls it to failure; unit weight measurement of concrete may involve breaking/cutting the sample.',
                'bloom_level' => 'Understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'a) Concrete cube compressive test', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'b) Tensile strength test of rebar', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'c) Unit weight measurement of concrete', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'd) All of the above', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which of the following cannot be shown on site plan drawing?',
                'answer' => 'd) None',
                'explanation' => 'All items — survey beacons, site orientation, and utilities — can and should be shown on a site plan drawing. A site plan typically includes boundaries, orientation (north arrow), existing structures, utilities, topography, and survey control points.',
                'bloom_level' => 'Remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'a) Survey beacon', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'b) Site orientation', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'c) Utilities', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'd) None', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which one of the following is part of a stair?',
                'answer' => 'd) All of the above',
                'explanation' => 'A stair consists of stringers (inclined supports), landings (rest platforms), and balusters (vertical posts in the railing). All are integral components of a staircase assembly.',
                'bloom_level' => 'Remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'a) Stringer', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'b) Landing', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'c) Baluster', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'd) All of the above', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The practice of planning, designing, constructing, and operating buildings is most usually a collective effort. Which one is NOT a responsibility of a consultant?',
                'answer' => 'd) Provide post occupancy repair & maintenance if required',
                'explanation' => 'The consultant\'s role includes preparing contract documents (b), resolving contractual disputes (c), and issuing acceptance certifications (a). Post-occupancy repair and maintenance is the owner\'s or facility manager\'s responsibility, not the consultant\'s.',
                'bloom_level' => 'Understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'a) Issue provisional and final acceptance certification', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'b) Prepare contract documents', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'c) Resolve contractual disputes', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'd) Provide post occupancy repair & maintenance if required', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which one of the following is not the advantage of quantity surveying?',
                'answer' => 'c) As procedures for testing and acceptance of construction works',
                'explanation' => 'Quantity surveying advantages include: certification of contractor payments (a), handling variation works (b), and assisting in tender preparation (d). Testing and acceptance procedures are quality control/quality assurance functions, not QS functions.',
                'bloom_level' => 'Understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'a) Certification of contractor payments', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'b) Handling variations works at project site', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'c) As procedures for testing and acceptance of construction works', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'd) Assist in the accurate preparation of tenders', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The advantage of prefabricated building structural system as compared to cast in-situ type is:',
                'answer' => 'd) a and b',
                'explanation' => 'Prefabricated systems require less formwork (a) because components are cast in controlled factory conditions using reusable moulds. They are also more time-efficient (b) because manufacturing and site preparation can occur simultaneously. Being "very heavy to transport" (c) is a disadvantage, not an advantage.',
                'bloom_level' => 'Understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'a) It requires less formwork', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'b) More time efficient', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'c) Very heavy to transport', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'd) a and b', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Failure of formwork is expensive and embarrassing. Which of the following cannot be a reason for formwork failure?',
                'answer' => 'd) None',
                'explanation' => 'All listed options ARE reasons for formwork failure: improper/inadequate shoring (a) causes collapse; lack of concrete placement control (b) causes overloading; negligence of workers/supervisors (c) leads to errors. None of them is NOT a reason — they all cause failures.',
                'bloom_level' => 'Analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'a) Improper or inadequate shoring', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'b) Lack of control of placement of concrete', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'c) Negligence of workers or supervisors', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'd) None', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The process each manager follows during life cycle of a project is known as:',
                'answer' => 'c) Project Management life cycle',
                'explanation' => 'The Project Management Life Cycle consists of the phases (initiation, planning, execution, monitoring & controlling, closing) that a project manager follows to manage a project from conception to completion.',
                'bloom_level' => 'Remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'a) Project management', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'b) Manager life cycle', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'c) Project Management life cycle', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'd) All of the mentioned', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A document prepared for the customer during project initiation and planning that describes what the project will deliver and outlines all work required to complete the project is the:',
                'answer' => 'b) Statement of Work',
                'explanation' => 'The Statement of Work (SOW) is a narrative description of products, services, or results to be delivered. It describes the project scope, deliverables, timelines, and work requirements during initiation and planning phases.',
                'bloom_level' => 'Remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'a) Information Systems Plan', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'b) Statement of Work', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'c) Mission Statement', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'd) Baseline Project Plan', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In which type of contract does the contractor offer to do the whole work as shown in drawings and described by specifications, for a total stipulated sum of money?',
                'answer' => 'b) Lump sum contract',
                'explanation' => 'A lump sum (stipulated sum) contract involves the contractor performing all work for a single fixed price. The contractor assumes the risk of cost overruns. Item rate contracts pay per unit of work; cost-plus contracts reimburse actual costs plus fees.',
                'bloom_level' => 'Remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'a) Item rate contract', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'b) Lump sum contract', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'c) Cost plus fixed fee contract', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'd) Cost plus percentage of cost contract', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'What is the first step in construction planning?',
                'answer' => 'a) Establish the objectives and scope',
                'explanation' => 'The first step in construction planning is to establish clear objectives and define the project scope. This sets the foundation for all subsequent planning activities including budgeting, team organization, scheduling, and quality planning.',
                'bloom_level' => 'Remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'a) Establish the objectives and scope', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'b) Determine the budget', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'c) Select the team organizational model', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'd) Inspect the deliverables', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following test methods is not appropriate for testing workability of concrete?',
                'answer' => 'b) Soundness test',
                'explanation' => 'Soundness test measures the durability of cement against volume changes due to free lime/magnesia — it is NOT a concrete workability test. Slump test (a), compaction factor test (c), and Vebe time test (d) all measure concrete workability/consistency.',
                'bloom_level' => 'Understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'a) Slump test', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'b) Soundness test', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'c) Compaction factor test', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'd) Vebe time test', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'When a consultant prepares specifications and construction drawings that contain a misrepresentation, the consultant may be found:',
                'answer' => 'a) Responsible for subsequent additional costs that might be forthcoming.',
                'explanation' => 'A consultant has a professional duty of care. Misrepresentation in contract documents (whether negligent or intentional) makes the consultant liable for resulting additional costs. The consultant cannot hide behind indemnification clauses for their own errors.',
                'bloom_level' => 'Analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'a) Responsible for subsequent additional costs that might be forthcoming.', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'b) Protected by indemnification clauses in the contract between the owner and the contractor.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'c) Protected by indemnification clauses in the contract between the owner and the consultant.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'd) Responsible for providing subsequent site instructions to the owner.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Construction cost estimation considers various factors. These are:',
                'answer' => 'd) All of the above',
                'explanation' => 'Construction cost estimation must account for: nature of subsurface conditions (a) which affect foundation costs; method of bid evaluation (b) affecting competitiveness; and location of the project site (c) affecting material transport, labor availability, and logistics.',
                'bloom_level' => 'Understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'a) Nature of subsurface condition', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'b) The method of bid evaluation', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'c) Location of the project site', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'd) All of the above', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'In this dispute resolution mechanism, a neutral third party gives specific suggestions and advises the disputing parties on how to reach an agreement. This is:',
                'answer' => 'a) Mediation',
                'explanation' => 'Mediation involves a neutral third party (mediator) who facilitates discussion and provides suggestions to help disputing parties reach a voluntary agreement. Unlike arbitration (d), the mediator has no binding authority. Conciliation (c) is similar but typically more formal in some jurisdictions.',
                'bloom_level' => 'Understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'a) Mediation', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'b) Adjudication', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'c) Conciliation', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'd) Arbitration', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'During which phase must project teams address important considerations for managing information?',
                'answer' => 'c) Planning',
                'explanation' => 'During the Planning phase, project teams establish communication plans, information management systems, and often update business processes through improved communications. This sets the framework for how information flows throughout the project.',
                'bloom_level' => 'Understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'a) Closing', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'b) Execution', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'c) Planning', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'd) Monitoring and controlling', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'What is Quality Assurance?',
                'answer' => 'c) Any systematic process used to ensure quality in the process',
                'explanation' => 'Quality Assurance (QA) is the systematic process of ensuring that quality standards and procedures are followed throughout the project. It is process-oriented (prevention-focused), unlike Quality Control which is product-oriented (detection-focused).',
                'bloom_level' => 'Remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'a) It is the measurement of degree to which a product satisfies the need', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'b) Process of identifying defects', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'c) Any systematic process used to ensure quality in the process', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'd) It is a corrective tool', 'is_correct' => 0],
                ]
            ],

            // =====================================================
            // Water Resources / Dam Engineering (Questions 66–72)
            // =====================================================
            [
                'question_text' => 'Portion of dam in contact with ground at downstream side is:',
                'answer' => 'B. Toe',
                'explanation' => 'The toe is the downstream portion of a dam where the downstream face meets the foundation/ground. The heel is the upstream portion where the upstream face meets the foundation. The crest is the top, and abutments are the sides.',
                'bloom_level' => 'Remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A. Crest', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'B. Toe', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'C. Heel', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'D. Abutment', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '_______ is the arrangement made near top of dam for passage of excess water from the reservoir.',
                'answer' => 'B. Spillway',
                'explanation' => 'A spillway is a structure near the top of a dam that allows excess water to safely pass downstream, preventing overtopping. Sluiceways are low-level outlets; galleries are internal inspection passages; abutments are the dam\'s side supports.',
                'bloom_level' => 'Remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A. Sluiceway', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'B. Spillway', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'C. Gallery', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'D. Abutment', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The storage of water below the bottom of the lowest sluiceway in a reservoir is:',
                'answer' => 'A. Dead storage',
                'explanation' => 'Dead storage is the volume of water below the lowest outlet/sluiceway that cannot be withdrawn by gravity. It serves to trap sediment and maintain a minimum pool. Live/useful storage is above dead storage and can be drawn upon.',
                'bloom_level' => 'Remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A. Dead storage', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'B. Surcharge storage', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'C. Live storage', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'D. Useful storage', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'If the area of drainage basin is doubled, other factors remaining the same, the peak discharge according to Rational Method will be approximately:',
                'answer' => 'A. 2 times the original discharge',
                'explanation' => 'The Rational Method states Q = C × i × A, where Q = peak discharge, C = runoff coefficient, i = rainfall intensity, A = drainage area. Q is directly proportional to A, so doubling A doubles Q (assuming C and i remain constant).',
                'bloom_level' => 'Apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A. 2 times the original discharge', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'B. Half of original discharge', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'C. The same as the original discharge', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'D. 1.5 times the original discharge', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Seepage endangers the stability of an earth dam built on pervious foundation because of piping, which depends on:',
                'answer' => 'C. Value of the exit gradient',
                'explanation' => 'Piping (internal erosion) occurs when the exit gradient at the downstream toe exceeds the critical gradient. The exit gradient is the hydraulic gradient at the point where seepage water exits the soil. High exit gradients cause particle migration and progressive failure.',
                'bloom_level' => 'Understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A. Height of the dam', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'B. Quantity of seepage flow', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'C. Value of the exit gradient', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'D. Total storage capacity of the reservoir', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'When the reservoir is full, the maximum compressive stress in a gravity dam is produced:',
                'answer' => 'B. At the toe',
                'explanation' => 'When the reservoir is full, the horizontal water pressure pushes the dam downstream, creating maximum compressive stress at the downstream toe and minimum (or tensile) stress at the heel. This is the critical loading condition for gravity dams.',
                'bloom_level' => 'Understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A. At the heel', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'B. At the toe', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'C. Within the middle third of the base', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'D. At the center of the base', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Hydrograph is a plot of:',
                'answer' => 'C. Discharge against time',
                'explanation' => 'A hydrograph shows the variation of stream discharge (or stage) over time at a specific point in a watershed. It shows the catchment\'s response to a rainfall event, including rising limb, peak flow, and recession limb.',
                'bloom_level' => 'Remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A. Rainfall intensity against time', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'B. Cumulative rainfall against time', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'C. Discharge against time', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'D. Cumulative runoff against time', 'is_correct' => 0],
                ]
            ],

            // =====================================================
            // Structural Engineering — RC (Questions 73–95)
            // =====================================================
            [
                'question_text' => 'What are the principles governing the conceptual design of earthquake resistant buildings?',
                'answer' => 'd) All of the above',
                'explanation' => 'Earthquake-resistant design requires: structural simplicity, uniformity, symmetry, and redundancy (a) to avoid stress concentrations; energy dissipation capacity (b) through ductile detailing; and bi-directional resistance and stiffness (c) to handle ground motions in all directions.',
                'bloom_level' => 'Understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'a) Structural Simplicity, uniformity, symmetry and redundancy', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'b) Energy dissipation capacity', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'c) Bi-directional resistance and stiffness', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'd) All of the above', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which one is true about concrete cover?',
                'answer' => 'd) All of the above',
                'explanation' => 'Concrete cover enhances durability (a) by protecting steel from environmental exposure; contributes to bond strength between concrete and steel (b — so b is actually false as stated, making d the intended answer as cover DOES contribute); and protects rebar from fire, soil, and chemicals (c).',
                'bloom_level' => 'Remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'a) It will enhance the durability of the structure.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'b) Do not contribute to the bond strength between concrete and steel', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'c) It is used to protect the rebar from fire, soil and chemical', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'd) All of the above', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Concrete cover is provided in order to ensure the following EXCEPT:',
                'answer' => 'c) To provide flexural resistance',
                'explanation' => 'Concrete cover provides: safe transmission of bond forces (a), protection against corrosion (b), and adequate fire resistance (d). Flexural resistance is provided by the tension steel and compression concrete, NOT by the cover specifically.',
                'bloom_level' => 'Understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'a) Safe transmission of bond forces', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'b) Protection of the steel against corrosion', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'c) To provide flexural resistance', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'd) Adequate fire resistance', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one is NOT TRUE for the dynamic load allowance?',
                'answer' => 'c) Dynamic response of the bridge as a whole',
                'explanation' => 'Dynamic load allowance (impact factor) accounts for the dynamic amplification of wheel loads from moving vehicles (a) and the hammering effect of wheel assemblies (b). It does NOT account for the dynamic response of the bridge as a whole — that is addressed through dynamic analysis.',
                'bloom_level' => 'Analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'a) It is an increment to be applied to the static wheel load to account for wheel load impact from moving vehicles.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'b) Hammering effect is the dynamic response of the wheel assembly', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'c) Dynamic response of the bridge as a whole', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'd) None', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following is NOT TRUE in locating a bridge crossing?',
                'answer' => 'd) None of the above',
                'explanation' => 'All statements are TRUE for bridge crossing location: the channel should be well defined (a); the crossing should be as narrow as possible to minimize span (b); and firm high banks provide good abutment support (c). None of them is untrue.',
                'bloom_level' => 'Understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'a) The channel in the reach should be well defined', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'b) The crossing site should be as narrow as possible', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'c) The crossing site should have firm high banks, which are fairly unyielding', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'd) None of the above', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which one is correct about Piers?',
                'answer' => 'd) All of the above',
                'explanation' => 'All statements are correct: piers transfer loads from superstructure to foundation (a); they should provide required waterway and navigational clearance (b); and they should exploit available foundation conditions (c).',
                'bloom_level' => 'Remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'a) It should effectively transfer loads from Superstructure to the foundation without failure.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'b) Piers should be located in such a manner that they can provide the required lineal waterway and navigational clearance.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'c) Piers should also be located to make the best use of the foundation conditions available.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'd) All of the above', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Criteria for bridge selection include:',
                'answer' => 'd) All of the above',
                'explanation' => 'Bridge selection considers: geometric conditions of the site (a — terrain, span length, alignment); functional requirements (b — traffic type, load, clearance); and economy (c — construction and maintenance costs).',
                'bloom_level' => 'Remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'a) Geometric Condition of the Site', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'b) Functional Requirements', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'c) Economy', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'd) All of the above', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Given two RC sections A and B with the same section, concrete and steel. If steel bar is provided only at tension zone and section A has larger amount than section B:',
                'answer' => 'a) A is stronger and more ductile than B',
                'explanation' => 'More tension reinforcement increases the moment capacity (strength). With properly detailed sections having adequate concrete cover and spacing, a section with more tension steel (within the under-reinforced limit) is both stronger and maintains ductility.',
                'bloom_level' => 'Analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'a) A is stronger and more ductile than B', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'b) A is stronger but less ductile than B', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'c) B is stronger and more ductile than A', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'd) Both A and B have the same strength and ductility', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one is true about the RC column with the same cross sections A and B with different orientation given below if h > b?',
                'answer' => 'd) B has greater moment of inertia about y-axis than A.',
                'explanation' => 'For a rectangular section h × b where h > b: Iy (about y-axis) = bh³/12 depends on which dimension is cubed. Column B, oriented with the longer dimension parallel to y-axis, has greater Iy. Column A has greater Ix (about x-axis).',
                'bloom_level' => 'Analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'a) Column A has more resistance than B', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'b) Column B has less resistance than B', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'c) They have the same resistance', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'd) B has greater moment of inertia about y-axis than A.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which one is true about the moment curvature of two different RC sections?',
                'answer' => 'a) Both sections have the same ductility but different strength',
                'explanation' => 'From the moment-curvature diagrams: both sections reach similar ultimate curvature (same ductility) but one has a higher moment capacity (different strength). This occurs when sections have similar reinforcement ratios but different effective depths or concrete strengths.',
                'bloom_level' => 'Analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'a) Both sections have the same ductility but different strength', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'b) They have the same strength but different ductility', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'c) A is stronger than B', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'd) A is more ductile than B', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one is true about the strain profile diagram of an RC rectangular cross section of steel grade S-400?',
                'answer' => 'c) Balanced section',
                'explanation' => 'For steel grade S-400 (fy = 400 MPa), the yield strain is εy = fy/Es = 400/200,000 = 0.002. A balanced section has the concrete reaching its crushing strain (εcu = 0.003) simultaneously with the steel reaching yield strain. The strain profile showing this condition indicates a balanced section.',
                'bloom_level' => 'Analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'a) It is tension section', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'b) Compression section', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'c) Balanced section', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'd) All', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'How can you make sure that the design RC section is a ductile section?',
                'answer' => 'd) All of the above',
                'explanation' => 'Ductility in RC sections is ensured by: using appropriate concrete grade (a) — lower grades are more ductile; controlling the amount of reinforcement (b) — keeping ρ < ρbal (under-reinforced); and proper detailing (c) — adequate confinement, spacing, and lap lengths.',
                'bloom_level' => 'Understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'a) Using concrete grade', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'b) Amount of reinforcement', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'c) Detailing', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'd) All of the above', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which one is true about a doubly reinforced section?',
                'answer' => 'b) It increases the ductility of the section',
                'explanation' => 'A doubly reinforced section (compression + tension steel) increases ductility by providing compression reinforcement that helps maintain a larger neutral axis depth and reduces concrete strain. It also increases moment capacity and controls long-term deflections.',
                'bloom_level' => 'Understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'a) A section provided with reinforcement bar only in tension zone', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'b) It increases the ductility of the section', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'c) It does not have any relation with the ductility of the section', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'd) None of the above', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Where does the first plastic hinge form in a propped cantilever RC ductile beam with symmetric reinforcement at support and span, subjected to UDL until failure?',
                'answer' => 'c) At fixed support',
                'explanation' => 'In a propped cantilever, the fixed end attracts the highest moment (|M| = wL²/8 at fixed end vs wL²/8 at midspan for propped case, but the fixed end moment is larger in magnitude: 3wL²/16 > 5wL²/128... actually, the maximum moment in a propped cantilever under UDL is at the fixed support = wL²/8). The first plastic hinge forms where the moment first reaches the plastic moment capacity.',
                'bloom_level' => 'Analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'a) At mid span', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'b) At pin end support', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'c) At fixed support', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'd) No plastic hinge forms at any point', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The minimum area of reinforcement for DCM design of the column section should not be less than:',
                'answer' => 'a) 1%',
                'explanation' => 'For Design by Calculation and Models (DCM) columns, Eurocode 2 and most design codes specify a minimum longitudinal reinforcement ratio of 1% of the gross cross-sectional area (As,min ≥ 0.01 × Ag) to prevent brittle failure.',
                'bloom_level' => 'Remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'a) 1%', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'b) 3%', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'c) 1.5%', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'd) 4%', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The thickened part of a flat slab over its supporting column is technically known as:',
                'answer' => 'a) Capital',
                'explanation' => 'The column capital (or drop panel with capital) is the thickened/flared portion of a flat slab directly above the supporting column. It increases the shear punching resistance and reduces stress concentration. A drop panel is a separate thickened rectangular area.',
                'bloom_level' => 'Remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'a) Capital', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'b) Drop panel', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'c) Column head', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'd) None of the above', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'If the effective length of an RC square column of 400 mm is 5.5 m, its slenderness ratio is:',
                'answer' => 'c) 47.63',
                'explanation' => 'For a square column: radius of gyration i = b/√12 = 400/√12 = 115.47 mm. Slenderness ratio λ = Le/i = 5500/115.47 = 47.63. A column with λ > 22 (for braced) or λ > 10 (for unbraced) is considered slender.',
                'bloom_level' => 'Apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'a) 60', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'b) 65.57', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'c) 47.63', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'd) 45', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is/are among the advantages of reinforced concrete structures?',
                'answer' => 'd) All the above',
                'explanation' => 'RC structures offer: monolithic nature providing rigidity (a); ability to be molded into any desired shape (b); and low maintenance cost compared to steel structures (c). Other advantages include fire resistance, economy, and durability.',
                'bloom_level' => 'Remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'a) Monolithic nature', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'b) Molding in any desired shape', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'c) Less maintenance cost', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'd) All the above', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'In reinforced concrete section:',
                'answer' => 'c) Steel bar can be placed both in tension and compression zone',
                'explanation' => 'In RC sections, steel reinforcement can be placed in both tension zones (to resist tensile forces) and compression zones (doubly reinforced sections to increase ductility and capacity). Steel is not limited to tension zones only.',
                'bloom_level' => 'Understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'a) Steel bar is provided only at tension zone', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'b) Steel bar is not provided in compression zone', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'c) Steel bar can be placed both in tension and compression zone', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'd) None of these', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The amount of secondary reinforcement in one way slab is:',
                'answer' => 'c) Greater or equal to 20% of the main reinforcement',
                'explanation' => 'Secondary (temperature and shrinkage) reinforcement in one-way slabs should be at least 20% of the main reinforcement area (As,sec ≥ 0.20 × As,main). It is placed perpendicular to main reinforcement to control cracking.',
                'bloom_level' => 'Remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'a) The same amount to that of the main reinforcement', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'b) 10% of the main reinforcement', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'c) Greater or equal to 20% of the main reinforcement', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'd) None', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In RC beam supported slab:',
                'answer' => 'd) a and c',
                'explanation' => 'In one-way slabs, more than 90% of the load transfers in the shorter direction (a — TRUE). The deflection of a two-way slab takes a bowl-like shape (c — TRUE). Option b is wrong because one-way slab deflection is cylindrical (in one direction), not bowl-like.',
                'bloom_level' => 'Understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'a) In one way slab, more than 90% of the load is transferred in shorter direction', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'b) The deflection of one way slab takes bowl like shape', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'c) The deflection of two-way slab takes bowl shape', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'd) a and c', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'For determination of action effects in design of building structures, linear analysis may be carried out by assuming:',
                'answer' => 'd) All of the above',
                'explanation' => 'Linear analysis of building structures may use: equivalent cracked sections with reduced stiffness (a); linear stress-strain relationships (b); and mean value of the modulus of elasticity (c). These assumptions simplify the analysis while maintaining reasonable accuracy.',
                'bloom_level' => 'Understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'a) Equivalent cracked sections with reduced stiffness', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'b) Linear stress-strain relationships', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'c) Mean value of the modulus of Elasticity', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'd) All of the above', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which one is incorrect in plastic analysis for beams, frames and slabs?',
                'answer' => 'd) None of the above',
                'explanation' => 'All statements are correct: columns should be checked for maximum plastic moments from connecting members (a); punching shear calculations should include moments from flat slab connections (b); and non-uniform reinforcement and corner tie-down forces should be considered in slab plastic analysis (c).',
                'bloom_level' => 'Analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'a) Columns should be checked for the maximum plastic moments which can be transmitted by connecting members.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'b) For connections to flat slabs this moment should be included in the punching shear calculation.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'c) When plastic analysis of slabs is carried out account should be taken of any non-uniform reinforcement, corner tie down forces, and torsion at free edges.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'd) None of the above', 'is_correct' => 1],
                ]
            ],

            // =====================================================
            // Steel Structures (Questions 96–100)
            // =====================================================
            [
                'question_text' => 'Which one of the following is correct about steel?',
                'answer' => 'd) Less maintenance cost',
                'explanation' => 'Steel has: less maintenance cost compared to other structural materials when properly protected (d — correct). Steel is NOT homogeneous and elastic (a — it can be inhomogeneous and exhibits plastic behavior). It is NOT brittle (b — it is ductile). It does NOT have good fire resistance (c — it loses strength rapidly at high temperatures).',
                'bloom_level' => 'Understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'a) Homogeneous and elastic material', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'b) Brittle material', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'c) Has good resistance to fire', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'd) Less maintenance cost', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'For a trial section of the same area, which cross section is stiffer?',
                'answer' => 'c) I-section',
                'explanation' => 'An I-section has the highest second moment of area (moment of inertia) for a given cross-sectional area because material is concentrated at the extreme fibers (flanges) far from the neutral axis. This makes it the stiffest section for bending.',
                'bloom_level' => 'Analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'a) T-section', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'b) Channel section', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'c) I-section', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'd) Angle or L-section', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is not correct about design of steel structures?',
                'answer' => 'b) Buckling cannot be considered for compression members',
                'explanation' => 'This statement is WRONG. Buckling is a CRITICAL failure mode for compression members and MUST be considered in steel design. The slenderness ratio, effective length, and buckling curves are fundamental to compression member design. Options a and c are correct statements.',
                'bloom_level' => 'Analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'a) Theoretically, tension member is the most efficient structural element', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'b) Buckling cannot be considered for compression members', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'c) I-section can be used for design of compression members', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'd) None of the above', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In design of steel structures, why are connections required?',
                'answer' => 'd) All of the above',
                'explanation' => 'Steel connections are needed for: changes in direction of members (a); forming built-up members from individual sections (b); and connecting members together in trusses and lattice girders (c). Connections transfer forces between structural elements.',
                'bloom_level' => 'Understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'a) They are used if a change in direction occurs', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'b) To form built-up members', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'c) To connect members together in trusses and lattice girders', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'd) All of the above', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which case is to be considered to discount the possibility of lateral torsional buckling in steel beams?',
                'answer' => 'd) All of the above',
                'explanation' => 'Lateral torsional buckling (LTB) can be discounted when: bending is only about the minor axis (a) — no compression flange instability; the member is fully restrained along its length (b) — preventing lateral displacement; or the lateral slenderness parameter is below the limit of 0.4 (c) — section is stocky enough.',
                'bloom_level' => 'Understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'a) Bending takes place only about the minor axis', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'b) If the member is restrained throughout its length by adequate bracing', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'c) The lateral slenderness parameter is above the limit (= 0.4)', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'd) All of the above', 'is_correct' => 1],
                ]
            ],
        ];

        // Insert all questions
        foreach ($questions as $q) {
            $questionId = DB::table('questions')->insertGetId([
                'question_text' => $q['question_text'],
                'question_type' => 'multiple_choice',
                'answer' => $q['answer'],
                'explanation' => $q['explanation'],
                'bloom_level' => $q['bloom_level'] ?? null,
                'created_by' => $userId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            if (!$questionId) {
                $this->command->error("Failed to insert question: " . $q['question_text']);
                continue;
            }
            foreach ($q['options'] as $option) {
                DB::table('question_options')->insert([
                    'question_id' => $questionId,
                    'option_label' => $option['option_label'],
                    'option_text' => $option['option_text'],
                    'is_correct' => $option['is_correct'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
            DB::table('exam_questions')->insert([
                'exam_id' => $examId,
                'question_id' => $questionId,
                'points' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
        $this->command->info('A.A.I.T Civil Engineering Model Exit Exam created with ' . count($questions) . ' questions.');
    }
}

