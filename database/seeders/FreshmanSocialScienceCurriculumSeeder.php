<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Chapter;
use App\Models\Topic;
use App\Models\SubTopic;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FreshmanSocialScienceCurriculumSeeder extends Seeder
{
    public function run(): void
    {
        // Set the appropriate department ID for these freshman courses
        // Update this ID to match your existing 'departments' table
        $departmentId = 2; // Assuming 2 is the ID for Social Science Department

        $courses = [
            [
                'name' => 'Communicative English Language Skills I (FLEn 1011)',
                'code' => 'FLEn 1011',
                'chapters' => [
                    ['title' => 'Unit 1: Study Skills', 'topics' => [['title' => '1.1 Listening', 'subtopics' => ['What is a lecture?']], ['title' => '1.2 Grammar Focus', 'subtopics' => ['Modals and infinitives for giving advice']], ['title' => '1.3 Reading', 'subtopics' => ['Reading for study']], ['title' => '1.4 Grammar Focus', 'subtopics' => ['Present perfect tense']]]],
                    ['title' => 'Unit 2: Health and Fitness', 'topics' => [['title' => '2.1 Listening', 'subtopics' => ['Zinedine Zidane']], ['title' => '2.2 Grammar Focus', 'subtopics' => ['Conditionals']], ['title' => '2.3 Reading', 'subtopics' => ['Health and fitness']], ['title' => '2.4 Vocabulary', 'subtopics' => ['Guessing meaning from context']]]],
                    ['title' => 'Unit 3: Cultural Values', 'topics' => [['title' => '3.1 Listening', 'subtopics' => ['Cultural tourism']], ['title' => '3.2 Grammar Focus', 'subtopics' => ['Tenses in contrast']], ['title' => '3.3 Grammar Strategies', 'subtopics' => ['Improving grammar knowledge']], ['title' => '3.4 Reading', 'subtopics' => ['The Awramba community']]]],
                    ['title' => 'Unit 4: Wildlife', 'topics' => [['title' => '4.1 Listening', 'subtopics' => ['Human-wildlife interaction']], ['title' => '4.2 Reading', 'subtopics' => ['Africa\'s wild animals']], ['title' => '4.3 Vocabulary', 'subtopics' => ['Denotative and connotative meanings']], ['title' => '4.4 Grammar Focus', 'subtopics' => ['Conditionals revised']]]],
                    ['title' => 'Unit 5: Population', 'topics' => [['title' => '5.1 Listening', 'subtopics' => ['Population density']], ['title' => '5.2 Reading', 'subtopics' => ['Population pyramid']], ['title' => '5.3 Vocabulary', 'subtopics' => ['Collocation']], ['title' => '5.4 Grammar Focus', 'subtopics' => ['Voice: Active and Passive']]]],
                ]
            ],
            [
                'name' => 'Economics (Econ 1011)',
                'code' => 'Econ 1011',
                'chapters' => [
                    ['title' => 'Chapter 1: Introduction to Economics', 'topics' => [['title' => '1.1 Introduction', 'subtopics' => ['Meaning and definition of economics']], ['title' => '1.2 Basic Economic Problems', 'subtopics' => ['Scarcity, choice and opportunity cost']], ['title' => '1.3 Economic Systems', 'subtopics' => ['Market, command and mixed economies']]]],
                    ['title' => 'Chapter 2: Demand, Supply and Market Equilibrium', 'topics' => [['title' => '2.1 Demand', 'subtopics' => ['Law of demand and determinants']], ['title' => '2.2 Supply', 'subtopics' => ['Law of supply and determinants']], ['title' => '2.3 Market Equilibrium', 'subtopics' => ['Equilibrium price and quantity']], ['title' => '2.4 Elasticity', 'subtopics' => ['Price elasticity of demand and supply']]]],
                    ['title' => 'Chapter 3: Theory of Consumer Behavior', 'topics' => [['title' => '3.1 Utility', 'subtopics' => ['Cardinal and ordinal utility']], ['title' => '3.2 Consumer Choice', 'subtopics' => ['Utility maximization']], ['title' => '3.3 Indifference Curve', 'subtopics' => ['Properties of indifference curves']]]],
                    ['title' => 'Chapter 4: Theory of Production', 'topics' => [['title' => '4.1 Production', 'subtopics' => ['Production function']], ['title' => '4.2 Factors of Production', 'subtopics' => ['Land, labor, capital and entrepreneurship']], ['title' => '4.3 Production in the Short Run', 'subtopics' => ['Total, average and marginal product']], ['title' => '4.4 Costs', 'subtopics' => ['Fixed, variable, average and marginal costs']]]],
                    ['title' => 'Chapter 5: Market Structures', 'topics' => [['title' => '5.1 Perfect Competition', 'subtopics' => ['Characteristics']], ['title' => '5.2 Monopoly', 'subtopics' => ['Characteristics and pricing']], ['title' => '5.3 Monopolistic Competition', 'subtopics' => ['Characteristics']], ['title' => '5.4 Oligopoly', 'subtopics' => ['Characteristics']]]],
                    ['title' => 'Chapter 6: Macroeconomics', 'topics' => [['title' => '6.1 National Income', 'subtopics' => ['GDP, GNP and national income']], ['title' => '6.2 Unemployment', 'subtopics' => ['Types and measurement']], ['title' => '6.3 Inflation', 'subtopics' => ['Meaning, causes and effects']]]],
                    ['title' => 'Chapter 7: Money and Banking', 'topics' => [['title' => '7.1 Money', 'subtopics' => ['Functions and types']], ['title' => '7.2 Banking', 'subtopics' => ['Commercial and central banks']], ['title' => '7.3 Monetary Policy', 'subtopics' => ['Objectives and instruments']]]],
                    ['title' => 'Chapter 8: International Economics', 'topics' => [['title' => '8.1 International Trade', 'subtopics' => ['Trade and specialization']], ['title' => '8.2 Balance of Payments', 'subtopics' => ['Components']], ['title' => '8.3 Exchange Rate', 'subtopics' => ['Foreign exchange and exchange-rate systems']]]],
                ]
            ],
            [
                'name' => 'General Psychology (Psyc 1011)',
                'code' => 'Psyc 1011',
                'chapters' => [
                    ['title' => 'Chapter 1: Essence of Psychology', 'topics' => [['title' => '1.1 Introduction', 'subtopics' => ['Definition of psychology']], ['title' => '1.2 Goals', 'subtopics' => ['Description, explanation, prediction and control']], ['title' => '1.3 History', 'subtopics' => ['Early schools of psychology']], ['title' => '1.4 Perspectives', 'subtopics' => ['Modern perspectives']], ['title' => '1.5 Psychology in Practice', 'subtopics' => ['Branches of psychology']], ['title' => '1.6 Research', 'subtopics' => ['Research methods']]]],
                    ['title' => 'Chapter 2: Biological Bases of Behavior', 'topics' => [['title' => '2.1 Nervous System', 'subtopics' => ['Structure and functions']], ['title' => '2.2 Brain', 'subtopics' => ['Major parts and functions']], ['title' => '2.3 Endocrine System', 'subtopics' => ['Hormones and behavior']]]],
                    ['title' => 'Chapter 3: Learning', 'topics' => [['title' => '3.1 Basics', 'subtopics' => ['Definition and characteristics']], ['title' => '3.2 Principles', 'subtopics' => ['Principles of learning']], ['title' => '3.3 Learning Theories', 'subtopics' => ['Behavioral, social and cognitive theories']]]],
                    ['title' => 'Chapter 4: Memory and Forgetting', 'topics' => [['title' => '4.1 Memory', 'subtopics' => ['Meaning and stages']], ['title' => '4.2 Memory Processes', 'subtopics' => ['Encoding, storage and retrieval']], ['title' => '4.3 Forgetting', 'subtopics' => ['Concepts and theories']], ['title' => '4.4 Improving Memory', 'subtopics' => ['Memory improvement strategies']]]],
                    ['title' => 'Chapter 5: Motivation and Emotion', 'topics' => [['title' => '5.1 Motivation', 'subtopics' => ['Definition and approaches']], ['title' => '5.2 Motivation', 'subtopics' => ['Conflict and achievement']], ['title' => '5.3 Emotion', 'subtopics' => ['Definition']], ['title' => '5.4 Emotion', 'subtopics' => ['Theories of emotion']]]],
                    ['title' => 'Chapter 6: Personality', 'topics' => [['title' => '6.1 Personality', 'subtopics' => ['Meaning and development']], ['title' => '6.2 Theories', 'subtopics' => ['Psychoanalytic, trait and humanistic theories']]]],
                    ['title' => 'Chapter 7: Psychological Disorders', 'topics' => [['title' => '7.1 Disorders', 'subtopics' => ['Nature of psychological disorders']], ['title' => '7.2 Causes', 'subtopics' => ['Causes of disorders']], ['title' => '7.3 Types', 'subtopics' => ['Major types']], ['title' => '7.4 Treatment', 'subtopics' => ['Treatment approaches']]]],
                    ['title' => 'Chapter 8: Life Skills', 'topics' => [['title' => '8.1 Personal Skills', 'subtopics' => ['Self-concept and self-esteem']], ['title' => '8.2 Personal Skills', 'subtopics' => ['Self-control']]]],
                    ['title' => 'Chapter 9: Intrapersonal Skills', 'topics' => [['title' => '9.1 Emotional Skills', 'subtopics' => ['Anger management']], ['title' => '9.2 Emotional Intelligence', 'subtopics' => ['Emotional intelligence']], ['title' => '9.3 Stress', 'subtopics' => ['Stress and resilience']], ['title' => '9.4 Thinking', 'subtopics' => ['Thinking skills']], ['title' => '9.5 Problem Solving', 'subtopics' => ['Problem-solving skills']]]],
                    ['title' => 'Chapter 10: Academic Skills', 'topics' => [['title' => '10.1 Study Skills', 'subtopics' => ['Time management']], ['title' => '10.2 Study Skills', 'subtopics' => ['Note-taking']], ['title' => '10.3 Examination', 'subtopics' => ['Test-taking skills']], ['title' => '10.4 Goal Setting', 'subtopics' => ['Academic goals']], ['title' => '10.5 Career', 'subtopics' => ['Career planning']]]],
                    ['title' => 'Chapter 11: Social Skills', 'topics' => [['title' => '11.1 Diversity', 'subtopics' => ['Understanding diversity']], ['title' => '11.2 Gender', 'subtopics' => ['Gender issues']], ['title' => '11.3 Communication', 'subtopics' => ['Interpersonal communication']], ['title' => '11.4 Peer Pressure', 'subtopics' => ['Understanding pressure']], ['title' => '11.5 Conflict', 'subtopics' => ['Conflict management']], ['title' => '11.6 Teamwork', 'subtopics' => ['Teamwork and cooperation']]]],
                ]
            ],
            [
                'name' => 'Mathematics for Social Sciences (Math 1011)',
                'code' => 'MATH 1011',
                'chapters' => [
                    ['title' => 'Chapter 1: Logic and Sets', 'topics' => [['title' => '1.1 Propositional Logic', 'subtopics' => ['Statements and propositions']], ['title' => '1.2 Logical Connectives', 'subtopics' => ['Negation, conjunction, disjunction, implication']], ['title' => '1.3 Truth Tables', 'subtopics' => ['Construction and interpretation']], ['title' => '1.4 Set Theory', 'subtopics' => ['Definition and representation of sets']], ['title' => '1.5 Set Operations', 'subtopics' => ['Union, intersection, difference and complement']], ['title' => '1.6 Venn Diagrams', 'subtopics' => ['Applications']]]],
                    ['title' => 'Chapter 2: Number Systems', 'topics' => [['title' => '2.1 Real Numbers', 'subtopics' => ['Properties']], ['title' => '2.2 Algebraic Expressions', 'subtopics' => ['Operations']], ['title' => '2.3 Equations', 'subtopics' => ['Linear and quadratic equations']]]],
                    ['title' => 'Chapter 3: Functions', 'topics' => [['title' => '3.1 Relations', 'subtopics' => ['Definition and representation']], ['title' => '3.2 Functions', 'subtopics' => ['Definition and types']], ['title' => '3.3 Domain and Range', 'subtopics' => ['Finding domain and range']], ['title' => '3.4 Inverse Functions', 'subtopics' => ['Inverse relations and functions']], ['title' => '3.5 Polynomials', 'subtopics' => ['Definition and operations']]]],
                    ['title' => 'Chapter 4: Exponential and Logarithmic Functions', 'topics' => [['title' => '4.1 Exponential Functions', 'subtopics' => ['Properties']], ['title' => '4.2 Logarithmic Functions', 'subtopics' => ['Properties']], ['title' => '4.3 Equations', 'subtopics' => ['Exponential and logarithmic equations']]]],
                    ['title' => 'Chapter 5: Mathematics of Finance', 'topics' => [['title' => '5.1 Interest', 'subtopics' => ['Simple interest']], ['title' => '5.2 Interest', 'subtopics' => ['Compound interest']], ['title' => '5.3 Applications', 'subtopics' => ['Financial applications']]]],
                    ['title' => 'Chapter 6: Basic Statistics', 'topics' => [['title' => '6.1 Data', 'subtopics' => ['Types and presentation']], ['title' => '6.2 Measures of Central Tendency', 'subtopics' => ['Mean, median and mode']], ['title' => '6.3 Measures of Dispersion', 'subtopics' => ['Range, variance and standard deviation']]]],
                ]
            ],
            [
                'name' => 'Logic and Critical Thinking (PHIL 1011)',
                'code' => 'PHIL 1011',
                'chapters' => [
                    ['title' => 'Chapter 1: Introducing Philosophy', 'topics' => [['title' => 'Lesson 1–2', 'subtopics' => ['Meaning, nature and features of philosophy']], ['title' => 'Lesson 3: Fields', 'subtopics' => ['Metaphysics', 'Epistemology']], ['title' => 'Lesson 4: Fields', 'subtopics' => ['Axiology', 'Logic']]]],
                    ['title' => 'Chapter 2: Concepts of Logic', 'topics' => [['title' => 'Lesson 1: Arguments', 'subtopics' => ['Premises and conclusions']], ['title' => 'Lesson 2: Recognition', 'subtopics' => ['Argumentative and non-argumentative passages']], ['title' => 'Lesson 3: Types', 'subtopics' => ['Deduction and induction']], ['title' => 'Lesson 3', 'subtopics' => ['Differentiation between deduction and induction']], ['title' => 'Lesson 4: Evaluation', 'subtopics' => ['Deductive validity', 'Inductive strength']]]],
                    ['title' => 'Chapter 3: Logic and Language', 'topics' => [['title' => 'Lesson 1', 'subtopics' => ['Philosophy of language', 'History of philosophy of language', 'Meaning']], ['title' => 'Lesson 2', 'subtopics' => ['Functions of language', 'Intension and extension']], ['title' => 'Lesson 3: Definition', 'subtopics' => ['Meaning of definition', 'Types of definition', 'Purposes of definition']]]],
                    ['title' => 'Chapter 4: Critical Thinking', 'topics' => [['title' => 'Lesson 1–2', 'subtopics' => ['Meaning of critical thinking', 'Standards of critical thinking']], ['title' => 'Lesson 3', 'subtopics' => ['Principles of good argument', 'Principles of critical thinking']], ['title' => 'Lesson 4', 'subtopics' => ['Critical thinkers', 'Uncritical thinkers']], ['title' => 'Lesson 5–6', 'subtopics' => ['Barriers to critical thinking', 'Benefits of critical thinking']]]],
                    ['title' => 'Chapter 5: Informal Fallacies', 'topics' => [['title' => 'Lesson 1', 'subtopics' => ['Meaning of fallacies', 'Types of fallacies']], ['title' => 'Lesson 2–4', 'subtopics' => ['Fallacies of relevance', 'Fallacies of weak induction', 'Fallacies of presumption']]]],
                    ['title' => 'Chapter 6: Categorical Propositions', 'topics' => [['title' => 'Lesson 1–2', 'subtopics' => ['Standard forms', 'Quality and quantity', 'Distribution']], ['title' => 'Lesson 3–4', 'subtopics' => ['Venn diagrams', 'Square of opposition', 'Conversion', 'Obversion']]]],
                ]
            ],
            [
                'name' => 'Geography of Ethiopia and the Horn (GeES 1011)',
                'code' => 'GeES 1011',
                'chapters' => [
                    ['title' => 'Chapter 1: Introduction', 'topics' => [['title' => '1.1 Geography Basics', 'subtopics' => ['Meaning of geography', 'Scope, approaches and themes']], ['title' => '1.2 Ethiopia Overview', 'subtopics' => ['Location', 'Size', 'Shape']], ['title' => '1.3 Map Reading', 'subtopics' => ['Basic principles of map reading']]]],
                    ['title' => 'Chapter 2: Geology', 'topics' => [['title' => '2.1 Geological Structure', 'subtopics' => ['Geological history']], ['title' => '2.2 Processes', 'subtopics' => ['Endogenic and exogenic forces']], ['title' => '2.3 Geological Time', 'subtopics' => ['Age-dating techniques']], ['title' => '2.4 Landform Evolution', 'subtopics' => ['Precambrian', 'Paleozoic', 'Mesozoic', 'Cenozoic']], ['title' => '2.5 Resources', 'subtopics' => ['Mineral resources', 'Potential mineral sites']]]],
                    ['title' => 'Chapter 3: Topography', 'topics' => [['title' => '3.1 Topography', 'subtopics' => ['Major topographic features']], ['title' => '3.2 Divisions', 'subtopics' => ['Western Highlands and Lowlands', 'Southeastern Highlands and Lowlands', 'Rift Valley']], ['title' => '3.3 Relief Impacts', 'subtopics' => ['Biophysical conditions', 'Socioeconomic conditions']]]],
                    ['title' => 'Chapter 4: Drainage Systems', 'topics' => [['title' => '4.1 Drainage', 'subtopics' => ['Drainage systems']], ['title' => '4.2 Major Systems', 'subtopics' => ['Topographic influences']], ['title' => '4.3 Water Resources', 'subtopics' => ['Rivers', 'Lakes', 'Subsurface water']], ['title' => '4.4 Potentials', 'subtopics' => ['Water-resource development']]]],
                    ['title' => 'Chapter 5: Climate', 'topics' => [['title' => '5.1 Climate', 'subtopics' => ['Weather and climate']], ['title' => '5.2 Elements and Controls', 'subtopics' => ['Controls of weather and climate']], ['title' => '5.3 Distribution', 'subtopics' => ['Spatial temperature distribution', 'Temporal temperature distribution', 'Spatial rainfall distribution', 'Temporal rainfall distribution']], ['title' => '5.5 Climate Change', 'subtopics' => ['Trends', 'Causes', 'Consequences', 'Responses']]]],
                    ['title' => 'Chapter 6: Natural Resources', 'topics' => [['title' => '6.1 Resources', 'subtopics' => ['Natural resources']], ['title' => '6.2 Soils', 'subtopics' => ['Soil types', 'Soil degradation', 'Soil conservation']], ['title' => '6.3 Vegetation', 'subtopics' => ['Distribution of vegetation']], ['title' => '6.4 Wildlife', 'subtopics' => ['Wildlife resources', 'Conservation challenges']]]],
                    ['title' => 'Chapter 7: Population', 'topics' => [['title' => '7.1 Population', 'subtopics' => ['Population concepts']], ['title' => '7.2 Population Data', 'subtopics' => ['Uses and sources']], ['title' => '7.3 Population Dynamics', 'subtopics' => ['Fertility', 'Mortality', 'Migration']], ['title' => '7.5 Distribution', 'subtopics' => ['Measures of population distribution', 'Factors affecting distribution']], ['title' => '7.6 Socio-cultural Characteristics', 'subtopics' => ['Education', 'Health', 'Languages']], ['title' => '7.7 Settlement', 'subtopics' => ['Types of settlement']]]],
                    ['title' => 'Chapter 8: Economic Activities', 'topics' => [['title' => '8.1 Economic Geography', 'subtopics' => ['Economic activities']], ['title' => '8.2–8.4 Resources', 'subtopics' => ['Mining', 'Forestry', 'Fishery']], ['title' => '8.5 Agriculture', 'subtopics' => ['Agricultural potential', 'Agricultural systems', 'Agricultural problems']], ['title' => '8.6 Manufacturing', 'subtopics' => ['Types', 'Characteristics', 'Distribution']], ['title' => '8.7 Service Sector', 'subtopics' => ['Transport', 'Communication', 'Tourism']]]]
                ]
            ],
            [
                'name' => 'Physical Fitness (SpSc 1011)',
                'code' => 'SpSc 1011',
                'chapters' => [
                    ['title' => 'Unit 1: Concepts', 'topics' => [['title' => '1.1 Terminology', 'subtopics' => ['Physical fitness', 'Physical activity', 'Exercise', 'Sport']], ['title' => '1.2 Training Principles', 'subtopics' => ['Overload', 'FITT principle', 'Rest', 'Reversibility', 'Individual differences']]]],
                    ['title' => 'Unit 2: Health Benefits', 'topics' => [['title' => '2.1 Diseases', 'subtopics' => ['Hypokinetic diseases']], ['title' => '2.2 Cardiovascular Diseases', 'subtopics' => ['CHD', 'Hypertension', 'Obesity']], ['title' => '2.3 Aging', 'subtopics' => ['Physical activity and aging']], ['title' => '2.4 Posture', 'subtopics' => ['Musculoskeletal disorders']]]],
                    ['title' => 'Unit 3: Nutrition', 'topics' => [['title' => '3.1 Nutrition Basics', 'subtopics' => ['Calories']], ['title' => '3.2 Exercise Performance', 'subtopics' => ['Nutrition before exercise', 'Nutrition during exercise', 'Nutrition after exercise']]]],
                    ['title' => 'Unit 4: Components and Prescription', 'topics' => [['title' => '4.1 Health Components', 'subtopics' => ['Cardiovascular fitness', 'Muscular fitness', 'Flexibility', 'Body composition']], ['title' => '4.2 Exercise Prescription', 'subtopics' => ['Goals', 'Mode', 'Warm-up', 'Workout', 'Cool-down']], ['title' => '4.4–4.6 Development', 'subtopics' => ['Cardio development', 'Muscle development', 'Flexibility development']]]],
                    ['title' => 'Unit 5: Assessment', 'topics' => [['title' => '5.2–5.5 Testing', 'subtopics' => ['Cardiovascular fitness assessment', 'Muscular fitness assessment', 'Flexibility assessment', 'Body-composition assessment']]]],
                ]
            ],
            // SEMESTER II
            [
                'name' => 'Communicative English Language Skills II (FLEn 1012)',
                'code' => 'FLEn 1012',
                'chapters' => [
                    ['title' => 'Unit 1', 'topics' => [['title' => 'Reading', 'subtopics' => ['Reading skills']], ['title' => 'Vocabulary', 'subtopics' => ['Vocabulary development']], ['title' => 'Grammar', 'subtopics' => ['Grammar focus']], ['title' => 'Speaking', 'subtopics' => ['Speaking activities']], ['title' => 'Writing', 'subtopics' => ['Writing activities']]]],
                    ['title' => 'Unit 2', 'topics' => [['title' => 'Reading', 'subtopics' => ['Reading comprehension']], ['title' => 'Vocabulary', 'subtopics' => ['Vocabulary development']], ['title' => 'Grammar', 'subtopics' => ['Grammar focus']], ['title' => 'Speaking', 'subtopics' => ['Speaking activities']], ['title' => 'Writing', 'subtopics' => ['Writing activities']]]],
                    ['title' => 'Unit 3', 'topics' => [['title' => 'Reading', 'subtopics' => ['Reading comprehension']], ['title' => 'Vocabulary', 'subtopics' => ['Vocabulary development']], ['title' => 'Grammar', 'subtopics' => ['Grammar focus']], ['title' => 'Speaking', 'subtopics' => ['Speaking activities']], ['title' => 'Writing', 'subtopics' => ['Writing activities']]]],
                    ['title' => 'Unit 4', 'topics' => [['title' => 'Language Skills', 'subtopics' => ['Integrated language activities']]]],
                    ['title' => 'Unit 5', 'topics' => [['title' => 'Language Skills', 'subtopics' => ['Integrated language activities']]]],
                    ['title' => 'Supplementary Readings', 'topics' => [['title' => 'Reading', 'subtopics' => ['Supplementary reading 1', 'Supplementary reading 2', 'Supplementary reading 3']]]],
                ]
            ],
            [
                'name' => 'Social Anthropology (Anth 1012)',
                'code' => 'Anth 1012',
                'chapters' => [
                    ['title' => 'Unit 1: Introducing Anthropology and Its Subject Matter', 'topics' => [['title' => '1.1 Anthropology', 'subtopics' => ['Definition', 'Scope', 'Subject matter']], ['title' => '1.2 History of Anthropology', 'subtopics' => ['Development of anthropology']], ['title' => '1.3 Subfields', 'subtopics' => ['Sociocultural anthropology', 'Biological anthropology', 'Archaeology', 'Linguistic anthropology']]]],
                    ['title' => 'Unit 2: Culture', 'topics' => [['title' => '2.1 Culture', 'subtopics' => ['Meaning', 'Characteristics', 'Elements']], ['title' => '2.2 Cultural Diversity', 'subtopics' => ['Cultural differences', 'Multiculturalism']], ['title' => '2.3 Cultural Relativism', 'subtopics' => ['Cultural relativism']], ['title' => '2.4 Ethnocentrism', 'subtopics' => ['Ethnocentric attitudes']]]],
                    ['title' => 'Unit 3: Human Evolution', 'topics' => [['title' => '3.1 Human Origins', 'subtopics' => ['Human evolution']], ['title' => '3.2 Biological Variation', 'subtopics' => ['Human diversity']], ['title' => '3.3 Race', 'subtopics' => ['Concept of race']]]],
                    ['title' => 'Unit 4: Marriage and Family', 'topics' => [['title' => '4.1 Marriage', 'subtopics' => ['Meaning and forms']], ['title' => '4.2 Family', 'subtopics' => ['Types and functions']], ['title' => '4.3 Kinship', 'subtopics' => ['Kinship concepts']], ['title' => '4.4 Descent', 'subtopics' => ['Descent systems']]]],
                    ['title' => 'Unit 5: Ethnicity and Ethnic Relations', 'topics' => [['title' => '5.1 Ethnicity', 'subtopics' => ['Meaning']], ['title' => '5.2 Ethnic Identity', 'subtopics' => ['Identity formation']], ['title' => '5.3 Ethnic Boundaries', 'subtopics' => ['Boundary formation']], ['title' => '5.4 Ethnic Relations', 'subtopics' => ['Interaction between groups']]]],
                    ['title' => 'Unit 6: Marginalization and Minorities', 'topics' => [['title' => '6.1 Marginalization', 'subtopics' => ['Meaning']], ['title' => '6.2 Minorities', 'subtopics' => ['Minority groups']], ['title' => '6.3 Inclusion and Exclusion', 'subtopics' => ['Social inclusion and exclusion']]]],
                    ['title' => 'Unit 7: Indigenous Governance', 'topics' => [['title' => '7.1 Indigenous Knowledge', 'subtopics' => ['Indigenous knowledge systems']], ['title' => '7.2 Indigenous Governance', 'subtopics' => ['Local governance systems']], ['title' => '7.3 Conflict Resolution', 'subtopics' => ['Indigenous conflict-resolution mechanisms']]]],
                    ['title' => 'Unit 8: Legal Pluralism', 'topics' => [['title' => '8.1 Legal Systems', 'subtopics' => ['State, customary and religious systems']], ['title' => '8.2 Legal Pluralism', 'subtopics' => ['Coexistence of legal systems']]]],
                ]
            ],
            [
                'name' => 'Entrepreneurship (MGMT 1012)',
                'code' => 'MGMT 1012',
                'chapters' => [
                    ['title' => 'Chapter 1: Introduction to Entrepreneurship', 'topics' => [['title' => '1.1 Entrepreneurship', 'subtopics' => ['Meaning and definition']], ['title' => '1.2 Entrepreneur', 'subtopics' => ['Meaning and characteristics']], ['title' => '1.3 Entrepreneurship Development', 'subtopics' => ['Historical development']]]],
                    ['title' => 'Chapter 2: Entrepreneurial Characteristics', 'topics' => [['title' => '2.1 Entrepreneurial Traits', 'subtopics' => ['Creativity', 'Innovation', 'Risk-taking', 'Opportunity recognition']], ['title' => '2.2 Entrepreneurial Competencies', 'subtopics' => ['Skills and competencies']]]],
                    ['title' => 'Chapter 3: Creativity and Innovation', 'topics' => [['title' => '3.1 Creativity', 'subtopics' => ['Meaning']], ['title' => '3.2 Innovation', 'subtopics' => ['Types and process']], ['title' => '3.3 Creative Process', 'subtopics' => ['Idea generation']]]],
                    ['title' => 'Chapter 4: Business Opportunities', 'topics' => [['title' => '4.1 Opportunity Recognition', 'subtopics' => ['Identifying opportunities']], ['title' => '4.2 Business Ideas', 'subtopics' => ['Sources of ideas']], ['title' => '4.3 Feasibility', 'subtopics' => ['Business feasibility']]]],
                    ['title' => 'Chapter 5: Business Planning', 'topics' => [['title' => '5.1 Business Plan', 'subtopics' => ['Meaning and purpose']], ['title' => '5.2 Business Plan Components', 'subtopics' => ['Marketing', 'Operations', 'Organization', 'Finance']]]],
                    ['title' => 'Chapter 6: Entrepreneurship and Society', 'topics' => [['title' => '6.1 Entrepreneurship', 'subtopics' => ['Economic development']], ['title' => '6.2 Entrepreneurship', 'subtopics' => ['Employment creation']], ['title' => '6.3 Entrepreneurship', 'subtopics' => ['Social entrepreneurship']]]],
                ]
            ],
            [
                'name' => 'Introduction to Emerging Technologies (EmTe 1012)',
                'code' => 'EmTe 1012',
                'chapters' => [
                    ['title' => 'Chapter 1: Introduction to Emerging Technologies', 'topics' => [['title' => '1.1 Emerging Technologies', 'subtopics' => ['Definition']], ['title' => '1.2 Technology Trends', 'subtopics' => ['Technology evolution']], ['title' => '1.3 Applications', 'subtopics' => ['Emerging technology applications']]]],
                    ['title' => 'Chapter 2: Artificial Intelligence', 'topics' => [['title' => '2.1 AI', 'subtopics' => ['Meaning and concepts']], ['title' => '2.2 AI Techniques', 'subtopics' => ['Machine learning']], ['title' => '2.3 AI Applications', 'subtopics' => ['Real-world applications']], ['title' => '2.4 AI Ethics', 'subtopics' => ['Ethical issues']]]],
                    ['title' => 'Chapter 3: Internet of Things', 'topics' => [['title' => '3.1 IoT', 'subtopics' => ['Definition and concepts']], ['title' => '3.2 IoT Architecture', 'subtopics' => ['Components']], ['title' => '3.3 IoT Communication', 'subtopics' => ['Connectivity']], ['title' => '3.4 IoT Applications', 'subtopics' => ['Smart systems']]]],
                    ['title' => 'Chapter 4: Augmented Reality', 'topics' => [['title' => '4.1 AR', 'subtopics' => ['Meaning and concepts']], ['title' => '4.2 AR Technologies', 'subtopics' => ['Components']], ['title' => '4.3 AR Applications', 'subtopics' => ['Applications and use cases']]]],
                    ['title' => 'Chapter 5: Other Emerging Technologies', 'topics' => [['title' => '5.1 Technologies', 'subtopics' => ['Virtual Reality', 'Blockchain', 'Cloud technologies', 'Big Data']]]],
                    ['title' => 'Chapter 6: Social and Ethical Issues', 'topics' => [['title' => '6.1 Technology and Society', 'subtopics' => ['Social impact']], ['title' => '6.2 Ethics', 'subtopics' => ['Privacy']], ['title' => '6.3 Future of Technology', 'subtopics' => ['Opportunities and challenges']]]],
                ]
            ],
            [
                'name' => 'Moral and Civic Education (MCiE 1012)',
                'code' => 'MCiE 1012',
                'chapters' => [
                    ['title' => 'Chapter 1: Introduction', 'topics' => [['title' => '1.1 Civics', 'subtopics' => ['Meaning and importance']], ['title' => '1.2 Morality', 'subtopics' => ['Meaning of morality']], ['title' => '1.3 Civic Education', 'subtopics' => ['Purpose and importance']]]],
                    ['title' => 'Chapter 2: Ethics and Moral Values', 'topics' => [['title' => '2.1 Ethics', 'subtopics' => ['Meaning and nature']], ['title' => '2.2 Moral Values', 'subtopics' => ['Values and virtues']], ['title' => '2.3 Moral Reasoning', 'subtopics' => ['Moral decision-making']]]],
                    ['title' => 'Chapter 3: Citizenship', 'topics' => [['title' => '3.1 Citizenship', 'subtopics' => ['Meaning']], ['title' => '3.2 Rights', 'subtopics' => ['Rights of citizens']], ['title' => '3.3 Responsibilities', 'subtopics' => ['Civic responsibilities']]]],
                    ['title' => 'Chapter 4: Democracy', 'topics' => [['title' => '4.1 Democracy', 'subtopics' => ['Meaning and principles']], ['title' => '4.2 Democratic Institutions', 'subtopics' => ['Institutions']], ['title' => '4.3 Participation', 'subtopics' => ['Citizen participation']]]],
                    ['title' => 'Chapter 5: Constitution and Rule of Law', 'topics' => [['title' => '5.1 Constitution', 'subtopics' => ['Meaning and functions']], ['title' => '5.2 Rule of Law', 'subtopics' => ['Principles']], ['title' => '5.3 Human Rights', 'subtopics' => ['Rights and freedoms']]]],
                    ['title' => 'Chapter 6: Diversity and Tolerance', 'topics' => [['title' => '6.1 Diversity', 'subtopics' => ['Social and cultural diversity']], ['title' => '6.2 Tolerance', 'subtopics' => ['Meaning and importance']], ['title' => '6.3 Peace', 'subtopics' => ['Peaceful coexistence']]]],
                    ['title' => 'Chapter 7: Civic Engagement', 'topics' => [['title' => '7.1 Civic Participation', 'subtopics' => ['Community participation']], ['title' => '7.2 Public Responsibility', 'subtopics' => ['Social responsibility']], ['title' => '7.3 Good Governance', 'subtopics' => ['Accountability and transparency']]]],
                ]
            ],
            [
                'name' => 'Global Trends (GlTr 1012)',
                'code' => 'GlTr 1012',
                'chapters' => [
                    ['title' => 'Chapter 1: Understanding International Relations', 'topics' => [['title' => '1.1 Nationalism, Nations and States', 'subtopics' => ['Nationalism', 'Nations', 'States']], ['title' => '1.2 International Relations', 'subtopics' => ['Meaning and nature']], ['title' => '1.3 Evolution', 'subtopics' => ['Historical evolution of international relations']], ['title' => '1.4 Actors', 'subtopics' => ['State actors', 'Non-state actors']], ['title' => '1.5 Levels of Analysis', 'subtopics' => ['Individual level', 'Group level', 'State level', 'System level']]]],
                    ['title' => 'Chapter 2: Globalization', 'topics' => [['title' => '2.1 Globalization', 'subtopics' => ['Meaning and dimensions']], ['title' => '2.2 Globalization', 'subtopics' => ['Economic globalization', 'Political globalization', 'Cultural globalization']]]],
                    ['title' => 'Chapter 3: Global Political and Economic Trends', 'topics' => [['title' => '3.1 Global Economy', 'subtopics' => ['Global economic relations']], ['title' => '3.2 Global Politics', 'subtopics' => ['International political developments']], ['title' => '3.3 Global Institutions', 'subtopics' => ['International organizations']]]],
                    ['title' => 'Chapter 4: Global Security', 'topics' => [['title' => '4.1 Security', 'subtopics' => ['Traditional security']], ['title' => '4.2 Security', 'subtopics' => ['Human security']], ['title' => '4.3 Global Challenges', 'subtopics' => ['Conflict and terrorism']]]],
                    ['title' => 'Chapter 5: Global Environmental Issues', 'topics' => [['title' => '5.1 Environment', 'subtopics' => ['Environmental challenges']], ['title' => '5.2 Climate Change', 'subtopics' => ['Causes and consequences']], ['title' => '5.3 Sustainability', 'subtopics' => ['Sustainable development']]]],
                    ['title' => 'Chapter 6: Global Social and Technological Trends', 'topics' => [['title' => '6.1 Demographic Trends', 'subtopics' => ['Population changes']], ['title' => '6.2 Technology', 'subtopics' => ['Technological change']], ['title' => '6.3 Global Communication', 'subtopics' => ['Information and communication']]]],
                ]
            ],
            [
                'name' => 'Inclusiveness (SNIE 1012)',
                'code' => 'SNIE 1012',
                'chapters' => [
                    ['title' => 'Chapter 1: Concepts and Principles of Inclusion', 'topics' => [['title' => '1.1 Inclusion', 'subtopics' => ['Definition']], ['title' => '1.2 Principles', 'subtopics' => ['Principles of inclusion']], ['title' => '1.3 Inclusion', 'subtopics' => ['Rights and responsibilities']]]],
                    ['title' => 'Chapter 2: Understanding Diversity and Vulnerability', 'topics' => [['title' => '2.1 Diversity', 'subtopics' => ['Human diversity']], ['title' => '2.2 Vulnerability', 'subtopics' => ['Vulnerable groups']], ['title' => '2.3 Exclusion', 'subtopics' => ['Social exclusion']]]],
                    ['title' => 'Chapter 3: Disability and Special Needs', 'topics' => [['title' => '3.1 Disability', 'subtopics' => ['Concepts and definitions']], ['title' => '3.2 Types', 'subtopics' => ['Types of disabilities']], ['title' => '3.3 Causes', 'subtopics' => ['Causes of disability']]]],
                    ['title' => 'Chapter 4: Identification and Assessment', 'topics' => [['title' => '4.1 Identification', 'subtopics' => ['Identifying needs']], ['title' => '4.2 Assessment', 'subtopics' => ['Assessment']], ['title' => '4.3 Differentiated Services', 'subtopics' => ['Appropriate support']]]],
                    ['title' => 'Chapter 5: Promoting Inclusive Culture', 'topics' => [['title' => '5.1 Inclusive Culture', 'subtopics' => ['Meaning']], ['title' => '5.2 Attitudes', 'subtopics' => ['Attitudes toward diversity']], ['title' => '5.3 Participation', 'subtopics' => ['Participation and inclusion']]]],
                    ['title' => 'Chapter 6: Inclusion for Peace, Democracy and Development', 'topics' => [['title' => '6.1 Inclusion and Peace', 'subtopics' => ['Inclusive peace']], ['title' => '6.2 Inclusion and Democracy', 'subtopics' => ['Democratic participation']], ['title' => '6.3 Inclusion and Development', 'subtopics' => ['Inclusive development']]]],
                    ['title' => 'Chapter 7: Legal Framework', 'topics' => [['title' => '7.1 Legal Framework', 'subtopics' => ['Laws and policies']], ['title' => '7.2 Rights', 'subtopics' => ['Rights of persons with disabilities']]]],
                    ['title' => 'Chapter 8: Resources and Partnerships', 'topics' => [['title' => '8.1 Resource Management', 'subtopics' => ['Resources for inclusion']], ['title' => '8.2 Collaboration', 'subtopics' => ['Collaborative partnerships']], ['title' => '8.3 Stakeholders', 'subtopics' => ['Stakeholder participation']]]],
                ]
            ],
            [
                'name' => 'History of Ethiopia and the Horn (Hist 1012)',
                'code' => 'Hist 1012',
                'chapters' => [
                    ['title' => 'Unit 1: Introduction', 'topics' => [['title' => '1.1 Nature and Uses of History', 'subtopics' => ['Nature of history', 'Uses of history']], ['title' => '1.2 Sources and Methods of Historical Study', 'subtopics' => ['Historical sources', 'Methods of historical study']], ['title' => '1.3 Historiography of Ethiopia and the Horn', 'subtopics' => ['Historical writing']], ['title' => '1.4 Geographical Context', 'subtopics' => ['Geography and human history']]]],
                    ['title' => 'Unit 2: Peoples and Cultures in Ethiopia and the Horn', 'topics' => [['title' => '2.1 Human Evolution', 'subtopics' => ['Human evolution']], ['title' => '2.2 Neolithic Revolution', 'subtopics' => ['Food production']], ['title' => '2.3 Peopling of the Region', 'subtopics' => ['Peoples and settlement']], ['title' => '2.4 Religion and Religious Processes', 'subtopics' => ['Indigenous religion', 'Judaism', 'Christianity', 'Islam']]]],
                    ['title' => 'Unit 3: Politics, Economy and Society to the End of the 13th Century', 'topics' => [['title' => '3.1 Emergence of States', 'subtopics' => ['State formation']], ['title' => '3.2 Ancient States', 'subtopics' => ['Northern and northeastern states', 'Eastern, central, southern and western states']], ['title' => '3.3 External Contacts', 'subtopics' => ['External relations']], ['title' => '3.4 Economic Formations', 'subtopics' => ['Economic activities']], ['title' => '3.5 Socio-cultural Achievements', 'subtopics' => ['Cultural achievements']]]],
                    ['title' => 'Unit 4: Late 13th to Beginning of 16th Centuries', 'topics' => [['title' => '4.1 Restoration of the Solomonic Dynasty', 'subtopics' => ['Restoration']], ['title' => '4.2 Power Struggle and Expansion', 'subtopics' => ['Political consolidation', 'Territorial expansion', 'Religious processes']], ['title' => '4.3 Muslim Sultanates', 'subtopics' => ['Political dynamics', 'Socio-economic dynamics']], ['title' => '4.4 Christian-Muslim Rivalry', 'subtopics' => ['Political and religious rivalry']], ['title' => '4.5 External Relations', 'subtopics' => ['External contacts']]]],
                    ['title' => 'Unit 5: Early 16th to End of 18th Centuries', 'topics' => [['title' => '5.1 Christian Kingdom and Sultanate of Adal', 'subtopics' => ['Conflict']], ['title' => '5.2 Foreign Intervention', 'subtopics' => ['Foreign intervention']], ['title' => '5.3 Population Movements', 'subtopics' => ['Population movement']], ['title' => '5.4 Interaction and Integration', 'subtopics' => ['Ethnic and religious diversity']], ['title' => '5.5 Peoples and States', 'subtopics' => ['Eastern regions', 'Central regions', 'Southern regions', 'Western regions']], ['title' => '5.6 Gondarine Period and Zemene Mesafint', 'subtopics' => ['Gondarine period', 'Zemene Mesafint']]]],
                    ['title' => 'Unit 6: Internal Developments and External Relations, 1800–1941', 'topics' => [['title' => '6.1 Internal Developments', 'subtopics' => ['Political developments']], ['title' => '6.2 External Relations', 'subtopics' => ['External relations']], ['title' => '6.3 State Formation', 'subtopics' => ['Political consolidation']], ['title' => '6.4 Trade and Economy', 'subtopics' => ['Economic developments']], ['title' => '6.5 Modernization', 'subtopics' => ['Modernization attempts']], ['title' => '6.6 Foreign Threats', 'subtopics' => ['Colonial threats']], ['title' => '6.7 Italian Occupation', 'subtopics' => ['Italian occupation']]]],
                    ['title' => 'Unit 7: Ethiopia and the Horn, 1941–1995', 'topics' => [['title' => '7.1 Post-1941 Imperial Period', 'subtopics' => ['Political developments', 'Socio-economic developments']], ['title' => '7.2 Derg Regime, 1974–1991', 'subtopics' => ['Political developments', 'Reforms and opposition']], ['title' => '7.3 Transitional Government', 'subtopics' => ['Political transition']], ['title' => '7.4 1991–1995', 'subtopics' => ['Political developments', 'FDRE Constitution']]]]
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
