<?php

namespace Database\Seeders\Academic;

use App\Models\Exam;
use App\Models\ExamCategory;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\Topic;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PhysicsMidtermSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        try {
            $this->command->info('Seeding Physics Midterm questions...');

            $category = ExamCategory::firstOrCreate(
                ['slug' => 'freshman-exam'],
                [
                    'name' => 'Freshman Exam',
                    'description' => 'Freshman Course Examinations',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );

            $physicsTopic = Topic::firstOrCreate(
                ['topic_name' => 'General Physics'],
                ['created_at' => now(), 'updated_at' => now()]
            );

            $exam = Exam::where('exam_title', 'Physics Midterm Examination')->first();
            if (!$exam) {
                $exam = Exam::create([
                    'exam_title' => 'Physics Midterm Examination',
                    'category_id' => $category->id,
                    'course_id' => 12,
                    'total_time' => 120,
                    'created_by' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            $questions = $this->getQuestions();
            $order = 0;

            DB::beginTransaction();
            try {
                foreach ($questions as $qData) {
                    $order++;
                    $answerText = null;
                    if (!empty($qData['options']) && isset($qData['correct_answer'])) {
                        $answerText = $qData['options'][$qData['correct_answer']] ?? null;
                    }

                    $question = Question::create([
                                                'topic_id' => $physicsTopic->id,
                        'question_text' => $qData['question_text'],
                        'question_type' => $qData['type'],
                        'points' => $qData['points'] ?? 1,
                        'answer' => $answerText,
                        'order_number' => $order,
                        'created_by' => 1,
                        'approved' => true,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);

                    if (!empty($qData['options'])) {
                        foreach ($qData['options'] as $optIndex => $optText) {
                            QuestionOption::create([
                                'question_id' => $question->id,
                                'option_text' => $optText,
                                'is_correct' => $optIndex === $qData['correct_answer'],
                            ]);
                        }

                            DB::table('exam_questions')->insert([
                                'question_id' => $question->id,
                                'exam_id' => $exam->id,
                                'order_number' => $order,
                                'points' => 1,
                            ]);
                    }
                }

                DB::commit();
                $this->command->info("Physics Midterm seeded successfully with {$order} questions!");
            } catch (\Exception $e) {
                DB::rollBack();
                throw $e;
            }
        } catch (\Exception $e) {
            $this->command->error('Error seeding Physics Midterm: ' . $e->getMessage());
            throw $e;
        } finally {
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        }
    }

    private function getQuestions(): array
    {
        return [
            // ===== PART I: TRUE/FALSE (11 questions) =====
            [
                'type' => 'true_false',
                'question_text' => 'The work done by a conservative force along a closed path is always non-zero.',
                'options' => ['True', 'False'],
                'correct_answer' => 1,
            ],
            [
                'type' => 'true_false',
                'question_text' => 'Both momentum and kinetic energy are conserved in a perfectly inelastic collision.',
                'options' => ['True', 'False'],
                'correct_answer' => 1,
            ],
            [
                'type' => 'true_false',
                'question_text' => 'Mechanical energy may not be conserved in an isolated spring-mass system.',
                'options' => ['True', 'False'],
                'correct_answer' => 1,
            ],
            [
                'type' => 'true_false',
                'question_text' => 'Uniformly accelerated motion is possible only on a straight path.',
                'options' => ['True', 'False'],
                'correct_answer' => 1,
            ],
            [
                'type' => 'true_false',
                'question_text' => 'In an adiabatic process, energy is transferred by heat between the system and its surroundings.',
                'options' => ['True', 'False'],
                'correct_answer' => 1,
            ],
            [
                'type' => 'true_false',
                'question_text' => 'All waves carry energy and momentum.',
                'options' => ['True', 'False'],
                'correct_answer' => 0,
            ],
            [
                'type' => 'true_false',
                'question_text' => 'Electromagnetic waves can propagate through a material medium and vacuum.',
                'options' => ['True', 'False'],
                'correct_answer' => 0,
            ],
            [
                'type' => 'true_false',
                'question_text' => 'Kirchhoff\'s first rule (or the junction rule) is based on conservation of energy.',
                'options' => ['True', 'False'],
                'correct_answer' => 1,
            ],
            [
                'type' => 'true_false',
                'question_text' => 'The image formed by a concave lens is always virtual, erect and diminished.',
                'options' => ['True', 'False'],
                'correct_answer' => 0,
            ],
            [
                'type' => 'true_false',
                'question_text' => 'When two bodies are in thermal equilibrium, heat can flow from one body to another.',
                'options' => ['True', 'False'],
                'correct_answer' => 1,
            ],
            [
                'type' => 'true_false',
                'question_text' => 'A magnet is not the only source of a magnetic field.',
                'options' => ['True', 'False'],
                'correct_answer' => 0,
            ],

            // ===== PART II: MULTIPLE CHOICE =====
            // Vectors, Kinematics & Dynamics
            [
                'type' => 'multiple_choice',
                'question_text' => 'Let A = (2m)i + (6m)j - (3m)k and B = (4m)i + (2m)j + (1m)k. Then A·B =',
                'options' => [
                    '(8m)i + (12m)j - (3m)k',
                    '(12m)i - (14m)j - (20m)k',
                    '23 m²',
                    '17 m²',
                ],
                'correct_answer' => 3,
            ],
            [
                'type' => 'multiple_choice',
                'question_text' => 'Two vectors are given by A = 4i - 3j + k and B = -i + j + 4k. Find a vector C such that A - B + C = 0.',
                'options' => [
                    '-4i + 3j - k',
                    '-5i + 4j + 3k',
                    '3i - 2j + 5k',
                    '5i - 4j - 3k',
                    'i - j - 4k',
                ],
                'correct_answer' => 1,
            ],
            [
                'type' => 'multiple_choice',
                'question_text' => 'The inertia of a body tends to cause the body to:',
                'options' => [
                    'speed up',
                    'slow down',
                    'resist any change in its motion',
                    'fall toward Earth',
                ],
                'correct_answer' => 2,
            ],
            [
                'type' => 'multiple_choice',
                'question_text' => 'One of the following is not true according to Newton\'s Laws of motion:',
                'options' => [
                    'To every action there is an equal and opposite reaction.',
                    'A body is said to be in equilibrium if it is either at rest or in uniform motion.',
                    'A freely falling object is in gravitational equilibrium.',
                    'None',
                ],
                'correct_answer' => 2,
            ],
            [
                'type' => 'multiple_choice',
                'question_text' => 'For the system consisting of two blocks, a horizontal force F is applied to block A so that block B does not fall under gravity. Masses: A=16.0kg, B=4.00kg. Frictionless surface. Coefficient of static friction between blocks = 0.50. The magnitude of F is most nearly:',
                'options' => ['50 N', '100 N', '200 N', '400 N', '1600 N'],
                'correct_answer' => 3,
            ],
            [
                'type' => 'multiple_choice',
                'question_text' => 'Just as a car starts to accelerate from 4 m/s with acceleration 1.4 m/s², a bus moving at constant 16 m/s passes it. How long for the car to overtake the bus?',
                'options' => ['17.1 s', '8.6 s', '2.9 s', '14.3 s', 'It will never overtake the bus'],
                'correct_answer' => 0,
            ],
            [
                'type' => 'multiple_choice',
                'question_text' => 'A cannonball is fired with velocity v. At what angle from the ground must it be fired to hit an enemy at the same elevation, distance d away?',
                'options' => [
                    'sin⁻¹(v/gd)',
                    'sin⁻¹(gd/2v)',
                    'sin⁻¹(2gd/v)',
                    '½ sin⁻¹(gd/v²)',
                    'sin⁻¹(gd/v²)',
                ],
                'correct_answer' => 3,
            ],
            [
                'type' => 'multiple_choice',
                'question_text' => 'Which of the following is not true about uniform circular motion?',
                'options' => [
                    'Its acceleration is always radial',
                    'Its tangential speed is constant',
                    'It has uniform velocity',
                    'All',
                    'None',
                ],
                'correct_answer' => 2,
            ],
            [
                'type' => 'multiple_choice',
                'question_text' => 'Object A is fired horizontally while object B is dropped from the same elevation at the same time. Which is true?',
                'options' => [
                    'Object B reaches the ground first',
                    'Object A hits the ground with larger speed',
                    'Both of them reach the ground equally',
                    'Object A covers a larger horizontal range',
                ],
                'correct_answer' => 1,
            ],
            [
                'type' => 'multiple_choice',
                'question_text' => 'Which one of the following motions has non-uniform acceleration?',
                'options' => ['Projectile motion', 'Uniform circular motion', 'Uniform motion', 'None'],
                'correct_answer' => 1,
            ],
            [
                'type' => 'multiple_choice',
                'question_text' => 'For a given projectile motion, the maximum possible range occurs for a launching angle of:',
                'options' => ['45°', '60°', '30°', '72°', 'None'],
                'correct_answer' => 0,
            ],
            [
                'type' => 'multiple_choice',
                'question_text' => 'If a constant force of 100 N is applied for 2 minutes to a 20 kg mass initially at rest, the speed acquired and distance traveled are:',
                'options' => [
                    '60 m/s and 3.6 km',
                    '600 m/s and 36 km',
                    '600 m/s and 72 km',
                    'None',
                ],
                'correct_answer' => 1,
            ],
            [
                'type' => 'multiple_choice',
                'question_text' => 'An elastic collision is one in which:',
                'options' => [
                    'Momentum is not conserved but kinetic energy is conserved',
                    'Total mass is not conserved but momentum is conserved',
                    'Kinetic energy and momentum are both conserved',
                    'Momentum is conserved but kinetic energy is not conserved',
                ],
                'correct_answer' => 2,
            ],
            [
                'type' => 'multiple_choice',
                'question_text' => 'In a 1D collision, a particle of mass 2m collides with mass m at rest. If they stick together, what fraction of initial KE is lost?',
                'options' => ['0', '1/4', '1/3', '1/2', '2/3'],
                'correct_answer' => 2,
            ],
            [
                'type' => 'multiple_choice',
                'question_text' => 'A satellite of mass m orbits a planet of mass M in a circular orbit of radius R. The time for one revolution is:',
                'options' => [
                    'Independent of M',
                    'Proportional to m',
                    'Linear in R',
                    'Proportional to R^(3/2)',
                    'Proportional to R',
                ],
                'correct_answer' => 3,
            ],

            // Fluid Mechanics
            [
                'type' => 'multiple_choice',
                'question_text' => 'A rock weighing 1400 N in air has apparent weight 900 N when submerged in fresh water (998 kg/m³). The volume of the rock is:',
                'options' => ['0.14 m³', '0.60 m³', '0.90 m³', '5.1×10⁻² m³'],
                'correct_answer' => 3,
            ],
            [
                'type' => 'multiple_choice',
                'question_text' => 'Find the ratio of systolic blood pressure 120 mmHg to standard atmospheric pressure (1.01×10⁵ Pa). Density of Hg = 13.6 g/cm³.',
                'options' => ['1.00', '1.16', '0.16', '0.84', '6.31'],
                'correct_answer' => 2,
            ],
            [
                'type' => 'multiple_choice',
                'question_text' => 'In a hydraulic system, left cylinder mass 600 kg, area 800 cm². Right piston area 25 cm². Oil density 0.78 g/cm³. Right side 8 m higher. Force F required to hold equilibrium is:',
                'options' => ['187.5 N', '62.4 N', '209.8 N', '125.1 N', '31 N'],
                'correct_answer' => 4,
            ],
            [
                'type' => 'multiple_choice',
                'question_text' => 'A diver picks up a lead cube of side 10 cm. Density of lead ≈ 11 g/cm³. Force needed to lift it in water is:',
                'options' => ['10 N', '11 N', '50 N', '100 N', '110 N'],
                'correct_answer' => 3,
            ],
            [
                'type' => 'multiple_choice',
                'question_text' => 'A boat displaces 3.63 m³ of fresh water. What volume would it displace in salt water (1024 kg/m³)?',
                'options' => ['3.55 m³', '3.63 m³', '3.72 m³', '7.17 m³', '0.087 m³'],
                'correct_answer' => 0,
            ],
            [
                'type' => 'multiple_choice',
                'question_text' => 'A wood block weighing 71.2 N (SG=0.75) is tied to the bottom of a tank to keep it fully immersed. Tension in the string is:',
                'options' => ['23.7 N', '71.2 N', '94.9 N', '47.5 N', '118.6 N'],
                'correct_answer' => 0,
            ],
            [
                'type' => 'multiple_choice',
                'question_text' => 'A block floats at oil-water interface with 1/4 in oil (800 kg/m³) and 3/4 in water (1000 kg/m³). Block density is:',
                'options' => ['200 kg/m³', '850 kg/m³', '950 kg/m³', '1050 kg/m³', '1800 kg/m³'],
                'correct_answer' => 2,
            ],
            [
                'type' => 'multiple_choice',
                'question_text' => 'A spherical ball of radius R, uniform density ρ, has a concentric hollow cavity of radius r. It just barely floats in water (ρ_w) completely submerged. Inner radius r is:',
                'options' => [
                    'R{(ρ-ρ_w)/ρ}^(1/3)',
                    'R{(ρ+ρ_w)/ρ}^(1/3)',
                    'R{(ρ-ρ_w)/ρ_w}^(1/3)',
                    'R{ρ/ρ_w}^(1/3)',
                    'R(ρ_w/ρ)^(1/3)',
                ],
                'correct_answer' => 0,
            ],
            [
                'type' => 'multiple_choice',
                'question_text' => 'A vertical cylindrical tube radius 1 cm, filled with water 1 m above the bottom stopper. Frictional force to hold the stopper is:',
                'options' => ['3.14 N', '314 N', '31.4 N', '0.62 N', '0 N'],
                'correct_answer' => 0,
            ],
            [
                'type' => 'multiple_choice',
                'question_text' => 'A pressure gauge has spring constant k=60 N/m, piston area 0.50 cm². Connected to gas at gauge pressure 30×10² Pa. Spring compression if region is in vacuum is:',
                'options' => ['25 cm', '10.9 cm', '84.2 cm', '5.92 cm', '19.3 cm'],
                'correct_answer' => 0,
            ],
            [
                'type' => 'multiple_choice',
                'question_text' => 'In a U-shaped tube, water stands 19 cm above interface, oil stands 24 cm above interface. Density of oil (water density 1000 kg/m³) is:',
                'options' => ['1236 kg/m³', '5000 kg/m³', '792 kg/m³', '208 kg/m³', '1000 kg/m³'],
                'correct_answer' => 2,
            ],
            [
                'type' => 'multiple_choice',
                'question_text' => 'An aqueduct pipe goes up a 10 m hill. Bottom speed 2.0 m/s, top speed 1.0 m/s. Closest pressure difference between bottom and top is:',
                'options' => ['1.50×10³ Pa', '9.85×10⁴ Pa', '1.00×10⁵ Pa', '1.02×10⁵ Pa', '9.85×10⁷ Pa'],
                'correct_answer' => 1,
            ],
            [
                'type' => 'multiple_choice',
                'question_text' => 'Incompressible fluid flows through a horizontal pipe radius r, then constriction radius r/2. Pressure in the constriction is:',
                'options' => [
                    'P₀ - (15ρv₀²/2)',
                    'P₀ - (3ρv₀²/2)',
                    'P₀/4',
                    'P₀ + (3ρv₀²/2)',
                    'P₀ + (15ρv₀²/2)',
                ],
                'correct_answer' => 0,
            ],
            [
                'type' => 'multiple_choice',
                'question_text' => 'Water pipe radius decreases from 10 cm to 5 cm. Average velocity in wide region is 4 m/s. Average velocity in narrower region is:',
                'options' => ['16 m/s', '8 m/s', '20 m/s', '2 m/s'],
                'correct_answer' => 0,
            ],

            // Thermodynamics
            [
                'type' => 'multiple_choice',
                'question_text' => 'A system undergoes an adiabatic process in which its internal energy increases by 20 J. Which is true?',
                'options' => [
                    '20 J of work was done on the system',
                    '20 J of work was done by the system',
                    'The system received 20 J of energy as heat',
                    'The system lost 20 J of energy as heat',
                ],
                'correct_answer' => 0,
            ],
            [
                'type' => 'multiple_choice',
                'question_text' => 'How much heat is required to change 2 g of ice at 0°C to water at 40°C? (Lf=80 cal/g, c_w=1 cal/g·°C)',
                'options' => ['160 Cal', '40 Cal', '100 Cal', '200 Cal'],
                'correct_answer' => 3,
            ],
            [
                'type' => 'multiple_choice',
                'question_text' => 'Two bodies are in thermal equilibrium if they have:',
                'options' => ['The same pressure', 'Different temperature', 'The same chemical reaction', 'The same temperature'],
                'correct_answer' => 3,
            ],
            [
                'type' => 'multiple_choice',
                'question_text' => 'At what temperature are Celsius and Fahrenheit scales equal?',
                'options' => ['-50°C', '-40°C', '-30°C', '-20°C'],
                'correct_answer' => 1,
            ],
            [
                'type' => 'multiple_choice',
                'question_text' => 'On a Belay scale, ice-point=20°B and steam-point=150°B. Reading in °B for 15°C is:',
                'options' => ['10°B', '30°B', '40°B', '50°B'],
                'correct_answer' => 2,
            ],
            [
                'type' => 'multiple_choice',
                'question_text' => 'Which one is the correct relation of coefficients of thermal expansion?',
                'options' => ['β=2α', 'γ=3α', '3β=2γ', 'All'],
                'correct_answer' => 3,
            ],
            [
                'type' => 'multiple_choice',
                'question_text' => 'Which one of the following is not a thermodynamic variable?',
                'options' => ['Temperature', 'Volume', 'Pressure', 'None'],
                'correct_answer' => 3,
            ],
            [
                'type' => 'multiple_choice',
                'question_text' => 'The temperature in Fahrenheit corresponding to 253 K is:',
                'options' => ['4°F', '12°F', '-4°F', '-36°F'],
                'correct_answer' => 2,
            ],
            [
                'type' => 'multiple_choice',
                'question_text' => '400 J of heat is added to a system and the system does 100 J of work. The change in internal energy is:',
                'options' => ['300 J', '-500 J', '-300 J', '500 J'],
                'correct_answer' => 0,
            ],
            [
                'type' => 'multiple_choice',
                'question_text' => 'Why does a balloon filled with hot air float?',
                'options' => [
                    'The air expands and becomes more dense',
                    'The air expands and becomes less dense',
                    'There is no difference in density',
                    'None of the above',
                ],
                'correct_answer' => 1,
            ],
            [
                'type' => 'multiple_choice',
                'question_text' => 'In thermodynamics, the internal energy of any system includes:',
                'options' => [
                    'Kinetic energy of translation of molecules',
                    'Rotation of molecules',
                    'Potential energy of molecules',
                    'All of the above',
                ],
                'correct_answer' => 3,
            ],
            [
                'type' => 'multiple_choice',
                'question_text' => 'Heat of any thermodynamic system is:',
                'options' => [
                    'Energy transferred by virtue of a temperature difference',
                    'Energy transferred by macroscopic work',
                    'Energy content of an object',
                    'A temperature difference',
                ],
                'correct_answer' => 0,
            ],
            [
                'type' => 'multiple_choice',
                'question_text' => 'During the time that latent heat is involved in a change of state:',
                'options' => [
                    'The temperature does not change',
                    'The substance always expands',
                    'A chemical reaction takes place',
                    'Molecular activity remains constant',
                ],
                'correct_answer' => 0,
            ],
            [
                'type' => 'multiple_choice',
                'question_text' => 'According to the first law of thermodynamics applied to a gas, the increase in internal energy during any process:',
                'options' => [
                    'Equals the heat input minus the work done on the gas',
                    'Equals the heat input plus the work done on the gas',
                    'Equals the work done on the gas minus the heat input',
                    'All of the above',
                ],
                'correct_answer' => 1,
            ],
            [
                'type' => 'multiple_choice',
                'question_text' => 'The rate of heat flow by conduction through a slab does NOT depend upon the:',
                'options' => [
                    'Temperature difference between opposite faces',
                    'Thermal conductivity of the slab',
                    'Slab thickness',
                    'Cross-sectional area of the slab',
                    'Specific heat of the slab',
                ],
                'correct_answer' => 4,
            ],
            [
                'type' => 'multiple_choice',
                'question_text' => '10°C in degrees Fahrenheit and Kelvin is:',
                'options' => ['20°F, 260 K', '10°F, 210 K', '50°F, 283 K', '50°F, 200 K'],
                'correct_answer' => 2,
            ],
            [
                'type' => 'multiple_choice',
                'question_text' => 'A bimetallic strip bends as temperature changes because:',
                'options' => [
                    'The two metals have different expansion coefficients',
                    'Thermal conductivity differs',
                    'Thickness variations',
                    'Specific heat differs',
                ],
                'correct_answer' => 0,
            ],
            [
                'type' => 'multiple_choice',
                'question_text' => 'Body A has twice the mass and three times the specific heat of body B. Equal heat supplied. A experiences ΔT. Temperature change of B is:',
                'options' => ['ΔT', '3ΔT/2', '2ΔT/3', '6ΔT'],
                'correct_answer' => 3,
            ],
            [
                'type' => 'multiple_choice',
                'question_text' => 'A bimetallic strip of iron and copper is heated (α_Cu < α_Fe). What do you expect?',
                'options' => [
                    'The strip bends upward',
                    'The strip bends downward',
                    'The strip elongates without bending',
                    'The strip contracts without bending',
                ],
                'correct_answer' => 0,
            ],

            // Waves & SHM
            [
                'type' => 'multiple_choice',
                'question_text' => 'Which is not an example of a mechanical wave?',
                'options' => ['Sound wave', 'Water wave', 'Light wave', 'P-type earthquake wave'],
                'correct_answer' => 2,
            ],
            [
                'type' => 'multiple_choice',
                'question_text' => 'A wave where particle motion is parallel to wave motion is called:',
                'options' => ['Transverse Wave', 'Longitudinal Wave', 'Both', 'Neither'],
                'correct_answer' => 1,
            ],
            [
                'type' => 'multiple_choice',
                'question_text' => 'Which one is a characteristic of a wave?',
                'options' => ['Reflection', 'Refraction', 'Interference', 'All'],
                'correct_answer' => 3,
            ],
            [
                'type' => 'multiple_choice',
                'question_text' => 'In the Doppler effect, the frequency heard by an observer:',
                'options' => [
                    'Decreases as the source approaches',
                    'Remains constant as the source approaches',
                    'Increases as the source recedes',
                    'Increases as the source approaches',
                ],
                'correct_answer' => 3,
            ],
            [
                'type' => 'multiple_choice',
                'question_text' => 'For a particle in SHM, when speed v is maximum, acceleration a is:',
                'options' => [
                    'When v is zero, a is zero',
                    'When v is maximum, a is maximum',
                    'When v is maximum, a is zero',
                    'a is zero regardless of v',
                ],
                'correct_answer' => 2,
            ],
            [
                'type' => 'multiple_choice',
                'question_text' => 'A particle in SHM of amplitude 5 cm has maximum speed 20π cm/s. The frequency is:',
                'options' => ['3π Hz', '4π Hz', 'π Hz', '2 Hz'],
                'correct_answer' => 3,
            ],
            [
                'type' => 'multiple_choice',
                'question_text' => 'Which is true about simple harmonic motion (SHM)?',
                'options' => [
                    'Restoring force magnitude is proportional to displacement',
                    'Restoring force direction is opposite to displacement',
                    'Speed is maximum at equilibrium',
                    'All',
                ],
                'correct_answer' => 3,
            ],
            [
                'type' => 'multiple_choice',
                'question_text' => 'The period of SHM does NOT depend on:',
                'options' => [
                    'The amplitude of oscillation',
                    'The spring constant',
                    'The mass',
                    'B and C',
                ],
                'correct_answer' => 0,
            ],
            [
                'type' => 'multiple_choice',
                'question_text' => 'If an oscillator is at x=A at t=0, the position at any time t is:',
                'options' => ['X(t)=A sin ωt', 'X(t)=ωA cosh t', 'X(t)=A cos ωt', 'X(t)=A tan ωt'],
                'correct_answer' => 2,
            ],
            [
                'type' => 'multiple_choice',
                'question_text' => 'When a sound source moves away from a stationary listener:',
                'options' => [
                    'Both wavelength and frequency increase',
                    'Both decrease',
                    'Wavelength increases, frequency decreases',
                    'Wavelength decreases, frequency increases',
                ],
                'correct_answer' => 2,
            ],

            // Optics
            [
                'type' => 'multiple_choice',
                'question_text' => 'When an object is placed at 2f of a convex lens, the image is:',
                'options' => [
                    'Virtual, erect, diminished',
                    'Real, inverted, diminished',
                    'Real, inverted, enlarged',
                    'Real, inverted, same size',
                ],
                'correct_answer' => 3,
            ],
            [
                'type' => 'multiple_choice',
                'question_text' => 'A convex lens has focal length 25.0 cm. Object placed 50.0 cm in front. Image position is:',
                'options' => ['35.0 cm', 'Infinity', '25.0 cm', '50.0 cm'],
                'correct_answer' => 3,
            ],

            // Electricity & Magnetism
            [
                'type' => 'multiple_choice',
                'question_text' => 'The physics of electric charges at rest is called:',
                'options' => ['Current electricity', 'Electrostatics', 'Electronics', 'Magnetism'],
                'correct_answer' => 1,
            ],
            [
                'type' => 'multiple_choice',
                'question_text' => 'If the distance between two equal point charges is halved, the electrostatic force becomes:',
                'options' => ['Doubled', 'Halved', 'One fourth', 'Four times'],
                'correct_answer' => 3,
            ],
            [
                'type' => 'multiple_choice',
                'question_text' => 'A 2 μC charge at origin, identical at (2,0) and (0,2). Magnitude of force on the origin charge is:',
                'options' => ['9.0×10⁻³ N', '6.4×10⁻³ N', '1.3×10⁻² N', '1.8×10⁻² N'],
                'correct_answer' => 2,
            ],
            [
                'type' => 'multiple_choice',
                'question_text' => 'The electric field strength at the midpoint of two equal like charges (q) separated by distance 2r is:',
                'options' => ['kq/r²', '0', '1', 'kq/r'],
                'correct_answer' => 1,
            ],
            [
                'type' => 'multiple_choice',
                'question_text' => 'As the temperature of a copper wire increases, its resistance:',
                'options' => ['Increases', 'Decreases', 'Remains constant', 'Neither'],
                'correct_answer' => 0,
            ],
            [
                'type' => 'multiple_choice',
                'question_text' => 'Two resistors have series resistance 9 Ω and parallel resistance 2 Ω. Their resistances are:',
                'options' => ['5 Ω and 4 Ω', '3 Ω and 6 Ω', '1 Ω and 8 Ω', '2 Ω and 7 Ω'],
                'correct_answer' => 1,
            ],
            [
                'type' => 'multiple_choice',
                'question_text' => 'Which is NOT a way to induce emf?',
                'options' => [
                    'Changing the magnetic field magnitude with time',
                    'Changing the area of the loop in the field',
                    'Changing the orientation of the loop in the field',
                    'None',
                ],
                'correct_answer' => 3,
            ],
            [
                'type' => 'multiple_choice',
                'question_text' => 'Which is an application of Faraday\'s Law?',
                'options' => ['Generator', 'Transformer', 'Both A and B', 'None'],
                'correct_answer' => 2,
            ],
            [
                'type' => 'multiple_choice',
                'question_text' => 'A circular loop is dropped toward a horizontal wire carrying current to the left. Direction of induced current in the loop:',
                'options' => ['Clockwise', 'Counterclockwise', 'Zero', 'Impossible to determine'],
                'correct_answer' => 1,
            ],
            [
                'type' => 'multiple_choice',
                'question_text' => 'For maximum magnetic flux through a loop, the magnetic field should be:',
                'options' => [
                    'Perpendicular to the loop',
                    'No component perpendicular to the loop',
                    'A and B',
                    'None',
                ],
                'correct_answer' => 0,
            ],
            [
                'type' => 'multiple_choice',
                'question_text' => 'An electron at rest in field B and a proton moving parallel to field at speed v. Magnetic forces on them are:',
                'options' => [
                    'Force on proton=evB, force on electron=0',
                    'Force on proton=0, force on electron=0',
                    'Force on proton=max, force on electron=0',
                    'Force on proton=0, force on electron=evB',
                ],
                'correct_answer' => 1,
            ],
            [
                'type' => 'multiple_choice',
                'question_text' => 'Which equation for electric power is INCORRECT?',
                'options' => ['P=I²R', 'P=V²/R', 'P=IV', 'P=V²R'],
                'correct_answer' => 3,
            ],
            [
                'type' => 'multiple_choice',
                'question_text' => 'Objects A and B repel, B and C repel. Which is true?',
                'options' => [
                    'A and B have opposite charges',
                    'A and C have opposite charges',
                    'A, B, and C have the same charge',
                    'B and C have opposite charges',
                ],
                'correct_answer' => 2,
            ],
            [
                'type' => 'multiple_choice',
                'question_text' => '9.0 V across R₁ gives current I. Same voltage across R₂ gives twice the current. Ratio R₁/R₂ is:',
                'options' => ['2', '1/2', '4', '1'],
                'correct_answer' => 0,
            ],
            [
                'type' => 'multiple_choice',
                'question_text' => 'A cylindrical rod has resistance R, length L, diameter D. If both L and D are doubled, new resistance is:',
                'options' => ['4R', '2R', 'R', 'R/2'],
                'correct_answer' => 3,
            ],
            [
                'type' => 'multiple_choice',
                'question_text' => 'Battery with internal resistance 1.5 Ω, emf 20 V, connected to external 10 Ω. Potential difference across external resistor is:',
                'options' => ['17.4 V', '20 V', '13.3 V', '11.5 V'],
                'correct_answer' => 0,
            ],
            [
                'type' => 'multiple_choice',
                'question_text' => 'How to calculate electric field between two points F and G in a uniform field?',
                'options' => [
                    'Divide distance by voltage',
                    'Divide voltage by square of distance',
                    'Multiply distance by voltage',
                    'Divide voltage by distance',
                ],
                'correct_answer' => 3,
            ],
            [
                'type' => 'multiple_choice',
                'question_text' => 'Positive charge at x=-5 cm, negative charge at x=+5 cm. What happens to electric field at x=0?',
                'options' => ['It decreases', 'It increases', 'It will be zero', 'It won\'t change'],
                'correct_answer' => 1,
            ],
            [
                'type' => 'multiple_choice',
                'question_text' => 'A cell of emf E delivers charge Q to an external circuit. Which is correct?',
                'options' => [
                    'Energy dissipation in external circuit is EQ',
                    'Energy dissipation within the cell is EQ',
                    'Total energy delivered by the cell is EQ',
                    'External resistance is EQ',
                ],
                'correct_answer' => 2,
            ],
            [
                'type' => 'multiple_choice',
                'question_text' => 'How can you quadruple the electric force between two charged particles?',
                'options' => [
                    'Double the distance and double the product of charges',
                    'Halve the distance or quadruple the product of charges',
                    'Double each charge with same distance',
                    'Double each charge and double the distance',
                ],
                'correct_answer' => 1,
            ],
            [
                'type' => 'multiple_choice',
                'question_text' => 'To produce current with a coil and bar magnet you can:',
                'options' => [
                    'Put the coil close to the magnet',
                    'Move both coil and magnet together',
                    'Move either the coil or the magnet',
                    'A and B',
                    'B and C',
                ],
                'correct_answer' => 2,
            ],
            [
                'type' => 'multiple_choice',
                'question_text' => 'Energy to bring charge q=-8.8 nC from infinity to 5.5 cm from point charge Q is 13 mJ. Potential at final position is:',
                'options' => ['-1.12 MV', '+1.5 MV', '-0.66 MV', '-1.5 MV'],
                'correct_answer' => 3,
            ],

            // ===== PART III: SHORT ANSWER / FILL-IN-THE-BLANK (as essay type) =====
            [
                'type' => 'essay',
                'question_text' => 'State the Zeroth law of thermodynamics.',
                'points' => 2,
            ],
            [
                'type' => 'essay',
                'question_text' => 'State the First law of thermodynamics.',
                'points' => 2,
            ],
            [
                'type' => 'essay',
                'question_text' => 'State Faraday\'s law of electromagnetic induction.',
                'points' => 2,
            ],
            [
                'type' => 'essay',
                'question_text' => 'State Lenz\'s law.',
                'points' => 2,
            ],
            [
                'type' => 'essay',
                'question_text' => 'State and explain the Work-energy theorem.',
                'points' => 2,
            ],
            [
                'type' => 'essay',
                'question_text' => 'What is the Center of mass of a system?',
                'points' => 2,
            ],
            [
                'type' => 'essay',
                'question_text' => 'A particle of charge 4e traveling at speed v perpendicular to field B experiences force F. The force on an electron traveling at v/2 perpendicular to field B/2 is:',
                'points' => 2,
            ],
            [
                'type' => 'essay',
                'question_text' => 'A spring is cut into three equal parts. If its original force constant was k, then the force constant of each new spring is:',
                'points' => 2,
            ],
            [
                'type' => 'essay',
                'question_text' => 'A seismic wave travels at 100 m/s with frequency 25 Hz. The wavelength is:',
                'points' => 2,
            ],
            [
                'type' => 'essay',
                'question_text' => 'Increasing the distance by a factor of four from a point charge changes the potential by a factor of:',
                'points' => 2,
            ],
            [
                'type' => 'essay',
                'question_text' => 'A milliammeter reads 20 mA. Number of electrons passing through in 10 seconds is:',
                'points' => 2,
            ],
            [
                'type' => 'essay',
                'question_text' => 'Two identical resistors in parallel with a 12 V battery. Total current is 3 A. Resistance of each resistor is:',
                'points' => 2,
            ],
            [
                'type' => 'essay',
                'question_text' => 'Power cable X: resistance R, current I. Cable Y: resistance 2R, current I/2. Ratio of power dissipated in X to Y is:',
                'points' => 2,
            ],
            [
                'type' => 'essay',
                'question_text' => 'A split-branch parallel network carries total 5.0 A into paths of 1.0 Ω, 2.0 Ω (with ammeter), and 5.0 Ω. Reading on the ammeter is:',
                'points' => 2,
            ],
            [
                'type' => 'essay',
                'question_text' => 'Maximum torque on a 200-turn circular coil of radius 0.45 m carrying 1.4×10⁻³ A in a uniform 0.25 T field is:',
                'points' => 2,
            ],
            [
                'type' => 'essay',
                'question_text' => 'Two identical charges separated by distance d. The electric field midway between them is:',
                'points' => 2,
            ],
            [
                'type' => 'essay',
                'question_text' => 'When heat enters a system, its temperature changes by 40°C. The change in Fahrenheit is:',
                'points' => 2,
            ],
            [
                'type' => 'essay',
                'question_text' => 'Direction of induced current in a flat horizontal loop if downward B field into the page is decreasing over time:',
                'points' => 2,
            ],
            [
                'type' => 'essay',
                'question_text' => 'Net magnetic flux through a horizontal circular coil positioned parallel to a straight current-carrying wire is:',
                'points' => 2,
            ],
            [
                'type' => 'essay',
                'question_text' => '_________ is the thermal energy supplied to overcome molecular attraction during a phase change.',
                'points' => 2,
            ],
            [
                'type' => 'essay',
                'question_text' => 'A particle in SHM has KE=5 J and PE=3 J at one point. At x=A, its KE is ___ and PE is ___.',
                'points' => 2,
            ],
            [
                'type' => 'essay',
                'question_text' => 'A temperature rise of 50°C corresponds to ___ °F and ___ K.',
                'points' => 2,
            ],
            [
                'type' => 'essay',
                'question_text' => 'Three liquids A(12°C), B(18°C), C(28°C). A+B mix→16°C, B+C mix→23°C. Final temperature of A+C mixture is:',
                'points' => 2,
            ],

            // ===== PART IV: WORKOUT PROBLEMS (as essay type) =====
            [
                'type' => 'essay',
                'question_text' => 'Two blocks m₁=12kg and m₂=18kg connected by rope are dragged by F=60N on a smooth horizontal surface. Calculate: a) acceleration, b) tension in the rope.',
                'points' => 5,
            ],
            [
                'type' => 'essay',
                'question_text' => 'A ball of mass m is launched at 45° by a spring of constant k compressed by d. Show that horizontal distance x = kd²/(mg).',
                'points' => 5,
            ],
            [
                'type' => 'essay',
                'question_text' => 'A 6kg particle is subject to a force peaking at 6N from x=5 to x=9 and ramping to 0 at x=14. Find work done: a) 0→5m, b) 5→10m, c) 10→15m, d) speed at 5m if started from rest.',
                'points' => 5,
            ],
            [
                'type' => 'essay',
                'question_text' => 'Three particles at corners of a right triangle: m₁=4kg at origin, m₂=2kg at x=8m, m₃=2kg at y=6m from m₂. Find center of mass.',
                'points' => 5,
            ],
            [
                'type' => 'essay',
                'question_text' => 'A cylindrical water tower (d=3m) supplies water 35m high through a 5cm pipe at 2×10⁻³ m³/s, connected to a 2.5cm pipe at 5m height. Calculate: A) pressure in narrow pipe at 5m, B) speed in narrow pipe. (P_atm=101.3kPa, ρ=1000kg/m³, g=10m/s²)',
                'points' => 5,
            ],
            [
                'type' => 'essay',
                'question_text' => 'A tank filled with water to height H. A hole at depth h below surface. Show that horizontal distance x where water lands is 2√[h(H-h)].',
                'points' => 5,
            ],
            [
                'type' => 'essay',
                'question_text' => 'In a PV diagram, ΔU_AC=+800J, work along ABC=-500J. Find: a) heat added from A→B→C, b) work from C→D if P_A=5P_C, c) heat exchanged from C→D→A.',
                'points' => 5,
            ],
            [
                'type' => 'essay',
                'question_text' => 'A 0.050kg metal bar at 200°C is immersed in 0.400kg water at 20°C. Final equilibrium temperature is 22.4°C. Find specific heat of metal. (c_water=4186 J/kg·°C)',
                'points' => 5,
            ],
            [
                'type' => 'essay',
                'question_text' => 'A 4kg object on a spring oscillates with ω=0.5 rad/s, amplitude 1.0m. Find: a) total energy, b) maximum speed, c) position where speed = 1/4 of maximum.',
                'points' => 5,
            ],
            [
                'type' => 'essay',
                'question_text' => 'A 680g block on a spring (k=65 N/m) is pulled 11cm and released. Calculate: i) angular frequency, ii) time period, iii) maximum speed, iv) total mechanical energy.',
                'points' => 5,
            ],
            [
                'type' => 'essay',
                'question_text' => 'Four identical charges q=4×10⁻⁶ C at corners of a square of side L=√8 m. A) Find E at Z=2m above center. B) Force on +q at that point. C) Potential energy of four-charge distribution. (K=9×10⁹ Nm²/C²)',
                'points' => 5,
            ],
            [
                'type' => 'essay',
                'question_text' => 'Three point charges q₁=-64μC, q₂=100μC, q₃=36μC at corners of a rectangle (8m×6m). Find: a) net E-field at origin, b) total electric potential at origin, c) total potential energy.',
                'points' => 5,
            ],
            [
                'type' => 'essay',
                'question_text' => 'Two charges q₁=-6μC and q₂=+6μC at two vertices of an equilateral triangle (a=10cm). Find magnitude and direction of net E-field at the third vertex.',
                'points' => 5,
            ],
            [
                'type' => 'essay',
                'question_text' => 'Use Kirchhoff\'s Rules for a multi-loop DC circuit with R₁=330Ω, R₂=560Ω, R₃=560Ω, R₄=1000Ω, V₁=1.5V, V₂=1.5V, V₃=2.5V. Find: A) currents in each branch, B) voltage drops across resistors, C) net V_AB.',
                'points' => 5,
            ],
            [
                'type' => 'essay',
                'question_text' => 'A 25cm conductive rod moves at 5.0 m/s perpendicular to a 0.25T field into the page. Calculate: a) magnetic force on an electron, b) induced electric field, c) potential difference across rod ends, d) speed for 1.0V potential difference.',
                'points' => 5,
            ],
        ];
    }
}
