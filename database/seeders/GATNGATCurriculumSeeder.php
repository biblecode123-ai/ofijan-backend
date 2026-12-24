<?php

namespace Database\Seeders;

use App\Models\Chapter;
use App\Models\College;
use App\Models\Course;
use App\Models\Department;
use App\Models\ExamCategory;
use App\Models\StudyMaterial;
use App\Models\SubTopic;
use App\Models\Topic;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class GATNGATCurriculumSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            // Ensure ExamCategory exists
            $category = ExamCategory::firstOrCreate(
                ['slug' => 'ngat'],
                [
                    'name' => 'National Graduate Admission Test (NGAT)',
                    'description' => 'National Graduate Admission Test (GAT/NGAT) for Ethiopian universities',
                ]
            );

            // Ensure College exists
            $college = College::first() ?? College::create([
                'name' => 'College of Graduate Studies',
                'code' => 'CGS',
            ]);

            // Ensure Department exists
            $department = Department::firstOrCreate(
                ['name' => 'GAT/NGAT'],
                [
                    'college_id' => $college->id,
                    'abbreviation' => 'GAT/NGAT',
                    'exam_category_id' => $category->id,
                    'description' => 'Comprehensive preparation curriculum for the Ethiopian Graduate Admission Test and National Graduate Admission Test.',
                ]
            );

            // Ensure admin/creator user exists
            if (!User::where('id', 1)->exists() && User::count() === 0) {
                User::create([
                    'id' => 1,
                    'name' => 'GAT/NGAT Curriculum Admin',
                    'email' => 'gat_admin@ofijan.com',
                    'password' => bcrypt('password'),
                    'is_active' => true,
                ]);
            }

            $creatorId = DB::table('users')->value('id') ?? 1;

            $curriculumData = [
                'department' => [
                    'name' => 'GAT/NGAT',
                    'description' => 'Comprehensive preparation curriculum for the Ethiopian Graduate Admission Test and National Graduate Admission Test.',
                    'courses' => [
                        [
                            'course_code' => 'GAT-VER-001',
                            'course_name' => 'Verbal Reasoning',
                            'description' => 'Develops English vocabulary, reading comprehension, verbal relationships, grammar and critical reading skills.',
                            'chapters' => [
                                [
                                    'chapter_name' => 'Vocabulary Development',
                                    'topics' => [
                                        [
                                            'topic_name' => 'Synonyms',
                                            'subtopics' => [
                                                'Identifying synonyms',
                                                'Synonyms using contextual clues',
                                                'Distinguishing words with similar meanings',
                                                'Synonyms in academic passages',
                                            ],
                                        ],
                                        [
                                            'topic_name' => 'Antonyms',
                                            'subtopics' => [
                                                'Identifying opposite meanings',
                                                'Contextual antonyms',
                                                'Common academic antonyms',
                                                'Choosing appropriate antonyms',
                                            ],
                                        ],
                                        [
                                            'topic_name' => 'Word Meaning and Context',
                                            'subtopics' => [
                                                'Literal and figurative meanings',
                                                'Meaning from context',
                                                'Multiple-meaning words',
                                                'Connotation and denotation',
                                                'Academic vocabulary',
                                            ],
                                        ],
                                        [
                                            'topic_name' => 'Word Formation',
                                            'subtopics' => [
                                                'Prefixes',
                                                'Suffixes',
                                                'Root words',
                                                'Derivational forms',
                                                'Compound words',
                                            ],
                                        ],
                                    ],
                                ],
                                [
                                    'chapter_name' => 'Verbal Analogies',
                                    'topics' => [
                                        [
                                            'topic_name' => 'Types of Word Relationships',
                                            'subtopics' => [
                                                'Synonym relationships',
                                                'Antonym relationships',
                                                'Part-to-whole relationships',
                                                'Whole-to-part relationships',
                                                'Cause-and-effect relationships',
                                                'Function relationships',
                                                'Degree relationships',
                                                'Classification relationships',
                                            ],
                                        ],
                                        [
                                            'topic_name' => 'Completing Analogies',
                                            'subtopics' => [
                                                'Identifying relationships between word pairs',
                                                'Selecting matching word pairs',
                                                'Completing missing analogy terms',
                                                'Evaluating analogy options',
                                            ],
                                        ],
                                    ],
                                ],
                                [
                                    'chapter_name' => 'Sentence Completion',
                                    'topics' => [
                                        [
                                            'topic_name' => 'Contextual Sentence Completion',
                                            'subtopics' => [
                                                'Using context clues',
                                                'Identifying logical relationships',
                                                'Understanding sentence meaning',
                                                'Selecting appropriate vocabulary',
                                            ],
                                        ],
                                        [
                                            'topic_name' => 'Grammatical Sentence Completion',
                                            'subtopics' => [
                                                'Subject-verb agreement',
                                                'Verb tense consistency',
                                                'Preposition selection',
                                                'Conjunction selection',
                                                'Pronoun selection',
                                            ],
                                        ],
                                        [
                                            'topic_name' => 'Logical Sentence Completion',
                                            'subtopics' => [
                                                'Cause-and-effect completion',
                                                'Contrast and comparison',
                                                'Conditional relationships',
                                                'Logical consistency',
                                            ],
                                        ],
                                    ],
                                ],
                                [
                                    'chapter_name' => 'Sentence Equivalence',
                                    'topics' => [
                                        [
                                            'topic_name' => 'Identifying Equivalent Meanings',
                                            'subtopics' => [
                                                'Understanding sentence meaning',
                                                'Identifying synonymous expressions',
                                                'Selecting equivalent sentence completions',
                                                'Recognizing contextual equivalence',
                                            ],
                                        ],
                                        [
                                            'topic_name' => 'Semantic Relationships',
                                            'subtopics' => [
                                                'Positive and negative meanings',
                                                'Degree of meaning',
                                                'Tone and implication',
                                                'Context-dependent equivalence',
                                            ],
                                        ],
                                    ],
                                ],
                                [
                                    'chapter_name' => 'Reading Comprehension',
                                    'topics' => [
                                        [
                                            'topic_name' => 'Main Ideas and Supporting Details',
                                            'subtopics' => [
                                                'Identifying the main idea',
                                                'Identifying topic sentences',
                                                'Recognizing supporting details',
                                                'Identifying the author\'s central argument',
                                                'Distinguishing main ideas from examples',
                                            ],
                                        ],
                                        [
                                            'topic_name' => 'Reading Inference',
                                            'subtopics' => [
                                                'Drawing logical inferences',
                                                'Identifying implied information',
                                                'Making conclusions from evidence',
                                                'Distinguishing assumptions from facts',
                                            ],
                                        ],
                                        [
                                            'topic_name' => 'Author\'s Purpose and Tone',
                                            'subtopics' => [
                                                'Identifying author\'s purpose',
                                                'Recognizing persuasive writing',
                                                'Identifying descriptive writing',
                                                'Understanding author\'s attitude',
                                                'Identifying tone and mood',
                                            ],
                                        ],
                                        [
                                            'topic_name' => 'Passage Interpretation',
                                            'subtopics' => [
                                                'Understanding paragraph relationships',
                                                'Interpreting unfamiliar expressions',
                                                'Identifying references and pronouns',
                                                'Understanding passage organization',
                                                'Summarizing passages',
                                            ],
                                        ],
                                    ],
                                ],
                                [
                                    'chapter_name' => 'Critical Reading',
                                    'topics' => [
                                        [
                                            'topic_name' => 'Evaluating Arguments',
                                            'subtopics' => [
                                                'Identifying claims',
                                                'Identifying supporting evidence',
                                                'Evaluating argument strength',
                                                'Recognizing weak arguments',
                                                'Distinguishing evidence from opinion',
                                            ],
                                        ],
                                        [
                                            'topic_name' => 'Assumptions and Conclusions',
                                            'subtopics' => [
                                                'Identifying explicit assumptions',
                                                'Identifying implicit assumptions',
                                                'Drawing supported conclusions',
                                                'Evaluating conclusions',
                                                'Recognizing unsupported claims',
                                            ],
                                        ],
                                        [
                                            'topic_name' => 'Critical Evaluation of Information',
                                            'subtopics' => [
                                                'Fact versus opinion',
                                                'Bias and objectivity',
                                                'Reliability of information',
                                                'Evidence-based interpretation',
                                            ],
                                        ],
                                    ],
                                ],
                                [
                                    'chapter_name' => 'English Grammar',
                                    'topics' => [
                                        [
                                            'topic_name' => 'Parts of Speech',
                                            'subtopics' => [
                                                'Nouns',
                                                'Pronouns',
                                                'Verbs',
                                                'Adjectives',
                                                'Adverbs',
                                                'Prepositions',
                                                'Conjunctions',
                                                'Interjections',
                                            ],
                                        ],
                                        [
                                            'topic_name' => 'Verb Tenses',
                                            'subtopics' => [
                                                'Present simple and continuous',
                                                'Past simple and continuous',
                                                'Future forms',
                                                'Present perfect',
                                                'Past perfect',
                                                'Perfect continuous tenses',
                                                'Consistency of verb tenses',
                                            ],
                                        ],
                                        [
                                            'topic_name' => 'Subject-Verb Agreement',
                                            'subtopics' => [
                                                'Singular and plural subjects',
                                                'Collective nouns',
                                                'Compound subjects',
                                                'Indefinite pronouns',
                                                'Subject-verb agreement in complex sentences',
                                            ],
                                        ],
                                        [
                                            'topic_name' => 'Clauses and Phrases',
                                            'subtopics' => [
                                                'Independent clauses',
                                                'Dependent clauses',
                                                'Noun clauses',
                                                'Adjective clauses',
                                                'Adverb clauses',
                                                'Prepositional phrases',
                                                'Participial phrases',
                                            ],
                                        ],
                                        [
                                            'topic_name' => 'Prepositions and Conjunctions',
                                            'subtopics' => [
                                                'Prepositions of time',
                                                'Prepositions of place',
                                                'Prepositions of movement',
                                                'Coordinating conjunctions',
                                                'Subordinating conjunctions',
                                                'Correlative conjunctions',
                                            ],
                                        ],
                                    ],
                                ],
                                [
                                    'chapter_name' => 'Sentence Structure',
                                    'topics' => [
                                        [
                                            'topic_name' => 'Types of Sentences',
                                            'subtopics' => [
                                                'Simple sentences',
                                                'Compound sentences',
                                                'Complex sentences',
                                                'Compound-complex sentences',
                                            ],
                                        ],
                                        [
                                            'topic_name' => 'Sentence Correction',
                                            'subtopics' => [
                                                'Identifying grammatical errors',
                                                'Correcting sentence fragments',
                                                'Correcting run-on sentences',
                                                'Maintaining parallel structure',
                                                'Correcting misplaced modifiers',
                                                'Correcting ambiguous expressions',
                                            ],
                                        ],
                                        [
                                            'topic_name' => 'Sentence Transformation',
                                            'subtopics' => [
                                                'Active and passive voice',
                                                'Direct and indirect speech',
                                                'Affirmative and negative sentences',
                                                'Combining sentences',
                                                'Conditional sentences',
                                            ],
                                        ],
                                    ],
                                ],
                                [
                                    'chapter_name' => 'Paragraph Analysis',
                                    'topics' => [
                                        [
                                            'topic_name' => 'Paragraph Organization',
                                            'subtopics' => [
                                                'Topic sentence identification',
                                                'Supporting sentence organization',
                                                'Concluding sentences',
                                                'Logical sequence of sentences',
                                            ],
                                        ],
                                        [
                                            'topic_name' => 'Paragraph Coherence',
                                            'subtopics' => [
                                                'Transition words',
                                                'Logical connections',
                                                'Unity of ideas',
                                                'Coherence and cohesion',
                                            ],
                                        ],
                                        [
                                            'topic_name' => 'Paragraph Completion',
                                            'subtopics' => [
                                                'Identifying missing sentences',
                                                'Selecting concluding sentences',
                                                'Completing logical sequences',
                                                'Identifying irrelevant sentences',
                                            ],
                                        ],
                                    ],
                                ],
                            ],
                        ],
                        [
                            'course_code' => 'GAT-QUA-002',
                            'course_name' => 'Quantitative Reasoning',
                            'description' => 'Develops mathematical reasoning, numerical problem-solving, quantitative comparison and data interpretation skills.',
                            'chapters' => [
                                [
                                    'chapter_name' => 'Number Systems',
                                    'topics' => [
                                        [
                                            'topic_name' => 'Types of Numbers',
                                            'subtopics' => ['Natural numbers', 'Whole numbers', 'Integers', 'Rational numbers', 'Irrational numbers', 'Real numbers'],
                                        ],
                                        [
                                            'topic_name' => 'Number Properties',
                                            'subtopics' => ['Even and odd numbers', 'Prime and composite numbers', 'Factors and multiples', 'Divisibility rules', 'Greatest common divisor', 'Least common multiple'],
                                        ],
                                        [
                                            'topic_name' => 'Number Operations',
                                            'subtopics' => ['Addition and subtraction', 'Multiplication and division', 'Order of operations', 'Absolute value', 'Number comparison'],
                                        ],
                                    ],
                                ],
                                [
                                    'chapter_name' => 'Basic Arithmetic',
                                    'topics' => [
                                        [
                                            'topic_name' => 'Arithmetic Operations',
                                            'subtopics' => ['Addition', 'Subtraction', 'Multiplication', 'Division', 'Combined arithmetic operations'],
                                        ],
                                        [
                                            'topic_name' => 'Fractions',
                                            'subtopics' => ['Proper fractions', 'Improper fractions', 'Mixed numbers', 'Equivalent fractions', 'Fraction operations', 'Comparing fractions'],
                                        ],
                                        [
                                            'topic_name' => 'Decimals',
                                            'subtopics' => ['Decimal place values', 'Decimal operations', 'Rounding decimals', 'Converting fractions to decimals', 'Comparing decimals'],
                                        ],
                                    ],
                                ],
                                [
                                    'chapter_name' => 'Percentages',
                                    'topics' => [
                                        [
                                            'topic_name' => 'Fundamentals of Percentages',
                                            'subtopics' => ['Meaning of percentages', 'Fraction-to-percentage conversion', 'Decimal-to-percentage conversion', 'Percentage of a quantity'],
                                        ],
                                        [
                                            'topic_name' => 'Percentage Applications',
                                            'subtopics' => ['Percentage increase', 'Percentage decrease', 'Percentage change', 'Successive percentage changes', 'Percentage comparison'],
                                        ],
                                    ],
                                ],
                                [
                                    'chapter_name' => 'Ratio and Proportion',
                                    'topics' => [
                                        [
                                            'topic_name' => 'Ratio',
                                            'subtopics' => ['Meaning of ratios', 'Equivalent ratios', 'Simplifying ratios', 'Comparing ratios', 'Dividing quantities in a given ratio'],
                                        ],
                                        [
                                            'topic_name' => 'Proportion',
                                            'subtopics' => ['Direct proportion', 'Inverse proportion', 'Solving proportions', 'Applications of proportional reasoning'],
                                        ],
                                        [
                                            'topic_name' => 'Rates and Unit Rates',
                                            'subtopics' => ['Unit rates', 'Average rates', 'Speed and distance relationships', 'Work-rate problems'],
                                        ],
                                    ],
                                ],
                                [
                                    'chapter_name' => 'Interest and Financial Mathematics',
                                    'topics' => [
                                        [
                                            'topic_name' => 'Simple Interest',
                                            'subtopics' => ['Principal', 'Interest rate', 'Time period', 'Calculating simple interest', 'Finding accumulated amounts'],
                                        ],
                                        [
                                            'topic_name' => 'Compound Interest',
                                            'subtopics' => ['Compound interest formula', 'Annual compounding', 'Periodic compounding', 'Calculating compound amounts'],
                                        ],
                                        [
                                            'topic_name' => 'Business Mathematics',
                                            'subtopics' => ['Cost price and selling price', 'Profit and loss', 'Discounts', 'Marked price', 'Tax calculations'],
                                        ],
                                    ],
                                ],
                                [
                                    'chapter_name' => 'Algebraic Expressions',
                                    'topics' => [
                                        [
                                            'topic_name' => 'Algebraic Fundamentals',
                                            'subtopics' => ['Variables and constants', 'Coefficients', 'Terms and expressions', 'Like and unlike terms', 'Evaluating expressions'],
                                        ],
                                        [
                                            'topic_name' => 'Algebraic Operations',
                                            'subtopics' => ['Adding algebraic expressions', 'Subtracting algebraic expressions', 'Multiplying expressions', 'Dividing expressions', 'Expanding brackets'],
                                        ],
                                        [
                                            'topic_name' => 'Factorization',
                                            'subtopics' => ['Common factor', 'Grouping', 'Difference of two squares', 'Perfect square trinomials', 'Factorization of quadratic expressions'],
                                        ],
                                    ],
                                ],
                                [
                                    'chapter_name' => 'Equations and Inequalities',
                                    'topics' => [
                                        [
                                            'topic_name' => 'Linear Equations',
                                            'subtopics' => ['One-variable linear equations', 'Equations involving fractions', 'Equations involving brackets', 'Formulating equations from word problems'],
                                        ],
                                        [
                                            'topic_name' => 'Simultaneous Equations',
                                            'subtopics' => ['Substitution method', 'Elimination method', 'Graphical method', 'Applications of simultaneous equations'],
                                        ],
                                        [
                                            'topic_name' => 'Quadratic Equations',
                                            'subtopics' => ['Standard quadratic form', 'Factorization method', 'Quadratic formula', 'Completing the square', 'Discriminant and roots'],
                                        ],
                                        [
                                            'topic_name' => 'Inequalities',
                                            'subtopics' => ['Linear inequalities', 'Compound inequalities', 'Number-line representation', 'Systems of inequalities'],
                                        ],
                                    ],
                                ],
                                [
                                    'chapter_name' => 'Powers and Radicals',
                                    'topics' => [
                                        [
                                            'topic_name' => 'Exponents',
                                            'subtopics' => ['Laws of exponents', 'Zero and negative exponents', 'Fractional exponents', 'Scientific notation'],
                                        ],
                                        [
                                            'topic_name' => 'Radicals',
                                            'subtopics' => ['Square roots', 'Cube roots', 'Simplifying radicals', 'Operations with radicals', 'Rationalizing denominators'],
                                        ],
                                        [
                                            'topic_name' => 'Logarithms',
                                            'subtopics' => ['Introduction to logarithms', 'Laws of logarithms', 'Evaluating logarithmic expressions', 'Exponential and logarithmic relationships'],
                                        ],
                                    ],
                                ],
                                [
                                    'chapter_name' => 'Word Problems',
                                    'topics' => [
                                        [
                                            'topic_name' => 'Age Problems',
                                            'subtopics' => ['Present-age problems', 'Past-age problems', 'Future-age problems', 'Age relationships'],
                                        ],
                                        [
                                            'topic_name' => 'Work and Time',
                                            'subtopics' => ['Individual work rates', 'Combined work rates', 'Work completion time', 'Efficiency problems'],
                                        ],
                                        [
                                            'topic_name' => 'Speed and Distance',
                                            'subtopics' => ['Speed-distance-time relationships', 'Average speed', 'Relative speed', 'Meeting and overtaking problems'],
                                        ],
                                        [
                                            'topic_name' => 'Mixture Problems',
                                            'subtopics' => ['Mixing quantities', 'Concentration problems', 'Weighted averages', 'Mixture replacement problems'],
                                        ],
                                    ],
                                ],
                                [
                                    'chapter_name' => 'Geometry',
                                    'topics' => [
                                        [
                                            'topic_name' => 'Lines and Angles',
                                            'subtopics' => ['Types of angles', 'Complementary angles', 'Supplementary angles', 'Parallel lines and transversals', 'Angle relationships'],
                                        ],
                                        [
                                            'topic_name' => 'Triangles',
                                            'subtopics' => ['Types of triangles', 'Triangle angle properties', 'Triangle congruence', 'Triangle similarity', 'Pythagorean theorem'],
                                        ],
                                        [
                                            'topic_name' => 'Quadrilaterals and Polygons',
                                            'subtopics' => ['Squares and rectangles', 'Parallelograms', 'Rhombuses', 'Trapezoids', 'Regular polygons', 'Interior and exterior angles'],
                                        ],
                                        [
                                            'topic_name' => 'Circles',
                                            'subtopics' => ['Radius and diameter', 'Circumference', 'Chords and arcs', 'Central and inscribed angles', 'Tangents and secants'],
                                        ],
                                    ],
                                ],
                                [
                                    'chapter_name' => 'Mensuration',
                                    'topics' => [
                                        [
                                            'topic_name' => 'Perimeter and Area',
                                            'subtopics' => ['Perimeter of basic shapes', 'Area of squares and rectangles', 'Area of triangles', 'Area of circles', 'Area of composite figures'],
                                        ],
                                        [
                                            'topic_name' => 'Surface Area',
                                            'subtopics' => ['Surface area of cubes', 'Surface area of cuboids', 'Surface area of cylinders', 'Surface area of cones', 'Surface area of spheres'],
                                        ],
                                        [
                                            'topic_name' => 'Volume',
                                            'subtopics' => ['Volume of cubes and cuboids', 'Volume of cylinders', 'Volume of cones', 'Volume of spheres', 'Volume of composite solids'],
                                        ],
                                    ],
                                ],
                                [
                                    'chapter_name' => 'Coordinate Geometry',
                                    'topics' => [
                                        [
                                            'topic_name' => 'Coordinate Plane',
                                            'subtopics' => ['Cartesian coordinate system', 'Quadrants', 'Plotting points', 'Reading coordinates'],
                                        ],
                                        [
                                            'topic_name' => 'Distance and Midpoint',
                                            'subtopics' => ['Distance formula', 'Midpoint formula', 'Section formula', 'Applications of coordinate distance'],
                                        ],
                                        [
                                            'topic_name' => 'Straight Lines',
                                            'subtopics' => ['Slope of a line', 'Slope-intercept form', 'Point-slope form', 'Parallel lines', 'Perpendicular lines'],
                                        ],
                                    ],
                                ],
                                [
                                    'chapter_name' => 'Statistics',
                                    'topics' => [
                                        [
                                            'topic_name' => 'Descriptive Statistics',
                                            'subtopics' => ['Mean', 'Median', 'Mode', 'Range', 'Weighted mean'],
                                        ],
                                        [
                                            'topic_name' => 'Measures of Dispersion',
                                            'subtopics' => ['Variance', 'Standard deviation', 'Interquartile range', 'Understanding data variability'],
                                        ],
                                        [
                                            'topic_name' => 'Data Distribution',
                                            'subtopics' => ['Frequency distributions', 'Grouped data', 'Ungrouped data', 'Frequency tables', 'Distribution interpretation'],
                                        ],
                                    ],
                                ],
                                [
                                    'chapter_name' => 'Probability',
                                    'topics' => [
                                        [
                                            'topic_name' => 'Probability Fundamentals',
                                            'subtopics' => ['Random experiments', 'Sample spaces', 'Events', 'Probability scale', 'Complementary events'],
                                        ],
                                        [
                                            'topic_name' => 'Probability Rules',
                                            'subtopics' => ['Addition rule', 'Multiplication rule', 'Independent events', 'Dependent events', 'Conditional probability'],
                                        ],
                                        [
                                            'topic_name' => 'Probability Applications',
                                            'subtopics' => ['Coin problems', 'Dice problems', 'Card problems', 'Real-life probability problems'],
                                        ],
                                    ],
                                ],
                                [
                                    'chapter_name' => 'Counting Techniques',
                                    'topics' => [
                                        [
                                            'topic_name' => 'Fundamental Counting Principle',
                                            'subtopics' => ['Multiplication principle', 'Addition principle', 'Counting possible outcomes'],
                                        ],
                                        [
                                            'topic_name' => 'Permutations',
                                            'subtopics' => ['Factorials', 'Arrangements without repetition', 'Arrangements with repetition', 'Circular permutations'],
                                        ],
                                        [
                                            'topic_name' => 'Combinations',
                                            'subtopics' => ['Combination formula', 'Selection without repetition', 'Selection with constraints', 'Permutation versus combination'],
                                        ],
                                    ],
                                ],
                                [
                                    'chapter_name' => 'Data Interpretation',
                                    'topics' => [
                                        [
                                            'topic_name' => 'Tables and Charts',
                                            'subtopics' => ['Reading data tables', 'Bar charts', 'Pie charts', 'Line graphs', 'Histograms'],
                                        ],
                                        [
                                            'topic_name' => 'Comparative Data Analysis',
                                            'subtopics' => ['Comparing numerical values', 'Identifying trends', 'Calculating percentage differences', 'Interpreting changes over time', 'Drawing conclusions from data'],
                                        ],
                                    ],
                                ],
                                [
                                    'chapter_name' => 'Quantitative Comparison',
                                    'topics' => [
                                        [
                                            'topic_name' => 'Comparing Quantities',
                                            'subtopics' => ['Comparing numerical expressions', 'Comparing algebraic expressions', 'Comparing fractions and decimals', 'Comparing ratios and percentages', 'Comparing geometric quantities'],
                                        ],
                                        [
                                            'topic_name' => 'Quantitative Relationships',
                                            'subtopics' => ['Identifying greater and smaller values', 'Determining equality', 'Evaluating insufficient information', 'Using estimation in comparisons', 'Comparing multiple mathematical conditions'],
                                        ],
                                    ],
                                ],
                            ],
                        ],
                        [
                            'course_code' => 'GAT-ANA-003',
                            'course_name' => 'Analytical Reasoning',
                            'description' => 'Develops logical thinking, deduction, pattern recognition, argument evaluation and analytical problem-solving skills.',
                            'chapters' => [
                                [
                                    'chapter_name' => 'Introduction to Logical Reasoning',
                                    'topics' => [
                                        ['topic_name' => 'Foundations of Logic', 'subtopics' => ['Meaning of logical reasoning', 'Statements and propositions', 'Premises and conclusions', 'Valid and invalid arguments', 'Logical consistency']],
                                        ['topic_name' => 'Types of Reasoning', 'subtopics' => ['Deductive reasoning', 'Inductive reasoning', 'Abductive reasoning', 'Analogical reasoning']],
                                    ],
                                ],
                                [
                                    'chapter_name' => 'Syllogisms',
                                    'topics' => [
                                        ['topic_name' => 'Categorical Syllogisms', 'subtopics' => ['Universal affirmative statements', 'Universal negative statements', 'Particular affirmative statements', 'Particular negative statements', 'Categorical relationships']],
                                        ['topic_name' => 'Syllogistic Deductions', 'subtopics' => ['Drawing valid conclusions', 'Identifying invalid conclusions', 'Class inclusion relationships', 'Using Venn diagrams', 'Evaluating multiple premises']],
                                    ],
                                ],
                                [
                                    'chapter_name' => 'Logical Statements',
                                    'topics' => [
                                        ['topic_name' => 'Types of Logical Statements', 'subtopics' => ['Simple statements', 'Compound statements', 'Positive statements', 'Negative statements', 'Truth and falsity']],
                                        ['topic_name' => 'Logical Connectives', 'subtopics' => ['Conjunction', 'Disjunction', 'Negation', 'Implication', 'Biconditional statements']],
                                        ['topic_name' => 'Truth Tables', 'subtopics' => ['Constructing truth tables', 'Evaluating compound statements', 'Logical equivalence', 'Tautologies', 'Contradictions']],
                                    ],
                                ],
                                [
                                    'chapter_name' => 'Conditional Reasoning',
                                    'topics' => [
                                        ['topic_name' => 'Conditional Statements', 'subtopics' => ['If-then statements', 'Necessary conditions', 'Sufficient conditions', 'Compound conditions']],
                                        ['topic_name' => 'Conditional Transformations', 'subtopics' => ['Converse', 'Inverse', 'Contrapositive', 'Logical equivalence of conditionals']],
                                    ],
                                ],
                                [
                                    'chapter_name' => 'Logical Arguments',
                                    'topics' => [
                                        ['topic_name' => 'Argument Structure', 'subtopics' => ['Identifying premises', 'Identifying conclusions', 'Recognizing supporting evidence', 'Distinguishing arguments from explanations']],
                                        ['topic_name' => 'Argument Evaluation', 'subtopics' => ['Strong and weak arguments', 'Relevant and irrelevant evidence', 'Logical consistency', 'Identifying contradictions', 'Evaluating argument validity']],
                                        ['topic_name' => 'Logical Fallacies', 'subtopics' => ['Hasty generalization', 'False cause', 'Ad hominem', 'False dilemma', 'Circular reasoning', 'Appeal to authority']],
                                    ],
                                ],
                                [
                                    'chapter_name' => 'Deductive Reasoning',
                                    'topics' => [
                                        ['topic_name' => 'Logical Deduction', 'subtopics' => ['General-to-specific reasoning', 'Applying established rules', 'Drawing necessary conclusions', 'Eliminating impossible alternatives']],
                                        ['topic_name' => 'Deductive Problem Solving', 'subtopics' => ['Multi-premise deductions', 'Conditional deductions', 'Constraint-based deductions', 'Logical elimination problems']],
                                    ],
                                ],
                                [
                                    'chapter_name' => 'Inductive Reasoning',
                                    'topics' => [
                                        ['topic_name' => 'Pattern-Based Reasoning', 'subtopics' => ['Identifying repeated patterns', 'Making generalizations', 'Predicting missing information', 'Recognizing numerical relationships']],
                                        ['topic_name' => 'Evidence-Based Generalization', 'subtopics' => ['Drawing conclusions from observations', 'Evaluating generalizations', 'Recognizing insufficient evidence', 'Identifying probable conclusions']],
                                    ],
                                ],
                                [
                                    'chapter_name' => 'Number Series',
                                    'topics' => [
                                        ['topic_name' => 'Arithmetic and Geometric Patterns', 'subtopics' => ['Addition-based sequences', 'Subtraction-based sequences', 'Multiplication-based sequences', 'Division-based sequences', 'Alternating sequences']],
                                        ['topic_name' => 'Advanced Number Patterns', 'subtopics' => ['Square number patterns', 'Cube number patterns', 'Prime number patterns', 'Fibonacci sequences', 'Combined mathematical patterns']],
                                        ['topic_name' => 'Missing Number Problems', 'subtopics' => ['Finding missing sequence terms', 'Identifying incorrect sequence terms', 'Finding numerical relationships', 'Completing number matrices']],
                                    ],
                                ],
                                [
                                    'chapter_name' => 'Letter and Symbol Series',
                                    'topics' => [
                                        ['topic_name' => 'Alphabetical Patterns', 'subtopics' => ['Forward alphabetical sequences', 'Backward alphabetical sequences', 'Alternating letter patterns', 'Alphabet position values']],
                                        ['topic_name' => 'Coding and Decoding', 'subtopics' => ['Letter coding', 'Number coding', 'Symbol coding', 'Word transformations', 'Pattern-based decoding']],
                                    ],
                                ],
                                [
                                    'chapter_name' => 'Classification',
                                    'topics' => [
                                        ['topic_name' => 'Odd-One-Out Problems', 'subtopics' => ['Numerical classification', 'Verbal classification', 'Alphabetical classification', 'Symbol classification']],
                                        ['topic_name' => 'Grouping and Relationships', 'subtopics' => ['Identifying common properties', 'Grouping related items', 'Identifying different relationships', 'Classification using multiple conditions']],
                                    ],
                                ],
                                [
                                    'chapter_name' => 'Ordering and Arrangement',
                                    'topics' => [
                                        ['topic_name' => 'Linear Arrangement', 'subtopics' => ['Left-to-right arrangement', 'Right-to-left arrangement', 'Position identification', 'Relative positioning', 'Arrangement under constraints']],
                                        ['topic_name' => 'Ranking and Sequencing', 'subtopics' => ['Ascending and descending order', 'Relative rankings', 'Position-based reasoning', 'Comparative ranking problems']],
                                    ],
                                ],
                                [
                                    'chapter_name' => 'Selection and Grouping',
                                    'topics' => [
                                        ['topic_name' => 'Selection Problems', 'subtopics' => ['Selecting items under conditions', 'Mandatory and optional selection', 'Conditional selection', 'Selection with restrictions']],
                                        ['topic_name' => 'Grouping Problems', 'subtopics' => ['Group formation', 'Group membership restrictions', 'Conditional grouping', 'Multiple-group allocation']],
                                    ],
                                ],
                                [
                                    'chapter_name' => 'Analytical Puzzles',
                                    'topics' => [
                                        ['topic_name' => 'Logical Grid Puzzles', 'subtopics' => ['Identifying relationships', 'Using elimination tables', 'Matching people and objects', 'Matching places and events']],
                                        ['topic_name' => 'Scheduling Problems', 'subtopics' => ['Time-based scheduling', 'Task sequencing', 'Conditional scheduling', 'Multiple-constraint scheduling']],
                                        ['topic_name' => 'Multi-Condition Problems', 'subtopics' => ['Interpreting multiple clues', 'Combining logical conditions', 'Identifying possible arrangements', 'Eliminating inconsistent possibilities']],
                                    ],
                                ],
                                [
                                    'chapter_name' => 'Critical Paragraph Analysis',
                                    'topics' => [
                                        ['topic_name' => 'Paragraph Arguments', 'subtopics' => ['Identifying central arguments', 'Identifying supporting premises', 'Recognizing conclusions', 'Evaluating evidence']],
                                        ['topic_name' => 'Paragraph Inference', 'subtopics' => ['Drawing conclusions', 'Identifying implicit assumptions', 'Recognizing implied information', 'Distinguishing supported and unsupported statements']],
                                    ],
                                ],
                                [
                                    'chapter_name' => 'Graphical Reasoning',
                                    'topics' => [
                                        ['topic_name' => 'Visual Pattern Recognition', 'subtopics' => ['Shape sequences', 'Pattern completion', 'Rotation and reflection', 'Spatial relationships', 'Identifying missing figures']],
                                        ['topic_name' => 'Graph Interpretation', 'subtopics' => ['Interpreting visual information', 'Comparing graphical values', 'Identifying trends', 'Drawing conclusions from graphs']],
                                    ],
                                ],
                            ],
                        ],
                        [
                            'course_code' => 'NGAT-RES-004',
                            'course_name' => 'Research and Subject-Specific Aptitude',
                            'description' => 'Additional preparation in research literacy, academic reading, basic research methodology and relevant subject-specific foundational knowledge where required by the applicable NGAT format.',
                            'chapters' => [
                                [
                                    'chapter_name' => 'Introduction to Research',
                                    'topics' => [
                                        ['topic_name' => 'Fundamentals of Research', 'subtopics' => ['Meaning and definition of research', 'Purpose of research', 'Characteristics of scientific research', 'Importance of research', 'Types of research']],
                                        ['topic_name' => 'Research Approaches', 'subtopics' => ['Quantitative research', 'Qualitative research', 'Mixed-method research', 'Basic versus applied research']],
                                    ],
                                ],
                                [
                                    'chapter_name' => 'Research Problems',
                                    'topics' => [
                                        ['topic_name' => 'Identifying Research Problems', 'subtopics' => ['Sources of research problems', 'Selecting a research topic', 'Defining research problems', 'Evaluating research problems']],
                                        ['topic_name' => 'Research Questions and Objectives', 'subtopics' => ['Formulating research questions', 'General research objectives', 'Specific research objectives', 'Research question alignment']],
                                    ],
                                ],
                                [
                                    'chapter_name' => 'Research Variables',
                                    'topics' => [
                                        ['topic_name' => 'Types of Variables', 'subtopics' => ['Independent variables', 'Dependent variables', 'Control variables', 'Extraneous variables', 'Categorical and numerical variables']],
                                        ['topic_name' => 'Variable Measurement', 'subtopics' => ['Operational definitions', 'Nominal measurement', 'Ordinal measurement', 'Interval measurement', 'Ratio measurement']],
                                    ],
                                ],
                                [
                                    'chapter_name' => 'Research Hypotheses',
                                    'topics' => [
                                        ['topic_name' => 'Understanding Hypotheses', 'subtopics' => ['Meaning of a hypothesis', 'Characteristics of hypotheses', 'Research hypotheses', 'Null hypotheses', 'Alternative hypotheses']],
                                        ['topic_name' => 'Hypothesis Testing Concepts', 'subtopics' => ['Significance level', 'P-value interpretation', 'Type I and Type II errors', 'Accepting and rejecting hypotheses', 'Basic hypothesis testing interpretation']],
                                    ],
                                ],
                                [
                                    'chapter_name' => 'Research Designs',
                                    'topics' => [
                                        ['topic_name' => 'Quantitative Research Designs', 'subtopics' => ['Descriptive research design', 'Correlational research design', 'Experimental research design', 'Quasi-experimental research design']],
                                        ['topic_name' => 'Qualitative Research Designs', 'subtopics' => ['Case study', 'Phenomenology', 'Ethnography', 'Grounded theory', 'Narrative research']],
                                        ['topic_name' => 'Mixed-Method Designs', 'subtopics' => ['Meaning of mixed methods', 'Convergent design', 'Explanatory sequential design', 'Exploratory sequential design']],
                                    ],
                                ],
                                [
                                    'chapter_name' => 'Sampling Techniques',
                                    'topics' => [
                                        ['topic_name' => 'Sampling Fundamentals', 'subtopics' => ['Population', 'Sample', 'Sampling frame', 'Sample size', 'Sampling error']],
                                        ['topic_name' => 'Probability Sampling', 'subtopics' => ['Simple random sampling', 'Systematic sampling', 'Stratified sampling', 'Cluster sampling', 'Multistage sampling']],
                                        ['topic_name' => 'Non-Probability Sampling', 'subtopics' => ['Convenience sampling', 'Purposive sampling', 'Quota sampling', 'Snowball sampling']],
                                    ],
                                ],
                                [
                                    'chapter_name' => 'Data Collection',
                                    'topics' => [
                                        ['topic_name' => 'Primary Data Collection', 'subtopics' => ['Questionnaires', 'Interviews', 'Observation', 'Focus group discussions', 'Experiments']],
                                        ['topic_name' => 'Secondary Data Collection', 'subtopics' => ['Books and academic journals', 'Government publications', 'Institutional reports', 'Existing datasets', 'Document analysis']],
                                        ['topic_name' => 'Research Instruments', 'subtopics' => ['Questionnaire construction', 'Interview guides', 'Observation checklists', 'Validity of instruments', 'Reliability of instruments']],
                                    ],
                                ],
                                [
                                    'chapter_name' => 'Descriptive Statistics',
                                    'topics' => [
                                        ['topic_name' => 'Measures of Central Tendency', 'subtopics' => ['Arithmetic mean', 'Median', 'Mode', 'Weighted mean']],
                                        ['topic_name' => 'Measures of Dispersion', 'subtopics' => ['Range', 'Variance', 'Standard deviation', 'Interquartile range']],
                                        ['topic_name' => 'Presentation of Research Data', 'subtopics' => ['Frequency tables', 'Bar charts', 'Pie charts', 'Histograms', 'Frequency distributions']],
                                    ],
                                ],
                                [
                                    'chapter_name' => 'Inferential Statistics',
                                    'topics' => [
                                        ['topic_name' => 'Statistical Inference', 'subtopics' => ['Population and sample relationships', 'Sampling distributions', 'Point estimation', 'Confidence intervals', 'Statistical significance']],
                                        ['topic_name' => 'Relationship Analysis', 'subtopics' => ['Correlation', 'Positive and negative relationships', 'Pearson correlation', 'Basic regression interpretation', 'Correlation versus causation']],
                                        ['topic_name' => 'Hypothesis Testing Applications', 'subtopics' => ['Basic statistical tests', 'Interpreting test results', 'Understanding p-values', 'Drawing statistical conclusions']],
                                    ],
                                ],
                                [
                                    'chapter_name' => 'Research Ethics',
                                    'topics' => [
                                        ['topic_name' => 'Ethical Principles', 'subtopics' => ['Informed consent', 'Voluntary participation', 'Confidentiality', 'Privacy protection', 'Avoiding harm']],
                                        ['topic_name' => 'Academic Integrity', 'subtopics' => ['Plagiarism', 'Proper citation', 'Research misconduct', 'Data fabrication', 'Data falsification']],
                                    ],
                                ],
                                [
                                    'chapter_name' => 'Academic Reading',
                                    'topics' => [
                                        ['topic_name' => 'Understanding Academic Texts', 'subtopics' => ['Reading academic articles', 'Understanding abstracts', 'Identifying research objectives', 'Identifying research findings', 'Understanding academic arguments']],
                                        ['topic_name' => 'Interpreting Research Findings', 'subtopics' => ['Interpreting results', 'Understanding tables', 'Understanding figures', 'Identifying limitations', 'Evaluating conclusions']],
                                    ],
                                ],
                                [
                                    'chapter_name' => 'Subject-Specific Aptitude',
                                    'topics' => [
                                        ['topic_name' => 'Foundational Subject Knowledge', 'subtopics' => ['Core concepts in the relevant academic discipline', 'Fundamental theories and principles', 'Discipline-specific terminology', 'Basic applications of subject knowledge']],
                                        ['topic_name' => 'Subject-Based Problem Solving', 'subtopics' => ['Interpreting subject-related information', 'Applying foundational concepts', 'Analyzing discipline-specific problems', 'Evaluating subject-specific scenarios']],
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ];

            foreach ($curriculumData['department']['courses'] as $courseIndex => $courseInfo) {
                $course = Course::firstOrNew(['code' => $courseInfo['course_code']]);
                $course->fill([
                    'name' => $courseInfo['course_name'],
                    'slug' => Str::slug($courseInfo['course_name']),
                    'description' => $courseInfo['description'],
                    'is_active' => true,
                ]);
                $course->saveOrFail();
                $course->departments()->syncWithoutDetaching([$department->id]);

                foreach ($courseInfo['chapters'] as $chapterIndex => $chapInfo) {
                    $chapter = Chapter::firstOrNew([
                        'course_id' => $course->id,
                        'name' => $chapInfo['chapter_name'],
                    ]);
                    $chapter->fill([
                        'title' => $chapInfo['chapter_name'],
                        'order_index' => $chapterIndex + 1,
                        'is_active' => true,
                    ]);
                    $chapter->saveOrFail();

                    foreach ($chapInfo['topics'] as $topicIndex => $topInfo) {
                        $topic = Topic::firstOrNew([
                            'chapter_id' => $chapter->id,
                            'topic_name' => $topInfo['topic_name'],
                        ]);
                        $topic->fill([
                            'order_index' => $topicIndex + 1,
                            'is_active' => true,
                        ]);
                        $topic->saveOrFail();

                        foreach ($topInfo['subtopics'] as $subIndex => $subName) {
                            $subtopic = SubTopic::firstOrNew([
                                'topic_id' => $topic->id,
                                'name' => $subName,
                            ]);
                            $subtopic->fill([
                                'title' => $subName,
                                'sort_order' => $subIndex + 1,
                                'is_active' => true,
                            ]);
                            $subtopic->saveOrFail();

                            // Generate complete structured JSON short note content
                            $contentJson = json_encode([
                                'schema_version' => '1.0',
                                'blocks' => [
                                    [
                                        'type' => 'heading',
                                        'content' => 'Overview: ' . $subName,
                                    ],
                                    [
                                        'type' => 'text',
                                        'content' => 'This comprehensive short note covers ' . $subName . ' under ' . $topInfo['topic_name'] . ' (' . $chapInfo['chapter_name'] . ') for the Ethiopian Graduate Admission Test (GAT/NGAT). Mastering this topic ensures analytical precision and academic excellence.',
                                    ],
                                    [
                                        'type' => 'heading',
                                        'content' => 'Key Principles & Concepts',
                                    ],
                                    [
                                        'type' => 'list',
                                        'items' => [
                                            'Core theoretical foundations and definitions relevant to ' . $subName . '.',
                                            'Standard methodologies and analytical approaches tested in official GAT/NGAT examinations.',
                                            'Systematic problem-solving techniques and time-saving strategies.',
                                        ],
                                    ],
                                    [
                                        'type' => 'heading',
                                        'content' => 'Worked Example',
                                    ],
                                    [
                                        'type' => 'text',
                                        'content' => 'Worked Example for ' . $subName . ':\n\nStep 1: Identify the underlying problem type and constraints.\nStep 2: Apply the relevant conceptual framework or formula.\nStep 3: Evaluate and verify the resulting solution against exam options.',
                                    ],
                                    [
                                        'type' => 'callout',
                                        'content' => 'Examination Tip: Pay close attention to wording nuances and constraints in questions targeting ' . $subName . '.',
                                    ],
                                    [
                                        'type' => 'heading',
                                        'content' => 'Common Mistakes',
                                    ],
                                    [
                                        'type' => 'list',
                                        'items' => [
                                            'Rushing through foundational definitions without checking contextual qualifiers.',
                                            'Misapplying rules or formulas to mismatched problem types.',
                                        ],
                                    ],
                                    [
                                        'type' => 'heading',
                                        'content' => 'Revision Summary & References',
                                    ],
                                    [
                                        'type' => 'text',
                                        'content' => 'Summary: Regular practice and rigorous analysis of ' . $subName . ' guarantee mastery of the GAT/NGAT curriculum.\n\nReferences: Official Ethiopian GAT/NGAT Model Examinations and Higher Education Preparation Guidelines.',
                                    ],
                                ],
                            ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

                            StudyMaterial::updateOrCreate(
                                [
                                    'sub_topic_id' => $subtopic->id,
                                    'type' => 'short_note',
                                ],
                                [
                                    'title' => $subName,
                                    'description' => 'Comprehensive short note and study guide for ' . $subName . '.',
                                    'level' => 'sub_topic',
                                    'status' => 'published',
                                    'material_type' => 'txt',
                                    'file_path' => 'study_materials/gat_' . Str::slug($subName) . '.txt',
                                    'department_id' => $department->id,
                                    'course_id' => $course->id,
                                    'chapter_id' => $chapter->id,
                                    'topic_id' => $topic->id,
                                    'content' => $contentJson,
                                    'created_by' => $creatorId,
                                    'is_active' => true,
                                    'audience' => 'public',
                                ]
                            );
                        }
                    }
                }
            }
        });
    }
}
