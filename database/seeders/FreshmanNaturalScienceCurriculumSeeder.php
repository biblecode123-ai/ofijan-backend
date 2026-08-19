<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Chapter;
use App\Models\Topic;
use App\Models\SubTopic;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class FreshmanNaturalScienceCurriculumSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        SubTopic::truncate();
        Topic::truncate();
        Chapter::truncate();
        Course::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $courses = [
            [
                'name' => 'Communicative English Language Skills I',
                'code' => 'FLEn 1011',
                'chapters' => [
                    ['title' => 'Unit 1: Study Skills', 'topics' => [['title' => '1.1 Listening', 'subtopics' => ['What is a lecture?']], ['title' => '1.2 Grammar Focus', 'subtopics' => ['Modals and infinitives for giving advice']], ['title' => '1.3 Reading', 'subtopics' => ['Reading for study']], ['title' => '1.4 Grammar Focus', 'subtopics' => ['Present perfect tense']]]],
                    ['title' => 'Unit 2: Health and Fitness', 'topics' => [['title' => '2.1 Listening', 'subtopics' => ['Zinedine Zidane']], ['title' => '2.2 Grammar Focus', 'subtopics' => ['Conditionals']], ['title' => '2.3 Reading', 'subtopics' => ['Health and fitness']], ['title' => '2.4 Vocabulary', 'subtopics' => ['Guessing meaning from context']]]],
                    ['title' => 'Unit 3: Cultural Values', 'topics' => [['title' => '3.1 Listening', 'subtopics' => ['Cultural tourism']], ['title' => '3.2 Grammar Focus', 'subtopics' => ['Tenses in contrast (Present, Past, Perfect)']], ['title' => '3.3 Grammar Strategies', 'subtopics' => ['Improving grammar knowledge']], ['title' => '3.4 Reading', 'subtopics' => ['The Awramba community']]]],
                    ['title' => 'Unit 4: Wildlife', 'topics' => [['title' => '4.1 Listening', 'subtopics' => ['Human-wildlife interaction']], ['title' => '4.2 Reading', 'subtopics' => ['Africa’s wild animals']], ['title' => '4.3 Vocabulary', 'subtopics' => ['Denotative and connotative meanings']], ['title' => '4.4 Grammar Focus', 'subtopics' => ['Conditionals revised']]]],
                    ['title' => 'Unit 5: Population', 'topics' => [['title' => '5.1 Listening', 'subtopics' => ['Population density']], ['title' => '5.2 Reading', 'subtopics' => ['Population pyramid']], ['title' => '5.3 Vocabulary', 'subtopics' => ['Collocation']], ['title' => '5.4 Grammar Focus', 'subtopics' => ['Voice (Active and Passive)']]]],
                ],
            ],
            [
                'name' => 'General Physics (Phys 1011)',
                'code' => 'Phys 1011',
                'chapters' => [
                    ['title' => 'Chapter 1: Preliminaries', 'topics' => [['title' => '1.1 Physical Quantities & Measurement', 'subtopics' => ['1.1.1 Physical quantities', '1.1.2 SI Units', '1.1.3 Conversion']], ['title' => '1.2 Uncertainty', 'subtopics' => ['1.2.1 Significant digits']], ['title' => '1.3 Vectors', 'subtopics' => ['1.3.1 Representation', '1.3.2 Addition', '1.3.3 Components']], ['title' => '1.4 Unit Vector', 'subtopics' => ['1.4.2 Finding a Unit Vector']]]],
                    ['title' => 'Chapter 2: Kinematics and Dynamics of Particles', 'topics' => [['title' => '2.1 Kinematics in One and Two Dimensions', 'subtopics' => ['2.1.1 Displacement, velocity, acceleration', '2.1.2 Constant Acceleration', '2.1.3 Free Fall', '2.1.4 Projectile Motion']], ['title' => '2.2 Particle Dynamics and Planetary Motion', 'subtopics' => ['2.2.1 Force', '2.2.2 Type of Forces', '2.2.3 Newton’s Laws', '2.2.4 Circular Motion', '2.2.5 Universal Gravitation', '2.2.6 Kepler’s Laws']], ['title' => '2.3 Work, Energy and Linear Momentum', 'subtopics' => ['2.3.1 Work and Energy', '2.3.2 Power', '2.3.3 Linear Momentum', '2.3.4 Collisions', '2.3.5 Center of Mass']]]],
                    ['title' => 'Chapter 3: Fluid Mechanics', 'topics' => [['title' => '3.1 Bulk Matter', 'subtopics' => ['3.1 Properties of Bulk Matter']], ['title' => '3.2 Static Fluids', 'subtopics' => ['3.2 Density and Pressure']], ['title' => '3.3 Archimedes\' Principles', 'subtopics' => ['3.3.1 Archimedes\' principle']], ['title' => '3.4 Moving Fluids', 'subtopics' => ['3.4.1 Bernoulli’s Equation']]]],
                    ['title' => 'Chapter 4: Heat and Thermodynamics', 'topics' => [['title' => '4.1 Temperature', 'subtopics' => ['4.1 Zeroth law of Thermodynamics']], ['title' => '4.2 Expansion', 'subtopics' => ['4.2 Thermal Expansion']], ['title' => '4.3 Core Concepts', 'subtopics' => ['4.3 Heat, Work, and Internal Energy']], ['title' => '4.4 Specific/Latent Heat', 'subtopics' => ['4.4 Specific Heat and Latent Heat']], ['title' => '4.5 Heat Transfer', 'subtopics' => ['4.5 Heat Transfer Mechanisms']], ['title' => '4.6 First Law', 'subtopics' => ['4.6 First Law of Thermodynamics']]]],
                    ['title' => 'Chapter 5: Oscillations, Waves and Optics', 'topics' => [['title' => '5.1 SHM', 'subtopics' => ['5.1 Simple Harmonic Motion']], ['title' => '5.2 Pendulum', 'subtopics' => ['5.2 The simple Pendulum']], ['title' => '5.3 Waves', 'subtopics' => ['5.3 Characteristics']], ['title' => '5.4 Resonance', 'subtopics' => ['5.4 Resonance']], ['title' => '5.5 Doppler Effect', 'subtopics' => ['5.5 The Doppler Effect']], ['title' => '5.6 Optics', 'subtopics' => ['5.6 Lenses and Mirrors']]]],
                    ['title' => 'Chapter 6: Electromagnetism and Electronics', 'topics' => [['title' => '6.1 Coulomb’s Law', 'subtopics' => ['6.1 Electric Fields']], ['title' => '6.2 Potential', 'subtopics' => ['6.2 Electric Potential']], ['title' => '6.3 Circuits', 'subtopics' => ['6.3 Current/Ohm’s Law']], ['title' => '6.4 Circuits', 'subtopics' => ['6.4 Power']], ['title' => '6.5 Circuits', 'subtopics' => ['6.5 Kirchhoff’s Rule']], ['title' => '6.6 Magnetism', 'subtopics' => ['6.6 Flux']], ['title' => '6.7 Magnetism', 'subtopics' => ['6.7 Induction']], ['title' => '6.8 Electronics', 'subtopics' => ['6.8 Semiconductors']], ['title' => '6.9 Electronics', 'subtopics' => ['6.9 Diodes']], ['title' => '6.10 Electronics', 'subtopics' => ['6.10 Transistors']]]],
                    ['title' => 'Chapter 7: Cross Cutting Applications of Physics', 'topics' => [['title' => '7.1 Science and Tech', 'subtopics' => ['7.1 Agriculture']], ['title' => '7.2 Science and Tech', 'subtopics' => ['7.2 Industry']], ['title' => '7.3 Science and Tech', 'subtopics' => ['7.3 Health']], ['title' => '7.4 Science and Tech', 'subtopics' => ['7.4 Space']], ['title' => '7.5 Science and Tech', 'subtopics' => ['7.5 Power']]]],
                ],
            ],
            [
                'name' => 'Geography of Ethiopia and the Horn (GeES 1011)',
                'code' => 'GeES 1011',
                'chapters' => [
                    ['title' => 'Chapter 1: Introduction', 'topics' => [['title' => '1.1 Geography Basics', 'subtopics' => ['1.1.1 Meaning', '1.1.2 Scope, Approaches, and Themes']], ['title' => '1.2 Ethiopia Overview', 'subtopics' => ['1.2.1 Location', '1.2.2 Size', '1.2.3 Shape']], ['title' => '1.3 Map Reading', 'subtopics' => ['Basic Principles of Map Reading']]]],
                    ['title' => 'Chapter 2: The Geology of Ethiopia and the Horn', 'topics' => [['title' => '2.2 Processes', 'subtopics' => ['2.2 Endogenic and Exogenic Forces']], ['title' => '2.3 Time Scale', 'subtopics' => ['2.3 Age Dating Techniques']], ['title' => '2.4 Landform Evolution', 'subtopics' => ['2.4 Precambrian to Cenozoic']], ['title' => '2.5 Resources', 'subtopics' => ['2.5 Mineral facts and Potential Sites']]]],
                    ['title' => 'Chapter 3: The Topography of Ethiopia and the Horn', 'topics' => [['title' => '3.2 Physiographic Divisions', 'subtopics' => ['3.2.1 Western Highlands/Lowlands', '3.2.2 SE Highlands/Lowlands', '3.2.3 Rift Valley']], ['title' => '3.3 Relief Impacts', 'subtopics' => ['Biophysical and Socioeconomic Conditions']]]],
                    ['title' => 'Chapter 4: Drainage Systems and Water Resources', 'topics' => [['title' => '4.2 Major Systems', 'subtopics' => ['4.2 Pattern Influences']], ['title' => '4.3 Resources', 'subtopics' => ['4.3.1 Rivers', '4.3.2 Lakes', '4.3.3 Subsurface Water']], ['title' => '4.4 Potentials', 'subtopics' => ['Development in Ethiopia']]]],
                    ['title' => 'Chapter 5: The Climate of Ethiopia and the Horn', 'topics' => [['title' => '5.2 Elements/Controls', 'subtopics' => ['5.2.1 Controls of Weather and Climate']], ['title' => '5.3 Distribution', 'subtopics' => ['5.3 Spatiotemporal Patterns']], ['title' => '5.5 Climate Change', 'subtopics' => ['5.5.1 Trends', '5.5.2 Causes', '5.5.3 Consequences', '5.5.4 Responses']]]],
                    ['title' => 'Chapter 6: Natural Resources', 'topics' => [['title' => '6.2 Soils', 'subtopics' => ['6.2 Types and Degradation']], ['title' => '6.3 Vegetation', 'subtopics' => ['6.3 Distribution']], ['title' => '6.4 Wildlife', 'subtopics' => ['6.4 Conservation Challenges']]]],
                    ['title' => 'Chapter 7: Population', 'topics' => [['title' => '7.2 Data', 'subtopics' => ['7.2 Uses/Sources']], ['title' => '7.3 Dynamics', 'subtopics' => ['7.3 Fertility, Mortality, and Migration']], ['title' => '7.5-7.7 Characteristics', 'subtopics' => ['7.5 Distribution', '7.6 Socio-cultural', '7.7 Settlement']]]],
                    ['title' => 'Chapter 8: Economic Activities', 'topics' => [['title' => '8.2-8.7 Sectors', 'subtopics' => ['8.2 Mining', '8.3 Forestry', '8.4 Fishery', '8.5 Agriculture', '8.6 Manufacturing', '8.7 Service']]]],
                ],
            ],
            [
                'name' => 'Logic and Critical Thinking (PHIL 1011)',
                'code' => 'PHIL 1011',
                'chapters' => [
                    ['title' => 'Chapter 1: Introducing Philosophy', 'topics' => [['title' => 'Lesson 1-2 Basics', 'subtopics' => ['Meaning and Nature']], ['title' => 'Lesson 3 Fields', 'subtopics' => ['3.1 Metaphysics', '3.2 Epistemology']], ['title' => 'Lesson 4 Fields', 'subtopics' => ['4.1 Axiology', '4.2 Logic']], ['title' => 'Lesson 5 Importance', 'subtopics' => ['5. Importance of Learning']]]],
                    ['title' => 'Chapter 2: Basic Concepts of Logic', 'topics' => [['title' => 'Lesson 1-2 Arguments', 'subtopics' => ['1. Arguments, Premises, Conclusions', '2. Recognizing Argumentative Passages']], ['title' => 'Lesson 3-4 Types/Evaluation', 'subtopics' => ['3.1 Deduction', '3.2 Induction', '3.3 Differentiation', '4.1 Evaluating Deductive', '4.2 Evaluating Inductive']]]],
                    ['title' => 'Chapter 3: Logic and Language', 'topics' => [['title' => 'Lesson 1-2 Meaning', 'subtopics' => ['1. Philosophy of Language/Nature of Meaning', '2. Functions and Extension']], ['title' => 'Lesson 3-5 Definition', 'subtopics' => ['3. Types and Purposes', '4. Techniques', '5. Lexical Criteria']]]],
                    ['title' => 'Chapter 4: Basic Concepts of Critical Thinking', 'topics' => [['title' => 'Lesson 1-2 Basics', 'subtopics' => ['Meaning and Standards']], ['title' => 'Lesson 3 Conduct', 'subtopics' => ['3.1 Good Argument', '3.2 CT Principles']], ['title' => 'Lesson 4-6 Traits/Barriers', 'subtopics' => ['4.1 Critical vs. 4.2 Uncritical', '5. Barriers', '6. Benefits']]]],
                    ['title' => 'Chapter 5: Informal Fallacies', 'topics' => [['title' => 'Lesson 1-5 Categories', 'subtopics' => ['1. Meaning and Types', '2. Relevance', '3. Weak Induction', '4. Presumption', '5. Ambiguity']]]],
                    ['title' => 'Chapter 6: Categorical Propositions', 'topics' => [['title' => 'Lesson 1-4 Operations', 'subtopics' => ['1. Standard Forms', '2. Attributes', '3. Venn Diagrams', '4. Logical Operations']]]],
                ]
            ],
            [
                'name' => 'Mathematics for Natural Sciences',
                'code' => 'MATH 1011',
                'chapters' => [
                    ['title' => 'Chapter 1: Propositional Logic and Set Theory', 'topics' => [['title' => '1.1-1.3 Logic', 'subtopics' => ['1.1 Propositional Logic', '1.2 Open Propositions/Quantifiers', '1.3 Arguments']], ['title' => '1.4 Set Theory', 'subtopics' => ['Description and operations of sets']]]],
                    ['title' => 'Chapter 2: The Real and the Complex Number System', 'topics' => [['title' => '2.1 The Real Number System', 'subtopics' => ['2.1.1 Natural Numbers', '2.1.2 Integers', '2.1.3 Rational', '2.1.4 Real']], ['title' => '2.2 The Set of Complex Numbers', 'subtopics' => ['2.2.1 Plotting', '2.2.2 Operations', '2.2.3 Conjugate', '2.2.6 Argument', '2.2.7 Polar Form']]]],
                    ['title' => 'Chapter 3: Functions', 'topics' => [['title' => '3.1-3.2 Notion and Types', 'subtopics' => ['3.1 Relation and function', '3.2 Real Valued functions']], ['title' => '3.4-3.5 Specific Functions', 'subtopics' => ['3.4 Polynomials and rational functions', '3.5 Logarithmic, exponential, trigonometric, hyperbolic']]]],
                    ['title' => 'Chapter 4: Analytic Geometry', 'topics' => [['title' => '4.1 Basic Equations', 'subtopics' => ['Straight lines']], ['title' => '4.2-4.6 Conic Sections', 'subtopics' => ['4.2 Circles', '4.3 Parabolas', '4.4 Ellipses', '4.5 Hyperbolas', '4.6 General Second Degree']]]],
                ]
            ],
            [
                'name' => 'Physical Fitness (SpSc 1011)',
                'code' => 'SpSc 1011',
                'chapters' => [
                    ['title' => 'Unit 1: Concepts of Physical Fitness', 'topics' => [['title' => '1.1 Terminology', 'subtopics' => ['1.1.1 Fitness', '1.1.2 Activity', '1.1.3 Exercise', '1.1.4 Sport']], ['title' => '1.2 Principles', 'subtopics' => ['1.2.1 Overload', '1.2.2 FITT', '1.2.3 Rest', '1.2.4 Reversibility', '1.2.5 Difference']]]],
                    ['title' => 'Unit 2: Health Benefits of Physical Activity', 'topics' => [['title' => '2.1-2.2 Diseases/Aging', 'subtopics' => ['2.1 Hypokinetic', '2.2.1 Heart Disease', '2.2.2 Hypertension', '2.2.5 Obesity', '2.2.7 Aging']], ['title' => '2.3 Posture', 'subtopics' => ['2.3.1 Musculoskeletal disease and disorders']]]],
                    ['title' => 'Unit 3: Making Well-Informed Food Choices', 'topics' => [['title' => '3.1-3.2 Nutrition/Performance', 'subtopics' => ['3.1 Basics/Calories', '3.2 Performance', '3.2.4 Training Diet']]]],
                    ['title' => 'Unit 4: Components and Prescription', 'topics' => [['title' => '4.1 Health Components', 'subtopics' => ['4.1.1 Cardiorespiratory', '4.1.2 Muscle', '4.1.3 Flexibility', '4.1.4 Body Composition']], ['title' => '4.2-4.6 Prescription/Development', 'subtopics' => ['4.2 Principles', '4.4 Cardio Development', '4.5 Muscle Development', '4.6 Flexibility Development']]]],
                    ['title' => 'Unit 5: Assessment of Fitness Components', 'topics' => [['title' => '5.1-5.5 Testing', 'subtopics' => ['5.1 Health Status', '5.2 Cardiorespiratory', '5.3 Muscle', '5.4 Flexibility', '5.5 Body Composition']]]],
                ]
            ],
            [
                'name' => 'General Psychology (Psyc 1011)',
                'code' => 'Psyc 1011',
                'chapters' => [
                    ['title' => 'Chapter 1: Essence of Psychology', 'topics' => [['title' => '1.1-1.3 Overview/History', 'subtopics' => ['1.1 Definition', '1.2 Goals', '1.3.1 Early Schools', '1.3.2 Modern Perspectives']], ['title' => '1.4-1.5 Subfields/Methods', 'subtopics' => ['1.4 Branches', '1.5 Research Methods']]]],
                    ['title' => 'Chapter 2: Sensation and Perception', 'topics' => [['title' => '2.1-2.2 Meanings/Laws', 'subtopics' => ['2.1 Meanings', '2.2 Sensory Laws and Adaption']], ['title' => '2.3 Perception', 'subtopics' => ['2.3.1 Selectivity/Attention', '2.3.2 Form', '2.3.3 Depth', '2.3.4 Constancy', '2.3.5 Illusion']]]],
                    ['title' => 'Chapter 3: Learning and Theories of Learning', 'topics' => [['title' => '3.1-3.2 Basics', 'subtopics' => ['3.1 Definition, Characteristics, and Principles', '3.2 Factors Influencing Learning']], ['title' => '3.3 Theories', 'subtopics' => ['3.3.1 Behavioral', '3.3.2 Social', '3.3.3 Cognitive']]]],
                    ['title' => 'Chapter 4: Memory and Forgetting', 'topics' => [['title' => '5.1 Memory', 'subtopics' => ['5.1.1 Meaning', '5.1.2 Stages/Structure', '5.1.3 Factors']], ['title' => '5.2-5.3 Forgetting', 'subtopics' => ['5.2.1 Meaning', '5.2.2 Theories', '5.3 Improving Memory']]]],
                    ['title' => 'Chapter 5: Motivation and Emotions', 'topics' => [['title' => '5.1 Motivation', 'subtopics' => ['5.1.1 Definition/Types', '5.1.2 Approaches', '5.1.3 Conflict']], ['title' => '5.2 Emotions', 'subtopics' => ['5.2.1 Definition', '5.2.2 Theories']]]],
                    ['title' => 'Chapter 6: Personality', 'topics' => [['title' => '6.1-6.2 Basics/Theories', 'subtopics' => ['6.1 Meaning', '6.2.1 Psychoanalytic', '6.2.2 Trait', '6.2.3 Humanistic']]]],
                    ['title' => 'Chapter 7: Disorders and Treatment', 'topics' => [['title' => '7.1-7.4 Pathology', 'subtopics' => ['7.1 Nature', '7.2 Causes', '7.3 Types', '7.4 Treatment Techniques']]]],
                    ['title' => 'Chapter 8: Introduction to Life Skills', 'topics' => [['title' => '8.1-8.3 Definition/Goals', 'subtopics' => ['8.1 Nature and Definition', '8.2 Goals', '8.3 Components']]]],
                    ['title' => 'Chapter 9: Intra-personal and Interpersonal Skills', 'topics' => [['title' => '9.1-9.3 Self-Concept', 'subtopics' => ['9.1 Self-Awareness', '9.2 Self-esteem', '9.3 Self-Control']], ['title' => '9.4-9.8 Intra-personal', 'subtopics' => ['9.4 Anger', '9.5 Emotional Intelligence', '9.6 Stress/Resilience', '9.7 Critical/Creative Thinking', '9.8 Problem Solving']]]],
                    ['title' => 'Chapter 10: Academic Skills', 'topics' => [['title' => '10.1-10.6 Study', 'subtopics' => ['10.1 Time Management', '10.2 Note-taking', '10.3 Test-Taking', '10.4 Anxiety', '10.5 Goal Setting', '10.6 Career']]]],
                    ['title' => 'Unit 11: Social Skills', 'topics' => [['title' => '11.1-11.9 Interaction', 'subtopics' => ['11.1 Diversity', '11.2 Gender/Inclusion', '11.3 Communication', '11.4 Influences', '11.5 Pressure', '11.6 Assertiveness', '11.7 Conflict', '11.8 Team Work', '11.9 Risky Behavior']]]],
                ],
            ],
        ];

        DB::transaction(function () use ($courses) {
            foreach ($courses as $courseData) {
                $course = Course::firstOrCreate(
                    ['code' => $courseData['code']],
                    [
                        'name' => $courseData['name'],
                        'slug' => Str::slug($courseData['name']),
                        'is_active' => true,
                    ]
                );

                foreach ($courseData['chapters'] as $chapterIndex => $chapterData) {
                    $chapter = Chapter::create([
                        'course_id'   => $course->id,
                        'name'        => $chapterData['title'],
                        'order_index' => $chapterIndex + 1,
                    ]);

                    foreach ($chapterData['topics'] as $topicIndex => $topicData) {
                        $topic = Topic::create([
                            'chapter_id'  => $chapter->id,
                            'topic_name'  => $topicData['title'], 
                            'order_index' => $topicIndex + 1,
                        ]);

                        foreach ($topicData['subtopics'] as $subtopicIndex => $subtopicName) {
                            SubTopic::create([
                                'topic_id'    => $topic->id,
                                'name'        => $subtopicName,
                                'sort_order'  => $subtopicIndex + 1,
                            ]);
                        }
                    }
                }
            }
        });
    }
}
