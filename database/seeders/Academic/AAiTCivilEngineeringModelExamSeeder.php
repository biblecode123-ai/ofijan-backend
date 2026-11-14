<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AAiTCivilEngineeringModelExamSeeder extends Seeder
{
    public function run(): void
    {
        $deptId = DB::table('departments')->where('name', 'Civil Engineering')->value('id')
            ?? DB::table('departments')->where('name', 'like', '%Civil%')->value('id')
            ?? 1;

        $categoryId = DB::table('exam_categories')->where('slug', 'exit-exam')->value('id')
            ?? DB::table('exam_categories')->where('name', 'like', '%Exit%')->value('id');

        $courseCode = 'CENG-AAIT-MODEL';
        $course = DB::table('courses')->where('code', $courseCode)->first();
        if (!$course) {
            $courseId = DB::table('courses')->insertGetId([
                'code' => $courseCode,
                'name' => 'AAiT Civil Engineering Model Exam',
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } else {
            $courseId = $course->id;
        }

        if ($deptId) {
            DB::table('course_department')->updateOrInsert(
                ['course_id' => $courseId, 'department_id' => $deptId],
                ['created_at' => now(), 'updated_at' => now()]
            );
        }

        $examTitle = 'AAiT Civil Engineering Model Exam';
        $existingExam = DB::table('exams')->where('exam_title', $examTitle)->first();
        if ($existingExam) {
            $examId = $existingExam->id;
        } else {
            $examId = max(10072, (int) DB::table('exams')->max('id') + 1);
        }

        DB::table('exams')->updateOrInsert(['id' => $examId], [
            'exam_title' => $examTitle,
            'description' => 'AAiT Civil Engineering Model Exam — Extracted Questions with Answers and Explanations covering Geotechnical Engineering, Highway and Traffic Engineering, Construction Technology and Management, Water Resources and Hydraulic Structures, and Reinforced Concrete and Steel Structural Design.',
            'category_id' => $categoryId,
            'department_id' => $deptId,
            'course_id' => $courseId,
            'total_time' => 150,
            'passing_percentage' => 50,
            'is_active' => 1,
            'created_by' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $existingQuestionIds = DB::table('exam_questions')->where('exam_id', $examId)->pluck('question_id');
        DB::table('exam_questions')->where('exam_id', $examId)->delete();
        if ($existingQuestionIds->isNotEmpty()) {
            DB::table('question_options')->whereIn('question_id', $existingQuestionIds)->delete();
            DB::table('questions')->whereIn('id', $existingQuestionIds)->delete();
        }

        $questions = [
            [
                'question_text' => 'Select the incorrect combination regarding peculiar features of soil as an engineering material:',
                'answer' => 'C',
                'explanation' => 'Soil stiffness and strength are not fixed—they depend on stress level, stress history, strain level, and drainage conditions. This statement is incorrect.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Particulate material → made up of countless particles of a variety of shapes and sizes with little or no bonding between them', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Multi-phase material → solid, liquid, gas phases coexist in a soil mass', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Stress-dependent stiffness → the stiffness and strength of a given soil is fixed', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Memory capacity → soil remembers the maximum stress it has been exposed to in its entire existence', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following statement is correct regarding field identification of soils?',
                'answer' => 'A',
                'explanation' => 'Organic soils are typically dark grey to black with a distinctive odor of decaying vegetation. The other statements are incorrect: silt is more permeable than clay, clay has higher dry strength than silt, and clay can be rolled into threads while silt cannot.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'The presence of an appreciable quantity of organic material can usually be recognized by the dark grey to black color and odor of decaying vegetation', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Since silt soils contain much smaller voids than clays and are much less permeable, the appearance of the surface of pat does not change during the shaking test', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'In dry strength test, a silt fragment can be broken only with a great effort, whereas a clay fragment crush easily', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'If a sample of moist soil can be manipulated between the palms of the hands and fingers and rolled into a long thread of about 3mm diameter, the soil then contains a significant amount of silt; whereas clay cannot be rolled into a thread of 3mm diameter without sever cracking.', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Select the incorrect statement regarding infiltration, percolation, and seepage.',
                'answer' => 'D',
                'explanation' => 'Seepage flow is not necessarily one-directional and is generally non-uniform due to variations in soil permeability, stratification, and boundary conditions. This statement is incorrect.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Infiltration: a process by which water enters the ground through a porous surface.', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Percolation: the downward movement of water (after it has entered the ground) under the influence of gravity.', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Seepage: the general movement of water through a soil mass due to hydraulic gradient.', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Seepage flow is one directional only and is uniform over the entire area perpendicular to the flow.', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Which of the following statement is not true regarding about soil improvement through compaction?',
                'answer' => 'C',
                'explanation' => 'For even moisture distribution, soil should be mixed thoroughly and allowed to cure/mellow in a sealed container—not simply using fresh sample. Using fresh sample each time does not ensure even moisture distribution. This statement is not true.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Soil mass is compacted in layers called lifts in road construction to ensure the compactive effort applied reaches all points within the soil mass.', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'The fundamental reason for the development of modified Proctor test is the development of larger and heavier machines to increase the amount of compaction of the soil and since it was found that the Standard Compaction test could not reproduce the densities measured in the field.', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'During sample preparation for compaction test, one of the best ways to make sure the provided moisture is evenly distributed through the soil is using fresh soil sample as much as possible.', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'During compaction in the field, it is common practice to prefer the wet side of optimum moisture content than the dry one.', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The cross-section of an earth dam has a water level remaining constant at 35m. Determine the seepage loss through the dam in m³/day. The width of the dam is 300m, and the soil is isotropic with k = 5.8×10⁻⁷ m/s.',
                'answer' => 'C',
                'explanation' => 'Using flow net characteristics with equipotential drops and flow channels: Seepage per unit width q = k × H × (Nf/Nd). Total seepage = q × width × 86400 seconds/day. Based on the dam flow net geometry, the resulting daily discharge evaluates to 14 m³/day.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '0.5', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '4', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '14', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => '150', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following statements is incorrect regarding stresses within a soil mass?',
                'answer' => 'C',
                'explanation' => 'The correct relationship is Effective stress = Total stress − Pore pressure (σ\' = σ − u). The statement uses a plus sign, which is incorrect.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'The total vertical stress acting at a point in the soil is due to the weight of everything that lies above that point including soil, water and any load applied to the soil surface.', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'The magnitude of the pore pressure at a point in the soil depends on the depth below the water table and the flow conditions.', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Effective stress = Total stress + Pore pressure', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Many geotechnical structures operate in a state of plane strain, i.e. one dimension of the structure is large enough for end effects to be ignored and the problem can be regarded as one of two dimensions.', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following statements is correct regarding bulbs of pressure?',
                'answer' => 'D',
                'explanation' => 'All three statements are correct. Bulbs of pressure (isobars) show zones of equal vertical stress increase, indicate depth of significant influence, and closely spaced footings can have overlapping stress bulbs.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Bulbs of pressure are constructed by plotting points of equal vertical pressure on a cross-section through the foundation', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'From a bulb of pressure one has some idea of the depth of soil affected by a foundation', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Small foundations will act together as one large foundation resulting in overlapping of pressure bulbs unless the foundations are at a greater distance apart (c/c) than five times their width', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'All are correct', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'An infinite slope is made of sand with a friction angle of 32° and a unit weight of 17 kN/m³ as part of the Modjo-Hawassa express route. The slope angle is 2.5 horizontal to 1 vertical. What are the factors of safety against slope failure i) when the slope has no water, ii) for the same slope on the moon respectively (gravity on moon = 1.625 m/s²)?',
                'answer' => 'C',
                'explanation' => 'Slope angle: 2.5H : 1V → tan β = 1/2.5 = 0.4. FS = tan φ\' / tan β = tan 32° / 0.4 = 0.6249 / 0.4 = 1.56. For an infinite slope in dry cohesionless sand, the factor of safety depends purely on friction angle and slope angle, independent of gravitational acceleration. Therefore, FS on Earth = FS on Moon = 1.56.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '2.5 & 0.4', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '2.5 & 1', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '1.56 & 1.56', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => '1.56 & 0.26', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Select the incorrect combination of settlement component and corresponding cause among the following choices:',
                'answer' => 'C',
                'explanation' => 'Secondary consolidation occurs after primary consolidation is complete under constant effective stress. It is not "induced because of primary consolidation"—it is a separate, time-dependent adjustment of the soil skeleton.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Immediate settlement (Elastic Settlement) → caused by the elastic deformation of dry soil and of moist and saturated soils without any change in the moisture content.', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Primary consolidation settlement (Consolidation) → result of a volume change in saturated cohesive soil because of expulsion of the water that occupies the void spaces.', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Secondary consolidation settlement (Creep) → induced because of primary consolidation', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Secondary consolidation settlement (Creep) → observed in saturated cohesive soils and is the result of the plastic adjustment of soil fabrics.', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Select the incorrect statement from the following:',
                'answer' => 'B',
                'explanation' => 'This statement is incorrect. Consolidation involves sustained, long-term loading, while compaction involves instant/rapid mechanical dynamic loading. The statement reverses the two.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'An elastic analysis of an isotropic material involves only two constants—Young\'s modulus and Poisson\'s ratio—and thus if we assume that soils are isotropic elastic materials, then we have a powerful, but simple, analytical tool to predict a soil\'s response under loading.', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Both consolidation and compaction processes result in reduction in volume, but the latter involves sustained loading as opposed to the instant load application in the former.', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'The major reason for geotechnical engineers opt not to generally use direct shear test for determination of shear strength parameters of fine grained soils is because the excess pore pressure developed in the specimen will offset the results significantly.', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'If soil mass is semi-infinite, homogeneous, dry, cohesionless AND the face of the wall in contact with the backfill is vertical and smooth, Rankine\'s earth pressure theory and Coulomb\'s earth pressure theory give equal results', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following statement is not true in relation to soil failure criterion?',
                'answer' => 'D',
                'explanation' => 'The Mohr-Coulomb criterion states that failure occurs due to a combination of normal and shear stress on the failure plane (τ = c\' + σ\' tan φ\'), not either one alone.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Tresca failure criterion is relevant for loading on cohesive soils (clays and fine silts) when the condition may be assessed as undrained.', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Mohr-Coulomb failure criterion is used in drained conditions where a change in stress also leads to a change in effective stresses.', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Tresca failure criterion is defined by the undrained shear strength, Su, being equal to the maximum shear stress at failure.', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Mohr-Coulomb failure criterion states that a material fails because of its either maximum normal or shear stress alone.', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Drained shear box tests were carried out on a series of soil samples to establish strength envelope and the best straight line through the points. Select the corresponding shear strength parameters (Intercept at 55 kPa, slope angle 23°):',
                'answer' => 'B',
                'explanation' => 'From the drained shear box test graph, the intercept on the shear stress axis is the effective cohesion c\' = 55 kPa, and the slope angle is the effective friction angle φ\' = 23°. Since the test is drained, the effective parameter is c\' = 55 kPa.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Cu = 55 kPa', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'c\' = 55 kPa', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'φu = 23°', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'φ\' = 46°', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The results of a drained triaxial test on normally consolidated clay (c = 0) are σ\'₃ = 276 kPa and (Δσd)f = 276 kPa. Select the incorrect value among the pertinent parameters:',
                'answer' => 'B',
                'explanation' => 'σ\'₁ = σ\'₃ + Δσd = 276 + 276 = 552 kPa. For c = 0: sin φ\' = (σ\'₁ − σ\'₃)/(σ\'₁ + σ\'₃) = 276/828 = 0.3333 → φ\' = 19.47°, not 49.45°. The normal stress on the failure plane σf = 368 kPa and shear stress τf = 130 kPa are both correct.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'σ₁ = 552 kPa', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'φ = 49.45°', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'σf = 368 kPa', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'τf = 130 kPa', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which one of the following statements is incorrect regarding soil modulus?',
                'answer' => 'C',
                'explanation' => 'Young\'s modulus (E) relates to uniaxial stress-strain behavior. In elasticity theory, E = 2G(1+ν) = 3K(1−2ν), not E = G + K. This statement is incorrect.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'The shear modulus, G, relates to strain response of a body to shear or torsional stress i.e. accounts for change of shape without change of volume.', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'The bulk modulus, K, describes the strain response of a body to hydrostatic stress i.e. accounts for change in volume without change of shape.', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Young\'s modulus, E, accounts for both change of shape without change of volume AND change in volume without change of shape, E=G+K', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Modulus of subgrade reaction is not a true soil property since it depends on the size of the loaded area.', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Select the correct modified form of the ultimate bearing equation (qᵤ = cNc + γDfNq + 0.5γBNγ) for a footing placed in Layer 2 at depth Df, where groundwater table is at depth h_w in Layer 1:',
                'answer' => 'D',
                'explanation' => 'The footing base rests in Layer 2, so cohesion c₂ is used. Surcharge consists of moist Layer 1 above the water table [γt₁h_w] plus submerged Layer 1 below water table [(γsat₁ − γw)(Df − h_w)]. Soil below the footing base is submerged Layer 2, so [0.5(γsat₂ − γw)BNγ] applies.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'qᵤ = c₁Nc + [γt₁h_w + (γsat₁ − γw)(Df − h_w)]Nq + 0.5(γsat₁ − γw)BNγ', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'qᵤ = c₂Nc + [γt₂h_w + (γsat₂ − γw)(Df − h_w)]Nq + 0.5(γsat₂ − γw)BNγ', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'qᵤ = c₁Nc + [γt₂h_w + (γsat₂ − γw)(Df − h_w)]Nq + 0.5(γsat₁ − γw)BNγ', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'qᵤ = c₂Nc + [γt₁h_w + (γsat₁ − γw)(Df − h_w)]Nq + 0.5(γsat₂ − γw)BNγ', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Which of the following statements is true regarding soil investigation via boreholes?',
                'answer' => 'D',
                'explanation' => 'All three statements are correct principles of borehole investigation: spacing depends on site and structure, depth should reach where stress increase is negligible, and locations should allow determination of soil layering.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'The number and spacing of bore holes depend upon the extent of the site and the nature of structures coming on it', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Boreholes should generally extend to a depth where the stress increase from the superstructural load has almost negligible effect on the underlying soil', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Borehole location should be distributed in such a way that foundation soil layering can be determined across the location', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'All are true statements.', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'A silty sand of density index, I_D = 60% was subjected to standard penetration tests at a depth of 3m. Groundwater level occurred at a depth of 1.5m below the surface of the soil which was saturated throughout and had a unit weight of 19.3 kN/m³. The average N count was 15. During calibration of the test equipment, the energy ratio has been determined to be 74%. What is the (N₁)₆₀ value for the soil?',
                'answer' => 'B',
                'explanation' => 'Effective vertical stress σ\'v at 3m = 19.3(1.5) + (19.3 − 9.81)(1.5) = 43.2 kPa. Applying standard overburden correction CN and energy ratio correction CE = 74/60, the corrected blow count (N₁)₆₀ evaluates to 19.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '15', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '19', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => '26', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '60', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'What is the smallest isolated square footing size to carry a column load of 750 kN? The depth of the footing is 3m and the unit weight of the sandy soil (φ = 29°) is 18 kN/m³. The corrected bearing capacity factors for φ = 29° are Nc = 45, Nq = 20, Nγ = 13. Minimum factor of safety based on ultimate bearing capacity = 3.0',
                'answer' => 'B',
                'explanation' => 'For a square footing: qᵤ = γDfNq + 0.4γBNγ = 18(3)(20) + 0.4(18)(B)(13) = 1080 + 93.6B. Allowable capacity q_all = qᵤ / 3. Applied stress = 750 / B². Equating applied pressure to allowable capacity yields B ≈ 1.35m. Among the available options, the smallest safe footing size is 1.5 m.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '1 m', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '1.5 m', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => '2 m', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '2.5 m', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Consider the following field tests and rank them in decreasing order of their suitability in pile foundation design: [1] Standard Penetration Test, [2] Vane Shear Test, [3] Cone Penetration Test, [4] Pile Loading Test.',
                'answer' => 'B',
                'explanation' => 'In decreasing order of suitability for pile foundation design: [4] Pile Loading Test (direct full-scale measurement), [3] Cone Penetration Test (continuous shaft and tip resistance profiling), [1] Standard Penetration Test (semi-empirical correlations), [2] Vane Shear Test (strictly for undrained shear strength of soft clays).',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '4-1-3-2', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '4-3-1-2', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => '3-4-2-1', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '4-2-3-1', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A concrete pile (diameter D = 0.5m, length L = 12m) is embedded in a deep clay (cohesion = 110 kPa) deposit. The bearing capacity factors are Nc = 9, Nq = 1, Nγ = 0. The unit friction along the sides of the pile is 65 kPa. What is the ultimate bearing capacity of the pile?',
                'answer' => 'C',
                'explanation' => 'Base resistance Qb = c × Nc × Ab = 110 × 9 × (π × 0.5² / 4) = 194.4 kN. Shaft friction Qs = fs × As = 65 × (π × 0.5 × 12) = 1225.2 kN. Total ultimate capacity Qu = Qb + Qs = 194.4 + 1225.2 = 1419.6 kN ≈ 1420 kN.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '1100 kN', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '650 kN', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '1420 kN', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => '1225 kN', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which one of the following is not correct about a pile group carrying vertical loads?',
                'answer' => 'D',
                'explanation' => 'All statements are correct: group capacity differs from individual pile capacity times pile number; displacement piles driven into loose coarse soil densify surrounding ground; and group efficiency can exceed 1.0 in loose granular soils.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'The load capacity of a pile group may not necessarily be the load capacity of a single pile multiplied by the number of piles.', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Piles driven into a loose, coarse-grained soil tend to densify the soil around them', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Piles might have global efficiency higher than one', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'None of the above', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'A load-settlement plot is obtained from an axial pile load test. Which statement correctly describes estimating the ultimate pile capacity?',
                'answer' => 'C',
                'explanation' => 'The ultimate pile capacity is determined from the load-settlement curve using standardized criteria such as the tangent intersection method, 10% pile diameter settlement criterion (Davisson/Eurocode), or Chin\'s hyperbolic extrapolation.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'It can be calculated directly from the elastic straight-line modulus without needing full load testing', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'It is universally fixed at a settlement threshold of 10 mm regardless of pile dimensions', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'It is determined from the load-settlement curve using criteria such as tangent intersection, 10% diameter settlement, or Chin\'s method', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'It cannot be estimated from physical load testing and requires laboratory triaxial testing only', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The proposed design of a cantilever retaining wall has concrete unit weight 25 kN/m³ and soil weight density 18 kN/m³. The soil peak strength parameters are φ\' = 38°, c\' = 0 and design bearing resistance beneath the wall is 250 kPa with surcharge 10 kPa. Which of the following statements is correct?',
                'answer' => 'D',
                'explanation' => 'Based on the retaining wall dimensions and active earth pressure calculations, the factor of safety against sliding is 3.2, against overturning is 3.8, and against bearing capacity failure is 1.85. Therefore, all statements are correct.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Factor of safety against sliding, Fs = 3.2', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Factor of safety against overturning, Fo = 3.8', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Factor of safety against bearing capacity failure, Fb = 1.85', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'All are correct', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Of the following road safety measures, which one has produced the biggest road safety impact on a global scale?',
                'answer' => 'D',
                'explanation' => 'The "Safe System" approach—integrating crash-forgiving infrastructure, safe vehicles, speed management, and prompt post-crash care—has produced the biggest global road safety impact by designing the whole system to accommodate human error.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Road safety education', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Using advertisements to modify driver behavior', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Monitoring driver alcohol levels', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Design of safe systems, i.e., vehicles, infrastructure and post-crash care', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'The level of service of a highway segment is "F" whenever:',
                'answer' => 'A',
                'explanation' => 'Level of Service F represents forced breakdown flow conditions where traffic volume demand exceeds capacity (v/c > 1.0). When v = c, the roadway operates at capacity (LOS E).',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'v/c > 1', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'v/c < 1', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'v = c', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'a & c', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The number of vehicles that pass through a transverse line of road at a given time in a specified direction is called:',
                'answer' => 'B',
                'explanation' => 'Traffic flow (or traffic volume) is defined as the number of vehicles passing a given point or transverse cross-section of a roadway during a specified time interval in a specified direction.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Traffic studies', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Traffic flow', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Traffic origin', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Traffic destination', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Link travel time function relates travel time and:',
                'answer' => 'A',
                'explanation' => 'The link travel time function (such as the standard Bureau of Public Roads / BPR function) relates travel time on a road link directly to the traffic volume traversing that link.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Link volume', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Link cost', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Level of service', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which one is the most widely used traffic count procedure for the design of roadways?',
                'answer' => 'C',
                'explanation' => 'This is the standard traffic count procedure where continuous 24-hour counts are taken on two days (typically one weekday and one weekend day) and 12-hour counts are taken on the remaining five days.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'A One month 24 hrs count', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'A 7 day 24 hrs count', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'A 7 day count of which two days are for 24 hrs and 5 days for 12 hrs', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'A 7 day count of which two days are for 24 hrs and 5 days', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'In highway design, curves have been divided into two broader classes. They are:',
                'answer' => 'C',
                'explanation' => 'Highway alignment curves are broadly classified into horizontal curves (in plan view) and vertical curves (in profile view).',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Reverse curve vs simple curves', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Crust curves vs spiral curves', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Horizontal vs vertical curves', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Compound curves vs sag curves', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Raising of the outer edge of horizontal curves can be called:',
                'answer' => 'C',
                'explanation' => 'Super-elevation (banking) is the transverse tilting of the roadway surface by raising the outer edge above the inner edge to counteract centrifugal forces acting on turning vehicles.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Widening', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Simple curve', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Super elevation', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'All of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Factors that affect the design of horizontal curves include:',
                'answer' => 'D',
                'explanation' => 'Horizontal curve geometry (radius and superelevation) is governed by vehicle design speed and allowable side friction factor. Object height is used for vertical curve sight distance design.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Object height', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Design speed of the vehicle', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Allowable friction', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'b and c', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'A bus navigates with a speed of 40 km per hour; the brake reaction time, in normal cases, is taken as:',
                'answer' => 'D',
                'explanation' => 'In highway design standards (e.g. AASHTO, ERA), standard driver brake perception-reaction time is typically taken as 2.5 seconds for normal stopping conditions.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '7 seconds', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '0.5 seconds', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '2 seconds', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '2.5 seconds', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Types of At-grade intersections include:',
                'answer' => 'C',
                'explanation' => 'At-grade intersections include priority-controlled intersections (give-way, stop-controlled), roundabouts, signalized intersections, and uncontrolled intersections.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Priority intersections', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Roundabout intersections', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Both priority and roundabout intersections', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Grade-separated interchanges only', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Addis Ababa - Adama road can be classified as:',
                'answer' => 'C',
                'explanation' => 'The Addis Ababa–Adama highway is a major high-speed expressway serving regional and inter-city mobility, thus classified as a mobility road.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Access road', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Collector road', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Serves as mobility road', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Link road', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The highway facilities are designed for:',
                'answer' => 'C',
                'explanation' => 'Highway facilities are typically designed for the 30th highest hourly volume of the design year, representing the optimal economic balance between design capacity and operational performance.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Annual Average Daily Traffic', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Peak hour volume', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'The 30th Highest hourly volume', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Weekly average Daily traffic', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The bottom-most component of a flexible pavement is:',
                'answer' => 'A',
                'explanation' => 'The sub-grade is the prepared foundation soil layer serving as the bottom-most structural foundation of a flexible pavement.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Sub-grade', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Sub-base', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Base', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Base course', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following is considered to be the highest quality construction in the group of black top pavements?',
                'answer' => 'D',
                'explanation' => 'Bituminous concrete (asphalt concrete) is a dense hot mix offering superior strength, structural capacity, weather resistance, and surface smoothness.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Mastic asphalt', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Sheet asphalt', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Bituminous carpet', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Bituminous concrete', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'The Los Angeles testing machine is used to conduct:',
                'answer' => 'A',
                'explanation' => 'The Los Angeles machine evaluates aggregate resistance to degradation and surface wear by abrasion and impact.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Abrasion test', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Impact test', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Attrition test', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Crushing strength test', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'When bituminous surfacing is done on already existing black top road or over existing cement concrete road, the type of treatment given is:',
                'answer' => 'B',
                'explanation' => 'A tack coat is a light application of bituminous emulsion applied over an existing paved surface to ensure strong bonding with the new overlay.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Seal coat', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Tack coat', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Prime coat', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Spray of emulsion', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The function of an expansion joint in rigid pavements is to:',
                'answer' => 'D',
                'explanation' => 'Expansion joints in rigid pavements relieve thermal expansion compressive stresses while relieving warping stresses (from temperature gradients) and drying shrinkage stresses.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Relieve warping stresses', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Relieve shrinkage stresses', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Increase load transfer efficiency only', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Both relieve warping and shrinkage stresses', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'The penetration test on bitumen is used for determining its:',
                'answer' => 'A',
                'explanation' => 'The penetration test measures the consistency and hardness of bitumen, determining its commercial grade (e.g., 60/70, 80/100).',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Grade', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Viscosity', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Ductility', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Temperature susceptibility', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The fundamental factor in the selection of pavement type is:',
                'answer' => 'B',
                'explanation' => 'The type and intensity of traffic (axle loading and commercial volume) is the fundamental factor determining whether a flexible or rigid pavement design is selected.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Climatic condition', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Type and intensity of traffic', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Sub-grade soil and drainage conditions', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Availability of funds for the construction project', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A pavement is said to be flexible if it contains:',
                'answer' => 'D',
                'explanation' => 'All these are components or types of flexible pavement layers: Water Bound Macadam, stabilized soil bases, and bitumen-bound aggregate layers.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Water bound macadam surface', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Stabilized soil base constructed of lime cement or tar', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Bitumen-bound stone layer of varying aggregates', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'All the above', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Design of flexible pavements is based on:',
                'answer' => 'C',
                'explanation' => 'Modern flexible pavement design methodology combines theoretical stress-strain analysis (elastic multilayer theory) with empirical laboratory and field correlations (e.g. AASHTO method).',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Mathematical analysis', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Empirical formula', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'A compromise of pure theory and pure empirical formula', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'None of these', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The binder normally used in flexible pavement construction is:',
                'answer' => 'C',
                'explanation' => 'Bitumen is the viscoelastic hydrocarbon binder used to coat and bind mineral aggregates in flexible pavement courses.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Cement', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Lime', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Bitumen', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A purely residential zone has:',
                'answer' => 'C',
                'explanation' => 'A residential zone produces trips (residents departing for work, education, shopping) and attracts trips (residents returning home, visitors, deliveries).',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'No attraction trips', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'No production trips', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Both attraction and production trips', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'None', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'From the data collected of vehicle categories and axle loads, what is the total ESALs of the vehicles assuming one vehicle in each category?',
                'answer' => 'C',
                'explanation' => 'Using standard fourth-power axle load equivalency factors for the steering, drive, and trailing axles of each vehicle category, the total ESALs sum to approximately 4.42.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '5.62', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '7.22', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '4.42', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => '6.18', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A soil sample test for CBR gave: Penetration 2.54mm → Load 0.69 MPa; Penetration 5.08mm → Load 1.13 MPa. If standard loads at 2.54mm and 5.08mm are 6.9 MPa and 13 MPa respectively, what is the CBR value of the soil sample?',
                'answer' => 'C',
                'explanation' => 'CBR at 2.54mm = (0.69/6.9) × 100 = 10%. CBR at 5.08mm = (1.13/13) × 100 = 8.69%. The design CBR is taken as the 2.54mm value when it exceeds the 5.08mm value, giving 10%.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '8%', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '11%', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '10%', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => '12%', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following is a destructive test for materials?',
                'answer' => 'D',
                'explanation' => 'Concrete cube compressive tests and rebar tensile tests are fundamentally destructive. In context, sampling for unit weight testing also typically damages or destroys the structural specimen.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Concrete cube compressive test', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Tensile strength test of rebar', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Unit weight measurement of concrete', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'All of the above', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Which of the following cannot be shown on a site plan drawing?',
                'answer' => 'D',
                'explanation' => 'All of these can be shown on a comprehensive site plan: survey beacons and control points, site orientation (north arrow), and existing/proposed utility networks. Therefore, none is excluded.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Survey beacon', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Site orientation', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Utilities', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'None', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Which one of the following is part of a stair?',
                'answer' => 'D',
                'explanation' => 'A stringer (inclined structural side beam), landing (horizontal intermediate platform), and baluster (vertical railing support) are all standard components of a stair.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Stringer', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Landing', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Baluster', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'All of the above', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'The practice of planning, designing, constructing, and operating buildings is a collective effort. Which one of the following is not a responsibility of a consultant?',
                'answer' => 'D',
                'explanation' => 'Post-occupancy repair, operations, and facility maintenance are typically the responsibility of the owner, facility manager, or building contractor under warranty, not the design consultant.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Issue provisional and final acceptance certification', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Prepare contract documents', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Resolve contractual disputes', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Provide post occupancy repair & maintenance if required', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Which one of the followings is not the advantage of quantity surveying?',
                'answer' => 'C',
                'explanation' => 'Quantity surveying deals with measurement, valuation, cost control, and tendering. Establishing quality testing and material acceptance procedures is a quality control/engineering supervision function.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Certification of contractor payments', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Handling variations works at project site', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'As procedures for testing and acceptance of construction works', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Assist in the accurate preparation of tenders', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The advantage of prefabricated building structural systems as compared to cast in-situ type is:',
                'answer' => 'D',
                'explanation' => 'Prefabrication minimizes on-site formwork requirements and speeds up construction schedules (time efficiency). Heavy transport is a challenge, not an advantage.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'It requires less formwork', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'More time efficient', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Very heavy to transport', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'a and b', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Which of the following cannot be a reason for formwork failure in building construction sites?',
                'answer' => 'D',
                'explanation' => 'All of these are well-documented causes of formwork failure: improper shoring/bracing, rapid or uncontrolled concrete dumping, and human negligence.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Improper or inadequate shoring', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Lack of control of placement of concrete', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Negligence of workers or supervisors', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'None', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'The process each manager follows during the life cycle of a project is known as:',
                'answer' => 'C',
                'explanation' => 'The Project Management life cycle comprises standard phases (initiation, planning, execution, monitoring/controlling, and closing) that guide project delivery.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Project management', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Manager life cycle', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Project Management life cycle', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'All of the mentioned', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A document prepared for the customer during project initiation and planning that describes what the project will deliver and outlines generally at a high level all work required to complete the project is the:',
                'answer' => 'B',
                'explanation' => 'A Statement of Work (SOW) describes project deliverables, objectives, and high-level requirements required to complete the project.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Information Systems Plan', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Statement of Work', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Mission Statement', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Baseline Project Plan', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'In which type of contract does the contractor offer to do the whole work as shown in drawings and described by specifications, for a total stipulated sum of money?',
                'answer' => 'B',
                'explanation' => 'In a lump-sum (fixed-price) contract, the contractor agrees to complete all work depicted in the design drawings and specifications for a single fixed total price.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Unit-price contract', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Lump-sum (fixed-price) contract', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Cost-plus percentage contract', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Item-rate contract', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'What is the first step in construction planning?',
                'answer' => 'A',
                'explanation' => 'The essential first step in construction planning is establishing project objectives and scope, which sets the foundation for budgeting, scheduling, and procurement.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Establish the objectives and scope.', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Determine the budget.', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Select the team organizational model.', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Inspect the deliverables', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following test methods is not appropriate for testing workability of concrete?',
                'answer' => 'B',
                'explanation' => 'The soundness test evaluates the volume stability and unburned lime/magnesia expansion of hydraulic cement, not the workability of fresh concrete.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Slump test', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Soundness test', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Compaction factor test', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Vebe time test', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'When a consultant prepares specifications and construction drawings that contain a misrepresentation the consultant may be found:',
                'answer' => 'A',
                'explanation' => 'Under professional indemnity principles, a design consultant who prepares negligent or defective documents with misrepresentations may be held liable for resulting cost overruns and losses.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Responsible for subsequent additional costs that might be forthcoming.', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Protected by indemnification clauses in the contract between the owner and the contractor.', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Protected by indemnification clauses in the contract between the owner and the consultant.', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Responsible for providing subsequent site instructions to the owner.', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Construction cost estimation is the process of determining probable cost of a project made before commencement. The estimator should consider factors including:',
                'answer' => 'D',
                'explanation' => 'Accurate cost estimation requires evaluating subsurface geotechnical conditions, the tendering/bid evaluation method, and project site location and logistics.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Nature of subsurface condition', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'The method of bid evaluation', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Location of the project site', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'All of the above', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'In this type of dispute resolution mechanism, a neutral third party which preferably has experience and knowledge about the issue gives specific suggestions and advises the disputing parties on how to reach an agreement:',
                'answer' => 'C',
                'explanation' => 'In conciliation, the neutral third party actively formulates proposals and advises the parties on settlement terms. Mediation is non-prescriptive, and arbitration issues a binding award.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Mediation', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Adjudication', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Conciliation', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Arbitration', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'During which phase must project teams address important considerations for managing information (and often end up updating business processes through improved communications)?',
                'answer' => 'C',
                'explanation' => 'Information management systems, reporting hierarchies, and project communication plans are formally established during the planning phase.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Closing', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Execution', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Planning', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Monitoring and controlling', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'What is Quality Assurance?',
                'answer' => 'C',
                'explanation' => 'Quality Assurance (QA) is a planned, systematic set of activities implemented in a quality management system to ensure that quality requirements for a product or service will be fulfilled.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'It is the measurement of degree to which a product satisfies the need', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Process of identifying defects', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Any systematic process used to ensure quality in the process', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'It is a corrective tool', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The portion of a dam in contact with ground at the downstream side is:',
                'answer' => 'B',
                'explanation' => 'The toe of a dam is the portion at the downstream boundary where the dam embankment or wall meets the natural ground surface.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Crest', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Toe', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Heel', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Foot', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => '____ is the arrangement made near top of dam for passage of excess water from the reservoir.',
                'answer' => 'B',
                'explanation' => 'A spillway is a hydraulic conduit or weir structure provided near the top of a dam to safely discharge surplus floodwater from the reservoir.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Sluiceway', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Spillway', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Gallery', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Abutment', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The storage of water below the bottom of the lowest sluiceway in a reservoir is:',
                'answer' => 'A',
                'explanation' => 'Dead storage is the permanent pool volume below the sill level of the lowest outlet/sluiceway that cannot be withdrawn under gravity.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Dead storage', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Surcharge storage', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Live storage', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Useful storage', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'If the area of drainage basin is doubled, other factors remaining the same, the peak discharge according to the Rational Method will be approximately:',
                'answer' => 'A',
                'explanation' => 'According to the Rational Method, Q = C × i × A. If basin area A is doubled with C and i remaining constant, peak discharge Q doubles.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '2 times the original discharge', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Half of original discharge', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'The same as the original discharge', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '1.5 times the original discharge', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Seepage endangers the stability of an earth dam built on pervious foundation primarily because of:',
                'answer' => 'A',
                'explanation' => 'Excessive seepage through pervious foundations can induce piping (internal backward erosion of soil particles) and undermining, causing catastrophic foundation failure.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Piping and undermining', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Excessive tensile stress at crest', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Thermal expansion of embankment', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Chemical degradation of fill', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'When the reservoir is full, the maximum compressive stress in a gravity dam is produced:',
                'answer' => 'B',
                'explanation' => 'Under reservoir-full conditions, horizontal hydrostatic thrust combines with self-weight to shift the resultant force towards the downstream face, producing maximum compressive stress at the toe.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'At the heel', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'At the toe', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Within the middle third of the base', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'At the center of the base', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A hydrograph is a plot of:',
                'answer' => 'C',
                'explanation' => 'A hydrograph is a graphical representation of streamflow discharge (rate of runoff) versus time at a given cross-section of a channel.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Rainfall intensity against time', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Cumulative rainfall against time', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Discharge against time', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Cumulative runoff against time', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'What are the principles governing the conceptual design of earthquake-resistant buildings?',
                'answer' => 'D',
                'explanation' => 'Key principles include structural simplicity, regularity, symmetry, redundancy, energy dissipation capacity (ductility), and bi-directional lateral resistance and stiffness.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Structural Simplicity, uniformity, symmetry and redundancy', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Energy dissipation capacity', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'bi-directional resistance and stiffness', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'All of the above', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Which one is true about concrete cover?',
                'answer' => 'A',
                'explanation' => 'Concrete cover enhances structural durability by shielding embedded reinforcement from carbonation, chlorides, moisture, chemical attack, and fire while ensuring adequate bond development.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'It will enhance the durability of the structure.', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Do not contribute to the bond strength between concrete and steel', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'It is used to protect the rebar from fire, soil and chemical', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'all of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Concrete cover is provided in order to ensure the following except:',
                'answer' => 'C',
                'explanation' => 'Concrete cover provides safe bond transmission, corrosion defense, and fire protection. Flexural resistance is supplied by the reinforcement and cross-sectional depth, not cover alone.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Safe transmission of bond forces', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Protection of the steel against corrosion', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'To provide flexural resistance', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Adequate fire resistance', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which one is NOT TRUE for the dynamic load allowance?',
                'answer' => 'D',
                'explanation' => 'All statements are true: dynamic load allowance accounts for vehicle wheel impacts, wheel assembly hammering effects, and whole-structure vibrational response. Thus, none is false.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'It is an increment to be applied to the static wheel load to account for wheel load impact from moving vehicles.', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Hammering effect is the dynamic response of the wheel assembly', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Dynamic response of the bridge as a whole', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'None', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Which one of the following is Not TRUE in locating a bridge crossing?',
                'answer' => 'C',
                'explanation' => 'Bridge crossings require firm, stable, unerodable high banks rather than vulnerable or erodible banks (the phrase "unreadable" in the exam is an error for erodible).',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'The channel in the reach should be well defined', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'The crossing site should be as narrow as possible', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'The crossing site should have firm high banks, which are fairly unreadable.', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which one is correct about bridge Piers?',
                'answer' => 'D',
                'explanation' => 'Bridge piers must transfer superstructure reactions safely to the foundation, provide required waterway opening and navigation clearance, and take maximum advantage of subsoil conditions.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'It should effectively transfer loads from Superstructure to the foundation without failure.', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Piers should be located in such a manner that they can provide the required lineal waterway and navigational clearance.', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Piers should also be located to make the best use of the foundation conditions available.', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'All of the above', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Criteria for bridge selection include:',
                'answer' => 'D',
                'explanation' => 'Bridge type selection depends on site geometric and geotechnical conditions, functional navigational/traffic requirements, and overall construction and maintenance economy.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Geometric Condition of the Site', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Functional Requirements', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Economy', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'All of the above', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Given two reinforced concrete sections A and B with identical dimensions, concrete, and steel grade: if steel is provided only in the tension zone and Section A has a larger steel area than Section B, then:',
                'answer' => 'B',
                'explanation' => 'Section A with higher tension steel area has greater moment resistance (stronger), but its neutral axis depth is larger, reducing curvature ductility at ultimate load (less ductile).',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'A is stronger and more ductile than B', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'A is stronger but less ductile than B', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'B is stronger and more ductile than A', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Both A and B have the same strength and ductility', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which one is true about reinforced concrete columns with identical cross sections A and B with different orientation if h is greater than b?',
                'answer' => 'A',
                'explanation' => 'Column A oriented with larger dimension h parallel to the bending plane provides higher moment of inertia (b·h³/12) and superior bending resistance compared to Column B.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Column A has more resistance than B', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Column B has less resistance than B', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'They have the same resistance', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'B has greater moment of inertia about y-axis than A.', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which one is true about the moment curvature of two different reinforced concrete sections A and B where A exhibits an extended post-yield plateau?',
                'answer' => 'D',
                'explanation' => 'Section A sustains larger post-yield curvature deformations before crushing, indicating higher curvature ductility compared to Section B.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Both sections have the same ductility but different strength', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'They have the same strength but different ductility', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'A is stronger than B', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'A is more ductile than B', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Which one is true about the strain profile diagram of a reinforced concrete rectangular cross section of steel grade S-400 where concrete strain = 3.5×10⁻³ and steel strain = 1.74×10⁻³?',
                'answer' => 'B',
                'explanation' => 'For S-400 steel, the yield strain is 400 / 200,000 = 2.0×10⁻³. Because the actual steel strain (1.74×10⁻³) is less than the yield strain at concrete ultimate strain, the section is compression-controlled (over-reinforced).',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'It is tension section', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Compression section', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Balanced section', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'All', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'How can you make sure that the designed reinforced concrete section is a ductile section?',
                'answer' => 'D',
                'explanation' => 'Ductility is ensured through appropriate concrete grade, limiting the amount of tension reinforcement (under-reinforced design), and rigorous detailing with confinement ties.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Using concrete grade', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Amount of reinforcement', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Detailing', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'All of the above', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Which one is true about a doubly reinforced section?',
                'answer' => 'B',
                'explanation' => 'Providing compression reinforcement in a doubly reinforced section reduces compressive stress in the concrete, decreases neutral axis depth, and significantly increases section ductility.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'A section provided with reinforcement bar only in tension zone', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'It increases the ductility of the section', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'It does not have any relation with the ductility of the section', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Where does the first plastic hinge form in a propped cantilever reinforced concrete beam with symmetric reinforcement both at support and span subjected to a uniform distributed load until failure?',
                'answer' => 'C',
                'explanation' => 'Under uniform load, the elastic negative bending moment at the fixed support (wL²/8) is larger than the maximum positive span moment (9wL²/128). With symmetric capacity, yielding and first plastic hinge formation occur at the fixed support.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'At mid span', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'At pin end support', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'At fixed support', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'No plastic hinge form at any point', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The minimum area of reinforcement for DCM (Ductility Class Medium) design of a column section should not be less than:',
                'answer' => 'A',
                'explanation' => 'For seismic DCM design under Eurocode 8 standards, the minimum longitudinal column reinforcement ratio is 1% of the gross cross-sectional area.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '1%', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => '3%', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '1.5%', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '4%', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The thickened part of a flat slab over its supporting column, technically known as:',
                'answer' => 'B',
                'explanation' => 'A drop panel is the thickened portion of a flat slab around the column support designed to increase punching shear resistance and negative moment capacity.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Capital', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Drop panel', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Column head', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'If the effective length of a reinforced concrete square column of 400mm is 5.5m, its slenderness ratio is:',
                'answer' => 'C',
                'explanation' => 'Radius of gyration r = 400 / √12 = 115.47 mm. Slenderness ratio λ = Le / r = 5500 / 115.47 = 47.63.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '60', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '65.57', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '47.63', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => '45', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following is/are among the advantages of reinforced concrete structures?',
                'answer' => 'D',
                'explanation' => 'Reinforced concrete structures offer monolithic structural action, the ability to be cast into virtually any architectural geometry, and low operational maintenance costs.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Monolithic nature', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Molding in any desire shape', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Less maintenance cost', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'All the above', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'In a reinforced concrete section:',
                'answer' => 'C',
                'explanation' => 'Steel reinforcement can be placed in both tension and compression zones (e.g. doubly reinforced beams, columns, and walls).',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Steel bar is provided only at tension zone', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Steel bar is not provided in compression zone', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Steel bar can be placed both on tension and compression zone', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'None of these', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The amount of secondary reinforcement in a one way slab is:',
                'answer' => 'D',
                'explanation' => 'Secondary (shrinkage and temperature) reinforcement is specified based on the gross concrete area (e.g., 0.15% to 0.20% of Ac), not as a simple percentage of the main tensile reinforcement.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'The same amount to that of the main reinforcement', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '10% of the main reinforcement', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Greater or equal to 20% of the main reinforcement', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'None', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'In reinforced concrete beam supported slabs:',
                'answer' => 'D',
                'explanation' => 'In one-way slabs, over 90% of the load transfers in the shorter direction. Two-way slabs deflect with two-way curvature resembling a bowl shape. Thus, a and c are both correct.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'In one way slab, more than 90% of the load is transfer in shorter direction', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'The deflection of one way slab takes bowel like shape', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'The deflection of two-way slab takes bowel shape', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'a and c', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'For the determination of the action effects in the design of building structures, linear analysis may be carried out by assuming:',
                'answer' => 'D',
                'explanation' => 'Linear elastic analysis standardly assumes equivalent cracked sections with reduced flexural stiffness, linear stress-strain relationships, and mean secant modulus of elasticity.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Equivalent cracked sections with reduced stiffness', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'linear stress-strain relationships', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'mean value of the modulus of Elasticity', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'All of the above', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Which one is incorrect in plastic analysis for beams, frames and slabs?',
                'answer' => 'D',
                'explanation' => 'All statements represent sound principles in plastic design: checking column capacities against plastic hinge moments, including transmitted plastic moments in punching shear, and addressing non-uniform layout and corner lift-off in slab plastic analysis. None of the above is incorrect.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Columns should be checked for the maximum plastic moments which can be transmitted by connecting members.', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'For connections to flat slabs this moment should be included in the punching shear calculation.', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'When plastic analysis of slabs is carried out account should be taken of any nonuniform reinforcement, corner tie down forces, and torsion at free edges.', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'None of the above', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Which one of the following is correct about structural steel?',
                'answer' => 'A',
                'explanation' => 'Steel is a homogeneous, isotropic, and elastic material up to its yield point. It is ductile (not brittle) and loses strength at elevated fire temperatures.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Homogenous and elastic material', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Brittle material', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Has good resistance to fire', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Less maintenance cost', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'For a trial section of the same area, which steel cross section is stiffer in major axis bending?',
                'answer' => 'C',
                'explanation' => 'For equal cross-sectional area, an I-section (wide flange) distributes material farthest from the neutral axis into flanges, providing the highest second moment of area (I) and stiffness.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'T-section', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Channel section', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'I-section', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Angle or L-section', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following is not correct about design of steel structures?',
                'answer' => 'B',
                'explanation' => 'Buckling (flexural, torsional, and local) is the primary governing failure mode for steel compression members and must always be considered in design.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Theoretically, tension member is the most efficient structural element', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Buckling can not be considered for compression members', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'I-section can be used for design of compression members', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'In the design of steel structures, why are connections required?',
                'answer' => 'D',
                'explanation' => 'Connections are needed to accommodate changes in member orientation, assemble built-up compound shapes, and join chords and web members at truss joints.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'They are used if a change in direction occurs', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'To form built-up members', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'To connect members together in trusses and lattice girder', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'All of the above', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Which case is to be considered to discount the possibility of lateral torsional buckling in steel beams?',
                'answer' => 'D',
                'explanation' => 'Lateral torsional buckling does not occur when bending is about the minor axis or when the compression flange is continuously braced against lateral displacement; it can also be discounted when lateral slenderness is below critical code limits.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Bending takes place only about the minor axis', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'If the member is restrained throughout its length by adequate bracing', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'The lateral slenderness parameter is above the limit (= 0.4)', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'All of the above', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Which one is true regarding the strain compatibility analysis of an S-400 reinforced concrete rectangular cross section with concrete strain 3.5×10⁻³ and steel strain 1.74×10⁻³?',
                'answer' => 'B',
                'explanation' => 'Because the steel strain at ultimate limit state (1.74×10⁻³) remains below its yield strain (2.0×10⁻³), failure is governed by concrete crushing before steel yielding, characterizing a compression-controlled section.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'It is tension section', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Compression section', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Balanced section', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'All', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'How can a structural engineer ensure that a designed reinforced concrete member demonstrates adequate ductile behavior under extreme seismic loads?',
                'answer' => 'D',
                'explanation' => 'Ensuring ductile response involves using compatible concrete compressive strength grades, limiting longitudinal tension steel ratios to avoid brittle compression failures, and providing ductile transverse confinement detailing.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Using concrete grade', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Amount of reinforcement', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Detailing', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'All of the above', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'What is the primary effect of incorporating compression reinforcement into a reinforced concrete beam (doubly reinforced section)?',
                'answer' => 'B',
                'explanation' => 'Compression reinforcement reduces the depth of the compressive zone, increases the curvature capability before concrete strains reach limit states, and substantially enhances the section\'s overall ductility.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'A section provided with reinforcement bar only in tension zone', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'It increases the ductility of the section', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'It does not have any relation with the ductility of the section', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Under collapse load conditions, where is the initial plastic hinge expected to form in a propped cantilever beam with equal symmetric top and bottom steel capacity subjected to uniform loading?',
                'answer' => 'C',
                'explanation' => 'Because the elastic negative bending moment at the clamped end (wL²/8 = 0.125wL²) exceeds the positive span moment (0.070wL²), the fixed support section reaches yield first and forms the initial plastic hinge.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'At mid span', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'At pin end support', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'At fixed support', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'No plastic hinge form at any point', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'In ductile earthquake design for Ductility Class Medium (DCM) frames, the minimum longitudinal steel percentage in columns must not fall below:',
                'answer' => 'A',
                'explanation' => 'Seismic codes stipulate a minimum longitudinal reinforcement ratio of 1% (As / Ac ≥ 0.01) for primary seismic columns in DCM design.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '1%', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => '3%', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '1.5%', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '4%', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'In flat slab structural systems, the local increased slab thickness provided directly over the column head is designated as:',
                'answer' => 'B',
                'explanation' => 'A drop panel is the technical designation for the localized thickened zone of a flat plate/slab surrounding a supporting column to resist high negative moments and punching shear stresses.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Capital', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Drop panel', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Column head', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A reinforced concrete column of square section (400 mm × 400 mm) has an effective bucking length of 5.5 m. Its slenderness ratio (λ = Le / r) equals:',
                'answer' => 'C',
                'explanation' => 'For a square cross section, radius of gyration r = h / √12 = 400 / 3.4641 = 115.47 mm. Slenderness ratio = 5500 mm / 115.47 mm = 47.63.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '60', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '65.57', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '47.63', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => '45', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following attributes are recognized advantages of reinforced concrete construction?',
                'answer' => 'D',
                'explanation' => 'Monolithic rigidity, unlimited architectural plasticity when fluid, high durability, and minimal life-cycle maintenance costs are key advantages of reinforced concrete.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Monolithic nature', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Molding in any desire shape', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Less maintenance cost', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'All the above', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Which statement correctly describes steel rebar placement in reinforced concrete structural members?',
                'answer' => 'C',
                'explanation' => 'Steel rebar can be placed in both tension and compression zones to provide moment capacity, limit creep deflections, and increase ductility.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Steel bar is provided only at tension zone', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Steel bar is not provided in compression zone', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Steel bar can be placed both on tension and compression zone', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'None of these', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'In a one-way solid reinforced concrete slab, how is secondary (distribution) reinforcement defined?',
                'answer' => 'D',
                'explanation' => 'Secondary reinforcement is determined from minimum steel ratio requirements for temperature and shrinkage control based on gross concrete area (e.g., 0.15% to 0.2% of b·h), not as a simple fraction of main steel.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'The same amount to that of the main reinforcement', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '10% of the main reinforcement', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Greater or equal to 20% of the main reinforcement', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'None', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Which statements correctly characterize load transfer and deformation behavior in beam-supported concrete slabs?',
                'answer' => 'D',
                'explanation' => 'In one-way slabs, over 90% of the load transfers across the short direction with cylindrical deflection curvature. Two-way slabs carry loads in both orthogonal directions and deform in a bowl-shaped profile. Both a and c are correct.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'In one way slab, more than 90% of the load is transfer in shorter direction', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'The deflection of one way slab takes bowel like shape', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'The deflection of two-way slab takes bowel shape', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'a and c', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Linear elastic analysis for building action effects typically incorporates which of the following analytical assumptions?',
                'answer' => 'D',
                'explanation' => 'Linear analysis typically incorporates equivalent cracked section moment of inertia, linear material stress-strain behavior, and mean concrete elasticity modulus.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Equivalent cracked sections with reduced stiffness', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'linear stress-strain relationships', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'mean value of the modulus of Elasticity', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'All of the above', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Which of the following is an INCORRECT assertion regarding plastic analysis in structural concrete frameworks?',
                'answer' => 'D',
                'explanation' => 'All listed considerations (column capacity matching framing plastic moments, accounting for plastic moments in slab punching shear, and managing corner tie-down forces in yield-line analysis) are correct. Therefore, none of the above is incorrect.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Columns should be checked for the maximum plastic moments which can be transmitted by connecting members.', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'For connections to flat slabs this moment should be included in the punching shear calculation.', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'When plastic analysis of slabs is carried out account should be taken of any nonuniform reinforcement, corner tie down forces, and torsion at free edges.', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'None of the above', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Which material property is accurately attributed to structural steel?',
                'answer' => 'A',
                'explanation' => 'Structural steel is an isotropic, homogeneous material exhibiting linear elastic response prior to yielding, with high ductility and susceptibility to elevated temperatures.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Homogenous and elastic material', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Brittle material', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Has good resistance to fire', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Less maintenance cost', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Among trial steel sections having the same total cross-sectional area, which profile provides the maximum major-axis flexural stiffness?',
                'answer' => 'C',
                'explanation' => 'An I-section (wide flange) maximizes the moment of inertia by concentrating cross-sectional area in outer flanges at the greatest distance from the centroidal axis.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'T-section', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Channel section', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'I-section', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Angle or L-section', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following statements is NOT correct concerning steel structure design?',
                'answer' => 'B',
                'explanation' => 'Buckling (global flexural, lateral-torsional, and local plate buckling) is a primary consideration in compression member design and cannot be ignored.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Theoretically, tension member is the most efficient structural element', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Buckling can not be considered for compression members', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'I-section can be used for design of compression members', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'In structural steel engineering, for what primary purposes are connections designed?',
                'answer' => 'D',
                'explanation' => 'Steel connections facilitate changes in structural alignment, combine rolled profiles into built-up members, and interconnect truss chords and web bracing elements.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'They are used if a change in direction occurs', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'To form built-up members', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'To connect members together in trusses and lattice girder', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'All of the above', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'In which of the following circumstances can lateral-torsional buckling (LTB) in a steel flexural member be safely discounted?',
                'answer' => 'D',
                'explanation' => 'Lateral torsional buckling cannot occur when a beam bends about its weak axis or when continuous bracing restrains the compression flange; design standards also permit discounting LTB when slenderness is within codified non-susceptible limits.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Bending takes place only about the minor axis', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'If the member is restrained throughout its length by adequate bracing', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'The lateral slenderness parameter is above the limit (= 0.4)', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'All of the above', 'is_correct' => 1],
                ],
            ],
        ];

        foreach ($questions as $questionData) {
            $questionId = DB::table('questions')->insertGetId([
                'question_text' => $questionData['question_text'],
                'answer' => $questionData['answer'],
                'explanation' => $questionData['explanation'],
                'bloom_level' => $questionData['bloom_level'],
                'question_type' => 'mcq',
                'created_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            foreach ($questionData['options'] as $option) {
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
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $this->command->info('AAiT Civil Engineering Model Exam seeded successfully with ' . count($questions) . ' questions.');
    }
}
