<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Chapter;
use App\Models\Topic;
use App\Models\SubTopic;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FreshmanNaturalScienceCurriculumSeeder extends Seeder
{
    public function run(): void
    {
        $departmentId = 1;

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
                ]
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
                ]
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
                ]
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
                ]
            ],
            // SEMESTER II
            [
                'name' => 'Communicative English Language Skills II (FLEn 1012)',
                'code' => 'FLEn 1012',
                'chapters' => [
                    ['title' => 'Unit 1: Life Skills', 'topics' => [['title' => 'Reading', 'subtopics' => ['The concept of life skills']], ['title' => 'Grammar', 'subtopics' => ['Active and passive voices']], ['title' => 'Speaking', 'subtopics' => ['Speaking activities']], ['title' => 'Writing', 'subtopics' => ['Writing activities']]]],
                    ['title' => 'Unit 2: Speculations about the Future of Science', 'topics' => [['title' => 'Reading', 'subtopics' => ['Grassroots attack in bilharzia']], ['title' => 'Grammar', 'subtopics' => ['Future tense']], ['title' => 'Speaking', 'subtopics' => ['Speaking activities']], ['title' => 'Writing', 'subtopics' => ['Writing activities']]]],
                    ['title' => 'Unit 3: Environmental Protection', 'topics' => [['title' => 'Reading', 'subtopics' => ['Environmental Challenges: A River Run Through It']], ['title' => 'Grammar', 'subtopics' => ['Modal verbs']], ['title' => 'Speaking', 'subtopics' => ['Speaking activities']], ['title' => 'Writing', 'subtopics' => ['Writing activities']]]],
                    ['title' => 'Unit 4: Indigenous Knowledge', 'topics' => [['title' => 'Reading', 'subtopics' => ['A Local Pathway to Global Development']], ['title' => 'Grammar', 'subtopics' => ['Reported speech']], ['title' => 'Speaking', 'subtopics' => ['Speaking activities']], ['title' => 'Writing', 'subtopics' => ['Writing activities']]]],
                    ['title' => 'Unit 5: Cultural Heritage', 'topics' => [['title' => 'Reading', 'subtopics' => ['Cultural Heritage: What is it? Why is it important?']], ['title' => 'Grammar', 'subtopics' => ['Relative clauses']], ['title' => 'Speaking', 'subtopics' => ['Speaking activities']], ['title' => 'Writing', 'subtopics' => ['Writing activities']]]],
                    ['title' => 'Supplementary Reading', 'topics' => [['title' => 'Reading', 'subtopics' => ['Environmental Problems', 'The Origin of Humans: The Record from the Afar of Ethiopia', 'Tourism Can Be Used to Preserve Ethiopia\'s Cultural and Historic Wealth']]]]
                ]
            ],
            [
                'name' => 'General Biology (Biol 1012)',
                'code' => 'Biol 1012',
                'chapters' => [
                    ['title' => 'Chapter 1: Introduction', 'topics' => [['title' => '1.1 Biology', 'subtopics' => ['Meaning and scope of biology']], ['title' => '1.2 Origin and Nature of Life', 'subtopics' => ['Origin of life', 'Nature and characteristics of life']], ['title' => '1.3 Scientific Methods', 'subtopics' => ['Scientific method']]]],
                    ['title' => 'Chapter 2: Biological Molecules', 'topics' => [['title' => '2.1 Carbohydrates', 'subtopics' => ['Structure and biological importance']], ['title' => '2.2 Lipids', 'subtopics' => ['Structure and biological importance']], ['title' => '2.3 Proteins', 'subtopics' => ['Structure and biological importance']], ['title' => '2.4 Nucleic Acids', 'subtopics' => ['DNA and RNA']], ['title' => '2.5 Vitamins and Coenzymes', 'subtopics' => ['Biological functions']], ['title' => '2.6 Water', 'subtopics' => ['Properties and biological importance']], ['title' => '2.7 Minerals', 'subtopics' => ['Biological importance']]]],
                    ['title' => 'Chapter 3: The Cellular Basis of Life', 'topics' => [['title' => '3.1 Cell Theory', 'subtopics' => ['Cell theory']], ['title' => '3.2 Cell Organelles', 'subtopics' => ['Major cell organelles']], ['title' => '3.3 Structure and Function', 'subtopics' => ['Structure and function of organelles']], ['title' => '3.4 Cellular Diversity', 'subtopics' => ['Cellular diversity']], ['title' => '3.5 Transport in Cells', 'subtopics' => ['Biological membranes', 'Diffusion', 'Osmosis', 'Active transport', 'Bulk transport', 'Factors affecting membrane permeability']]]],
                    ['title' => 'Chapter 4: Cellular Metabolism and Metabolic Disorders', 'topics' => [['title' => '4.1 Cellular Metabolism', 'subtopics' => ['Cellular metabolism']], ['title' => '4.2 Enzymes', 'subtopics' => ['Chemical nature of enzymes', 'Mechanisms of enzyme action', 'Factors affecting enzyme activity']], ['title' => '4.3 Biosynthesis and Bioenergetics', 'subtopics' => ['Photosynthesis', 'Photosynthetic pigments and light', 'Stages of photosynthesis', 'Biosynthesis of other molecules', 'Cellular respiration', 'Anaerobic respiration', 'Aerobic respiration']], ['title' => '4.4 Metabolic Disorders', 'subtopics' => ['Diabetes mellitus']]]],
                    ['title' => 'Chapter 5: Genetics and Evolution', 'topics' => [['title' => '5.1 Mendelian Genetics', 'subtopics' => ['Basic principles of Mendelian genetics', 'Patterns of inheritance']], ['title' => '5.2 Molecular Genetics', 'subtopics' => ['DNA, genes and chromosomes', 'Cell division', 'ABO blood groups', 'Rh factors']], ['title' => '5.3 Evolution', 'subtopics' => ['Introduction to evolution']]]],
                    ['title' => 'Chapter 6: Infectious Diseases and Immunity', 'topics' => [['title' => '6.1 Infectious Diseases', 'subtopics' => ['Principles of infectious diseases']], ['title' => '6.2 Types', 'subtopics' => ['Types of infectious diseases and causative agents']], ['title' => '6.3 Transmission', 'subtopics' => ['Modes of transmission']], ['title' => '6.4 Host Defense', 'subtopics' => ['Host defenses against infectious diseases']], ['title' => '6.5 Immune Responses', 'subtopics' => ['Adverse immune reactions']], ['title' => '6.6 Tumor Immunology', 'subtopics' => ['Tumor immunology']]]],
                ]
            ],
            [
                'name' => 'General Chemistry (Chem 1012)',
                'code' => 'Chem 1012',
                'chapters' => [
                    ['title' => 'Chapter 1: Essential Ideas in Chemistry', 'topics' => [['title' => '1.1 Chemistry in Context', 'subtopics' => ['Chemistry as the central science', 'Scientific method', 'Domains of chemistry']], ['title' => '1.2 Matter', 'subtopics' => ['States of matter', 'Classification of matter']], ['title' => '1.3 Properties of Matter', 'subtopics' => ['Physical properties', 'Chemical properties']], ['title' => '1.4 Properties', 'subtopics' => ['Extensive properties', 'Intensive properties']], ['title' => '1.5 Measurements', 'subtopics' => ['SI units', 'Derived SI units']], ['title' => '1.6 Measurement Uncertainty', 'subtopics' => ['Significant figures', 'Accuracy and precision', 'Conversion factors and dimensional analysis']]]],
                    ['title' => 'Chapter 2: Composition of Substances and Solutions', 'topics' => [['title' => '2.1 Solutions', 'subtopics' => ['Solute and solvent']], ['title' => '2.2 Concentration', 'subtopics' => ['Molarity', 'Other concentration units']], ['title' => '2.3 Solubility', 'subtopics' => ['Saturation and solubility', 'Effect of pressure on gas solubility', 'Effect of temperature on solubility']], ['title' => '2.4 Dilution', 'subtopics' => ['Dilution of solutions', 'Percentage solutions', 'ppm and ppb']]]],
                    ['title' => 'Chapter 3: Atoms, Molecules and Ions', 'topics' => [['title' => '3.1 Atomic Structure', 'subtopics' => ['Chemical symbols and isotopes', 'Atomic mass unit', 'Average atomic mass']], ['title' => '3.2 Chemical Formulas', 'subtopics' => ['Chemical formulas']], ['title' => '3.3 Periodic Table', 'subtopics' => ['Historical development', 'Classification of elements']], ['title' => '3.4 Ionic and Molecular Compounds', 'subtopics' => ['Ionic compounds', 'Molecular compounds']], ['title' => '3.5 Chemical Nomenclature', 'subtopics' => ['Naming ionic compounds', 'Naming molecular compounds']]]],
                    ['title' => 'Chapter 4: Stoichiometry of Chemical Reactions', 'topics' => [['title' => '4.1 Chemical Equations', 'subtopics' => ['Writing equations', 'Balancing equations', 'Ionic equations']], ['title' => '4.2 Chemical Reactions', 'subtopics' => ['Acid-base reactions', 'Precipitation reactions', 'Oxidation-reduction reactions']], ['title' => '4.3 Reaction Stoichiometry', 'subtopics' => ['Reaction calculations']], ['title' => '4.4 Mole Concept', 'subtopics' => ['Mole and molar mass', 'Empirical formulas', 'Molecular formulas', 'Percent composition', 'Reaction yield', 'Limiting reactant']]]],
                    ['title' => 'Chapter 5: Electronic Structure and Periodic Properties', 'topics' => [['title' => '5.1 Electromagnetic Energy', 'subtopics' => ['Characteristics of light', 'Quantization and photons']], ['title' => '5.2 Atomic Models', 'subtopics' => ['Bohr model']], ['title' => '5.3 Quantum Theory', 'subtopics' => ['Quantum-mechanical model', 'Quantum theory of electrons', 'Pauli exclusion principle']], ['title' => '5.4 Electronic Structure', 'subtopics' => ['Orbital energies', 'Aufbau principle', 'Electron configurations', 'Electron configurations of ions']], ['title' => '5.5 Periodic Properties', 'subtopics' => ['Covalent radius', 'Ionic radius', 'Ionization energy', 'Electron affinity']]]],
                    ['title' => 'Chapter 6/7: Chemical Bonding and Molecular Geometry', 'topics' => [['title' => 'Ionic Bonding', 'subtopics' => ['Formation of ionic compounds']], ['title' => 'Covalent Bonding', 'subtopics' => ['Formation of covalent bonds', 'Polarity of covalent bonds']], ['title' => 'Lewis Structures', 'subtopics' => ['Octet rule', 'Exceptions to octet rule']], ['title' => 'Formal Charge and Resonance', 'subtopics' => ['Formal charge', 'Resonance']], ['title' => 'Bond Strength', 'subtopics' => ['Ionic bond strength', 'Lattice energy', 'Covalent bond strength']], ['title' => 'Molecular Geometry', 'subtopics' => ['VSEPR theory', 'Molecular structure and dipole moment']]]],
                    ['title' => 'Chapter 7/8: Acids and Bases', 'topics' => [['title' => 'Acid-Base Concepts', 'subtopics' => ['Arrhenius concept', 'Brønsted-Lowry concept', 'Lewis concept', 'pH and pOH', 'Relative strength of acids and bases']]]],
                    ['title' => 'Organic Chemistry', 'topics' => [['title' => 'Functional Groups', 'subtopics' => ['Hydrocarbons', 'Alkanes', 'Alkenes', 'Alkynes', 'Aromatic hydrocarbons']], ['title' => 'Alcohols and Ethers', 'subtopics' => ['Alcohols', 'Ethers']], ['title' => 'Carbonyl Compounds', 'subtopics' => ['Aldehydes', 'Ketones']], ['title' => 'Carboxylic Acids and Esters', 'subtopics' => ['Carboxylic acids', 'Esters']], ['title' => 'Amines and Amides', 'subtopics' => ['Amines', 'Amides']]]],
                ]
            ],
            [
                'name' => 'Social Anthropology (Anth 1012)',
                'code' => 'Anth 1012',
                'chapters' => [
                    ['title' => 'Unit 1: Introducing Anthropology and Its Subject Matter', 'topics' => [['title' => '1.1 Definition, Scope and Subject Matter', 'subtopics' => ['Defining anthropology', 'Brief history of anthropology', 'Subject matter and scope']], ['title' => '1.2 Unique Features', 'subtopics' => ['Unique features of anthropology']], ['title' => '1.3 Misconceptions', 'subtopics' => ['Misconceptions about anthropology']], ['title' => '1.4 Relationships', 'subtopics' => ['Anthropology and other disciplines']], ['title' => '1.5 Contributions', 'subtopics' => ['Contributions of anthropology']]]],
                    ['title' => 'Unit 2: Sub-fields of Anthropology', 'topics' => [['title' => '2.1', 'subtopics' => ['Archaeological anthropology']], ['title' => '2.2', 'subtopics' => ['Linguistic anthropology']], ['title' => '2.3', 'subtopics' => ['Socio-cultural anthropology']], ['title' => '2.4', 'subtopics' => ['Physical/Biological anthropology']], ['title' => '2.4.1', 'subtopics' => ['Evolutionary and paleo-anthropological perspectives']], ['title' => '2.4.2', 'subtopics' => ['Racial types and human physical variation']], ['title' => '2.4.3', 'subtopics' => ['History of racial typing']], ['title' => '2.4.4', 'subtopics' => ['Social construction of race']], ['title' => '2.5', 'subtopics' => ['Human socio-cultural and biological diversity']]]],
                    ['title' => 'Unit 3: Human Culture and Ties That Connect Society', 'topics' => [['title' => '3.1', 'subtopics' => ['Conceptualizing culture']], ['title' => '3.2', 'subtopics' => ['Characteristics of culture']], ['title' => '3.3', 'subtopics' => ['Elements/aspects of culture', 'Material culture', 'Non-material culture']], ['title' => '3.4', 'subtopics' => ['Cultural unity and variations', 'Universality', 'Generality', 'Particularity']], ['title' => '3.5', 'subtopics' => ['Evaluating cultural differences', 'Ethnocentrism', 'Cultural relativism', 'Human rights and inclusiveness']], ['title' => '3.6', 'subtopics' => ['Culture change']], ['title' => '3.7', 'subtopics' => ['Marriage, family and kinship', 'Marriage', 'Family', 'Kinship', 'Descent']], ['title' => '3.8', 'subtopics' => ['Culture areas and culture contact']]]],
                    ['title' => 'Unit 4: Marginalized, Minorities and Vulnerable Groups', 'topics' => [['title' => '4.1', 'subtopics' => ['Definition of concepts']], ['title' => '4.2', 'subtopics' => ['Gender-based marginalization']], ['title' => '4.3', 'subtopics' => ['Marginalized occupational groups']], ['title' => '4.4', 'subtopics' => ['Age-based vulnerability', 'Children: discrimination and vulnerability', 'Marginalization of older persons']], ['title' => '4.5', 'subtopics' => ['Religious and ethnic minorities']], ['title' => '4.6', 'subtopics' => ['Human rights and inclusiveness']]]],
                    ['title' => 'Unit 5: Inter-Ethnic Relations, Identity and Multiculturalism', 'topics' => [['title' => '5.1', 'subtopics' => ['Ethnic groups and ethnic identity']], ['title' => '5.2', 'subtopics' => ['Ethnicity, identification and social categorization']], ['title' => '5.3', 'subtopics' => ['Ethnicity and identity']], ['title' => '5.4', 'subtopics' => ['Race and social construction']], ['title' => '5.5', 'subtopics' => ['Primordialism', 'Instrumentalism', 'Social constructivism']], ['title' => '5.6', 'subtopics' => ['Debates on inter-ethnic relations and identities']]]],
                    ['title' => 'Unit 6: Customary and Local Governance Systems and Peacemaking', 'topics' => [['title' => '6.1', 'subtopics' => ['Indigenous knowledge systems and local governance']], ['title' => '6.2', 'subtopics' => ['Intra- and inter-ethnic conflict resolution', 'Ethnographic cases']], ['title' => '6.3', 'subtopics' => ['Customary/local governance systems', 'Oromo Gada', 'Somali-Gurti', 'Gamo/Gofa/Wolayita-Woga', 'Guraghe-Sera']], ['title' => '6.4', 'subtopics' => ['Legal pluralism', 'Customary, religious and state legal systems']]]],
                    ['title' => 'Unit 7: Indigenous Knowledge', 'topics' => [['title' => '7.1', 'subtopics' => ['Indigenous Knowledge Systems']], ['title' => '7.2', 'subtopics' => ['Features of indigenous knowledge']], ['title' => '7.3', 'subtopics' => ['Significance of indigenous knowledge']], ['title' => '7.4', 'subtopics' => ['Domains of indigenous knowledge']], ['title' => '7.5', 'subtopics' => ['Challenges and preservation of indigenous knowledge']]]]
                ]
            ],
            [
                'name' => 'History of Ethiopia and the Horn (Hist 1012)',
                'code' => 'Hist 1012',
                'chapters' => [
                    ['title' => 'Unit 1: Introduction', 'topics' => [['title' => '1.1', 'subtopics' => ['Nature and uses of history']], ['title' => '1.2', 'subtopics' => ['Sources and methods of historical study']], ['title' => '1.3', 'subtopics' => ['Historiography of Ethiopia and the Horn']], ['title' => '1.4', 'subtopics' => ['Geographical context']]]],
                    ['title' => 'Unit 2: Peoples and Cultures', 'topics' => [['title' => '2.1', 'subtopics' => ['Human evolution']], ['title' => '2.2', 'subtopics' => ['Neolithic Revolution']], ['title' => '2.3', 'subtopics' => ['Peopling of the region']], ['title' => '2.4', 'subtopics' => ['Religion and religious processes']]]],
                    ['title' => 'Unit 3: Politics, Economy and Society to the End of the 13th Century', 'topics' => [['title' => '3.1', 'subtopics' => ['Emergence of states']], ['title' => '3.2', 'subtopics' => ['Ancient states']], ['title' => '3.3', 'subtopics' => ['External contacts']], ['title' => '3.4', 'subtopics' => ['Economic formations']], ['title' => '3.5', 'subtopics' => ['Socio-cultural achievements']]]],
                    ['title' => 'Unit 4: Late 13th to Beginning of 16th Century', 'topics' => [['title' => '4.1', 'subtopics' => ['Restoration of the Solomonic Dynasty']], ['title' => '4.2', 'subtopics' => ['Power struggle, consolidation and territorial expansion', 'Religious processes']], ['title' => '4.3', 'subtopics' => ['Political and socio-economic dynamics in Muslim Sultanates']], ['title' => '4.4', 'subtopics' => ['Christian Kingdom and Muslim Sultanates']], ['title' => '4.5', 'subtopics' => ['External relations']]]],
                    ['title' => 'Unit 5: Early 16th to End of 18th Century', 'topics' => [['title' => '5.1', 'subtopics' => ['Conflict between Christian Kingdom and Sultanate of Adal']], ['title' => '5.2', 'subtopics' => ['Foreign intervention and religious controversies']], ['title' => '5.3', 'subtopics' => ['Population movements']], ['title' => '5.4', 'subtopics' => ['Interaction and integration across ethnic/religious diversity']], ['title' => '5.5', 'subtopics' => ['Peoples and states in eastern, central, southern and western regions']], ['title' => '5.6', 'subtopics' => ['Gondarine Period and Zemene-Mesafint']]]],
                    ['title' => 'Unit 6: 1800–1941', 'topics' => [['title' => '6.1', 'subtopics' => ['Interactions among peoples and states']], ['title' => '6.2', 'subtopics' => ['Making of the modern Ethiopian state']], ['title' => '6.3', 'subtopics' => ['Modernization attempts']], ['title' => '6.4', 'subtopics' => ['Socio-economic developments']], ['title' => '6.5', 'subtopics' => ['External relations']]]],
                    ['title' => 'Unit 7: 1941–1995', 'topics' => [['title' => '7.1', 'subtopics' => ['Post-1941 Imperial Period']], ['title' => '7.2', 'subtopics' => ['Derg Regime, 1974–1991']], ['title' => '7.3', 'subtopics' => ['Transitional Government']]]]
                ]
            ],
            [
                'name' => 'Introduction to Emerging Technologies (EmTe 1012)',
                'code' => 'EmTe 1012',
                'chapters' => [
                    ['title' => 'Chapter 1: Introduction to Emerging Technologies', 'topics' => [['title' => '1.1 Evolution of Technology', 'subtopics' => ['Industrial Revolution', 'IR 1.0', 'IR 2.0', 'IR 3.0', 'Fourth Industrial Revolution']], ['title' => '1.2 Role of Data', 'subtopics' => ['Data and emerging technologies']], ['title' => '1.3 Enabling Devices and Networks', 'subtopics' => ['Programmable devices']], ['title' => '1.4 Human-Machine Interaction', 'subtopics' => ['Human to machine interaction']], ['title' => '1.5 Failure Trends', 'subtopics' => ['Failure trends in emerging technology']]]],
                    ['title' => 'Chapter 2: Introduction to Data Science', 'topics' => [['title' => '2.1 Data Science', 'subtopics' => ['Overview of data science', 'Data and information', 'Data types and representation']], ['title' => '2.2 Data Value Chain', 'subtopics' => ['Data acquisition', 'Data analysis', 'Data creation', 'Data storage', 'Data usage']], ['title' => '2.3 Big Data', 'subtopics' => ['Basic concepts of big data']]]],
                    ['title' => 'Chapter 3: Artificial Intelligence', 'topics' => [['title' => '3.1 Introduction to AI', 'subtopics' => ['What is AI', 'History of AI', 'Levels of AI', 'Types of AI']], ['title' => '3.2 Applications', 'subtopics' => ['Agriculture', 'Health', 'Business', 'Education']], ['title' => '3.3 AI Tools and Platforms', 'subtopics' => ['AI tools/platforms']], ['title' => '3.4 Practical Application', 'subtopics' => ['Simulation/hands-on activity']]]],
                    ['title' => 'Chapter 4: Internet of Things', 'topics' => [['title' => '4.1 Overview', 'subtopics' => ['What is IoT', 'History of IoT', 'Advantages', 'Challenges']], ['title' => '4.2 How IoT Works', 'subtopics' => ['IoT architecture', 'Devices and networks']], ['title' => '4.3 Applications', 'subtopics' => ['Smart home', 'Smart grid', 'Smart city', 'Wearable devices', 'Smart farming']], ['title' => '4.4 IoT Tools', 'subtopics' => ['IoT platforms']], ['title' => '4.5 Practical Application', 'subtopics' => ['Smart farming activity']]]],
                    ['title' => 'Chapter 5: Augmented Reality', 'topics' => [['title' => '5.1 Introduction', 'subtopics' => ['Augmented Reality']], ['title' => '5.2 Reality Technologies', 'subtopics' => ['VR vs AR vs Mixed Reality']], ['title' => '5.3 AR Systems', 'subtopics' => ['Architecture of AR systems']], ['title' => '5.4 Applications', 'subtopics' => ['Education', 'Medical', 'Assistance', 'Entertainment']]]],
                    ['title' => 'Chapter 6: Ethics and Professionalism', 'topics' => [['title' => '6.1 Technology and Ethics', 'subtopics' => ['Technology ethics']], ['title' => '6.2 Digital Privacy', 'subtopics' => ['Digital privacy']], ['title' => '6.3 Accountability and Trust', 'subtopics' => ['Accountability', 'Trust']], ['title' => '6.4 Challenges', 'subtopics' => ['Ethical challenges']]]],
                    ['title' => 'Chapter 7: Other Emerging Technologies', 'topics' => [['title' => '7.1', 'subtopics' => ['Nanotechnology']], ['title' => '7.2', 'subtopics' => ['Biotechnology']], ['title' => '7.3', 'subtopics' => ['Blockchain']], ['title' => '7.4', 'subtopics' => ['Cloud computing']], ['title' => '7.5', 'subtopics' => ['Quantum computing']], ['title' => '7.6', 'subtopics' => ['Autonomic computing']], ['title' => '7.7', 'subtopics' => ['Computer vision']], ['title' => '7.8', 'subtopics' => ['Embedded systems']], ['title' => '7.9', 'subtopics' => ['Cybersecurity']], ['title' => '7.10', 'subtopics' => ['Additive manufacturing / 3D printing']]]],
                ]
            ],
            [
                'name' => 'Moral and Civic Education (MCiE 1012)',
                'code' => 'MCiE 1012',
                'chapters' => [
                    ['title' => 'Chapter 1: Understanding Civics and Ethics', 'topics' => [['title' => '1.1', 'subtopics' => ['Civics']], ['title' => '1.2', 'subtopics' => ['Ethics']], ['title' => '1.3', 'subtopics' => ['Morality and amorality']], ['title' => '1.4', 'subtopics' => ['Ethics and law']], ['title' => '1.5', 'subtopics' => ['Importance/goals of moral and civic education']]]],
                    ['title' => 'Chapter 2: Approaches to Ethics', 'topics' => [['title' => '2.1', 'subtopics' => ['Normative ethics']], ['title' => '2.2', 'subtopics' => ['Teleological ethics', 'Egoism', 'Ethical egoism', 'Psychological egoism', 'Utilitarianism', 'Classical utilitarianism', 'Bentham', 'John Stuart Mill', 'Act and rule utilitarianism']], ['title' => '2.3', 'subtopics' => ['Deontological ethics', 'Divine Command Theory', 'Rights theory', 'Kant’s Categorical Imperative', 'Ross’s Prima Facie Duties']], ['title' => '2.4', 'subtopics' => ['Virtue ethics', 'Aristotle’s ethics']], ['title' => '2.5', 'subtopics' => ['Non-normative ethics / meta-ethics', 'Cognitivism and non-cognitivism', 'Moral realism / naturalism', 'Internalism and externalism']]]],
                    ['title' => 'Chapter 3: Ethical Decision Making and Moral Judgment', 'topics' => [['title' => '3.1', 'subtopics' => ['Ethical decision making']], ['title' => '3.2', 'subtopics' => ['Moral judgment']], ['title' => '3.3', 'subtopics' => ['Ethical reasoning']]]],
                    ['title' => 'Chapter 4: State, Government and Citizenship', 'topics' => [['title' => '4.1', 'subtopics' => ['State']], ['title' => '4.2', 'subtopics' => ['Government']], ['title' => '4.3', 'subtopics' => ['Functions of government']], ['title' => '4.4', 'subtopics' => ['Citizenship', 'Liberal conception', 'Communitarian conception', 'Republican conception', 'Multicultural citizenship']], ['title' => '4.5', 'subtopics' => ['Acquisition of citizenship', 'Ethiopian citizenship']], ['title' => '4.6', 'subtopics' => ['Loss of citizenship', 'Statelessness']]]],
                    ['title' => 'Chapter 5: Constitution, Democracy and Human Rights', 'topics' => [['title' => '5.1 Constitution', 'subtopics' => ['Features and purposes', 'Classification of constitutions']], ['title' => '5.2 Constitutionalism', 'subtopics' => ['Ethiopian constitutional experience', '1931 Constitution', '1955 Revised Constitution', '1987 Constitution', '1995 FDRE Constitution']], ['title' => '5.3 Democracy and democratization', 'subtopics' => ['Values and principles of democracy', 'Actors of democratization', 'Political parties', 'Media', 'Civil society']], ['title' => '5.4 Human rights', 'subtopics' => ['Human rights and responsibilities', 'Development of human rights', 'Rights holders and duty bearers', 'Civil and political rights', 'Social and economic rights', 'Peace, development and environmental rights', 'Limitations and derogations', 'Implementation and enforcement', 'International mechanisms', 'Regional mechanisms', 'Ethiopian human-rights system']]]]
                ]
            ]
        ];

        DB::transaction(function () use ($courses, $departmentId) {
            foreach ($courses as $courseData) {
                
                // Create Course linked to the department
                $course = Course::firstOrCreate(
                    ['code' => $courseData['code']],
                    [
                        'name' => $courseData['name'],
                        'department_id' => $departmentId,
                        'is_active' => true,
                    ]
                );

                foreach ($courseData['chapters'] as $chapterIndex => $chapterData) {
                    
                    // Create Chapter
                    $chapter = Chapter::create([
                        'course_id'   => $course->id,
                        'name'        => $chapterData['title'],
                        'order_index' => $chapterIndex + 1,
                    ]);

                    foreach ($chapterData['topics'] as $topicIndex => $topicData) {
                        
                        // Create Topic (using 'topic_name' field)
                        $topic = Topic::create([
                            'chapter_id'  => $chapter->id,
                            'topic_name'  => $topicData['title'], 
                            'order_index' => $topicIndex + 1,
                        ]);

                        foreach ($topicData['subtopics'] as $subtopicIndex => $subtopicName) {
                            
                            // Create SubTopic
                            SubTopic::create([
                                'topic_id'    => $topic->id,
                                'name'        => $subtopicName,
                                'order_index' => $subtopicIndex + 1,
                                'sort_order'  => $subtopicIndex + 1,
                            ]);
                        }
                    }
                }
            }
        });
    }
}
