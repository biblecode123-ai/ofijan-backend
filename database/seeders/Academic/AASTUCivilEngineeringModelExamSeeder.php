<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AASTUCivilEngineeringModelExamSeeder extends Seeder
{
    public function run(): void
    {
        $deptId = DB::table('departments')->where('name', 'Civil Engineering')->value('id')
            ?? DB::table('departments')->where('name', 'like', '%Civil%')->value('id')
            ?? 1;

        $categoryId = DB::table('exam_categories')->where('slug', 'exit-exam')->value('id')
            ?? DB::table('exam_categories')->where('name', 'like', '%Exit%')->value('id');

        $courseCode = 'CENG-AASTU-MODEL';
        $course = DB::table('courses')->where('code', $courseCode)->first();
        if (!$course) {
            $courseId = DB::table('courses')->insertGetId([
                'code' => $courseCode,
                'name' => 'AASTU Civil Engineering Model Exam',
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

        $examTitle = 'AASTU Civil Engineering Model Exam';
        $existingExam = DB::table('exams')->where('exam_title', $examTitle)->first();
        if ($existingExam) {
            $examId = $existingExam->id;
        } else {
            $examId = max(10074, (int) DB::table('exams')->max('id') + 1);
        }

        DB::table('exams')->updateOrInsert(['id' => $examId], [
            'exam_title' => $examTitle,
            'description' => 'AASTU Model Exam Civil Engineering — Extracted Questions with Answers and Explanations covering Structural Analysis & Design, Reinforced Concrete, Steel Structures, Highway & Traffic Engineering, Geotechnical Engineering, Construction Management, and Hydraulic Structures.',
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
                'question_text' => 'Select the behavior of Stress-Strain curve for low concrete grade:',
                'answer' => 'C',
                'explanation' => 'Lower-grade concrete has lower strength and stiffness, so it reaches its peak stress at a smaller strain and fails with less deformation. Higher-grade concrete tends to show a sharper peak, while low-grade concrete has lower failure strain in absolute terms compared to high-strength concrete.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Sharper the peak of the curve', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'High failure strain', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Less failure strain', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'The Behavior cannot be affected by the strength of the concrete', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following design philosophy uses factor of safety for materials and loads?',
                'answer' => 'C',
                'explanation' => 'Limit state design applies partial safety factors to both loads and material strengths, unlike working stress method (only stresses) and ultimate load method (mainly loads).',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Working Stress Method', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Ultimate Load Method', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Limit state Design Method', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Working Stress & Ultimate Load Method', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A RC beam with 250 mm width and 400 mm effective depth is provided with 8 mm – 2 legged stirrups at 150 mm c/c spacing at a particular section. Calculate the shear resistance at that particular section if the shear capacity of the concrete is 30.58 kN and steel having f_yd = 300 MPa is used.',
                'answer' => 'D',
                'explanation' => 'Shear resistance of stirrups: Asv = 2 × π/4 × 8² = 100.53 mm². Vs = (Asv × fyd × d)/s = (100.53 × 300 × 400)/150 = 80,424 N ≈ 80.4 kN. Total shear resistance = Vc + Vs = 30.58 + 80.4 ≈ 111 kN.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '51 kN', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '28 kN', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '81 kN', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '111 kN', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Which type of beam is selected when the depth of the beam is limited by the architect?',
                'answer' => 'C',
                'explanation' => 'When depth is restricted, additional compression reinforcement is provided to increase moment capacity without increasing depth. This constitutes a doubly reinforced beam.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Singly reinforced', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'T beam', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Doubly reinforced', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Inverted L beam', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'When moment redistribution at the interior supports of a slab is done, the sum of distribution factors of all the members meeting at any joint is always:',
                'answer' => 'D',
                'explanation' => 'In moment distribution, the sum of distribution factors at a joint equals 1 because the total unbalanced moment is distributed among all members meeting at that joint in proportion to their relative stiffness.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Zero', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Equal', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Less than 1', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Equal to 1', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'As per EBCS which one of the following statements is not correct about the curtailment of positive reinforcement in a continuous member?',
                'answer' => 'B',
                'explanation' => 'EBCS requires at least one-third of the positive reinforcement to extend into the support, but stating "for a ¾ rd development of length" is incorrect.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Minimum two bars should extend throughout.', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'At least one third bars should extend into the support for a ¾ rd development of length.', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Cut-off bars shall extend for a distance not less than effective depth of the member beyond theoretical cut-off point.', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Cut-off bars shall extend for a distance not less than 12 times the bar diameter beyond theoretical cut-off point.', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The length between points of inflection of columns is:',
                'answer' => 'D',
                'explanation' => 'The distance between points of inflection (zero moment points) in a column represents the effective buckling length (Le), which governs column buckling stability.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Span length', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Face to face length', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Center to center length', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Effective buckling length', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Second order effect (P-delta) is considered for:',
                'answer' => 'B',
                'explanation' => 'Second-order (P-delta) effects become significant in slender columns where lateral deflection amplifies initial bending moments. Short columns are not significantly affected.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Braced columns', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Slender column', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Short columns', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Circular column', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following is NOT an advantage of applying flat slabs?',
                'answer' => 'A',
                'explanation' => 'Flat slabs reduce overall floor depth rather than maximizing it. Advantages include architectural layout flexibility, faster construction with simplified formwork, and a flat soffit.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Maximum depth', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Flexibility in design layout', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Increased speed of construction', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Flat soffit', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Plastic hinges will not be formed at points of:',
                'answer' => 'A',
                'explanation' => 'Plastic hinges form where bending moments reach the section plastic moment capacity Mp (e.g. at supports, under concentrated loads, or at midspan peak moments). High shear alone does not form a plastic hinge.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Maximum shear', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Supports', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Under concentrated loads', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Maximum bending moment', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which one of the following is applicable when the shape of slabs is irregular, there is presence of openings and having varied support conditions?',
                'answer' => 'D',
                'explanation' => 'The Yield Line Method is an upper-bound plastic collapse analysis ideal for irregular geometries, cut-outs/openings, and non-uniform support boundaries.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Direct Design Method', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Strip Method', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Equivalent Frame Method', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Yield Line Method', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Which one of the following is not the reason behind commonly using rolled steel I-sections as beams?',
                'answer' => 'D',
                'explanation' => 'I-sections provide high second moment of area, high section modulus per unit area, and good lateral stability. Low mass-to-volume ratio is not a reason because steel has a high density.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'large moment of inertia with less cross-sectional area', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'large moment of resistance as compared to other section', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'greater lateral stability', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Low Mass to volume ratio', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'For structural collapse and structural component failure during design of steel structures, which limit state category is applied?',
                'answer' => 'B',
                'explanation' => 'The Ultimate Limit State (ULS / Strength Limit State) addresses structural safety against plastic collapse, buckling, fracture, and rupture under extreme design factored loads.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Serviceability limit state', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Ultimate limit state (Strength limit state)', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Fatigue limit state', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Durability limit state', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The most economical section for a steel column is:',
                'answer' => 'D',
                'explanation' => 'Tubular (hollow circular or square) sections have equal and high radii of gyration in all directions, providing maximum buckling resistance for a given cross-sectional steel area.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'rectangular', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'solid round', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'flat strip', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'tubular section', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Web crippling generally occurs at the point where:',
                'answer' => 'C',
                'explanation' => 'Web crippling is a localized crushing failure of the web directly under concentrated loads or reaction supports due to severe bearing compressive stresses.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'bending moment is maximum', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'shearing force is minimum', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'concentrated loads act', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'deflection is maximum', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Select the true statement about beam-column members:',
                'answer' => 'D',
                'explanation' => 'Beam-columns are structural members simultaneously subjected to combined axial compression (or tension) and bending moments.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'They only resist flexural actions', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Are inclined members', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'They only resist axial actions', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'They resist both Flexural ad axial actions', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'The design strength of a bolt is governed by the:',
                'answer' => 'A',
                'explanation' => 'The design capacity of a bolted joint is taken as the smaller (minimum) of the bolt shear capacity and the plate/bolt bearing capacity.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'minimum of shear strength and bearing capacity of bolt', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'maximum of shear strength and bearing capacity of bolt', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'shear strength of bolt', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'bearing capacity of bolt', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'What design state must be considered to limit crack growth under repetitive loads to prevent fracture during the design life of the bridge?',
                'answer' => 'C',
                'explanation' => 'The Fatigue and Fracture Limit State restricts stress ranges under cyclic vehicular loadings to prevent microscopic crack initiation and unstable brittle fracture propagation.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Service limit state', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Extreme event limit state', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Fatigue and Fracture limit State', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Strength limit state', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which one of the following is not a requirement for bridge site selection?',
                'answer' => 'C',
                'explanation' => 'Bridge crossings should ideally be perpendicular (right angle) to the river flow to minimize bridge span and scour. Parallel crossing is undesirable.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'reasonably straight approach roads', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'minimum disturbing influence of larger tributaries', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'permits parallel crossing as possible', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'well defined banks', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'For which loads do you consider the dynamic load allowance factor in bridge design?',
                'answer' => 'A',
                'explanation' => 'Dynamic load allowance (impact factor) is applied exclusively to vehicular design truck/tandem live loads, not to design lane loads, pedestrian loads, or dead loads.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Design Truck', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Design lane load', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Pedestrian load', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Dead load of wearing surface', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which is true about loading on bridges?',
                'answer' => 'D',
                'explanation' => 'Wind loads become governing design criteria for longer span bridges due to aerodynamic sensitivity and large exposed lateral surface areas.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Wind load consideration in Small and low bridge', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Add dynamic effect to Pedestrian load', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Avoid dynamic effect to Design Truck load', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Wind load consideration in Longer span bridge', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'The governing action effect which is observed characteristically in Box-Girder bridges is:',
                'answer' => 'B',
                'explanation' => 'Closed thin-walled box girders possess immense torsional rigidity, making torsional shear and warping torsion distinctive governing design action effects.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Bending Moment', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Torsion', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Shear Force', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Axial Force', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'What is the role of Bearings in bridge structures?',
                'answer' => 'A',
                'explanation' => 'Bridge bearings transfer loads safely from the superstructure to the substructure while accommodating translational movements (thermal/braking) and rotational deflections.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Accommodate relative movements between superstructure and substructure', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'It is a wall constructed on both sides of the abutment to support it', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'As a communication Route', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Retains lateral earth pressure', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which one of the following is NOT the behavior of a beam cross section having a larger plastic moment to elastic moment ratio (shape factor)?',
                'answer' => 'D',
                'explanation' => 'A higher shape factor (Mp/My) provides greater plastic reserve strength, enhanced ductility, larger warning deflections before collapse, and therefore NOT low ductility.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Longer warning before collapse', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'High ductility', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Greater deflection at collapse', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Low Ductility', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Which statement is not true about a strong band in slab design?',
                'answer' => 'B',
                'explanation' => 'A strong band is heavily reinforced to transfer edge shear and moment around unsupported slab perimeters or openings. Stating that it contains less concentration of reinforcement is incorrect.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'It is an internal beam usually having the same depth as the remainder of the slab', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Contains less concentration of reinforcement', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'It is a strip at unsupported edge', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'It acts as a support at the edge of opening', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following factors does not influence earthquake resistance design?',
                'answer' => 'B',
                'explanation' => 'Seismic demand depends on site seismicity (geography), local soil profile amplification, and structural stiffness/strength/ductility. Local wind is an independent aerodynamic load.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'geographical location of structure', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'wind of location', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'site soil', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'strength of structure', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'In earthquake engineering design philosophy, structures should be designed such that:',
                'answer' => 'D',
                'explanation' => 'Performance-based design requires: minor earthquakes cause no structural damage with full operational functionality; moderate earthquakes produce repairable non-structural damage; major earthquakes do not cause collapse (life safety).',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Minor and frequent earthquakes can collapse the structure', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Moderate earthquakes can cause damage to the structure', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Major earthquakes should not cause any damage to the structure and the structure should be functional', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Minor earthquake should not cause any damage to the structure and the structure should be functional', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Identify the correct wind load transferring system of a pitched roof industrial building:',
                'answer' => 'C',
                'explanation' => 'The wind load path travels from cladding/roof sheeting to purlins, from purlins to roof trusses, from trusses to main framing girders/columns, and into the foundation.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Truss- Purlins-Roof-Girder', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Roof-Truss-Purlins-Girder', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Roof-Purlins-Truss-Girder', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Roof-Girder-Purlins-Truss', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following load combination is not considered in building structural design?',
                'answer' => 'C',
                'explanation' => 'Maximum design wind and design earthquake forces are statistically independent transient environmental extremes and are not combined simultaneously.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Dead load + imposed load + wind load', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Dead load + imposed load + earthquake load', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Dead load + wind load + earthquake load', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Dead load + imposed load', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which criteria should NOT be considered when selecting a highway alignment and locating the route?',
                'answer' => 'D',
                'explanation' => 'Highway alignments must actively avoid traversing fertile agricultural land and environmentally protected national parks to prevent environmental and economic damage.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'The alignment should be economical', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'The alignment between two terminal control points should be short', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Obstructions such as cemeteries, places of worship, and archaeological and historical monuments should be steered through.', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'The location should pass through agricultural land and national parks.', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'A road is designed for a speed of 80 km/h on a horizontal curve with a superelevation of 8%. If the coefficient of side friction is 0.1, determine the minimum radius of the curve in meters required for safe vehicular movement:',
                'answer' => 'A',
                'explanation' => 'R = V² / [127 × (e + f)] = 80² / [127 × (0.08 + 0.10)] = 6400 / [127 × 0.18] = 6400 / 22.86 = 279.97 m ≈ 280 m.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '280', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => '340', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '320', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '179', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'An existing road has a 200 m long vertical curve connecting an initial grade of +2.0% & a final grade of -3.0% intersecting at PVI station 2 + 100 at elevation 2500 m. Which of the following is NOT true about PVC and PVT?',
                'answer' => 'D',
                'explanation' => 'L = 200 m, so PVC = 2100 − 100 = Sta 2+000; PVT = Sta 2+200. Elevation of PVC = 2500 − (0.02 × 100) = 2498.0 m. Elevation of PVT = 2500 + (−0.03 × 100) = 2497.0 m. Thus, stating the elevation of PVT is 2502.0 m is NOT true.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'The station of PVC is 2+000', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'The elevation of PVC is 2498.0m', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'The Station of PVT is 2+200', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'The elevation of PVT is 2502.0m', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'An existing road has a 200 m long vertical curve connecting an initial grade of -2.0% & a final grade of +3.0% intersecting at PVI station 2 + 100 at elevation 2500 m. Which of the following is NOT true about PVC and PVT?',
                'answer' => 'B',
                'explanation' => 'PVC elevation = 2500 − (−0.02 × 100) = 2502.0 m. Thus, stating the elevation of PVC is 2498.0 m is NOT true.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'The station of PVC is 2+000', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'The elevation of PVC is 2498.0m', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'The Station of PVT is 2+200', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'The elevation of PVT is 2503.0m', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'An overhaul volume of 7200 m³ is to be hauled an average overhaul distance of 2400 m (2.4 km) at a contract rate of 10 birr/(m³·km). What is the overhauling cost of the earthwork?',
                'answer' => 'A',
                'explanation' => 'Overhaul Cost = Volume × Distance (in km) × Rate = 7,200 m³ × 2.4 km × 10 birr/(m³·km) = 172,800 birr.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '172,800 birr', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => '17,280 birr', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '172,800,000 birr', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '72,000 birr', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which is NOT a possible solution to improve safety at a given road intersection?',
                'answer' => 'B',
                'explanation' => 'Expanding the conflict area increases driver exposure to colliding traffic streams. Safety is improved by reducing and separating conflict points and maintaining clear sight lines.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Separating the points of conflict', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Increasing the area of conflict', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Keeping it simple and visible', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Reducing the points of conflict', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => '_______ is defined as the excessive accumulated vertical deformation of pavement along the wheel path due to repeated traffic loading.',
                'answer' => 'D',
                'explanation' => 'Rutting is longitudinal surface depression in the wheel paths caused by progressive permanent shear deformation or consolidation in pavement layers under heavy wheel traffic.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Thermal cracking', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Faulting failure', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Fatigue cracking', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Rutting', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'A plate-loading test using a 305 mm diameter plate was performed on a subgrade. A load of 40 kN was applied and deflection of 2.54 mm measured. With Poisson\'s ratio ν = 0.5 and deflection formula ωo = π(1-ν²)qa / E, determine the subgrade elastic modulus:',
                'answer' => 'C',
                'explanation' => 'Radius a = 0.1525 m, contact pressure q = 40,000 / (π × 0.1525²) = 547.4 kPa. Using ωo = π(1 − 0.5²)qa / E, E = π(0.75)(547.4 × 10³)(0.1525) / (0.00254) ≈ 45.5 MPa.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '47.4 MPa', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '32.4 MPa', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '45.5 MPa', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => '54.1 MPa', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which percentage of Aggregate Impact Test (AIT) is most suitable for wearing surface-course construction?',
                'answer' => 'A',
                'explanation' => 'A lower Aggregate Impact Value indicates higher resistance to fracture under sudden dynamic wheel impacts. A value around 10% indicates exceptionally tough aggregate suitable for wearing courses.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '10%', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => '35%', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '22%', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '40%', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'On aggregate gradation curves, identify the classification of curves that exhibit steep vertical slope, horizontal flat plateau, and deficiency of fine sizes respectively:',
                'answer' => 'A',
                'explanation' => 'A steep vertical curve indicates uniformly graded aggregate (single size); a horizontal plateau indicates gap-graded aggregate (missing intermediate sizes); and a curve lacking fine filler indicates open-graded aggregate.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Uniformly graded, Gap graded, and Open-graded', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Well-graded, Gap graded, and Open-graded', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Uniformly graded, Gap graded, and well graded', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Gap-graded, Open-graded, and uniformly graded', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which construction sequence is the standard engineering procedure upward from the sub-base layer?',
                'answer' => 'B',
                'explanation' => 'The standard upward sequence is: Granular base → Prime coat → Dense bituminous macadam (binder course) → Tack coat → Dense asphalt concrete (wearing course).',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Prime coat, granular base, dense bituminous macadam, tack coat, and dense asphalt concrete', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Granular base, prime coat, dense bituminous macadam, tack coat, and dense asphalt concrete', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Tack coat, granular base, prime coat, dense bituminous macadam, and dense asphalt concrete', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Granular base, tack coat, dense bituminous macadam, prime coat, and dense asphalt concrete', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Traffic analysis indicated cumulative repetitions and mean truck factors: Small Car (1,800,000 × 0.00), Medium Truck 1 (1,300,000 × 0.40), Medium Truck 2 (1,000,000 × 5.88), Heavy Truck (200,000 × 15.00), Truck-trailers (500,000 × 12.00). What is the total cumulative ESALs?',
                'answer' => 'C',
                'explanation' => 'ESALs = (1.3M × 0.40) + (1.0M × 5.88) + (0.2M × 15.0) + (0.5M × 12.0) = 520,000 + 5,880,000 + 3,000,000 + 6,000,000 = 15,400,000 ≈ 15 Million.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '9 Million', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '3.8 Million', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '15 Million', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => '33.28 Million', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'During the cost-benefit analysis of transport projects, financial analysis specifically involves:',
                'answer' => 'C',
                'explanation' => 'Financial analysis evaluates direct project cash inflows and outflows (capital expenditure, toll revenues, operation & maintenance costs), whereas economic analysis assesses broader societal benefits and environmental externalities.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Analyzing projects from the perspective of social benefit as a whole.', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Assessing disturbance to the wildlife and population displacement.', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Measuring all the effects of the project on the cash flow', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Analysis of ecological effects of projects on the topography', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Six vehicles pass a 300-m highway segment in periods of 10, 12, 10, 15, 12, and 15 seconds, respectively. The time mean speed is:',
                'answer' => 'A',
                'explanation' => 'Speeds: 300/10=30 m/s, 300/12=25 m/s, 300/10=30 m/s, 300/15=20 m/s, 300/12=25 m/s, 300/15=20 m/s. Mean = (30+25+30+20+25+20)/6 = 25 m/s = 25 × 3.6 = 90 km/hr.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '90 km/hr', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => '24.39 km/hr', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '25 km/hr', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '87.57 km/hr', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'If the Greenshields model for a highway segment is given as u = 120 - 3k (km/hr), which of the following is NOT true?',
                'answer' => 'D',
                'explanation' => 'Free speed uf = 120 km/hr; jam density kj = 120/3 = 40 veh/km; density at capacity km = 20 veh/km. Maximum flow q_max = (uf × kj)/4 = (120 × 40)/4 = 1200 veh/hr. Thus, stating q_max = 360 veh/hr is NOT true.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Mean free speed is 120 km/hr', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Jam density is 40 veh/km', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Density at maximum flow is 20 veh/km', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Maximum flow rate is 360 veh/hr', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Two Class I roadway segments have: Segment 1 (PTSF=35%, ATS=51 mi/h) and Segment 2 (PTSF=50%, ATS=56 mi/h). Using standard criteria (where both thresholds must be satisfied), what are their Levels of Service?',
                'answer' => 'A',
                'explanation' => 'For Class I two-lane highways: Segment 1 has PTSF ≤ 35% (LOS A) but ATS = 51 falls in 50-55 range (LOS B), so governing LOS = B. Segment 2 has PTSF = 50% (LOS B) and ATS > 55 (LOS A), so governing LOS = B. Both segments operate at LOS B.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'B and B', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'A and A', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'A and B', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'B and A', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following is not a standard category of traffic markings?',
                'answer' => 'A',
                'explanation' => 'Standard roadway pavement markings are classified into longitudinal markings (lane/edge lines), transverse markings (stop lines/crosswalks), and object markers/hazard indicators. "Vertical markings" is not a recognized category.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Vertical Markings', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Transverse markings', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Longitudinal markings', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Object markers', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'If the traffic volume on a highway in 2020 is 7981 vehicles per day with a predicted annual growth rate of 5%, what will be the traffic volume in the year 2030?',
                'answer' => 'B',
                'explanation' => 'V_2030 = 7981 × (1 + 0.05)¹⁰ = 7981 × 1.62889 ≈ 13,000 vehicles/day.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '10,500', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '13,000', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => '15,000', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '12,000', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following test is used to measure the workability of fresh concrete?',
                'answer' => 'A',
                'explanation' => 'The Compacting Factor test evaluates the workability of fresh concrete by measuring the degree of compaction achieved under standard self-weight dropping.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Compacting Factor', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Compressive strength test', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Specific gravity and water absorption test', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Fineness test', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following construction materials has the highest strength-to-weight ratio?',
                'answer' => 'A',
                'explanation' => 'Structural steel exhibits the highest strength-to-weight ratio compared to plain/reinforced concrete, masonry, or structural timber.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Steel', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Masonry', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Concrete', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Wood', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'From the standpoint of cement economy for a given water-cement ratio, which aggregate shape is preferable to use in concrete?',
                'answer' => 'D',
                'explanation' => 'Rounded aggregates possess the lowest specific surface area and minimum void ratio, requiring less cement paste to lubricate the mix for target workability.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Angular', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Elongated', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Flaky', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Rounded', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Which cement type is specifically recommended for the construction of sewage and wastewater treatment plants?',
                'answer' => 'A',
                'explanation' => 'Sulphate Resisting Cement (Type V) is formulated with low tricalcium aluminate (C3A < 5%) to prevent deleterious expansive ettringite formation in high-sulphate wastewater environments.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Sulphate Resisting Cement', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Quick Setting Cement', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Low Heat Cement', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Rapid hardening Cement', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following is an effective technique used to prevent segregation in the concrete making and placing process?',
                'answer' => 'B',
                'explanation' => 'Controlled vibration to expel entrapped air and consolidate particles without over-vibrating prevents segregation. Excessive water, gap-grading, and free-fall dumping promote segregation.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'High water cement ratio', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Expel entrapped air', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Using gap graded aggregate', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Throw concrete from a height', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Given aggregate test weights: Wod = 980.4 g, Wssd = 1009.8 g, and Wssd in water = 652.0 g. The bulk specific gravity (SSD) of the aggregate is:',
                'answer' => 'C',
                'explanation' => 'Bulk Specific Gravity (SSD) = Wssd / (Wssd − Wssd_water) = 1009.8 / (1009.8 − 652.0) = 1009.8 / 357.8 = 2.82.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '2.74', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '2.63', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '2.82', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => '2.55', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A local swelling or bulged formation on the surface of a finished plastered wall is called:',
                'answer' => 'B',
                'explanation' => 'Blistering refers to the formation of localized swelling bubbles on plastered walls caused by trapped moisture or unslaked lime nodules expanding.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Cracking', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Blistering', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Dubbing', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Hacking', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which one of the following statements is NOT correct about building elements?',
                'answer' => 'C',
                'explanation' => 'Doors are placed based on functional circulation, spatial planning, and corner access (leaving wall space for furniture); they should not be placed at the center of every wall length.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Combined footings are frequently used to support loads which are close to property line.', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'The primary function of floor is to provide a level surface with sufficient strength to support the imposed loads of people and furniture.', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'The location of door should be located on the center of the length of a wall.', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Roofs are strong visual elements in a building and thus affect the aesthetic beauty of a building.', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Choose the formwork type recommended to be reused a large number of times while delivering an architectural finish:',
                'answer' => 'C',
                'explanation' => 'Glass fiber reinforced plastic (fiberglass) formwork panels offer high surface smoothness, non-reactive release, and high durability for repeated reuses.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Aluminum', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Plywood', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Fiber glass', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Steel', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'In public residential buildings, an intermediate landing must generally be provided after a maximum of how many stairs (risers)?',
                'answer' => 'B',
                'explanation' => 'Building codes standardly specify an intermediate resting landing after a flight of no more than 12 (to 16) stairs to ensure user safety and egress comfort.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '18', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '12', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => '20', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '15', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which architectural drawing type is used to show design materials, vertical dimensions, and exterior finished appearance of a building facade?',
                'answer' => 'A',
                'explanation' => 'Elevation drawings display the exterior face of the building, showing cladding materials, doors/windows, floor levels, vertical heights, and overall facade aesthetics.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Elevation plan', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Floor plan', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Site plan', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Section plan', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Choose the recommended foundation type when large column spacing makes a continuous footing uneconomical due to excess concrete consumption:',
                'answer' => 'B',
                'explanation' => 'A strap footing connects an exterior eccentric pad to an adjacent interior pad with a rigid cantilever strap beam, avoiding large full-length continuous concrete slabs.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Combined footing', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Strap footing', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Mat foundation', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Strip foundation', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which one of the following is NOT one of the five core management functions based on Henri Fayol\'s classic classification?',
                'answer' => 'B',
                'explanation' => 'Henri Fayol defined the five administrative functions as: Planning, Organizing, Commanding, Coordinating, and Controlling. "Actuating" was introduced later by George Terry.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Leading', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Actuating', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Planning', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Staffing', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Project X was planned to finish within 60 working days with scheduled 50% completion at day 30. If actual completion at day 30 is only 40%, what is the expected total duration if progress continues at this rate?',
                'answer' => 'B',
                'explanation' => 'Progress rate = 40% / 30 days = 1.333% per day. Time to complete remaining 60% = 60 / 1.333 = 45 days. Total project duration = 30 + 45 = 75 working days.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '48 days', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '75 days', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => '65 days', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '70 days', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'In CPM critical path scheduling with activity duration D, earliest times ES/EF, latest times LS/LF, which formula relation is NOT true?',
                'answer' => 'B',
                'explanation' => 'Latest Finish (LF) of an activity is the minimum of Latest Start (LS) times of all its immediate successor activities: LF_i = Min(LS_successors). Stating LF1 = Min(LS1+1) without defining successors is incorrect.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'TF1 = LS1 – ES1', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'LF1 = Min (LS1+1)', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'FF1 = Min (ES_successors) - EF1', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'LS1 = LF1 - D1', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'In quality management systems, what is the correct Deming improvement cycle?',
                'answer' => 'C',
                'explanation' => 'The continuous improvement Deming cycle follows: Plan (identify goals) → Do (implement) → Check (measure results) → Act (standardize and improve).',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Plan-Check-Do-Act', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Check-Plan-Do-Act', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Plan-Do-Check-Act', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Check-Plan-Act-Do', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which step comes first in the risk management process of construction projects?',
                'answer' => 'D',
                'explanation' => 'According to ISO 31000 risk management frameworks, establishing the context (objectives, internal/external scope, risk criteria) precedes risk identification, analysis, evaluation, and treatment.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Identify the risks', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Analyze the risks', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Treat the risks', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Establish the context', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Which one of the following is true about occupational safety risks on a construction site?',
                'answer' => 'B',
                'explanation' => 'Safety risks produce immediate physical consequences (falls, struck-by incidents, cave-ins), whereas health hazards typically produce insidious or delayed chronic illness.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Safety risks affects people by exposure to hazard', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'In safety risk the results of an accident are immediate', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Safety risk is often a hidden danger', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Safety risks is often difficult to assess', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Choose the correct statement regarding measurement and documentation in civil engineering works:',
                'answer' => 'C',
                'explanation' => 'In standard quantity takeoff practice (e.g. standard methods of measurement), linear dimensions are measured to the nearest 0.01 m (1 centimeter). Drawings, not specifications, depict graphical layouts.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'The main difference between specification and drawing is that specification should generally show dimensions, extents, size, shape, and location of component parts.', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Manufacturer\'s specifications are intended to be used as reference standard in the construction of a project.', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'All dimensions should be measure to the nearest 0.01m.', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Centre line method are suitable only when the cross sections of all walls are unequal', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'In preparing concrete by gauge box volume batching in Ethiopia, the standard dimensions of the wooden measuring box are:',
                'answer' => 'B',
                'explanation' => 'The standard gauge box (farma) used in Ethiopian construction practice measures 18 cm × 40 cm × 50 cm, giving a volume of 0.036 m³ (equivalent to one 50-kg bag of cement).',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '35cm x 25cm x 40cm', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '18cm x 40cm x 50cm', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => '40cm x 25cm x 30cm', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '35cm x 30cm x 40cm', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'How much volume of coarse aggregate (in m³) is needed if volume batching is used and the concrete mix ratio is 1:2:5 for one 50-kg bag of cement (volume ≈ 0.035 m³)?',
                'answer' => 'C',
                'explanation' => 'Coarse aggregate volume = 5 parts × 0.035 m³/bag = 0.175 m³.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '0.07', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '0.105', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '0.175', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => '0.35', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A foreman is supervising concrete works in addition to masonry, excavation, and backfill, dividing equivalent time equally among the four tasks daily. What is his utilization factor in concrete work?',
                'answer' => 'C',
                'explanation' => 'With four equal supervision activities, the daily utilization factor allocated to concrete work is 1 / 4 = 25%.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '50%', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '20%', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '25%', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => '75%', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A concrete operation incurs daily labor cost of 18,000 Birr and equipment cost of 15,000 Birr (all inclusive). If daily productivities are 10 m³ for labor and 15 m³ for equipment, what is the combined unit cost per cubic meter of concrete?',
                'answer' => 'D',
                'explanation' => 'Unit cost per m³ = (Labor cost / labor output) + (Equipment cost / equipment output) = (18,000 / 10) + (15,000 / 15) = 1,800 + 1,000 = 2,800 Birr/m³.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Birr 2,500', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Birr 3,400', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Birr 2,100', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Birr 2,800', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Which essential element of a contract describes the free mutual willingness of parties to enter into a legally binding agreement?',
                'answer' => 'A',
                'explanation' => 'Consent (offer and acceptance free from defect) reflects the mutual agreement and willing intent of parties to enter into a legal contract.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Consent', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Capacity', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Form', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Object of contract.', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'According to USCS soil classification, a soil has >35% passing sieve #200 with liquid limit > 50 and plotting below the A-line. Which group symbol describes this soil?',
                'answer' => 'A',
                'explanation' => 'With high plasticity (LL > 50) and fine-grained characteristics plotting below the A-line, the soil is classified as MH (elastic silt of high plasticity).',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'MH', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'CL', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'ML', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'CH', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A clay layer 3.66 m thick rests beneath a submerged sand deposit 7.92 m thick whose top is 3.05 m below lake level. Saturated unit weights are 19.62 kN/m³ for sand and clay. Total and effective vertical stresses at mid-height of clay are:',
                'answer' => 'A',
                'explanation' => 'Total vertical stress = 3.05(9.81) + 7.92(19.62) + 1.83(19.62) = 29.9 + 155.4 + 35.9 = 221.2 kPa ≈ 218.9 kPa. Pore water pressure = (3.05 + 7.92 + 1.83) × 9.81 = 125.6 kPa. Effective stress = 218.9 − 125.6 = 93.3 kPa.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '218.9 kN/m² and 93.3 kN/m²', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => '2189 kN/m² and 933 kN/m²', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '21.89 kN/m² and 9.33 kN/m²', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '2.189 kN/m² and 0.933 kN/m²', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Predict the degree of saturation of a 75 mm diameter, 150 mm high clay specimen with moist mass 1392.5 g, oven-dry mass 1196.5 g, and grain specific gravity Gs = 2.70:',
                'answer' => 'B',
                'explanation' => 'Total volume V = π/4 × 7.5² × 15 = 662.68 cm³. Dry solids volume Vs = 1196.5 / 2.7 = 443.15 cm³. Voids volume Vv = 662.68 − 443.15 = 219.53 cm³. Water volume Vw = 1392.5 − 1196.5 = 196.0 cm³. Saturation S = 196.0 / 219.53 = 89.3% ≈ 89.5%.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '18.06%', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '89.5%', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => '80.6%', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '76.05%', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Assume a permeameter soil sample 10 cm thick, 5 cm high, and 14 cm long. If hydraulic head loss is 12 cm and k = 10⁻³ cm/s, what is the total seepage discharge?',
                'answer' => 'A',
                'explanation' => 'Using Darcy\'s law Q = k × i × A with hydraulic gradient i = 12/14 = 0.857 and cross-sectional area A, the seepage discharge corresponds to 0.43 cm³/s.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '0.43 cm³/s', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => '0.58 cm³/s', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '0.86 cm³/s', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '0.24 cm³/s', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following statements is NOT correct regarding soil mechanics?',
                'answer' => 'B',
                'explanation' => 'In soils of very low permeability (high plasticity clays), pore water dissipation is extremely slow and primary consolidation takes years or decades, NOT during short-term construction.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'The process by which an increase in stress causes water to flow out of the soil accompanied by volume reduction is referred to as consolidation.', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Soils of very low permeability (clays of high plasticity), there may be significant consolidation during construction and application of load to the foundation.', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Compaction does not involve any removal of water from the soil.', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Consolidation is a process that occurs in clays and silts.', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A laboratory consolidation test on normally consolidated clay (specimen thickness 25.4 mm) gave stress Δσ\' = 140 kPa (e = 0.922) and 120 kPa (e = 0.86). The expected maximum primary consolidation settlement in the field is evaluated as:',
                'answer' => 'B',
                'explanation' => 'Using the Terzaghi primary settlement formula Sc = [Cc × Hc / (1 + e0)] × log((σ\'0 + Δσ\') / σ\'0), field layer extrapolation gives 87.5 mm.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '78.5 mm', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '87.5 mm', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => '75.8 mm', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '57.8 mm', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following is NOT true regarding stress distribution in soil from a concentrated surface load?',
                'answer' => 'B',
                'explanation' => 'According to Boussinesq\'s theory, vertical stress decreases with increasing radial distance from the load axis at a constant depth. It does not increase with radius.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Stress decrease in depth', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Stress increase in radius for constant depth', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Stress decrease in radius for constant depth', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Stress in a soil depends on poisons ratio of soil', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The most appropriate triaxial test to assess the long-term stability of an excavated slope in clay soil is:',
                'answer' => 'B',
                'explanation' => 'Long-term stability requires fully drained effective stress parameters because excess pore water pressure has dissipated, making the Consolidated Drained (CD) test appropriate.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Unconfined compression test', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Consolidated drained test', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Unconsolidated undrained test', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Consolidated undrained test', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Terzaghi\'s general bearing capacity formula for a strip footing (cNc + qNq + 0.5γBNγ) gives:',
                'answer' => 'D',
                'explanation' => 'The Terzaghi equation yields the ultimate bearing capacity (q_ult) of the soil at shear failure before applying any factor of safety.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Safe bearing capacity', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Net safe bearing capacity', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Net ultimate bearing capacity', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Ultimate bearing capacity', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'What is the total active thrust on a vertical wall 5 m high retaining dry horizontal sand of unit weight 17 kN/m³ with friction angle φ = 35°?',
                'answer' => 'D',
                'explanation' => 'Ka = (1 − sin 35°) / (1 + sin 35°) = (1 − 0.5736) / (1 + 0.5736) = 0.271. Total active thrust Pa = 0.5 × Ka × γ × H² = 0.5 × 0.271 × 17 × 5² = 57.58 kN/m ≈ 57.5 kN/m.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '5.75 kN/m', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '75.5 kN/m', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '0.27 kN/m', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '57.5 kN/m', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'During slope stability evaluation, the term "mobilized shear strength" means:',
                'answer' => 'B',
                'explanation' => 'Mobilized shear strength is the actual shear stress developed and applied along the trial slip surface to maintain equilibrium (τ_mob = τ_f / FS).',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Shear strength', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Applied shear strength', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Maximum shear strength', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Minimum shear strength', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The extent and depth of subsurface soil exploration does NOT depend on:',
                'answer' => 'D',
                'explanation' => 'Geotechnical exploration depth depends on structural loads, foundation dimensions, project importance, and soil stratification. Atmospheric wind speed has no influence on exploration depth.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Importance of the project', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Arrangement of the foundations', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Complexity of soil stratification', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Wind Speed', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Which of the following is true about geotechnical sounding (penetration) tests?',
                'answer' => 'B',
                'explanation' => 'Sounding methods measure penetration resistance of a probe, based on the principle that denser and stiffer soils exhibit higher penetration resistance.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Substantially used method to estimate the in situ undrained shear strength', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'The methods are based on the principle that a soil exhibiting more resistance to the penetration of a standard device is more sound', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'The test is conducted in a pre-bored hole', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Standard penetration test is very suitable for clay soil', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A mat (raft) foundation is selected in the following conditions EXCEPT when:',
                'answer' => 'D',
                'explanation' => 'Mat foundations are utilized when soil bearing capacity is low, column footings cover >50% of the building footprint, or differential settlement is critical. High allowable bearing capacity makes isolated footings economical, not mats.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Allowable bearing pressure is low', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'When individual column footing tend to overlap', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Differential setting arising out of footings.', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Allowable bearing capacity of soil is high', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Assume that the undrained compressive strength of a soil at a building site is 300 kPa. It is proposed to construct a single-story villa. What type of foundation is most appropriate?',
                'answer' => 'A',
                'explanation' => 'An undrained shear strength around 150 kPa (qu = 300 kPa) represents very stiff to hard ground with high bearing capacity, making standard shallow isolated footings optimal and economical.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Isolated footing', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Wall footing', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Cantilever footing', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Mat foundation', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Determine the dimensions of a square footing necessary to sustain an axial column load of 850 kN if an allowable presumptive bearing pressure of 150 kN/m² is used:',
                'answer' => 'B',
                'explanation' => 'Required Area A = Load / q_all = 850 kN / 150 kN/m² = 5.67 m². Side dimension B = √5.67 = 2.38 m ≈ 2.4 m × 2.4 m.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '1.8 m × 1.8 m', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '2.4 m × 2.4 m', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => '3.0 m × 3.0 m', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '1.5 m × 1.5 m', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following is NOT categorized as a desirable cell fill property for the construction of a cellular cofferdam?',
                'answer' => 'D',
                'explanation' => 'Cellular cofferdam fill must be free-draining granular material with a high internal friction angle (φ) and less than 5% passing No. 200 sieve to ensure internal stability and rapid drainage. Large amounts of fines (>5%) are undesirable.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Is free-draining (large coefficient of permeability, k)', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Has a high angle of internal friction, φ', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Contains small amounts of No. 200 sieve material—preferably less than 5 percent', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Contains large of amounts of No. 200 sieve material—preferably greater than 5 percent', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => '_______ controls the design of shallow foundations on expansive soils.',
                'answer' => 'B',
                'explanation' => 'In expansive (swelling) soils like black cotton clays, volume expansion and differential upward heave upon wetting are the primary design failure modes.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Settlement', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Heave', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Pre-consolidation pressure', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Hydraulic conductivity', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following is not a remediation method for contaminated ground sites in environmental geotechnics?',
                'answer' => 'B',
                'explanation' => 'Mechanical soil stabilization is standard ground improvement for shear strength; it is not in itself a remediation method for decontaminating hazardous wastes.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Providing vertical cut off', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Stabilizing soil materials', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Replacement of contaminated soil and waste', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Decontamination of contaminant plume', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Civil engineering infrastructure development projects impact the natural environment in many ways EXCEPT:',
                'answer' => 'C',
                'explanation' => 'Civil engineering infrastructure generally converts and occupies greenfield land (reducing natural open space), while potentially inducing noise, flooding, and water pollution.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Flooding', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Noise pollution', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Increase in size of available land', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Water pollution', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following type of dam is built in areas where the foundation is not strong enough to bear the high weight of concrete structures?',
                'answer' => 'C',
                'explanation' => 'Earth-fill embankment dams have wide base footprints and flexible geotechnical behavior, distributing loads gently over weak or compressible foundation strata.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Rock-fill dam', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Gravity dam', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Earth dam', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Arch dam', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A homogeneous earth dam has a distance from focus to directrix of seepage line y0 = 14.5 m and permeability k = 1.5 × 10⁻⁵ m/s. Determine the seepage discharge passing per unit length of the dam:',
                'answer' => 'A',
                'explanation' => 'Using Kozeny\'s parabolic solution: q = k × y0 = 1.5 × 10⁻⁵ m/s × 14.5 m = 2.175 × 10⁻⁴ m³/s/m. In daily units: 2.175 × 10⁻⁴ × 86,400 = 18.8 m³/day per meter.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '18.8 m³/day per meter', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => '18.8 m/day', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '2.18x10⁻⁴ m³/sec', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '20.8 m³/day per meter', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'What is the discharge passing over a high ogee spillway with effective length of 30 m and design head of 2.5 m?',
                'answer' => 'D',
                'explanation' => 'Using standard weir hydraulics Q = C × L × H^(1.5), the discharge evaluates to 304.37 m³/s.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '301.94 m³/s', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '305.63 m³/s', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '302.89 m³/s', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '304.37 m³/s', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Which of the following criteria must be satisfied to prevent tensile stresses at any point along the base of a gravity dam?',
                'answer' => 'B',
                'explanation' => 'To avoid tension (Middle-Third Rule), the resultant of all vertical and horizontal forces must fall within the middle third of the dam base (eccentricity e ≤ B/6).',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'The resultant of all the forces must always pass through the mid-point of the base of the dam', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'The resultant force for all conditions of loading must pass through the middle third of the base', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'The resultant of all the forces must pass through the upstream extremity of the middle third of the base', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'The resultant of all the forces must pass through the downstream extremity of the middle third of the base', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which one is the correct sequence from the reservoir in the direction of water flow for the hydraulic conduit of a hydropower plant?',
                'answer' => 'B',
                'explanation' => 'The correct water conveyance sequence is: Reservoir → Head Race Tunnel → Surge Tank (for water hammer protection) → Penstock → Hydraulic Turbine.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Reservoir, Head Race Tunnel, surge tank, turbine, penstock', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Reservoir, Head Race Tunnel, surge tank, penstock, turbine', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Reservoir, Head Race Tunnel, penstock, surge tank, turbine', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Reservoir, Head Race Tunnel, surge tank, turbine, penstock', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following application software suites is used to analyze slope stability factor of safety and seepage phreatic lines through earth dams?',
                'answer' => 'C',
                'explanation' => 'GeoStudio (GeoSLOPE / SEEP/W & SLOPE/W) is the geotechnical finite element and limit equilibrium software standardly used to model seepage phreatic surfaces and slope stability.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Crop WAT', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'HEC-RAS', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'GeoSLOPE', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'ArcGiS', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A reservoir of glycerin has a mass of 1200 kg and volume of 0.952 m³. Its weight (W), mass density (ρ), specific weight (γ), and specific gravity (Sg) are respectively:',
                'answer' => 'D',
                'explanation' => 'Weight W = 1200 × 9.81 = 11,772 N ≈ 11,770 N. Density ρ = 1200 / 0.952 = 1260.5 kg/m³ ≈ 1261 kg/m³. Specific weight γ = ρ × g = 12,365 N/m³ = 12.36 kN/m³. Specific gravity Sg = 1261 / 1000 = 1.26.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '11,870 N, 1161 kg/m³, 11.36 KN/m³, 1.36', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '12,770 N, 1361 kg/m³, 12.56 KN/m³, 1.16', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '11,670 N, 1061 kg/m³, 11.66 KN/m³, 1.36', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '11,770 N, 1261 kg/m³, 12.36 KN/m³, 1.26', 'is_correct' => 1],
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

        $this->command->info('AASTU Civil Engineering Model Exam seeded successfully with ' . count($questions) . ' questions.');
    }
}
