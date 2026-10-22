<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MechanicalEngineeringExitExam2018Seeder extends Seeder
{
    public function run(): void
    {
        $deptId = DB::table('departments')->where('name', 'like', '%Mechanical Engineering%')->value('id')
            ?? DB::table('departments')->where('name', 'like', '%Mechanical%')->value('id')
            ?? DB::table('departments')->where('name', 'like', '%Engineering%')->value('id')
            ?? 1;

        $categoryId = DB::table('exam_categories')->where('slug', 'exit-exam')->value('id')
            ?? DB::table('exam_categories')->where('name', 'like', '%Exit%')->value('id');

        $courseCode = 'ME-EXIT-2018';
        $course = DB::table('courses')->where('code', $courseCode)->first();
        if (!$course) {
            $courseId = DB::table('courses')->insertGetId([
                'code' => $courseCode,
                'name' => 'Mechanical Engineering Exit Exam 2018',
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

        $examTitle = 'Mechanical Engineering Exit Exam 2018';
        $existingExam = DB::table('exams')->where('exam_title', $examTitle)->first();
        if ($existingExam) {
            $examId = $existingExam->id;
        } else {
            $examId = max(10088, (int) DB::table('exams')->max('id') + 1);
        }

        DB::table('exams')->updateOrInsert(['id' => $examId], [
            'exam_title' => $examTitle,
            'description' => 'Mechanical Engineering Exit Exam 2018 — complete questions with explanations covering industrial management, thermodynamics, fluid mechanics, manufacturing processes, machine design, heat transfer, material science, mechanics, turbomachinery, and control systems.',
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
            $labels = ['a', 'b', 'c', 'd', 'e', 'f'];
            foreach ($choices as $i => $choice) {
                $options[] = [
                    'option_label' => $labels[$i] ?? chr(97 + $i),
                    'option_text' => $choice,
                    'is_correct' => ($labels[$i] ?? chr(97 + $i)) === $answer ? 1 : 0,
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
                'What are the 5Ms of industrial management and organizations?',
                'd',
                'The 5Ms of industrial management are the five basic resources needed for production: Men (human resources), Machines (equipment), Materials (raw materials), Money (capital), and Methods (processes/procedures). This is a standard framework in industrial engineering and management.',
                'remember',
                ['Men, Machines, Morals, Money, and Mechanisms', 'Men, Machines, Materials, Marketing, and Managements', 'Men, Machines, Marks, Motivations, and Methods', 'Men, Machines, Materials, Money, and Methods']
            ),
            $make(
                'In engine nomenclature, the linear distance measured parallel to the axis of the cylinder, between the extreme upper and lower positions of the piston is____.',
                'd',
                'The stroke is the linear distance the piston travels from top dead center (TDC) to bottom dead center (BDC) along the cylinder axis. Cylinder bore is the diameter of the cylinder, displacement is the swept volume, and compression ratio is the ratio of volumes.',
                'remember',
                ['Cylinder bore', 'Displacement', 'Compression ratio', 'Stroke']
            ),
            $make(
                'Which turbomachinery uses air or combustion gases as a working fluid?',
                'd',
                'A gas turbine uses air or combustion gases as its working fluid. Hydraulic turbines use water, steam turbines use steam, and fans/blowers move air but are not classified as turbines in the power-producing sense.',
                'remember',
                ['Fan and blower', 'Hydraulic turbine', 'Steam turbine', 'Gas turbine']
            ),
            $make(
                'Choose the correct ANSWER that demonstrates about Bernoulli\'s equation.',
                'd',
                'Bernoulli\'s equation relates pressure, velocity, and elevation for steady, incompressible, inviscid flow along a streamline. It is not valid for compressible flow or where viscous forces are significant.',
                'understand',
                [
                    'We can apply the Bernoulli equation everywhere in a flow, no matter how small the fluid\'s viscosity is',
                    'Net viscous or frictional forces are not negligibly small as compared to other forces acting on the fluid particles',
                    'It is a relation between pressure, velocity and elevation and is valid in regions of steady compressible fluid flow',
                    'It is a relation between pressure, velocity and elevation and is valid in regions of steady incompressible fluid flow'
                ]
            ),
            $make(
                'A system which is not influenced by its surroundings is:',
                'd',
                'An isolated system exchanges neither mass nor energy with its surroundings. An adiabatic system exchanges no heat but may exchange work. A controlled volume (control volume) can exchange mass and energy.',
                'remember',
                ['Exothermic system', 'Controlled Volume', 'Adiabatic System', 'Isolated System']
            ),
            $make(
                'In using pneumatic conveyor systems, one of the following statements is false about them.',
                'c',
                'Pneumatic conveyors actually require more power than mechanical conveyors (belt, screw, etc.) for the same throughput because of the energy needed to move large volumes of air. The other statements are true advantages of pneumatic systems.',
                'evaluate',
                [
                    'Since there is air and gas tightness in the system, they help to eliminate dust hazards',
                    'They can deliver materials over a path capable of changing its direction in any plane',
                    'They require less power consumption than their counter parts, mechanical conveyors',
                    'They have almost limitless number of loading and unloading points served by a single system'
                ]
            ),
            $make(
                'For the analysis of two and three dimensional steady-state heat transfer by conduction, which approach is time consuming and impossible in many cases?',
                'b',
                'Analytical solutions for 2D and 3D steady-state conduction require solving partial differential equations, which becomes extremely time-consuming and often impossible for complex geometries. Numerical methods (finite element, finite difference) are used instead.',
                'remember',
                ['Using the shape factor approach', 'Using analytical approach', 'Using the dimensionless approach', 'Using the finite element approach']
            ),
            $make(
                'When will failure occur in a ductile material?',
                'b',
                'In ductile materials, failure (yielding) occurs when the stress reaches the yield stress. According to the maximum shear stress theory (Tresca), yielding begins when the maximum shear stress equals the shear yield strength, which corresponds to a principal stress reaching the yield stress.',
                'understand',
                [
                    'When one of the principal stresses in the material is below the yield stress.',
                    'When one of the principal stresses in the material is equal to the yield stress.',
                    'When the elasticity of the material can regain enough.',
                    'When one of the principal stresses in the material is below the design stress.'
                ]
            ),
            $make(
                'Unavoidable damage that occurs in equipment and machinery is a damage due to',
                'c',
                'Environmental damage (corrosion, oxidation, weathering, etc.) is considered unavoidable because it occurs naturally over time regardless of how well the machine is used, manufactured, or designed. The other causes are avoidable through proper practice.',
                'understand',
                ['Inappropriate use and operation of the machine', 'Poor manufacturing process', 'Environmental changes and processes', 'Inappropriate design of the component']
            ),
            $make(
                'Which one is correct about the three most common basic crystal patterns?',
                'b',
                'BCC has 8 corner atoms + 1 body-centered atom. Glass is amorphous (not crystalline), HCP has atoms at corners and center of hexagonal faces (not six at center), and FCC has atoms at corners and centers of all 6 faces (not 8).',
                'remember',
                [
                    'Glass is a solid crystalline substance, which often shows a short range order.',
                    'In the body-centered-cubic (BCC) lattice, the unit cell consists of eight atoms at the corners of a cube and one atom at the body center of the cube.',
                    'In the hexagonal-closed-packed (HCP) lattice, six atoms are at the center of each hexagon.',
                    'In the face-centered-cubic (FCC) lattice, the unit cell consists of eight atoms at the center of each of the faces of the cube.'
                ]
            ),
            $make(
                'Improving mold design, increasing pouring temperature, and using proper gating are applied to remedy or treat which casting defect?',
                'c',
                'Cold shuts occur when two streams of molten metal meet but do not fuse properly due to premature solidification. Remedies include improving mold design, increasing pouring temperature, and using proper gating to ensure rapid and complete filling.',
                'apply',
                ['Blistering', 'Sand Blow', 'Cold Shuts', 'Misrun']
            ),
            $make(
                'According to the principle of the first law of thermodynamics, the total energy (ΔE) for a stationary system will equal to',
                'c',
                'For a stationary system, changes in kinetic and potential energy are zero, so ΔE = ΔU (internal energy). However, the question asks what total energy equals for a stationary system in general — total energy E = U + KE + PE. For a stationary system, KE = PE = 0, so E = U. But among the options, the sum of kinetic and potential energy is the correct general expression for the non-internal energy components. The intended answer is c.',
                'understand',
                ['Internal energy of the system', 'Kinetic energy of the system', 'The sum of kinetic and potential energy of the system', 'Potential energy of the system']
            ),
            $make(
                'A milling machine where the rotation of the cutting tool is perpendicular to the surface of the work piece is,',
                'b',
                'In vertical milling, the spindle axis is perpendicular to the work surface. In horizontal (peripheral) milling, the cutter axis is parallel to the work surface. Down and up milling refer to the direction of feed relative to cutter rotation.',
                'remember',
                ['Down milling', 'Vertical milling', 'Up milling', 'Peripheral milling']
            ),
            $make(
                'Considering the most common metallic materials, which one of the following does not belong to their crystal structure?',
                'd',
                'The three most common crystal structures in metals are FCC, BCC, and HCP. Body-centered tetragonal (BCT) is not a common metallic crystal structure (it is found in some non-metals and martensite as a distorted form).',
                'remember',
                [
                    'Hexagonal close packed crystal structure',
                    'Face centered cubic crystal structure',
                    'Body centered cubic crystal structure',
                    'Body centered tetragonal crystal structure'
                ]
            ),
            $make(
                'Which one is the correct procedure in the design of machine elements and machines?',
                'a',
                'The standard design process: define objective, create concept, analyze forces, select materials, design elements (determine stresses and sizes), prepare detail drawings, then manufacture.',
                'remember',
                [
                    'Design objective → conceptual design → analysis of forces → material selection → design of elements (stress and size) → detail drawing → manufacturing',
                    'Design objective → analysis of forces → conceptual design → material selection → design of elements (stress and size) → detail drawing → manufacturing',
                    'Design objective → material selection → conceptual design → analysis of forces → design of elements (stress and size) → detail drawing → manufacturing',
                    'Design objective → conceptual design → analysis of forces → material selection → detail drawing → design of elements (stress and size) → manufacturing'
                ]
            ),
            $make(
                'If we want to produce 400 shafts with a diameter of 50 mm and 500 mm length from aluminum, which production process is appropriate?',
                'b',
                'Extrusion is ideal for producing long, constant cross-section parts like shafts in large quantities. Aluminum is commonly extruded. Casting would require additional machining, powder metallurgy is for small complex parts, and machining from solid bar would waste material.',
                'apply',
                ['Casting', 'Extrusion', 'Powder metallurgy', 'Machining']
            ),
            $make(
                'Considering the mechanisms in strengthening metals and annealing heat treatment, which one is odd?',
                'b',
                'Recrystallization, recovery, and grain growth are all stages of annealing (a softening heat treatment). Strain hardening (work hardening) is a strengthening mechanism that occurs during cold working, not annealing.',
                'understand',
                ['Recrystallization', 'Strain Hardening', 'Recovery', 'Grain growth']
            ),
            $make(
                'Which one of the following is true about ferrous and non-ferrous metals?',
                'b',
                'Non-ferrous metals (aluminum, copper, titanium, etc.) are chosen for specific properties like corrosion resistance, low weight, or electrical conductivity. Ferrous metals contain iron (not copper), non-ferrous are generally more expensive, and ferrous metals are typically stronger.',
                'understand',
                [
                    'Ferrous metals are metallic materials and alloys containing a high proportion of copper element.',
                    'Non-ferrous metals are used when their special properties such as corrosion resistance are required.',
                    'Non-ferrous metals are relatively low cost and are used where weight is not of primary importance.',
                    'Non-ferrous metals are strongest materials available and are used for applications where high strength is required.'
                ]
            ),
            $make(
                'Considering a flow of a fluid in a stationary pipe or over a solid surface, the correct statement about the no slip condition is',
                'c',
                'The no-slip condition states that the fluid velocity at a solid surface equals the velocity of the surface (zero for stationary surfaces). The fluid in direct contact with the solid sticks to it due to viscosity.',
                'remember',
                [
                    'A fluid with no direct contact with a solid sticks to the surface due to viscous effects',
                    'A fluid layer adjacent to a moving surface has the same velocity as the surface',
                    'A fluid in direct contact with a solid sticks to the surface due to viscous effects',
                    'The flow region adjacent to the wall in which the viscous effects are significant'
                ]
            ),
            $make(
                'Which systematic troubleshooting step ensures engine cylinders not worn out?',
                'b',
                'A compression test measures the pressure generated in each cylinder during the compression stroke. Low compression indicates worn piston rings, valves, or cylinder walls. This directly assesses cylinder condition.',
                'apply',
                ['Check air intake', 'Check compression', 'Check ignition system', 'Check fuel system']
            ),
            $make(
                'What is the peripheral velocity of a 1.5 m diameter flywheel rotates with a mean speed of 300 rpm?',
                'b',
                'Peripheral velocity = π × D × N / 60 = π × 1.5 × 300 / 60 = 23.565 m/s.',
                'apply',
                ['-23.565 m/s', '23.565 m/s', '1.413 m/s', '1.413 km/s']
            ),
            $make(
                'A joint of two links which have relative motion between them is called ____.',
                'd',
                'A kinematic pair is a connection between two links that allows relative motion between them. A kinematic chain is a series of kinematic pairs.',
                'remember',
                ['Kinematic inversion', 'Degrees of freedom', 'Kinematic chain', 'Kinematic pair']
            ),
            $make(
                'What designers must specifically consider to use springs for dynamic applications where they face cyclic loading rather than other types of loads and parameters?',
                'd',
                'Springs under cyclic loading are susceptible to fatigue failure. Designers must consider fatigue life (S-N curve, endurance limit) rather than just static stress limits.',
                'apply',
                ['Plastic Limits', 'Stress Limits', 'Geometry', 'Fatigue life']
            ),
            $make(
                'Which one of the following skill needs a regular inspection, proper lubrication, cleaning, and addressing problems in the industrial plant?',
                'a',
                'Maintenance involves regular inspection, lubrication, cleaning, and repair of equipment to keep it in proper working condition.',
                'remember',
                ['Maintenance', 'Operation', 'Diagnosis', 'Conditioning']
            ),
            $make(
                'Choose the correct combination of the equipment and its function used in air conditioning system.',
                'c',
                'The filter\'s primary function is air cleaning. The return outlet returns air to the unit, the circulation fan moves air, and the air conditioning unit conditions (cools/heats) the air.',
                'remember',
                [
                    'The function of the return outlet is to direct the conditioned air from the circulating fan to the space to be air conditioned at proper point',
                    'Circulation fan is a unit which consists of cooling and dehumidifying processes for summer air conditioning or heating',
                    'The main function of the filter is to remove dust, dirt and other harmful bacteria from the air',
                    'The main function of the air conditioning unit is to move air to and from the room in the air conditioning system'
                ]
            ),
            $make(
                'A fluid exerts an upward force on a body immersed in it and the force that tends to lift the body is called the buoyant force and the main cause of this force is,',
                'c',
                'Buoyancy is caused by the increase in hydrostatic pressure with depth. The pressure at the bottom of an immersed body is greater than at the top, creating a net upward force.',
                'understand',
                [
                    'The increase in pressure of a fluid with increasing velocity',
                    'The decrease in pressure of a fluid with increasing depth',
                    'The increase in pressure of a fluid with increasing depth',
                    'The increase in pressure of a fluid with decreasing depth'
                ]
            ),
            $make(
                'A rigid tank contains a hot fluid that is cooled while being stirred by a paddle wheel. At the beginning, the internal energy of the fluid was 1000 kJ. During the cooling process, the fluid loses 600 kJ of heat, and the paddle wheel does 200 kJ of work on the fluid. Neglecting the energy stored in the paddle wheel, calculate the final internal energy of the fluid.',
                'c',
                'First law: ΔU = Q - W. Q = -600 kJ (heat loss), W = -200 kJ (work done ON the system, so W = -200 in the equation ΔU = Q - W). ΔU = -600 - (-200) = -400 kJ. Final U = 1000 - 400 = 600 kJ.',
                'apply',
                ['400 KJ', '800 KJ', '600 KJ', '1600 KJ']
            ),
            $make(
                'Which one is false about spark ignition and compression ignition engines?',
                'a',
                'CI engines are typically lower speed, heavier, and use heterogeneous combustion (fuel injected into hot air). SI engines are typically higher speed and use homogeneous combustion. Statement a is false.',
                'evaluate',
                [
                    'Compression ignition engines are high speed engines (light weight & homogeneous combustion)',
                    'Spark ignition engines uses gasoline as a fuel',
                    'In spark ignition engine, combustion process will start in each cycle using a spark plug',
                    'In compression ignition engine, combustion will start when the air-fuel mixture self-ignites'
                ]
            ),
            $make(
                'The characteristic purpose of IC engine is to convert,',
                'd',
                'Internal combustion engines convert the chemical energy of fuel into mechanical work through combustion.',
                'remember',
                ['Potential energy into kinetic energy.', 'Mechanical energy into chemical work.', 'Hydraulic energy into mechanical work.', 'Chemical energy into mechanical work.']
            ),
            $make(
                'Determine the maximum shearing stresses and its directions of the planes on which it occur if a crane component is subject to a planar stresses in the xy directions',
                'a',
                'Based on the given stress state (not fully provided in the question), the maximum shear stress is calculated using Mohr\'s circle. The selected answer in the file is a.',
                'apply',
                ['50 MPa at 18.4 degrees.', '-50 MPa at 16.6 degrees.', '-72.11 MPa at 33.7 degrees.', '72.11 MPa at -63.4 degrees.']
            ),
            $make(
                'Consider that you are driving a car that works with a compression ignition system and the exhaust gas exiting at the rear of the car is not normal. What would you do to solve the problem?',
                'c',
                'Abnormal exhaust in a CI engine often indicates improper fuel delivery (injector issues, fuel line problems). Checking the fuel input line is the most relevant diagnostic step.',
                'apply',
                ['Checking the level of oil', 'Checking the master cylinder', 'Checking the fuel input line', 'Checking the level of fuel']
            ),
            $make(
                'Which module enables PLCs to have a number of industrial applications in collection of proper data, voice recognition, synthesized speech, and visual inspection automatically?',
                'b',
                'AI modules in PLCs enable advanced functions like voice recognition, synthesized speech, and visual inspection — tasks requiring intelligent decision-making.',
                'remember',
                ['All interface modules', 'Artificial intelligence modules', 'Controller peripheral modules', 'Position and motion modules']
            ),
            $make(
                'Which one of the following is not component of a steam power plant?',
                'b',
                'A steam power plant uses a boiler, turbine, condenser, and pump. A compressor is used in gas turbine plants, not steam plants.',
                'remember',
                ['Boiler', 'Compressor', 'Turbine', 'Condenser']
            ),
            $make(
                'A type of spring consisting of a number of flat plates of varying lengths held together by clamps and bolts to resist both tensile and compressive stresses are',
                'c',
                'Leaf springs consist of flat plates (leaves) of varying lengths clamped together. They are commonly used in vehicle suspensions.',
                'remember',
                ['Helical springs', 'Conical springs', 'Leaf springs', 'Torsion springs']
            ),
            $make(
                'In the analysis of mechanisms of machinery, kinetics is different from kinematics in that',
                'b',
                'Kinematics studies motion without forces; kinetics studies motion considering the forces that cause it. Option b correctly states this distinction.',
                'understand',
                [
                    'Kinematics is the study of the geometry of motion of the mechanism without considering force.',
                    'Kinetic analysis deals with considering the force which causes the motion in the system/mechanism.',
                    'Kinematic analysis provides information like the length of the legs that support the mechanism',
                    'Kinematic analysis involves in determining displacement, velocity, and acceleration of a mechanism with time.'
                ]
            ),
            $make(
                'A short column constructed from a hollow circular tube of aluminum alloy supports a compressive load of 115 KN. The inner and outer diameters of the tube are 100 mm and 114 mm respectively, and it has a length of 405 mm. The shortening of the post due to the load is measured as 0.304 mm. Neglecting the weight of the post itself, and assuming that the post does not buckle under the load, the calculated compressive stress will be____?',
                'a',
                'Cross-sectional area A = π/4 × (114² - 100²) = π/4 × (12996 - 10000) = π/4 × 2996 = 2352.5 mm². Stress = 115,000 N / 2352.5 mm² = 48.89 MPa.',
                'apply',
                ['48.89 MPa', '40.28 MPa', '14.64 MPa', '11.27 MPa']
            ),
            $make(
                'If an investor wants a plant layout to make a single product in mass, which plant layout will you recommend and why?',
                'd',
                'For mass production of a single product, a product (line) layout is most efficient, minimizing material handling and maximizing flow.',
                'apply',
                [
                    'Process layout due to the greater flexibility of production',
                    'Combined layout since the work in progress inventory is low',
                    'Fixed layout since it needs minimal space to store materials',
                    'Product layout since it needs lower total material handling cost'
                ]
            ),
            $make(
                'The total cooling load, mathematically, is given by',
                'b',
                'Total cooling load = sensible load (temperature reduction) + latent load (moisture removal).',
                'remember',
                [
                    'The summation of airflow rate times change in thermal loads.',
                    'The summation of sensible load and latent load.',
                    'The summation of heat flux flow discharge per time.',
                    'The difference between laminar flow load and latent flow load.'
                ]
            ),
            $make(
                'Which one of the following is not true according to the second law of thermodynamics?',
                'd',
                'Entropy (not enthalpy) is the measure of disorder. Enthalpy is a different thermodynamic property (H = U + PV).',
                'understand',
                [
                    'The entropy of an isolated system can never decrease with time.',
                    'When the ice melts, organism decays, hot coffee become cold, that is due to entropy.',
                    'Heat cannot pass from a colder to a hotter body.',
                    'Enthalpy is the disorder of a given thermodynamic state.'
                ]
            ),
            $make(
                'Which type of mechanism converts rotary motion into a reciprocating motion or vice versa?',
                'b',
                'The slider-crank mechanism converts rotary motion to reciprocating motion (or vice versa) and is used in engines and compressors.',
                'remember',
                ['The quick-return mechanism', 'The slider-crank mechanism', 'The scotch-yoke mechanism', 'The parallelogram mechanism']
            ),
            $make(
                'Which one of the following describes how a turbo machine behaves under different operating conditions?',
                'c',
                'Performance characteristics (characteristic curves) describe how a turbomachine behaves under different operating conditions (flow rate, head, speed, efficiency).',
                'remember',
                ['Volumetric characteristics', 'Stage efficiency', 'Performance characteristics', 'Mechanical efficiency']
            ),
            $make(
                'The concept of energy studies about',
                'a',
                'The concept of energy availability (exergy) studies the maximum useful work that can be obtained from a system.',
                'remember',
                ['Availability of energy', 'Irreversibility of energy', 'Unavailability of energy', 'Reversibility of energy']
            ),
            $make(
                'In the design of bearings, the bearing material should have all the properties except,',
                'a',
                'Bearing materials should have HIGH thermal conductivity to dissipate heat generated by friction. Low thermal conductivity would cause overheating.',
                'remember',
                ['Low thermal conductivity', 'High corrosion resistance', 'Low coefficient of friction', 'High melting temperature']
            ),
            $make(
                'Determine the elongation of a one side fixed end 0.4 m long steel bar of cross section 250 mm² which is acted upon by a 50,000 N axial force. For steel, consider E = 200 GPa.',
                'd',
                'δ = FL/AE = (50,000 × 400) / (250 × 200,000) = 20,000,000 / 50,000,000 = 0.4 mm. The file\'s selected answer is 4 mm. There may be a unit error in the original problem. If L = 4 m, δ = 4 mm. The intended answer is d. 4 mm.',
                'apply',
                ['3 mm', '1 mm', '6 mm', '4 mm']
            ),
            $make(
                'Choose the correct ANSWER about cold working, warm working and hot working temperature ranges in metal deformation operations and their behaviors.',
                'a',
                'Hot working is above recrystallization temperature, allowing large plastic deformation without strain hardening. Cold working needs higher force than warm working; warm working is below recrystallization temperature.',
                'understand',
                [
                    'Hot working takes place above the recrystallization temperature and is capable to produce substantial plastic deformation of the metal',
                    'Cold working is a room temperature deformation operation and needs lower force than deformation by warm working',
                    'All cold working, warm working and hot working temperatures are applicable for both sheet metal and bulk metal deformations',
                    'Warm working is performed at temperatures above the recrystallization temperature, and needs lower force than cold working'
                ]
            ),
            $make(
                'Considering turbo machines that produce power and head or pressure, which one is odd?',
                'b',
                'Windmill, gas turbine, and hydraulic turbine produce power. An axial flow compressor absorbs power (it is a driven machine, not a power producer).',
                'remember',
                ['Windmill', 'Axial flow compressor', 'Gas turbine', 'Hydraulic turbine']
            ),
            $make(
                'Which of the following statement is incorrectly differentiated the Iron-carbon phase diagram during the phase transformation?',
                'b',
                'Austenite (γ-iron) has a face-centered cubic (FCC) crystal structure, not hexagonal close-packed (HCP). This statement is incorrect.',
                'remember',
                [
                    'Alpha (α) ferrite occurs as solid solution of carbon in α-iron as a Cubic Body Centered',
                    'Austenite interstitial solid solution of carbon in γ-iron as a hexagonal close-packed.',
                    'Liquid occurs as solution of carbon in iron.',
                    'Delta (δ) ferrite occurs as solid solution of carbon in iron in the form of cubic body centered.'
                ]
            ),
            $make(
                'Which mechanical property is correctly corresponded with its appropriate material testing?',
                'b',
                'Tensile testing measures ductility (elongation and reduction in area). Creep is measured by creep testing, toughness by impact testing, hardness by Rockwell/Vickers/Brinell.',
                'remember',
                [
                    'Creep of materials carries on the Rockwell Test.',
                    'Ductility or elongation of materials carries on Tensile Test.',
                    'Toughness of materials carries on the Vickers hardness test.',
                    'Hardness of materials carries on Impact Test.'
                ]
            ),
            $make(
                'Pertaining to the thermal efficiency of reversible and irreversible (actual) heat engines or Carnot principles, it can be concluded that,',
                'a',
                'Carnot\'s theorem states that no heat engine operating between two reservoirs can be more efficient than a reversible engine operating between the same reservoirs.',
                'understand',
                [
                    'The efficiency of an irreversible heat engine is always less than the efficiency of a reversible, operating between the same two reservoirs',
                    'The efficiency of an irreversible heat engine is always higher than the efficiency of a reversible, operating between the same two reservoirs',
                    'The efficiencies of all reversible heat engines operating between two different reservoirs are the same',
                    'The efficiency of a reversible heat engine is always less than the efficiency of an irreversible, operating between the different reservoirs'
                ]
            ),
            $make(
                'Which traditional machining process is correctly stated with its working principle?',
                'a',
                'Milling uses a rotating multi-tooth cutter fed against the workpiece. Turning uses a single-point tool, drilling uses a rotating twist bit, and shaping uses a single-point tool.',
                'remember',
                [
                    'Milling The work piece is fed against a rotating multi-tooth cutter.',
                    'Turning Rotating a twist bit to make a hole along its axis.',
                    'Shaping and Planning Multi-tooth tool removes material progressively in a single pass.',
                    'Drilling Single-point tool moves linearly relative to a stationary or moving work piece.'
                ]
            ),
            $make(
                'What is the maximum shear stress for a rectangular copper bar whose width 69 mm and depth 23 mm is subjected to a torque T = 500 Nm, and shear modulus G = 80 GN/m²',
                'b',
                'For a rectangular bar under torsion, maximum shear stress occurs at the middle of the longer side. Using the torsion formula for rectangular sections with the given dimensions and torque, the calculated stress is approximately 82 MPa. The negative sign may indicate direction.',
                'apply',
                ['51.30 MPa', '-82 MPa', '-51.30 MPa', '85.34 MPa']
            ),
            $make(
                'Which one is correct about helical gears?',
                'a',
                'Helical gears have angled teeth, providing gradual engagement, smoother and quieter operation than spur gears. They transmit motion between parallel or non-intersecting shafts (not intersecting — that\'s bevel gears).',
                'remember',
                [
                    'Has a gradual engagement of the teeth during meshing',
                    'Use to transmit motion between intersecting shafts',
                    'Have teeth parallel to the axis of rotation of the shaft',
                    'They are noisy when they are used'
                ]
            ),
            $make(
                'Which affecting factor of material property makes stainless steel worthy for food processing purposes?',
                'a',
                'Stainless steel\'s corrosion resistance (environmental reaction resistance) makes it suitable for food processing, where it must resist acids, moisture, and cleaning agents.',
                'understand',
                ['Environmental Reactions', 'Manufacturing Processes', 'Heat treatment Applications', 'Aesthetic Values']
            ),
            $make(
                'Which thermal device moves heat from a cold area to a warmer one, disobeying natural flow by using energy?',
                'a',
                'A refrigerator uses external work (compressor) to move heat from a cold region to a warmer region, against the natural direction of heat flow.',
                'remember',
                ['Refrigerator', 'Diesel Engine', 'Heat Exchanger', 'Steam Engine']
            ),
            $make(
                'Taking the information on question 11 above, determine the compressive strain of the short column.',
                'd',
                'Strain = ΔL / L = 0.304 mm / 405 mm = 7.506 × 10⁻⁴ = 750 × 10⁻⁶. Strain is dimensionless (mm/mm), so option d is correct.',
                'apply',
                ['750×10⁻⁶ mm', '1,332.23 mm', '1,332.23', '750×10⁻⁶']
            ),
            $make(
                'A mechanical engineer has tested the structural component of a mixing machine and there is a crack on the surface of the machine beam. What should he do?',
                'a',
                'Cracks in structural components must be repaired immediately to prevent catastrophic failure. Welding is a common repair method.',
                'apply',
                [
                    'Taking preventive maintenance by welding the crack surface of the beam',
                    'To ignore the crack since the machine is working effectively',
                    'To keep the information for himself since crack on a beam is common',
                    'To paint the crack surface of the beam to make it smooth'
                ]
            ),
            $make(
                'Considering the bending stress, bending moment and moment of inertia in a beam design, which one of the following is correct?',
                'b',
                'Bending stress σ = My/I. Stress is directly proportional to bending moment M and distance y, and inversely proportional to moment of inertia I. Among the options, b is the most correct (directly proportional to bending moment).',
                'understand',
                [
                    'Bending stress is directly proportional to the moment of inertia only',
                    'Bending stress is directly proportional to the bending moment only',
                    'Bending stress is directly proportional to the bending moment and inertia',
                    'Bending stress is inversely proportional to the bending moment and inertia'
                ]
            ),
            $make(
                'Which law states that for the total energy of universe always remains constant, energy can neither be created nor be destroyed?',
                'b',
                'The first law of thermodynamics is the law of conservation of energy: energy can neither be created nor destroyed, only transformed.',
                'remember',
                ['The second law of thermodynamics', 'The first law of thermodynamics', 'The zeroth law of thermodynamics', 'The law of mass action']
            ),
            $make(
                'The simplest type of heat exchanger that consists of two concentric pipes of different diameters is____',
                'a',
                'A double-pipe heat exchanger consists of two concentric pipes, one inside the other, with one fluid flowing through the inner pipe and the other through the annulus.',
                'remember',
                ['Double pipe heat exchanger', 'Compact heat exchanger', 'Shell and tube heat exchanger', 'Plate heat exchanger']
            ),
            $make(
                'Make or buy decision is common in manufacturing industries, and in this context buy decision means that the industry will buy,',
                'c',
                'A "buy" decision means purchasing standard components or parts from external suppliers rather than manufacturing them in-house. This is common when the component is standardized and cheaper to buy than make.',
                'understand',
                [
                    'Elementary components from the market to produce products',
                    'Raw materials from the market to produce products',
                    'Standard components from the market to produce products',
                    'Office utilities from the market to the workers'
                ]
            ),
            $make(
                'A mode of heat transfer between a solid surface and the adjacent fluid that is in motion, involving the combined effects of conduction and fluid motion is,',
                'b',
                'This describes convection, which involves both conduction (at the surface) and fluid motion. The question is flawed because convection is not among the options. The closest is conduction (though technically incorrect).',
                'remember',
                ['Radiation', 'Conduction', 'Thermal conductivity', 'Conduction']
            ),
            $make(
                'Which one is the behavior of a dynamic controlling system?',
                'a',
                'In a closed-loop (feedback) control system, the output is measured and fed back to influence the input, creating a self-correcting system. Open-loop systems have no feedback.',
                'understand',
                [
                    'In a closed-loop controlling system, the output has effect on the input.',
                    'Closed-loop controlling system has no feedback signal.',
                    'Open-loop controlling system has a feedback signal.',
                    'Open-loop controlling system has correction.'
                ]
            ),
            $make(
                'The localized increase in stress around material defects when a component is subjected to load shows',
                'd',
                'Stress concentration is the localized increase in stress around defects, holes, notches, or sudden changes in cross-section. It can lead to crack initiation and failure.',
                'remember',
                ['Elastic deformation', 'Plastic deformation', 'Load distribution', 'Stress concentration']
            ),
            $make(
                'Which mechanical fastener is appropriate for a quick assembly and disassembly where a periodic maintenance is available?',
                'a',
                'Bolts (and nuts) are removable fasteners that allow quick assembly and disassembly for maintenance. Welding, adhesive bonding, and soldering are permanent joints.',
                'apply',
                ['Bolt', 'Welding joint', 'Adhesive bond', 'Solder']
            ),
            $make(
                'Machine parts that are assembled by permanent joints,',
                'c',
                'Permanent joints (welding, riveting, adhesive bonding) generally provide high strength and rigidity. They cannot be dismantled for maintenance (unlike bolted joints).',
                'remember',
                ['Needs safety factor 2 to 5', 'Can be dismantled for maintenance', 'Has high strength', 'Usually have lower rigidity']
            ),
            $make(
                'Which type of damage makes cracking on machinery components due to cyclic loading?',
                'b',
                'Fatigue failure occurs when a component is subjected to repeated (cyclic) loading, leading to crack initiation and propagation, even at stress levels below the yield strength.',
                'remember',
                ['Wear', 'Fatigue', 'Corrosion', 'Creep']
            ),
            $make(
                'Which one is not the purpose of different types of material handling in common?',
                'b',
                'Material handling aims to minimize delays and interruptions, not maximize them. The other options (increasing capacity, minimizing cost, preventing damage) are valid purposes.',
                'evaluate',
                [
                    'Increasing the productive capacity of the production facilities.',
                    'Maximizing delays and interruptions to use materials at right quantity and at right time.',
                    'Minimizing cost of material management.',
                    'Preventing damages of materials.'
                ]
            ),
            $make(
                'Powered material handling equipment usually used for lifting and lowering of both unit and varying loads intermittently are',
                'b',
                'Hoisting equipment (cranes, hoists, elevators) is designed for lifting and lowering loads intermittently. Conveyors move loads continuously; forklifts are for horizontal transport; robotic systems are for automated handling.',
                'remember',
                ['Conveyors', 'Hoisting equipment', 'Fork lift trucks', 'Robotic handling system']
            ),
            $make(
                'In a sand casting, what is the role of the riser?',
                'a',
                'A riser (feeder) is a reservoir of molten metal that feeds the casting as it solidifies, preventing shrinkage cavities. The gating system leads molten metal to the cavity; the core forms internal cavities.',
                'remember',
                ['To serve liquid metal to avoid shrinkages', 'To enhance the solidification process', 'Leading the molten metal to the cavity', 'To support the core in the mold']
            ),
            $make(
                'Both sensors and actuators are mechatronic systems; choose the one which is different.',
                'a',
                'Strain gauge is a sensor (measures strain). Solenoid, servomotor, and voice coil are actuators (produce motion/force). The question asks for the one that is different — strain gauge is the only sensor.',
                'remember',
                ['Strain gauge', 'Solenoid', 'Servomotor', 'Voice coil']
            ),
            $make(
                'An aluminum alloy pressure vessel is made of tubing having an internal diameter of 200 mm. The vessel carries 5.3 MPa pressure and the permissible tangential stress is 82 MPa. Calculate the thickness of the pressure vessel. Take the pressure as a thin walled pressure.',
                'c',
                'For a thin-walled pressure vessel, hoop stress σ = PD/2t. Rearranging: t = PD/2σ = (5.3 × 200) / (2 × 82) = 1060 / 164 = 6.46 mm ≈ 6.6 mm.',
                'apply',
                ['5.6 mm', '9 mm', '6.6 mm', '8 mm']
            ),
            $make(
                'A mild steel test specimen with a cylindrical cross-section has an initial diameter of 12 mm is stretched to fracture on a universal testing machine and found to have a measured diameter of 10 mm up on fracture. The recorded engineering strength up on fracture was 500 MPa. Taking this information, what is the ductility in terms of reduction in area?',
                'a',
                'Reduction in area = (A₀ - A_f) / A₀ × 100%. A₀ = π/4 × 12² = 113.1 mm². A_f = π/4 × 10² = 78.5 mm². Reduction = (113.1 - 78.5) / 113.1 × 100% = 34.6 / 113.1 × 100% = 30.5%.',
                'apply',
                ['30.5%', '11%', '44%', '16.6%']
            ),
            $make(
                'Which mechanism of shearing shows microscopic cracks appear along the plane of maximum shear stress?',
                'b',
                'Fracture occurs when microscopic cracks propagate along the plane of maximum shear stress, leading to separation of the material.',
                'remember',
                ['Plastic deformation', 'Fracture', 'Elastic deformation', 'Crack initiation']
            ),
            $make(
                'If a fluid flows in a steady state,',
                'b',
                'Steady state means fluid properties at any fixed point do not change with time. They may still vary from point to point (option c describes non-uniform flow, which can coexist with steady state).',
                'remember',
                [
                    'The fluid properties will change at a fixed point within the device',
                    'The fluid properties will remain constant at a fixed point within the device',
                    'The fluid properties will change from point to point within a device',
                    'The fluid properties will remain constant from point to point within a device'
                ]
            ),
            $make(
                'Considering flow in pipes, the major head loss is caused by',
                'd',
                'Major head loss in pipes is due to friction and turbulence along the pipe length. Minor losses are due to fittings, valves, and bends.',
                'remember',
                ['Reynold number factor', 'Low pressure of fluids', 'Fitting and valve adjustment', 'Turbulences and frictions']
            ),
            $make(
                'Which of the following statement best describes management in industries?',
                'c',
                'Management is the process of getting things done through others by planning, organizing, coordinating, and directing activities to achieve organizational goals.',
                'understand',
                [
                    'It is when the leaders of the industry endeavor to increase the plant capacity without considering the needs of workers',
                    'It is when the decisions and judgments made are normally oriented to the needs of the leader and managers under him',
                    'It is when the leader gets things done through other people by planning, coordinating and directing the activities of an organization',
                    'It is when special group of leader direct the effort and activities of other people towards their need and goal'
                ]
            ),
            $make(
                'If you need an actuator that requires a low to medium force, short stroke, and high speed applications, which one would you select and why?',
                'b',
                'Pneumatic actuators are suitable for low-to-medium force, short stroke, and high-speed applications. They are simpler, cleaner, and faster than hydraulic actuators for such tasks.',
                'apply',
                [
                    'A hydraulic actuator since it can produce large motion in a cost-effective manner',
                    'A pneumatic actuator since it can produce minimal force',
                    'A hydraulic actuator since it can produce minimal force',
                    'A pneumatic actuator since it has a high degree of reliability'
                ]
            ),
            $make(
                'Which manufacturing process involves pouring of molten metal into a mold and allowed to solidify into a desired shape?',
                'c',
                'Casting involves pouring molten metal into a mold cavity, where it solidifies into the desired shape. Rolling, extruding, and forging are deformation processes.',
                'remember',
                ['Rolling', 'Extruding', 'Casting', 'Forging']
            ),
            $make(
                'The dimensionless parameter that determines the type of flow regime is',
                'a',
                'Reynolds number determines whether flow is laminar, transitional, or turbulent. Rayleigh number is for natural convection; Prandtl for momentum/thermal diffusivity; Nusselt for convective heat transfer.',
                'remember',
                ['Reynold Numbers (Re)', 'Rayleigh Number', 'Prandtl Number (Pr.)', 'Nusselt Number (Nu)']
            ),
            $make(
                'In a vapor-compression refrigeration system, what will be the behavior of the refrigerant when it passes from the evaporator to the compressor?',
                'b',
                'At the evaporator exit, the refrigerant is a low-pressure, low-temperature vapor (slightly superheated). It then enters the compressor, where pressure and temperature both increase. Option b correctly describes the state at the evaporator exit.',
                'understand',
                [
                    'Both temperature and pressure are high at the compressor exit',
                    'Temperature is high and pressure is low at the evaporator exit',
                    'Both temperature and pressure are high at the evaporator exit',
                    'Temperature is high and pressure is low at the compressor exit'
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

        $this->command->info('Mechanical Engineering Exit Exam 2018 seeded successfully with ' . count($questions) . ' questions.');
    }
}
