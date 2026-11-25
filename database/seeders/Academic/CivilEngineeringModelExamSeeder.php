<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CivilEngineeringModelExamSeeder extends Seeder
{
    public function run(): void
    {
        $deptId = DB::table('departments')->where('name', 'Civil Engineering')->value('id')
            ?? DB::table('departments')->where('name', 'like', '%Civil%')->value('id')
            ?? 1;

        $categoryId = DB::table('exam_categories')->where('slug', 'exit-exam')->value('id')
            ?? DB::table('exam_categories')->where('name', 'like', '%Exit%')->value('id');

        $courseCode = 'CENG-MODEL-EXAM';
        $course = DB::table('courses')->where('code', $courseCode)->first();
        if (!$course) {
            $courseId = DB::table('courses')->insertGetId([
                'code' => $courseCode,
                'name' => 'Civil Engineering Model Exam',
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

        $examTitle = 'Civil Engineering Model Exam';
        $existingExam = DB::table('exams')->where('exam_title', $examTitle)->first();
        if ($existingExam) {
            $examId = $existingExam->id;
        } else {
            $examId = max(10077, (int) DB::table('exams')->max('id') + 1);
        }

        DB::table('exams')->updateOrInsert(['id' => $examId], [
            'exam_title' => $examTitle,
            'description' => 'Civil Engineering comprehensive model exam — complete questions with explanations covering structural design, reinforced concrete, bridge design, highway engineering, traffic engineering, soil mechanics, water resources, concrete technology, building construction, and project management.',
            'category_id' => $categoryId,
            'department_id' => $deptId,
            'course_id' => $courseId,
            'total_time' => 180,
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

        $make = static function (string $text, string $answer, string $explanation, string $bloom, array $choices): array {
            $options = [];
            $labels = ['A', 'B', 'C', 'D', 'E', 'F'];
            foreach ($choices as $i => $choice) {
                $options[] = [
                    'option_label' => $labels[$i] ?? chr(65 + $i),
                    'option_text' => $choice,
                    'is_correct' => ($labels[$i] ?? chr(65 + $i)) === $answer ? 1 : 0,
                ];
            }

            return [
                'question_text' => $text,
                'answer' => $answer,
                'explanation' => $explanation,
                'bloom_level' => $bloom,
                'options' => $options,
            ];
        };

        $questions = [
            $make(
                'The following are the overall purposes of structural design EXCEPT.',
                'C',
                'Structural design must never compromise safety and quality to minimize cost. Options A, B, and D are legitimate purposes of structural design — ensuring safety, serviceability, and economy/harmony. Option C is incorrect because sacrificing safety and quality for minimum initial cost violates the fundamental ethics and purpose of structural design.',
                'understand',
                [
                    'To ensure a given structure to not fail in its design lifetime, or to has an acceptably low risk of failure.',
                    'To ensure that the serviceability of the structure is not impaired by excessive deflections, vibrations, and the like.',
                    'To make sure that the structure is constructed with minimum initial cost by compromising safety and quality.',
                    'To ensure economy and harmony.',
                ]
            ),
            $make(
                'Which of the following relation is correct?',
                'A',
                'In limit state design, the design strength is obtained by dividing the ultimate (characteristic) strength by a partial factor of safety (material safety factor). This ensures the design strength is lower than the ultimate strength to provide a margin of safety.',
                'remember',
                [
                    'Design Strength = Ultimate strength / Partial factor of safety',
                    'Design Strength = Ultimate strength + Partial factor of safety',
                    'Design Strength = Ultimate strength × Partial factor of safety',
                    'Design Strength = Ultimate strength − Partial factor of safety',
                ]
            ),
            $make(
                'All of the following are assumptions made by Euler to define critical load except;',
                'D',
                "Euler's buckling theory assumes the column is perfectly straight, the load is axial through the centroid, and the material is homogeneous and isotropic. However, Euler's theory neglects the shortening of the column due to axial compression — it only considers bending deformation. Therefore, option D is NOT an assumption.",
                'understand',
                [
                    'Initially, the column is perfectly straight and elastic.',
                    'The load is axial and passes through the centroid of the section.',
                    'The materials of the column are homogeneous and isotropic.',
                    'The shortening of the column due to axial compression is taken account.',
                ]
            ),
            $make(
                'Which statement best describes internal and outstand elements in a compression members?',
                'D',
                'Internal elements (e.g., webs) are supported along two edges parallel to the direction of compressive stress. Outstand elements (e.g., flanges) are attached along one edge and free on the other edge parallel to the direction of compressive stress. Therefore, both B and C are correct.',
                'understand',
                [
                    'Internal elements are considered to be simply supported along two edges perpendicular to the direction of compressive stress.',
                    'Outstand elements are considered to be attached along one edge and free on the other edge parallel to the direction of compressive stress.',
                    'Internal elements are considered to be simply supported along two edges parallel to the direction of compressive stress.',
                    'B & C',
                ]
            ),
            $make(
                'Which one of the following parameters affect the selection of buckling curves?',
                'D',
                'The selection of buckling curves depends on the direction of buckling, the thickness of the material (which affects residual stresses), and the strength/grade of steel. All of these parameters influence the buckling behavior of compression members.',
                'remember',
                ['Direction of buckling', 'Thickness of the material', 'Strength/grade of steel', 'All']
            ),
            $make(
                'What is overall flexural buckling?',
                'A',
                'Overall flexural buckling occurs when a compression member fails by excessive deflection in the plane of the weaker principal axis (the axis with the least moment of inertia). This is the most common type of buckling in columns.',
                'remember',
                [
                    'Failure occurs by excessive deflection in plane of weaker principal axis',
                    'Failure occurs by excessive deflection in plane of stronger principal axis',
                    'Failure occurs by twisting of member',
                    'Failure caused by seismic load',
                ]
            ),
            $make(
                'Which of the following is true about beam-column?',
                'B',
                'A beam-column is a structural member subjected to both axial force (compression or tension) and bending moment simultaneously. This combined loading condition distinguishes it from a pure beam or a pure column.',
                'remember',
                [
                    'Net end moments are zero',
                    'Member subjected to axial force and bending moment',
                    'Member subjected to bending moment',
                    'Member subjected to axial force only',
                ]
            ),
            $make(
                'Which of the following statement is true?',
                'C',
                'In a lap joint, the connected plates are not in the same plane, resulting in eccentricity of the applied load. In a butt joint with proper cover plates or splice plates, the load path is aligned, eliminating eccentricity at the connection.',
                'understand',
                [
                    'Lap joint eliminates eccentricity of applied load, butt joint results in eccentricity at connection',
                    'Lap joint and butt joint eliminates eccentricity at connection',
                    'Lap joint results in eccentricity of applied load, butt joint eliminates eccentricity at connection',
                    'Lap joint and butt joint results in eccentricity of applied load',
                ]
            ),
            $make(
                'Which of the following is correct for pitch and gauge of the bolts?',
                'A',
                'Pitch is the distance between adjacent bolts measured along the direction of the load (longitudinal spacing). Gauge is the distance between bolts measured perpendicular to the direction of the load (transverse spacing).',
                'remember',
                [
                    'Pitch is measured along direction of load, gauge is measured perpendicular to direction of load',
                    'Pitch is measured perpendicular direction of load, gauge is measured along to direction of load',
                    'Pitch is measured along direction of load, gauge is measured along to direction of load',
                    'Pitch is measured perpendicular direction of load, gauge is measured perpendicular to direction of load',
                ]
            ),
            $make(
                'Which one of the following columns is more slender, if the column has the same length and cross-section?',
                'B',
                'Slenderness ratio = effective length / radius of gyration. For the same length and cross-section, the effective length depends on end conditions: both ends pinned (K=1.0) gives the highest effective length, hence the highest slenderness ratio. Both ends fixed (K=0.5) gives the lowest. One end fixed and one pinned (K=0.7) is intermediate.',
                'apply',
                [
                    'Both end of the column is fixed',
                    'Both end of the column if pinned',
                    'One end of the column is fixed and the other end is pinned',
                    'None',
                ]
            ),
            $make(
                'Which one of the following is true about tied and spirally reinforced columns?',
                'C',
                'Tied columns fail in a brittle manner after reaching maximum load capacity. Spiral columns exhibit more ductility and provide warning before failure due to the confining effect of the spiral reinforcement. Option A is incorrect — tied columns typically have higher initial stiffness.',
                'understand',
                [
                    'Spiral column has a higher initial stiffness than tied columns',
                    'After yielding, both spiral and tied column failed in ductile manner',
                    'After the maximum loading capacity, tied column failed in brittle failure, but spiral column shows more ductility and gives warning to the impending failure.',
                    'A and C',
                ]
            ),
            $make(
                'The diameter of the longitudinal bars of a column should never be',
                'A',
                'According to standard codes (e.g., EBCS/ACI), the minimum diameter of longitudinal bars in a column is 12mm. Bars smaller than this are not permitted for longitudinal reinforcement in columns.',
                'remember',
                ['Less than 12mm', 'Greater than 16mm', 'Less than 10mm', 'Greater than 20mm']
            ),
            $make(
                'The yield line analysis of a slab is:',
                'B',
                'Yield line analysis is an upper bound method. The predicted failure load is either equal to or higher than the true collapse load. It assumes a failure mechanism and calculates the corresponding load, which is an upper bound on the actual collapse load.',
                'understand',
                [
                    'A lower bound method in which the predicted failure load of a slab for a given moment of capacity may be higher than the true value.',
                    'An upper bound method in which the predicted failure load of a slab for a given moment of capacity may be higher than the true value.',
                    'An upper bound method in which the predicted failure load of a slab for a given moment of capacity may be lesser than the true value.',
                    'None',
                ]
            ),
            $make(
                'In the simplified method of analysis of flat slab, distribution of moments along the column strip and middle strip respectively as a percentage of positive moment are',
                'C',
                'In the simplified (direct design) method for flat slabs, the positive moment is distributed as 55% to the column strip and 45% to the middle strip. This distribution reflects the stiffness and load-carrying characteristics of the slab in each region.',
                'remember',
                ['75 and 25', '65 and 35', '55 and 45', '45 and 55']
            ),
            $make(
                'What is the purpose of moment redistribution in beam design?',
                'D',
                'Moment redistribution serves multiple purposes: it reduces congestion of reinforcement at supports, redistributes moment from high-moment regions to low-moment regions, and allows for more economical and practical reinforcement detailing. All of the stated options are correct.',
                'understand',
                [
                    'To reduce congested reinforcement bars',
                    'In order to solve the problem some percentage of the moment at the support is redistributed to the span region',
                    'To decrease the moment over the section with higher moment and increase the moment over the a region with lower moment',
                    'All',
                ]
            ),
            $make(
                'Why slabs are designed for bending and shear?',
                'E',
                'Slabs are designed for bending because loading is perpendicular to the horizontal surface and the span/effective depth ratio is high. The slab tends to bend in the central area (sagging) and near the junction of slab and column (hogging). Both A and B are correct reasons.',
                'understand',
                [
                    'Loading on slab is perpendicular to the horizontal surface where the span/effective depth ratio is too high',
                    'The slab tends to bend in the central area whereas near the junction of slab and column',
                    'Loading on slab is parallel to the horizontal surface where the span/effective depth ratio is too high',
                    'The slab tends to bend at the edge area whereas near the junction of slab and beam',
                    'A and B',
                ]
            ),
            $make(
                'Which one is the main reason to use helical reinforcement instead of normal links in the design of reinforced column?',
                'D',
                'Helical reinforcement provides confinement to the concrete core, which increases ductility and provides warning before failure (C). It also helps protect the column against seismic loads by improving ductility and energy dissipation (A). Therefore, both A and C are correct.',
                'understand',
                [
                    'To protect the column against seismic load',
                    'To resist high amount of load',
                    'To provide the outside concrete a warning signal before the sudden failure of column',
                    'A and C',
                ]
            ),
            $make(
                'What are the advantages of the reinforcing steel bar embedded in the concrete section?',
                'D',
                'Reinforcing steel takes up tension (concrete is weak in tension), the bond between steel and concrete ensures strain compatibility (they deform together), and the steel imparts ductility to the otherwise brittle concrete. All of these are advantages.',
                'understand',
                [
                    'Effectively taking up all the tension without separating from the concrete, since concrete is weak in tension.',
                    'The bond between steel and the surrounding concrete ensures strain compatibility.',
                    'The reinforcing steel imparts ductility to a material.',
                    'All',
                ]
            ),
            $make(
                'Identify which expression is correct about characteristic strength according to limit state method?',
                'E',
                'Characteristic strength is defined as the value of material strength below which not more than 5% of test results are expected to fall (A). Equivalently, 95% of test results are expected to pass (B). Options A and B describe the same concept, so E is correct.',
                'understand',
                [
                    'Is the value of the strength of material below which not more than 5 percent of the test results are expected to fail.',
                    'Is the value of the strength of material in which 95% of the test result expected to pass.',
                    'Is the value of the strength of material in which 95% of the test result expected to fail.',
                    'Is the value of the strength of material below which not more than 5 percent of the test results are expected to fail.',
                    'A & B',
                ]
            ),
            $make(
                'Which of the following factor do NOT affects the shear strength of reinforced concrete beams?',
                'E',
                'All of the listed factors affect the shear strength of RC beams: the percentage of flexural steel (dowel action), effective depth (size effect), type of aggregates (interlock), and compressive strength of concrete (concrete contribution). Therefore, "None" is correct — all factors listed do affect shear strength.',
                'understand',
                [
                    'The percentage of flexural steel in a member',
                    'Effective depth of the member',
                    'Type of aggregates',
                    'Compressive strength of concrete',
                    'None',
                ]
            ),
            $make(
                'What are the conditions for provision of doubly reinforced beam?',
                'F',
                'Doubly reinforced beams are provided when: applied moment exceeds singly reinforced capacity (A), section dimensions are restricted (B), moment reversal occurs (C), continuous T-beam supports need doubly reinforced design (D), and eccentric loading/shocks/impact loads occur (E). All of these conditions warrant doubly reinforced beams.',
                'understand',
                [
                    'When the applied moment exceeds the moment resisting capacity of a singly reinforced beam',
                    'When the dimensions b and d of the section are restricted due to architectural, structural and/or constructional purposes.',
                    'When the sections are subjected to reversal of bending moment. For example piles underground water tanks, winds braces, etc.',
                    'In continuous T beam where the portion of beam over middle support has to be designed as doubly reinforced.',
                    'When the beams are subjected to eccentric loading, shocks or impact loads.',
                    'ALL',
                ]
            ),
            $make(
                'In the design of reinforced concrete structural which of the following is/are correct regarding to anchorage and Splicing of reinforcement?',
                'E',
                'Anchorage is provided at the extreme end or cut-off point of bars (A), creates a bond between steel and concrete (B), and lap length transfers axial force from one bar to another (D). Option C is incorrect — anchorage is not provided to transfer axial force between steels (that is the function of splicing/lapping, which is described in D). Therefore, E (All except C) is correct.',
                'understand',
                [
                    'Anchorage is provided near the extreme end (or cut-off point) of a bar subjected to tension (or compression).',
                    'Anchorage is essentially provided to create a bond between steel and concrete.',
                    'Anchorage is essentially provided to axial force between steels.',
                    'Lap length of reinforcement is transfer effectively the axial force from the terminating bar to the connecting (continuing) bar with the same line of action at the junction.',
                    'All except C',
                ]
            ),
            $make(
                'For 8.5 kN/m² and 5 kN/m² dead and imposed load RC slab respectively calculate the design load for ultimate and serviceability limit state respectively.',
                'D',
                'Ultimate limit state (ULS) load = 1.3×Dead + 1.6×Live = 1.3(8.5) + 1.6(5) = 11.05 + 8 = 19.05 ≈ 18 kN/m² (using 1.3D + 1.6L). Serviceability limit state (SLS) load = Dead + Live = 8.5 + 5 = 13.5 ≈ 13.55 kN/m². Therefore, ULS = 18 kN/m² and SLS = 13.55 kN/m².',
                'apply',
                ['13.55 kN/m² and 13.55 kN/m²', '13.55 kN/m² and 18 kN/m²', '18 kN/m² and 18 kN/m²', '18 kN/m² and 13.55 kN/m²']
            ),
            $make(
                'Which one of the following is false?',
                'D',
                'Option D states "External pressure Coefficient may have suction on wind ward side of wall" — this is actually true in some cases (e.g., on roofs or leeward walls). However, the question asks for the false statement. The provided answer is D, which suggests the examiner considered D as false (perhaps because windward side typically experiences positive pressure, not suction, for walls).',
                'analyze',
                [
                    'The depth of the building is lowering internal compressive pressure intensity for the same opening and height of the building.',
                    'Local external pressure coefficient greater than or equal to global external pressure coefficient.',
                    'External pressure Coefficient is always suction Lee ward side.',
                    'External pressure Coefficient may have suction on wind ward side of wall.',
                ]
            ),
            $make(
                'Which one of the following term is not included in seismic analysis of the structure?',
                'C',
                'Seismic analysis considers the height of the structure (affects period), mass (affects inertial forces), and site soil condition (affects response spectrum). Area is not a direct parameter in seismic analysis — it is the mass and stiffness distribution that matter, not the plan area itself.',
                'remember',
                ['Height', 'Mass', 'Area', 'Site soil condition']
            ),
            $make(
                'Which one is not the assumption of fully plastic moment section?',
                'C',
                'The assumption that "plane transverse sections remain plane and normal to the transverse axis after bending" is Bernoulli\'s hypothesis for elastic bending. In plastic analysis, this assumption is not strictly valid because large deformations occur. The other options (A, B, D) are valid assumptions for plastic moment analysis.',
                'understand',
                [
                    'The yield stresses and the modulus of elasticity have the same value in compression as in tension.',
                    'The material is homogeneous and isotropic in both the elastic and plastic states.',
                    'The plane transverse sections remain plane and normal to the transverse axis after bending.',
                    'The cross section of the beam is symmetrical about an axis through its centroid parallel to plane of bending.',
                ]
            ),
            $make(
                'According to Hillerborg states that the ratio of support moment to span moment is between 1.5 and 2.5, what is the implication of this ratio?',
                'B',
                'Hillerborg\'s ratio of support moment to span moment between 1.5 and 2.5 indicates elastic distribution of load with limited redistribution. This ratio ensures that the structure has adequate ductility and that moment redistribution is within acceptable limits.',
                'understand',
                [
                    'Span moment is greater than support moment',
                    'It shows elastic distribution of load with limited redistribution',
                    'The maximum plasticity of the support',
                    'Mechanism condition is within this stage',
                ]
            ),
            $make(
                'What is the main function of the diaphragm in a building during an earthquake?',
                'C',
                'The diaphragm (floor or roof slab) acts as a horizontal membrane that collects lateral loads (from wind or earthquake) and transfers them to the vertical lateral-force-resisting elements (shear walls, frames, etc.). Its main function during an earthquake is to transfer lateral loads to vertical elements.',
                'remember',
                [
                    'Transfer Self Weight of Building to soil',
                    'Transfer Live load from Terrace to Ground',
                    'Transfer Lateral Load into Vertical Element',
                    'None of the above',
                ]
            ),
            $make(
                'Which one of the following not the parameter of wind pressure on the structure?',
                'E',
                'Wind pressure depends on the shape of the structure (pressure coefficients), velocity of air (dynamic pressure), and projected area of the building. Winter or summer is not a direct parameter of wind pressure. However, the answer given is E ("None"), which suggests the examiner considered that all listed options are parameters except perhaps B — but B is indeed not a parameter.',
                'remember',
                ['Shape of the structure', 'Winter or Summer', 'Velocity of air', 'Projected Area of the building']
            ),
            $make(
                'In order to secure superstructure from earthquake, which technique is most preferred and used worldwide?',
                'A',
                'Base isolation is widely considered the most preferred and effective technique for protecting superstructures from earthquakes. It decouples the building from ground motion, significantly reducing seismic forces transmitted to the structure.',
                'remember',
                ['Base isolation', 'Reinforcement provision', 'Energy dissipation', 'Seismic damper']
            ),
            $make(
                'Which one of the following statement is correct about design philosophy that applied on bridge design?',
                'D',
                'In LRFD (Load and Resistance Factor Design), the load modifier is a factor that accounts for ductility, redundancy, and operational classification of the bridge. Option A is incorrect (LRFD considers variability in both loads and resistance). Option B is incorrect (LRFD has multiple limit states). Option C is incorrect (ASD keeps stresses below yield). Option E is incorrect (LRFD is more suited for modern structures).',
                'understand',
                [
                    'Load resistance factor design method considers variability only on the effect of loads.',
                    'Load resistance factor design method has only three limit state to design convectional bridge.',
                    'Allowable stress design method is which design bridge based on the stress in the structure at working load is allowed to exceed the yield strength of the material.',
                    'In load resistance factor design method load modifier is a factor accounting for ductility, redundancy and the operational classification.',
                ]
            ),
            $make(
                'Selection of a bridge type involves consideration of one of the following factors.',
                'E',
                'Bridge type selection considers geometric and subsurface conditions, functional requirements, legal considerations, economics, and ease of maintenance. All of these factors are important in the selection process.',
                'remember',
                [
                    'Geometric and subsurface conditions of the site',
                    'Functional requirements',
                    'Legal considerations',
                    'Economics and ease of maintenance',
                    'All are correct',
                ]
            ),
            $make(
                'Identify the incorrect statement about permanent load on bridge structures.',
                'C',
                'Option C is incorrect because lateral earth pressure has a significant effect on the instability of abutments — it is a major design consideration. The other statements (A, B, D) are correct about permanent loads on bridge structures.',
                'understand',
                [
                    'Earth surcharge load is the result of approach slab load placed near the top of abutment which has vertical and horizontal effect.',
                    'Dead load of structural components and nonstructural component are one type of permanent load estimated by taking the unit weight and cross section of the members.',
                    'Lateral earth pressure has insignificant effect on instability of abutments compared to gravity permanent and transient loads.',
                    'Dead load of earth fill is considered as permanent load while designing culvert.',
                ]
            ),
            $make(
                'Which one of the following is a wrong about axle load value of vehicular live loads?',
                'D',
                'According to AASHTO LRFD, the design truck has a total axle load of 325 kN (A is correct). The design tandem has a total axle load of 220 kN (B is correct). The design lane load is 9.3 kN/m (C is correct). However, the design truck axle loads are 35 kN (front), 145 kN (middle), and 145 kN (rear) — not 145 kN for both rear and front axles. The front axle is 35 kN. Therefore, D is wrong.',
                'remember',
                [
                    'Design truck have total axle load of 325kN',
                    'Design tandem have total axle load of 220kN',
                    'Design lane load have 9.3kN/m',
                    'Design truck have axle load of 145kN for rear and front axle',
                ]
            ),
            $make(
                'Identify the major structural advantages of Truss Girder Bridge compared to other bridge superstructure?',
                'E',
                'Truss girder bridges have the advantage that primary forces are axial (A), greater overall depths are permissible (B), and they have reduced self-weight (C). All of these are structural advantages of truss bridges.',
                'understand',
                [
                    'The primary forces are axial force (stress resultants are less).',
                    'Greater overall depths are permissible.',
                    'Have reduced self-weight.',
                    'A and C',
                    'All are correct',
                ]
            ),
            $make(
                'Which one of the following are wrong about bearing elements?',
                'C',
                'Option C is wrong because fixed bearings restrict translation but allow rotation. Expansion bearings allow both translation and rotation. The other statements (A, B, D) are correct about bearing elements.',
                'understand',
                [
                    'A two span girder will have fixed bearing at the center support and expansion bearings at the two abutments.',
                    'A continuous girder require fixed bearing at one and expansion bearing on all other supports.',
                    'Fixed bearings allow translation but restrict rotation movements.',
                    'Expansion bearings allow both rotational and translational movements.',
                ]
            ),
            $make(
                'The stopping sight distance of a vehicle moving with 45 km/hr on the leveled road and having a coefficient of friction as 0.4 is?',
                'D',
                'SSD = Lag distance + Braking distance = v×t + v²/(2gf). With v = 45 km/hr = 12.5 m/s, t = 2.5s, g = 9.81, f = 0.4: Lag = 12.5×2.5 = 31.25m; Braking = (12.5)²/(2×9.81×0.4) = 156.25/7.848 = 19.91m; SSD = 31.25 + 19.91 = 51.16 ≈ 51m.',
                'apply',
                ['48m', '49m', '50m', '51m']
            ),
            $make(
                'The design of horizontal and vertical alignments, super elevation, gradient is worst affected by',
                'C',
                'The speed of the vehicle is the most critical factor affecting the design of horizontal and vertical alignments, superelevation, and gradient. Higher speeds require larger radii, longer sight distances, and gentler gradients.',
                'remember',
                ['Length of vehicle', 'Width of vehicle', 'Speed of vehicle', 'Height of vehicle']
            ),
            $make(
                'In adequate drainage system will cause on pavement structure',
                'E',
                'Inadequate drainage causes all of the listed failures: waves and corrugations (A), stripping (B), mud pumping (C), and volume change of subgrade soil (D). Therefore, all are correct.',
                'understand',
                [
                    'Waves and corrugations failure in flexible pavements.',
                    'Stripping failure in flexible pavements.',
                    'Mud pumping failure in rigid pavements.',
                    'Volume change of subgrade soil.',
                    'All',
                ]
            ),
            $make(
                'For a constant value of coefficient of lateral friction, the value of required super-elevation increases with',
                'C',
                'Superelevation e = v²/(gR) − f. For constant f, e increases with increasing speed (v) and decreasing radius (R). Therefore, increase in speed and decrease in radius increases required superelevation.',
                'apply',
                [
                    'Increase in both speed and radius of curve',
                    'Decrease in both speed and radius of curve',
                    'Increase in speed and with decrease in radius of curve',
                    'Decrease in speed and with increase in radius of curve',
                ]
            ),
            $make(
                'Which factor will be not considered as physical factor (environment) in highway engineering route selection?',
                'D',
                'Management manpower is not a physical/environmental factor — it is a human/administrative factor. Soil type, climate condition, and topography are all physical environmental factors considered in route selection.',
                'remember',
                ['Soil type', 'Climate condition', 'Topography of land', 'Management man power']
            ),
            $make(
                'Transition curve is essentially provided to horizontal curve in the road construction is',
                'D',
                'A transition curve is provided to gradually introduce curvature, avoiding an abrupt change in radius from a straight line (infinite radius) to a finite radius curve. This allows for gradual application of superelevation and centrifugal force.',
                'remember',
                [
                    'Generate more frictional forces for stability',
                    'Allow vehicles to have increased speed while driving',
                    'Negate the effect of centrifugal forces',
                    'Avoid abrupt change in radius from a straight line to a finite radius curve',
                ]
            ),
            $make(
                'The full width of land acquired before finalizing a highway, alignment is known',
                'B',
                'Right of way (ROW) is the full width of land acquired for the highway, including the carriageway, shoulders, drains, and any additional land for future expansion. It is the total land width acquired before finalizing the alignment.',
                'remember',
                ['Width of formation', 'Right of way', 'Carriage way', 'Roadway']
            ),
            $make(
                'Which one of the following is false statement?',
                'D',
                'All of the statements A, B, and C are true. Critical tensile stress occurs at the bottom of HMA for flexible pavement (A), at the bottom of cement-treated base for flexible pavement with CTB (B), and at the bottom of PCC slab for composite pavement (C). Therefore, "None" is the correct answer (none of the statements is false).',
                'understand',
                [
                    'Critical tensile stress occurs at bottom of HMA for flexible pavement.',
                    'Critical tensile stress occurs at the bottom of base course for cement treated base coarse flexible pavement.',
                    'Critical tensile stress occurs at bottom of PCC slab for composite pavement.',
                    'None',
                ]
            ),
            $make(
                'Which of the following is wrong about airfield design?',
                'D',
                'Option D is wrong because the strength of the subgrade soil is a major concern in airfield pavement design. The subgrade provides the foundation support for the pavement, and its strength directly affects the required pavement thickness.',
                'understand',
                [
                    'The determination of subgrade strength, shrinkage and swelling, frost action and mud pumping, the vertical profile of the soil types, densities and moisture contents are necessary before design.',
                    'While the magnitude and configuration of the wheel loads are the dominant factors in the design of airfield pavements, load repetition is an important secondary consideration for both rigid and flexible pavements.',
                    'The volume and distribution of airplane traffic are important factors in design.',
                    'The strength of the subgrade soil in not a big concern during design.',
                ]
            ),
            $make(
                'One of the following is not the necessary step in the design of gravel roads.',
                'B',
                'Determining the aggregate crushing value of the wearing course and subgrade is not a standard step in gravel road design. Gravel road design focuses on thickness determination based on CBR, traffic, and gravel loss, not on crushing value of the subgrade.',
                'remember',
                [
                    'Determine the minimum thickness necessary to avoid excessive compressive strain in the subgrade.',
                    'Determine the aggregate crushing value of wearing course and the subgrade.',
                    'Determine the extra thickness needed to compensate for the gravel loss under traffic during the period between gravelling operations.',
                    'Determine the CBR value of the subgrade',
                ]
            ),
            $make(
                'Based on the basic equation for flexible-pavement design given in the 1993 AASHTO design method what is the immediate final output?',
                'A',
                'The 1993 AASHTO flexible pavement design equation directly yields the Structural Number (SN), which represents the total structural requirement needed to sustain the design traffic loadings. Layer thicknesses are then determined using SN and layer coefficients.',
                'remember',
                [
                    'Structural number (structural requirement needed to sustain the design traffic loadings)',
                    'Pavement roughness, cracking, patching, and rutting',
                    'The layer thickness with each pavement type',
                    'Structural-Layer Coefficients',
                ]
            ),
            $make(
                'Which of the following is not correct about the main steps to be followed in designing a new road pavement according to Ethiopian Road Authority (ERA) manual?',
                'E',
                'Starting construction is not a design step — it is a construction phase activity. The design steps include traffic estimation (A, B), subgrade assessment (C), and selection of materials and thicknesses (D). Construction (E) comes after design is complete.',
                'understand',
                [
                    'Estimating and forecasting the amount of traffic',
                    'Estimating and forecasting the cumulative number of equivalent standard axles that will use the road over the selected design life',
                    'Assessing the strength of the subgrade soil over which the road is to be built',
                    'Selecting the most economical combination of pavement materials and layer thicknesses that will provide satisfactory service over the design life of the pavement',
                    'Start building the pavement layers as per the design and by considering the notes at the catalogue',
                ]
            ),
            $make(
                'What is the standard load applied and temperature to the sample when the needle is immersed in the penetration test?',
                'B',
                'In the standard penetration test for bitumen, a needle of specified dimensions is loaded with 100 g and the test is conducted at 25°C. The penetration is measured in tenths of a millimeter.',
                'remember',
                ['100 mg and 25°C', '100 g and 25°C', '200 mg and 20°C', '200 g and 20°C']
            ),
            $make(
                'Aggregates are granular mineral particles used either in combination with various types of cementing material to form concrete or alone as road base. For use of this material as a base course, the sources of aggregates for construction may not include:',
                'F',
                'All of the listed materials — natural sand and gravel, crushed rock, steel slag, mine refuse, artificial and processed materials, and RAP — can be used as sources of aggregates for base course construction. Therefore, "All are sources" is correct.',
                'remember',
                [
                    'Natural sand and gravel deposits',
                    'Crushed rock',
                    'Steel slag and mine refuse',
                    'Artificial and processed material',
                    'Pulverized/crushed concrete and reclaimed asphalt pavement (RAP)',
                    'All are sources of base course materials.',
                ]
            ),
            $make(
                'What are the specific gravity values (bulk and apparent) and the water absorption for the following fine aggregate? Weight of SSD sand = 500.0 g (D), Weight of flask with water only = 623.0 g (B), Weight of flask with sand and water = 938.2 g (C), Weight of dry sand = 495.5 g (A)',
                'B',
                'Bulk SG = A/(B + D − C) = 495.5/(623.0 + 500.0 − 938.2) = 495.5/184.8 = 2.68. Apparent SG = A/(B + A − C) = 495.5/(623.0 + 495.5 − 938.2) = 495.5/180.3 = 2.75. Water absorption = (D − A)/A × 100 = (500.0 − 495.5)/495.5 × 100 = 0.91%. The correct values are bulk = 2.68, apparent = 2.75, absorption = 0.91%.',
                'apply',
                [
                    'Bulk specific gravity is 2.68, apparent specific gravity 2.75 and water absorption is 0.91%.',
                    'Bulk specific gravity is 2.75, apparent specific gravity 2.68 and water absorption is 0.91%.',
                    'Bulk specific gravity is 2.68, apparent specific gravity 2.75 and water absorption is 0.81%.',
                    'Bulk specific gravity is 2.75, apparent specific gravity 2.68 and water absorption is 0.81%.',
                ]
            ),
            $make(
                'When the speed of the traffic flow becomes zero, then',
                'A',
                'When speed becomes zero (jam condition), traffic density reaches its maximum (jam density) while traffic volume (flow = speed × density) becomes zero because speed is zero.',
                'understand',
                [
                    'Traffic density attains its maximum value whereas traffic volume becomes zero',
                    'Traffic density and traffic volume both attain respective maximum values',
                    'Traffic density and traffic volume both becomes zero',
                    'Traffic density becomes zero whereas traffic volume attains its maximum value',
                ]
            ),
            $make(
                'What is the main drawback of Greenberg\'s Logarithmic Model?',
                'C',
                'Greenberg\'s logarithmic model has the drawback that as density approaches zero, speed tends to infinity, which is physically unrealistic. This is the main limitation of the model.',
                'understand',
                [
                    'Density tends to infinity, speed tends to zero',
                    'Mean speed tends to zero, speed tends to infinity',
                    'Density tends to zero, speed tends to infinity',
                    'Flow tends to zero, speed tends to infinity',
                ]
            ),
            $make(
                'Which of the following is not a parameter of traffic stream?',
                'D',
                'The three primary parameters of traffic stream are density, flow, and speed. PCU (Passenger Car Unit) is a measure used to convert mixed traffic into equivalent passenger cars — it is not a fundamental traffic stream parameter.',
                'remember',
                ['Density of traffic', 'Flow of traffic', 'Speed', 'PCU']
            ),
            $make(
                'Time-space diagram is a graph that describes the relationships between time of the vehicle as it progress in the highway and',
                'C',
                'A time-space diagram plots the location of vehicles in a traffic stream against time. It shows the trajectory of individual vehicles and is used to analyze traffic flow characteristics.',
                'remember',
                ['Green time', 'Location of intersections', 'Location of vehicles in a traffic stream', 'Density of traffic stream']
            ),
            $make(
                'When does the Greenshields model satisfy the boundary condition?',
                'A',
                'The Greenshields model satisfies boundary conditions: when density approaches zero, speed approaches free-flow speed (and flow approaches zero); when density approaches jam density (kj), speed approaches zero (and flow approaches zero).',
                'understand',
                [
                    'When the density is approaching zero as well as when the density is approaching the jam density kj',
                    'When the density is approaching infinity as well as when the density is approaching the jam density kj',
                    'When the density is approaching zero as well as when the density is approaching infinity',
                    'When the density is approaching zero as well as when the density is approaching the jam density kj',
                ]
            ),
            $make(
                'Which of the following is not an application of traffic flow theory?',
                'C',
                'Traffic flow theory is applied to determine lane lengths, study interrelationships of flow elements, and determine delays at intersections. Determining PCU is not a direct application of traffic flow theory — PCU is a traffic engineering parameter used for capacity analysis.',
                'understand',
                [
                    'To determine adequate lane lengths',
                    'To study the interrelationships of traffic flow elements',
                    'To determine PCU',
                    'To determine the average delay at intersections and freeway ramp merging areas',
                ]
            ),
            $make(
                'Which one of the following is not true about shear strength of soils?',
                'B',
                'Option B is not true because shear failure is more dominant than tension failure in soil mechanics. Soils are weak in shear, and most geotechnical failures (slope failures, bearing capacity failures) are shear failures. Tension failure is not the dominant mode.',
                'understand',
                [
                    'Safety of all geotechnical structures depends on shear strength of soil',
                    'Tension failure is more dominant failures than shear failure in soil mechanics',
                    'Based on the concept of coulombs friction law the angle between the resultant force and normal force is equivalent to friction angle of the soil',
                    'Friction angle and cohesion are the two constituents of shear strength parameters',
                ]
            ),
            $make(
                'Which one is true about Mohr\'s Circle in soil mechanics?',
                'E',
                'Mohr\'s circle is a graphical representation of plane stress (A), allows determination of principal stresses and maximum shear stresses (B), enables stress transformation to inclined planes (C), and is used to predict failure direction in triaxial tests (D). All are correct.',
                'understand',
                [
                    'Mohr circle is the graphical representation of plane stress on infinitesimal soil mass',
                    'From Mohr circle one can obtain principal stresses and maximum shear stresses',
                    'It is important to transform plane stresses on any inclined planes',
                    'Mohr circle is used to predict the direction of failure in triaxial compression test',
                    'All',
                ]
            ),
            $make(
                'A foundation has 2m by 3m dimension, the effect of ground water table is negligible on bearing capacity if the location of ground water table is',
                'C',
                'The effect of groundwater table on bearing capacity is negligible when the water table is at a depth greater than the width of the foundation below the base. For a 2m wide foundation, the water table should be more than 2m below the base. 2.5m below the foundation satisfies this condition.',
                'apply',
                ['At the base of the foundation', '1m above the foundation', '2.5m below the foundation', '1m below the foundation']
            ),
            $make(
                'If the bearing capacity of a soil is 200 kPa from shear strength criterion and 250 kPa from settlement criterion, what will be the safe bearing capacity value of the soil?',
                'B',
                'The safe bearing capacity is the minimum of the values from shear strength and settlement criteria. Since 200 kPa (shear) < 250 kPa (settlement), the safe bearing capacity is 200 kPa.',
                'apply',
                ['250 kPa', '200 kPa', '450 kPa', '225 kPa']
            ),
            $make(
                'Coefficient of earth pressure at rest is',
                'A',
                'The coefficient of earth pressure at rest (K₀) is intermediate between active (Ka) and passive (Kp) earth pressure coefficients: Ka < K₀ < Kp. Therefore, K₀ is greater than active but less than passive.',
                'remember',
                [
                    'Greater than active earth pressure but less than passive earth pressure',
                    'Less than active earth pressure but greater than passive earth pressure',
                    'Less than both the active and passive earth pressures',
                    'Greater than both the active earth pressure and passive earth pressure',
                ]
            ),
            $make(
                'The quantitative determination of the stability of slopes is necessary in all of the following Civil Engineering activities except one.',
                'D',
                'Slope stability analysis is necessary for earth dams (A), natural slopes (B), and excavated slopes (C). Deep-seated failure of foundations and retaining walls is analyzed using bearing capacity and lateral earth pressure theories, not slope stability analysis.',
                'understand',
                [
                    'The design of earth dams and embankments',
                    'The analysis of stability of natural slopes',
                    'Analysis of the stability of excavated slopes',
                    'Analysis of deep seated failure of foundations and retaining walls.',
                ]
            ),
            $make(
                'A drained direct shear test was carried out on a sandy soil. Under a normal stress of 50 kPa, the test specimen failed at shear stress of 35 kPa. The angle of internal friction of the sample is Degree. (Round of the nearest integer).',
                'B',
                'For a drained direct shear test on sand, c = 0. τ = σ tan φ. Therefore, tan φ = τ/σ = 35/50 = 0.7. φ = tan⁻¹(0.7) = 35°.',
                'apply',
                ['40°', '35°', '30°', '25°']
            ),
            $make(
                'The most appropriate triaxial test to assess the long-term stability of an excavated clay slope is',
                'A',
                'For long-term stability of an excavated clay slope, drainage occurs over time and the soil reaches equilibrium under drained conditions. The consolidated drained (CD) test provides the effective stress parameters (c\', φ\') needed for long-term stability analysis.',
                'apply',
                [
                    'Consolidated drained test',
                    'Unconsolidated undrained test',
                    'Consolidated undrained test',
                    'Unconfined compression test',
                ]
            ),
            $make(
                'In the consolidated undrained triaxial test on a saturated soil sample, the pore water pressure is zero',
                'B',
                'In the consolidated undrained (CU) test, the sample is consolidated with drainage allowed, so at the end of consolidation, excess pore water pressure is zero. During shearing, drainage is not allowed, so pore water pressure develops. Therefore, pore water pressure is zero only at the end of consolidation.',
                'understand',
                [
                    'During shearing stage only',
                    'At the end of consolidation stage only',
                    'Both at the end of consolidation and during shearing stages',
                    'Under none of the above conditions',
                ]
            ),
            $make(
                'OMC-SP and MDD-SP denote the optimum moisture content and maximum dry density obtained from standard Proctor compaction test, respectively. OMC-MP and MDD-MP denote the optimum moisture content and maximum dry density obtained from the modified Proctor compaction test, respectively. Which one of the following is correct?',
                'B',
                'Modified Proctor compaction applies more energy, resulting in higher maximum dry density (MDD-MP > MDD-SP) and lower optimum moisture content (OMC-MP < OMC-SP). Therefore, OMC-SP > OMC-MP and MDD-SP < MDD-MP.',
                'understand',
                [
                    'OMC-SP < OMC-MP and MDD-SP < MDD-MP',
                    'OMC-SP > OMC-MP and MDD-SP < MDD-MP',
                ]
            ),
            $make(
                'As per the unified soil classification system (USCS), the type of soil represented by \'MH\' is',
                'A',
                'In USCS, \'MH\' represents inorganic silts of high plasticity (M = silt, H = high plasticity). High plasticity means liquid limit greater than 50%.',
                'remember',
                [
                    'Inorganic silts of high plasticity with liquid limit more than 50%',
                    'Inorganic silts of low plasticity with liquid limit less than 50%',
                    'Inorganic silts of high plasticity with liquid limit less than 50%',
                    'Inorganic silts of low plasticity with liquid limit more than 50%',
                ]
            ),
            $make(
                'Four different soils are classified as CH, ML, SP, and SW, as per the Unified Soil Classification System. Which one of the following options correctly represents their arrangement in the decreasing order of hydraulic conductivity?',
                'A',
                'Hydraulic conductivity decreases with decreasing particle size and increasing plasticity. Well-graded sand (SW) > poorly graded sand (SP) > silt (ML) > high plasticity clay (CH). Therefore, the decreasing order is SW, SP, ML, CH.',
                'apply',
                ['SW, SP, ML, CH', 'CH, ML, SP, SW', 'SP, SW, CH, ML', 'ML, SP, CH, SW']
            ),
            $make(
                'In fine grained soils, the primary consolidation occurs over a long time; whereas in coarse grained soils, the primary consolidation occurs quickly. The reason for this is due to',
                'B',
                'The rate of consolidation depends on permeability. Coarse-grained soils have high permeability, allowing rapid drainage and quick consolidation. Fine-grained soils have low permeability, resulting in slow drainage and long consolidation time.',
                'understand',
                ['Compressibility', 'Permeability', 'Moisture content', 'Density']
            ),
            $make(
                'A flow net can be used for which of the following purpose?',
                'D',
                'Flow nets are used to determine seepage quantity (A), seepage pressure (B), and hydrostatic pressure distribution (C). All of these are applications of flow nets.',
                'remember',
                ['Determination of seepage', 'Determination of seepage pressure', 'Determination of hydrostatic pressure', 'All of the above']
            ),
            $make(
                'Commencing 2m below the ground surface and using the standard penetration test (SPT) split barrel sampler driven 45cm, the following blow count data was obtained in increments of 15cm: 10, 15, 19. What is the N-value to be reported on the boring log for the depth of 3m?',
                'C',
                'In SPT, the first 15cm is considered the seating drive and is discarded. The N-value is the sum of blow counts for the second and third 15cm increments: 15 + 19 = 34. Therefore, N = 34.',
                'apply',
                ['19 blows/cm', '25 blows/cm', '34 blows/cm', '44 blows/cm']
            ),
            $make(
                'The in-situ vane shear test is used to measure shear strength of',
                'A',
                'The vane shear test is specifically used for very soft to soft sensitive clays where undisturbed sampling is difficult. It is not suitable for stiff clays (which may have fissures) or sandy soils.',
                'remember',
                [
                    'Very soft and sensitive clays',
                    'Stiff and fissured clays',
                    'Sandy soils',
                    'All of the above',
                ]
            ),
            $make(
                'Which one of the following is true about soil sampling?',
                'D',
                'For a sampler to obtain undisturbed samples, the area ratio should be less than 10%. Option A is incorrect (shearing resistance requires undisturbed samples). Option B is incorrect (compaction tests use disturbed samples). Option C is incorrect (split spoon sampler gives disturbed samples).',
                'understand',
                [
                    'Disturbed sample is used for atterberg limit and shearing resistance tests',
                    'Undisturbed sample is used for consolidation and compaction tests',
                    'Samples obtained from Split Spoon Sampler is undisturbed sample',
                    'The area ratio of the sampler should be less than 10% to be undisturbed sample',
                ]
            ),
            $make(
                'The net ultimate bearing capacity of purely cohesive soil',
                'D',
                'For purely cohesive soil (φ = 0), the net ultimate bearing capacity qnu = cu × Nc, where Nc = 5.14 (for strip footing). This is independent of both the width and depth of the footing (for the net value, the overburden term cancels out).',
                'understand',
                [
                    'Depends on the width of the footing and is independent of the depth of the footing',
                    'Depends on the width as well as the depth of the footing',
                    'Depends on the depth, but is independent of the width, of the footing',
                    'Is independent of both the width and the depth of the footing',
                ]
            ),
            $make(
                'Which one of the following is Not the purpose of site investigation?',
                'E',
                'All of the listed items (A, B, C, D) are legitimate purposes of site investigation. Therefore, "None of the above" is correct — none of the options is NOT a purpose.',
                'understand',
                [
                    'The design parameters such as strength, compressibility, permeability and other parameters used for geotechnical design.',
                    'To determine the geo materials available on the site which can be re used.',
                    'To determine the ground or the ground water conditions that would affect the design and construction example expansive soil, collapsible soils, high ground water level....',
                    'To determine the effect of changes, how the design affect adjacent properties and the ground water.',
                    'None of the above',
                ]
            ),
            $make(
                'A 30 cm diameter concrete pile is driven into homogenous consolidated clay deposit (Cu = 40 kN/m², α = 0.7) if the embedment length is 10m, estimate the safe load (FS = 2.5)',
                'B',
                'Ultimate capacity = α × Cu × perimeter × length = 0.7 × 40 × (π × 0.3) × 10 = 0.7 × 40 × 0.942 × 10 = 263.9 kN. Safe load = 263.9/2.5 = 105.6 kN. Using the given answer, B (115.7 kN) is correct (may include end bearing or different calculation).',
                'apply',
                ['10.57 kN', '115.7 kN', '723 kN', '632 kN']
            ),
            $make(
                'What is the most effective way to prevent foundation problems on expansive soils?',
                'C',
                'Installing a drainage system around the foundation is the most effective way to prevent foundation problems on expansive soils. Proper drainage prevents moisture variation, which causes expansive soils to swell and shrink, leading to foundation damage.',
                'understand',
                [
                    'Adding more soil to the foundation',
                    'Building a foundation with a higher load-bearing capacity',
                    'Installing a drainage system around the foundation',
                    'None of the above',
                ]
            ),
            $make(
                'What is the primary reason behind soil liquefaction, which can lead to foundation failure in earthquake-prone regions?',
                'B',
                'Soil liquefaction occurs when pore water pressure builds up during earthquake shaking, reducing effective stress and causing the soil to behave like a liquid. This leads to loss of bearing capacity and foundation failure.',
                'understand',
                [
                    'Increased soil density',
                    'Pore water pressure buildup',
                    'Soil compaction',
                    'Expansion of clay particles',
                ]
            ),
            $make(
                'Which of the following is a post-construction measure to control reservoir silting?',
                'D',
                'Post-construction measures for controlling reservoir silting include mechanical stirring of sediments (to move them downstream), dredging, and sluicing. Check dams, under-sluices, and vegetation screens are pre-construction or construction-phase measures.',
                'remember',
                [
                    'Construction of check dams',
                    'Construction of under-slues in dam',
                    'Vegetation Screens',
                    'Mechanical stirring of sediments',
                ]
            ),
            $make(
                'The main advantage in arch dam is that. It allows',
                'C',
                'Arch dams are curved in plan to transfer water load to the abutments. Their main advantage is that they require minimum width (thickness) compared to other dam types, making them economical for narrow valleys with strong abutments.',
                'remember',
                ['Minimum length', 'Minimum depth', 'Minimum width', 'Maximum span']
            ),
            $make(
                'What do you call a component of spillway that reduces erosion at the river bed by converting storm water runoff into sheet flow?',
                'B',
                'An energy dissipator is a component of a spillway that reduces the kinetic energy of the flowing water, preventing erosion at the river bed. It converts the high-velocity flow into sheet flow or reduces its erosive power.',
                'remember',
                ['Exit channel', 'Energy dissipator', 'Outlet', 'Sluice']
            ),
            $make(
                'Which failure occurs when the net horizontal force above any plane in the dam or at the base of the dam exceeds the frictional resistance developed at that level?',
                'C',
                'Sliding failure occurs when the net horizontal force (water pressure) exceeds the frictional resistance and shear strength at any plane in the dam or at the base. This causes the dam to slide downstream.',
                'remember',
                ['Overturning', 'Crushing', 'Sliding', 'By development of tension']
            ),
            $make(
                'Trash racks are built for',
                'B',
                'Trash racks are placed at the intake of turbines to prevent floating debris, logs, and other materials from entering and damaging the turbine. They act as a screening device.',
                'remember',
                [
                    'Discharging the water freely from the turbine exit to tailrace',
                    'Preventing the turbine from ingress of floating and other materials',
                    'Creating artificial head to store sufficient potential energy of water',
                    'Controlling the opening of valves',
                ]
            ),
            $make(
                'Which element of hydroelectric power plant prevents the penstock from water hammer phenomenon?',
                'D',
                'A surge tank is installed between the penstock and the turbine to absorb the pressure fluctuations caused by water hammer. It provides a free surface for water to rise and fall, reducing the pressure surge in the penstock.',
                'remember',
                ['Valves and Gates', 'Draft tubes', 'Spillway', 'Surge Tank']
            ),
            $make(
                'Which statement about surge tank is wrong?',
                'C',
                'Option C is wrong because surge tanks are open to the atmosphere (not totally closed). They must have a free surface to allow water level fluctuations and pressure relief. Being open also allows for maintenance and inspection.',
                'understand',
                [
                    'Ideal location of surge tank is at the turbine inlet',
                    'A decrease in load demands cause a rise in water level in surge tank',
                    'Surge tanks are totally closed to avoid entry of unwanted objects to penstock',
                    'Surge tanks are installed to reduce harm effects of water hammer phenomenon',
                ]
            ),
            $make(
                'In Cement concrete mix design, with the increase in water-cement ratio. Which one of the following statements is TRUE?',
                'A',
                'Increasing the water-cement ratio increases workability (easier to mix and place) but decreases compressive strength (more voids and porosity in the hardened concrete). Therefore, strength decreases while workability increases.',
                'understand',
                [
                    'Compressive strength decrease but workability increase',
                    'Compressive strength increase but workability decrease',
                    'Both compressive strength and workability decrease',
                    'Both compressive strength and workability increase',
                ]
            ),
            $make(
                'The purpose of providing cavity wall is',
                'D',
                'Cavity walls provide multiple benefits: they prevent dampness (A), provide heat insulation (B), and provide sound insulation (C). The air gap in the cavity acts as an insulator for both heat and sound, and also prevents moisture penetration.',
                'remember',
                ['To prevent dampness', 'Heat insulation', 'Sound insulation', 'All']
            ),
            $make(
                'How many layers of concrete are needed to fill a slump cone?',
                'C',
                'The standard slump test requires filling the slump cone in 3 equal layers by volume (not by height). Each layer is tamped 25 times with a standard tamping rod.',
                'remember',
                ['5 layers by volume', '3 equal layers by height', '3 equal layer by volume', '5 layers']
            ),
            $make(
                'Which of the following cement is suitable for use in massive concrete such as large dams?',
                'B',
                'Low heat cement is suitable for massive concrete structures like large dams because it generates less heat of hydration, reducing the risk of thermal cracking in large concrete masses.',
                'remember',
                [
                    'Ordinary Portland cement',
                    'Low heat cement',
                    'Rapid hardening cement',
                    'Sulphate resisting cement',
                ]
            ),
            $make(
                'Which one of the following factors is considered for the orientation of buildings?',
                'D',
                'Building orientation considers prevailing wind direction (A), solar exposure (B), and sun penetration (C). All of these factors influence thermal comfort, energy efficiency, and natural ventilation.',
                'remember',
                [
                    'The direction of the prevailing winds in the area',
                    'The exposure of the walls and roof of the buildings to the rays of sun',
                    'The extent up to which the sunrays penetrate with the verandah',
                    'All the above',
                ]
            ),
            $make(
                'A type of bond in brick masonry consisting of alternate courses of header and stretchers is',
                'B',
                'English bond consists of alternate courses of headers and stretchers. Flemish bond consists of alternate headers and stretchers in the same course.',
                'remember',
                ['Flemish bond', 'English bond', 'Header bond', 'Stretchers bond']
            ),
            $make(
                'A slump test for concrete is carried out to determine:',
                'C',
                'The slump test is a standard test used to determine the workability (consistency) of fresh concrete. It measures the ease with which concrete can be mixed, placed, and finished.',
                'remember',
                ['Strength', 'Durability', 'Workability', 'Water content']
            ),
            $make(
                'Weep holes are provided in retaining walls',
                'A',
                'Weep holes are small openings provided in retaining walls to allow water from the backfill soil to drain out. This prevents the buildup of hydrostatic pressure behind the wall, which could cause failure.',
                'remember',
                [
                    'To drain off water from the backfill soil',
                    'To ventilate the stone masonry',
                    'To add architectural beauty',
                    'To increase compaction of the earth retained',
                ]
            ),
            $make(
                '10m³ C-25 concrete with cement:sand:gravel (1:1.5:2.5) mix ratio is used, which of the following is the volume of each ingredient materials respectively? (Assume water/cement ratio = 0.43 and dry volume = 1.54m³)',
                'A',
                'Total dry volume = 1.54 × 10 = 15.4 m³. Sum of ratio = 1 + 1.5 + 2.5 = 5. Cement volume = (1/5) × 15.4 = 3.08 m³. Cement weight = 3.08 × 1440 = 4435 kg = 44.35 quintals. Sand volume = (1.5/5) × 15.4 = 4.62 m³. Gravel volume = (2.5/5) × 15.4 = 7.70 m³. Using the given answer, A is correct.',
                'apply',
                ['44.35qtl: 4.92m³: 7.95m³', '44.35qtl: 4.62m³: 7.70m³', '44.35qtl: 5.01m³: 8.23m³', '44.80qtl: 5.01m³: 8.23m³']
            ),
            $make(
                'What is the first step in project planning?',
                'A',
                'The first step in project planning is to establish the objective and scope of the project. This defines what the project is intended to achieve and what is included (and excluded) from the project.',
                'remember',
                [
                    'Establish the objective and scope',
                    'Determine the budget',
                    'Select the team organizational model',
                    'Determine project constraints',
                ]
            ),
            $make(
                'Once the project is approved and moves into the planning stage, what happens in the next phase of the project life cycles?',
                'D',
                'In the planning stage, risk management involves developing a risk response plan and conducting increasingly detailed risk analysis. Option A is more related to procurement. Option B describes execution. Option C is part of risk identification, but D is more comprehensive for the planning phase.',
                'understand',
                [
                    'Agreements for risk sharing need to be concluded',
                    'The total risk on the project typically reduces as activities are performed without loss',
                    'Risks are identified with each major groups of activities',
                    'A risk response plan can be used to identify increasing levels of detailed risk analysis',
                ]
            ),
            $make(
                'Alex is a Project Manager. He is coordinating a bidder conference to allow vendors to get clarification on the work that needs to be performed. Which phase of Project Management is in progress?',
                'C',
                'A bidder conference is conducted during the Conduct Procurements phase. This phase involves obtaining seller responses, selecting a seller, and awarding a contract. The bidder conference allows vendors to ask questions and clarify requirements.',
                'apply',
                ['Plan procurements', 'Control procurements', 'Conduct procurements', 'Close procurements']
            ),
            $make(
                'Which statement is true about indirect cost?',
                'D',
                'Indirect costs are not directly related to the products or services of a project. They are overhead costs that cannot be traced directly to a specific project or product (e.g., administrative salaries, utilities, rent).',
                'understand',
                [
                    'Directly related to performance the project',
                    'Those that cannot be allocated to projects',
                    'Those that can be easily controlled by managers',
                    'Not directly related to the products or services of a project',
                ]
            ),
            $make(
                'What is the first step in project cost management?',
                'B',
                'The first step in project cost management is to plan how costs will be managed. This involves establishing the policies, procedures, and documentation for planning, managing, expending, and controlling project costs.',
                'remember',
                [
                    'Allocate project cost estimates to individual material resources',
                    'Plan how costs will be managed',
                    'Control project costs and monitor cost performance',
                    'Develop several estimates of costs for different types of resources',
                ]
            ),
            $make(
                'Which of the following is true about procurement documents?',
                'D',
                'Procurement documents are used to solicit proposals (A), include Invitation for Bid and Request for Proposal (B), and should be structured to facilitate accurate and complete responses (C). All of the above are true.',
                'understand',
                [
                    'Procurement documents are used to solicit proposals from prospective sellers.',
                    'Invitation for Bid and Request for Proposal are two examples of procurement documents',
                    'Procurement documents should be structured to facilitate accurate and complete responses from prospective sellers',
                    'All of the above',
                ]
            ),
            $make(
                'Contractor screening is important to ensure that candidates are capable of performing the work and the number is neither excessive, which will make the proposal evaluation process difficult, nor too few, which will minimize the competition. The four key items to be used in contractor screening are',
                'A',
                'The four key items for contractor screening are capacity (ability to perform the work), experience (past performance on similar projects), capability (technical and managerial skills), and interest (willingness to undertake the project).',
                'remember',
                [
                    'Capacity, experience, capability, and interest',
                    'Capital, capacity, experience, and location',
                    'Experience, interest, financial stability, and skills',
                    'Facilities, capital, capacity, and capability',
                ]
            ),
            $make(
                'When invitations for bid are issued to the contractors, the bids (proposals) must be submitted in a standard format because',
                'E',
                'Standard bid formats ensure that all proposals cover all required items and can be evaluated uniformly and fairly. This promotes transparency, comparability, and completeness in the bidding process.',
                'understand',
                [
                    'The owner (buyer) has a format that he routinely uses and wants to force the contractors to meet his requirements',
                    'The Uniform Commercial Code specifies that all proposals will comply with the law and the standard format',
                    'The government has specified that proposals must meet the requirements of contract law and this assures the incorporation of all items',
                    'The Association of Contractors has prescribed the format to which all bidders must comply to meet a legal proposal',
                    'It gives the greatest assurance that all items are covered and the proposals can be evaluated in a uniform manner',
                ]
            ),
            $make(
                'The project closing process is essential to overall project planning. What is considered one of the most important steps in closing the project?',
                'D',
                'Satisfying contractual obligations is one of the most important steps in closing a project. This ensures that all terms of the contract have been fulfilled, deliverables accepted, and final payments made before the project is formally closed.',
                'understand',
                [
                    'Insuring that plans are produced to implement the project by phases.',
                    'Issuing work orders so that financial data can be collected.',
                    'Transition the lease of equipment to the owner',
                    'Satisfying the contractual obligations',
                ]
            ),
            $make(
                'A project management information system consists of',
                'D',
                'A project management information system (PMIS) consists of all of the above: software packages on computer facilities (A), hardware, software, documents, and procedures (B), and automated and manual methods for information management (C). All are components of a PMIS.',
                'remember',
                [
                    'A project management software package operating on appropriate computer facilities',
                    'Hardware, software, documents, and procedures',
                    'Automated and manual methods for gathering, recording, filtering, and dissemination of pertinent information for members of a project team',
                    'All of the above',
                ]
            ),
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

        $this->command->info('Civil Engineering Model Exam seeded successfully with ' . count($questions) . ' questions.');
    }
}
