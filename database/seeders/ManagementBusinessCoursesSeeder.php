<?php

namespace Database\Seeders;

use App\Models\Chapter;
use App\Models\Course;
use App\Models\Department;
use App\Models\SubTopic;
use App\Models\Topic;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Seeds the Management department's Introduction to Management and
 * Principles of Marketing curriculum hierarchy.
 *
 * Safe to rerun: existing course/chapter/topic/subtopic rows are updated by
 * their stable parent + ordering/name keys; unrelated curriculum is untouched.
 *
 * Run: php artisan db:seed --class=ManagementBusinessCoursesSeeder
 */
class ManagementBusinessCoursesSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            $department = Department::query()
                ->whereRaw(
                    'LOWER(TRIM(name)) = ?',
                    ['management || business administration || business management']
                )
                ->first();

            if (!$department) {
                throw new RuntimeException(
                    'Exact department "Management || Business Administration || Business Management" '
                    . 'was not found. No curriculum was seeded.'
                );
            }

            foreach ($this->cleanCurriculum($this->courses()) as $courseData) {
                $cleanCode = trim($courseData['code']);
                $codeVariants = array_values(array_unique([
                    $cleanCode,
                    str_replace(' ', '', $cleanCode),
                    str_replace('-', ' ', $cleanCode),
                ]));

                // Resolve by exact department-scoped name first, then by code.
                // Existing course records and their codes/credits/status are preserved.
                $sameNameInDepartment = $department->courses()
                    ->whereRaw('LOWER(TRIM(courses.name)) = ?', [Str::lower($courseData['name'])])
                    ->get();

                if ($sameNameInDepartment->count() > 1) {
                    throw new RuntimeException(
                        'Multiple courses named "' . $courseData['name']
                        . '" are linked to the target department. Resolve the duplicate before seeding.'
                    );
                }

                $departmentCourses = $department->courses()
                    ->whereIn('courses.code', $codeVariants)
                    ->get();

                if ($departmentCourses->count() > 1) {
                    throw new RuntimeException(
                        'Multiple courses with code "' . $cleanCode
                        . '" are linked to the target department. Resolve the duplicate before seeding.'
                    );
                }

                $courseByName = $sameNameInDepartment->first();
                $courseByCode = $departmentCourses->first();

                if ($courseByName && $courseByCode && $courseByName->id !== $courseByCode->id) {
                    throw new RuntimeException(
                        'The course name "' . $courseData['name']
                        . '" and code "' . $cleanCode
                        . '" identify different records in the target department. Resolve this conflict before seeding.'
                    );
                }

                $course = $courseByName ?: $courseByCode;

                if (!$course) {
                    // A requested code already used elsewhere is ambiguous.
                    // Do not attach or modify a course from another department.
                    $codeConflict = Course::query()
                        ->whereIn('code', $codeVariants)
                        ->first();

                    if ($codeConflict) {
                        throw new RuntimeException(
                            'Course code "' . $cleanCode . '" is already used by course ID '
                            . $codeConflict->id . ' outside the target department. '
                            . 'Review the existing record before seeding.'
                        );
                    }

                    $course = new Course();
                }

                if (!$course->exists) {
                    $course->fill([
                        'code' => $courseData['code'],
                        'name' => $courseData['name'],
                        'slug' => Str::slug($courseData['name']),
                        'description' => $courseData['description'],
                        'is_active' => true,
                    ]);
                } else {
                    // Keep the existing code, credit hours, active state, and
                    // non-empty description; only fill missing descriptive data.
                    $course->fill([
                        'name' => $courseData['name'],
                        'slug' => $course->slug ?: Str::slug($courseData['name']),
                        'description' => $course->description ?: $courseData['description'],
                    ]);
                }

                $course->save();

                // Courses belong to departments through course_department.
                $course->departments()->syncWithoutDetaching([$department->id]);

                foreach ($courseData['chapters'] as $chapterIndex => $chapterData) {
                    $chapter = Chapter::withTrashed()
                        ->where('course_id', $course->id)
                        ->whereRaw('LOWER(TRIM(name)) = ?', [Str::lower($chapterData['name'])])
                        ->first();

                    if (!$chapter) {
                        $chapter = new Chapter();
                    } elseif ($chapter->trashed()) {
                        $chapter->restore();
                    }

                    $chapter->fill([
                        'course_id' => $course->id,
                        'name' => $chapterData['name'],
                        'order_index' => $chapterIndex + 1,
                        'description' => $chapterData['description'] ?? null,
                        'is_active' => true,
                    ]);
                    $chapter->save();

                    foreach ($chapterData['topics'] as $topicIndex => $topicData) {
                        $topicName = $topicData['name'];
                        $topic = Topic::withTrashed()
                            ->where('chapter_id', $chapter->id)
                            ->whereRaw('LOWER(TRIM(topic_name)) = ?', [Str::lower($topicName)])
                            ->first();

                        if (!$topic) {
                            $topic = new Topic();
                        } elseif ($topic->trashed()) {
                            $topic->restore();
                        }

                        $topic->fill([
                            'chapter_id' => $chapter->id,
                            'topic_name' => $topicName,
                            'order_index' => $topicIndex + 1,
                            'description' => $topicData['description'] ?? null,
                            'is_active' => true,
                        ]);
                        $topic->save();

                        foreach ($topicData['subtopics'] as $subtopicIndex => $subtopicName) {
                            $subtopic = SubTopic::withTrashed()
                                ->where('topic_id', $topic->id)
                                ->where(function ($query) use ($subtopicName) {
                                    $query->whereRaw('LOWER(TRIM(name)) = ?', [Str::lower($subtopicName)])
                                        ->orWhereRaw('LOWER(TRIM(title)) = ?', [Str::lower($subtopicName)]);
                                })
                                ->first();

                            if (!$subtopic) {
                                $subtopic = new SubTopic();
                            } elseif ($subtopic->trashed()) {
                                $subtopic->restore();
                            }

                            $subtopic->fill([
                                'topic_id' => $topic->id,
                                'name' => $subtopicName,
                                'title' => $subtopicName,
                                'sort_order' => $subtopicIndex + 1,
                                'is_active' => true,
                            ]);
                            $subtopic->save();
                        }
                    }
                }
            }
        });
    }

    /**
     * Normalize and validate the hand-maintained curriculum before touching the DB.
     * Only whitespace-only differences are corrected; academic wording is preserved.
     * Exact duplicate chapters/topics/subtopics are collapsed in first-seen order.
     */
    private function cleanCurriculum(array $courses): array
    {
        $cleanCourses = [];
        $seenCourseKeys = [];

        foreach ($courses as $course) {
            $code = $this->cleanText((string) ($course['code'] ?? ''));
            $name = $this->cleanText((string) ($course['name'] ?? ''));

            if ($code === '' || $name === '') {
                throw new RuntimeException('Every curriculum course must have a non-empty code and name.');
            }

            $courseKey = Str::lower($code);
            if (isset($seenCourseKeys[$courseKey])) {
                throw new RuntimeException('Duplicate course code in curriculum payload: ' . $code);
            }
            $seenCourseKeys[$courseKey] = true;

            $chapters = [];
            $seenChapterKeys = [];

            foreach (($course['chapters'] ?? []) as $chapter) {
                $chapterName = $this->cleanText((string) ($chapter['name'] ?? ''));
                if ($chapterName === '') {
                    throw new RuntimeException('A chapter in course "' . $name . '" has an empty name.');
                }

                $chapterKey = Str::lower($chapterName);
                if (isset($seenChapterKeys[$chapterKey])) {
                    continue;
                }
                $seenChapterKeys[$chapterKey] = true;

                $topics = [];
                $seenTopicKeys = [];

                foreach (($chapter['topics'] ?? []) as $topic) {
                    $topicName = $this->cleanText((string) ($topic['name'] ?? ''));
                    if ($topicName === '') {
                        throw new RuntimeException('A topic in chapter "' . $chapterName . '" has an empty name.');
                    }

                    $topicKey = Str::lower($topicName);
                    if (isset($seenTopicKeys[$topicKey])) {
                        continue;
                    }
                    $seenTopicKeys[$topicKey] = true;

                    $subtopics = [];
                    $seenSubtopicKeys = [];

                    foreach (($topic['subtopics'] ?? []) as $subtopic) {
                        $subtopicName = $this->cleanText((string) $subtopic);
                        if ($subtopicName === '') {
                            continue;
                        }

                        $subtopicKey = Str::lower($subtopicName);
                        if (isset($seenSubtopicKeys[$subtopicKey])) {
                            continue;
                        }
                        $seenSubtopicKeys[$subtopicKey] = true;
                        $subtopics[] = $subtopicName;
                    }

                    if (count($subtopics) === 0) {
                        throw new RuntimeException('Topic "' . $topicName . '" has no valid subtopics.');
                    }

                    $topics[] = [
                        'name' => $topicName,
                        'description' => $this->cleanOptionalText($topic['description'] ?? null),
                        'subtopics' => $subtopics,
                    ];
                }

                if (count($topics) === 0) {
                    throw new RuntimeException('Chapter "' . $chapterName . '" has no valid topics.');
                }

                $chapters[] = [
                    'name' => $chapterName,
                    'description' => $this->cleanOptionalText($chapter['description'] ?? null),
                    'topics' => $topics,
                ];
            }

            if (count($chapters) === 0) {
                throw new RuntimeException('Course "' . $name . '" has no valid chapters; refusing to seed an empty curriculum.');
            }

            $cleanCourses[] = [
                'code' => $code,
                'name' => $name,
                'description' => $this->cleanOptionalText($course['description'] ?? null),
                'chapters' => $chapters,
            ];
        }

        if (count($cleanCourses) === 0) {
            throw new RuntimeException('Curriculum payload is empty; nothing was seeded.');
        }

        return $cleanCourses;
    }

    private function cleanText(string $value): string
    {
        $trimmed = preg_replace('/[\\p{Z}\\s]+/u', ' ', trim($value));

        return $trimmed === null ? trim($value) : $trimmed;
    }

    private function cleanOptionalText($value): ?string
    {
        if ($value === null) {
            return null;
        }

        $cleaned = $this->cleanText((string) $value);

        return $cleaned === '' ? null : $cleaned;
    }

    private function courses(): array
    {
        return [
            [
                'code' => 'MGMT-101',
                'name' => 'Introduction to Management',
                'description' => 'Foundations of management: management thought, planning, organizing, staffing, directing and controlling.',
                'chapters' => [
                    [
                        'name' => 'The Nature and Scope of Management',
                        'topics' => [
                            ['name' => 'Introduction to Management', 'subtopics' => ['Meaning and purpose of management', 'Organizations and organizational objectives', 'Managers and managerial work']],
                            ['name' => 'Definition of Management', 'subtopics' => ['Definitions by leading management thinkers', 'Efficiency and effectiveness', 'Management as coordination of resources']],
                            ['name' => 'Nature and Characteristics of Management', 'subtopics' => ['Management as a continuous process', 'Management as a goal-oriented activity', 'Management as a group and universal activity']],
                            ['name' => 'Management as Science and Art', 'subtopics' => ['Scientific foundations of management', 'Managerial skills and practical judgment', 'Management as both science and art']],
                            ['name' => 'Management as a Profession', 'subtopics' => ['Professional knowledge and education', 'Professional associations and ethical standards', 'Management as an evolving profession']],
                            ['name' => 'Management Levels and Types', 'subtopics' => ['Top-level management', 'Middle-level management', 'First-line management', 'Functional and general managers']],
                            ['name' => 'Managerial Skills', 'subtopics' => ['Technical skills', 'Human relations skills', 'Conceptual skills', 'Relative importance of skills by management level']],
                            ['name' => 'Managerial Roles', 'subtopics' => ['Interpersonal roles', 'Informational roles', 'Decisional roles', 'Mintzberg managerial role framework']],
                            ['name' => 'Functions of Management', 'subtopics' => ['Planning', 'Organizing', 'Staffing', 'Leading and directing', 'Controlling']],
                            ['name' => 'Universality of Management', 'subtopics' => ['Management in different organizations', 'Management across organizational levels', 'Contextual differences in management']],
                            ['name' => 'Management Environment', 'subtopics' => ['Internal organizational environment', 'External microenvironment', 'External macroenvironment', 'PESTEL environmental analysis']],
                        ],
                    ],
                    [
                        'name' => 'The Development of Management Thought',
                        'topics' => [
                            ['name' => 'Early Development of Management Ideas', 'subtopics' => ['Management in ancient civilizations', 'Industrial Revolution and the rise of modern organizations']],
                            ['name' => 'Classical Management Theory', 'subtopics' => ['Scientific management', 'Frederick Winslow Taylor', 'Administrative management and Henri Fayol', 'Bureaucratic management and Max Weber']],
                            ['name' => 'Behavioural Management Theory', 'subtopics' => ['Human relations approach', 'Hawthorne studies', 'Abraham Maslow and the hierarchy of needs', 'Douglas McGregor Theory X and Theory Y', 'Human behaviour and organizational motivation']],
                            ['name' => 'Quantitative and Management Science Approaches', 'subtopics' => ['Operations research', 'Quantitative decision-making', 'Management information and analytical models']],
                            ['name' => 'Modern Management Approaches', 'subtopics' => ['Systems approach', 'Contingency approach', 'Quality management and continuous improvement', 'Learning and knowledge-based organizations']],
                            ['name' => 'Comparison and Application of Management Theories', 'subtopics' => ['Contributions of major schools of thought', 'Limitations of classical and behavioural theories', 'Selecting approaches for different organizations']],
                        ],
                    ],
                    [
                        'name' => 'Planning',
                        'topics' => [
                            ['name' => 'Nature and Purpose of Planning', 'subtopics' => ['Meaning and definition of planning', 'Characteristics of planning', 'Importance and purposes of planning', 'Limitations of planning']],
                            ['name' => 'Types and Levels of Plans', 'subtopics' => ['Strategic plans', 'Tactical plans', 'Operational plans', 'Standing plans and single-use plans']],
                            ['name' => 'Objectives and Goal Setting', 'subtopics' => ['Meaning and hierarchy of objectives', 'Characteristics of effective objectives', 'Management by Objectives (MBO)', 'Aligning individual and organizational goals']],
                            ['name' => 'Planning Process', 'subtopics' => ['Identifying problems and opportunities', 'Establishing objectives and planning premises', 'Identifying and evaluating alternatives', 'Selecting an alternative', 'Developing derivative plans and budgets']],
                            ['name' => 'Forecasting and Planning Techniques', 'subtopics' => ['Meaning and importance of forecasting', 'Qualitative forecasting methods', 'Quantitative forecasting methods', 'Forecasting limitations']],
                            ['name' => 'Decision-Making', 'subtopics' => ['Meaning and importance of decisions', 'Programmed and non-programmed decisions', 'Decision-making steps', 'Individual and group decision-making', 'Rationality and decision-making limitations']],
                        ],
                    ],
                    [
                        'name' => 'Organizing',
                        'topics' => [
                            ['name' => 'Nature and Principles of Organizing', 'subtopics' => ['Meaning and importance of organizing', 'Principles of effective organization', 'Division of work and coordination']],
                            ['name' => 'Organizational Structure', 'subtopics' => ['Meaning and elements of structure', 'Organizational charts and manuals', 'Authority, responsibility and accountability']],
                            ['name' => 'Departmentation', 'subtopics' => ['Functional departmentation', 'Product departmentation', 'Geographical departmentation', 'Customer departmentation', 'Process and equipment departmentation', 'Matrix departmentation']],
                            ['name' => 'Authority and Organizational Relationships', 'subtopics' => ['Line authority', 'Staff authority', 'Functional authority', 'Line and staff relationships']],
                            ['name' => 'Delegation of Authority', 'subtopics' => ['Meaning and importance of delegation', 'Assignment of duties and authority', 'Responsibility and accountability', 'Barriers to effective delegation']],
                            ['name' => 'Centralization and Decentralization', 'subtopics' => ['Meaning of centralization', 'Meaning of decentralization', 'Advantages and limitations', 'Factors determining the degree of decentralization']],
                            ['name' => 'Formal and Informal Organization', 'subtopics' => ['Formal organizational relationships', 'Informal groups and networks', 'Benefits and challenges of informal organization']],
                            ['name' => 'Types of Organizational Structures', 'subtopics' => ['Line structure', 'Functional structure', 'Line-and-staff structure', 'Divisional structure', 'Matrix structure']],
                        ],
                    ],
                    [
                        'name' => 'Staffing',
                        'topics' => [
                            ['name' => 'Nature and Importance of Staffing', 'subtopics' => ['Meaning and definition of staffing', 'Staffing as a management function', 'Human resource management relationship']],
                            ['name' => 'Human Resource Planning', 'subtopics' => ['Estimating human resource requirements', 'Forecasting labour supply and demand', 'Human resource planning process']],
                            ['name' => 'Recruitment', 'subtopics' => ['Meaning and objectives of recruitment', 'Internal recruitment sources', 'External recruitment sources', 'Recruitment methods and challenges']],
                            ['name' => 'Selection and Placement', 'subtopics' => ['Selection process', 'Application screening and tests', 'Interviews and reference checks', 'Placement and job assignment']],
                            ['name' => 'Orientation and Socialization', 'subtopics' => ['Employee induction', 'Organizational socialization', 'Probation and adjustment']],
                            ['name' => 'Training and Development', 'subtopics' => ['Training needs assessment', 'On-the-job training', 'Off-the-job training', 'Management development and career development']],
                            ['name' => 'Performance Appraisal', 'subtopics' => ['Purpose of performance appraisal', 'Performance appraisal methods', 'Feedback and performance improvement']],
                            ['name' => 'Compensation and Employee Movement', 'subtopics' => ['Wage and salary administration', 'Incentives and employee benefits', 'Promotion, transfer and demotion', 'Separation and employee turnover']],
                        ],
                    ],
                    [
                        'name' => 'Directing and Leading',
                        'topics' => [
                            ['name' => 'Nature and Principles of Directing', 'subtopics' => ['Meaning and importance of directing', 'Elements of direction', 'Principles of effective direction']],
                            ['name' => 'Leadership', 'subtopics' => ['Meaning and importance of leadership', 'Leadership versus management', 'Trait and behavioural approaches', 'Situational and contingency leadership']],
                            ['name' => 'Leadership Styles', 'subtopics' => ['Autocratic leadership', 'Democratic leadership', 'Laissez-faire leadership', 'Transactional and transformational leadership']],
                            ['name' => 'Motivation', 'subtopics' => ['Meaning and importance of motivation', 'Maslow hierarchy of needs', 'Herzberg two-factor theory', 'McGregor Theory X and Theory Y', 'Expectancy and equity theories']],
                            ['name' => 'Communication', 'subtopics' => ['Meaning and communication process', 'Formal and informal communication', 'Upward, downward and horizontal communication', 'Communication barriers and remedies']],
                            ['name' => 'Supervision and Coordination', 'subtopics' => ['Meaning and role of supervision', 'Effective supervisory practices', 'Coordination across departments and teams']],
                        ],
                    ],
                    [
                        'name' => 'Controlling',
                        'topics' => [
                            ['name' => 'Nature and Importance of Control', 'subtopics' => ['Meaning and definition of controlling', 'Purpose and importance of control', 'Relationship between planning and control']],
                            ['name' => 'Control Process', 'subtopics' => ['Establishing performance standards', 'Measuring actual performance', 'Comparing results with standards', 'Identifying deviations', 'Taking corrective action']],
                            ['name' => 'Types of Control', 'subtopics' => ['Feedforward control', 'Concurrent control', 'Feedback control', 'Internal and external control']],
                            ['name' => 'Control Techniques', 'subtopics' => ['Budgetary control', 'Financial and cost control', 'Quality control', 'Performance reports and audits']],
                            ['name' => 'Effective Control Systems', 'subtopics' => ['Accuracy and timeliness of information', 'Flexibility and economy of control', 'Employee acceptance and corrective action']],
                        ],
                    ],
                ],
            ],
            [
                'code' => 'MGMT 2121',
                'name' => 'Principles of Marketing',
                'description' => 'Fundamentals of marketing management, marketing environments, buyer behaviour, customer-driven strategy and marketing mix decisions.',
                'chapters' => [
                    [
                        'name' => 'An Overview of Marketing and Marketing Management',
                        'topics' => [
                            ['name' => 'Defining Marketing', 'subtopics' => ['Traditional and modern definitions of marketing', 'Marketing as a social process', 'Marketing as a managerial process', 'Customer needs and customer satisfaction']],
                            ['name' => 'Marketing Management', 'subtopics' => ['Meaning and definition of marketing management', 'Choosing target markets', 'Creating and delivering customer value', 'Managing demand and customer relationships']],
                            ['name' => 'Core Marketing Concepts', 'subtopics' => ['Needs, wants and demands', 'Marketing offerings and brands', 'Customer value and satisfaction', 'Exchange and conditions for exchange', 'Transactions and transfers', 'Relationship marketing and marketing networks', 'Markets and potential buyers']],
                            ['name' => 'What Can Be Marketed?', 'subtopics' => ['Goods and services', 'Experiences and events', 'Persons and places', 'Properties and organizations', 'Information and ideas']],
                            ['name' => 'Marketing Management Philosophies', 'subtopics' => ['Production concept', 'Product concept', 'Selling concept', 'Marketing concept', 'Societal marketing concept', 'Comparison and practical implications of marketing philosophies']],
                        ],
                    ],
                    [
                        'name' => 'Marketing Environments',
                        'topics' => [
                            ['name' => 'Introduction to the Marketing Environment', 'subtopics' => ['Meaning and characteristics of the marketing environment', 'Importance of environmental analysis', 'Marketing opportunities and threats']],
                            ['name' => 'Micro-Marketing Environment', 'subtopics' => ['The company', 'Suppliers', 'Marketing intermediaries', 'Competitors', 'Customers', 'Financial and media publics', 'Government and citizen-action publics', 'Local, general and internal publics']],
                            ['name' => 'Macro-Marketing Environment', 'subtopics' => ['Demographic environment', 'Economic environment', 'Natural environment', 'Technological environment', 'Political and legal environment', 'Cultural and social environment']],
                            ['name' => 'Environmental Analysis and Marketing Response', 'subtopics' => ['Environmental scanning and monitoring', 'Identifying opportunities and threats', 'Adapting marketing decisions to environmental change', 'Applying PESTEL analysis']],
                        ],
                    ],
                    [
                        'name' => 'Consumer and Business Buying Behaviour',
                        'topics' => [
                            ['name' => 'Consumer Markets and Buying Behaviour', 'subtopics' => ['Meaning and characteristics of consumer markets', 'Meaning of consumer buying behaviour', 'Importance of understanding consumers']],
                            ['name' => 'Factors Influencing Consumer Behaviour', 'subtopics' => ['Cultural factors and subculture', 'Social class and reference groups', 'Family, roles and status', 'Personal factors and lifestyle', 'Motivation and perception', 'Learning, beliefs and attitudes']],
                            ['name' => 'Types of Consumer Buying Behaviour', 'subtopics' => ['Complex buying behaviour', 'Dissonance-reducing buying behaviour', 'Habitual buying behaviour', 'Variety-seeking buying behaviour']],
                            ['name' => 'Consumer Buying Decision Process', 'subtopics' => ['Need recognition', 'Information search and information sources', 'Evaluation of alternatives', 'Purchase decision', 'Post-purchase behaviour and cognitive dissonance']],
                            ['name' => 'Business Markets and Buying Behaviour', 'subtopics' => ['Meaning and characteristics of business markets', 'Market structure and derived demand', 'Nature of the business buying unit', 'Business buying decisions and formal purchasing']],
                            ['name' => 'Business Buying Situations and Participants', 'subtopics' => ['Straight rebuy', 'Modified rebuy', 'New-task buying', 'Users and influencers', 'Buyers and deciders', 'Gatekeepers and the buying centre']],
                            ['name' => 'Business Buying Decision Process', 'subtopics' => ['Problem recognition and general need description', 'Product specification and supplier search', 'Proposal solicitation and supplier selection', 'Order-routine specification', 'Supplier performance review']],
                        ],
                    ],
                    [
                        'name' => 'Designing Customer-Driven Marketing Strategy',
                        'topics' => [
                            ['name' => 'Customer-Driven Marketing Strategy', 'subtopics' => ['Creating customer value', 'Selecting customers to serve', 'Deciding on a value proposition', 'Customer relationship orientation']],
                            ['name' => 'Market Segmentation', 'subtopics' => ['Meaning and importance of segmentation', 'Geographic segmentation', 'Demographic segmentation', 'Psychographic segmentation', 'Behavioural segmentation', 'Business market segmentation', 'Requirements for effective segmentation']],
                            ['name' => 'Market Targeting', 'subtopics' => ['Evaluating market segments', 'Undifferentiated marketing', 'Differentiated marketing', 'Concentrated marketing', 'Micromarketing', 'Selecting an appropriate target market']],
                            ['name' => 'Market Differentiation', 'subtopics' => ['Product differentiation', 'Service differentiation', 'Channel differentiation', 'People differentiation', 'Image differentiation', 'Developing competitive advantage']],
                            ['name' => 'Market Positioning', 'subtopics' => ['Meaning and importance of positioning', 'Value propositions', 'Positioning strategies', 'Positioning maps', 'Communicating and delivering a position', 'Repositioning']],
                            ['name' => 'Integrating Segmentation, Targeting and Positioning', 'subtopics' => ['Relationship among STP decisions', 'Developing an STP strategy', 'Evaluating an STP strategy', 'Practical STP applications']],
                        ],
                    ],
                    [
                        'name' => 'Product Decisions and the Marketing Mix',
                        'topics' => [
                            ['name' => 'Introduction to Products', 'subtopics' => ['Meaning and definition of a product', 'Core product', 'Actual product', 'Augmented product', 'Consumer product classifications', 'Industrial products']],
                            ['name' => 'Individual Product Decisions', 'subtopics' => ['Product attributes, quality and features', 'Product style and design', 'Branding and brand names', 'Packaging and labelling', 'Product support services']],
                            ['name' => 'Branding Strategy', 'subtopics' => ['Brand meaning and brand equity', 'Brand sponsorship alternatives', 'Manufacturer and private brands', 'Licensed brands and co-branding', 'Line extensions and brand extensions', 'Multibrands and new brands']],
                            ['name' => 'Product Line Decisions', 'subtopics' => ['Meaning and dimensions of a product line', 'Product line length', 'Product line filling', 'Product line stretching', 'Product line modernization']],
                            ['name' => 'Product Mix Decisions', 'subtopics' => ['Meaning of product mix', 'Product mix width', 'Product mix length', 'Product mix depth', 'Product mix consistency']],
                            ['name' => 'Pricing Decisions', 'subtopics' => ['Meaning and role of price', 'Pricing objectives', 'Customer value-based pricing', 'Cost-based pricing', 'Competition-based pricing', 'Factors affecting pricing decisions']],
                            ['name' => 'Distribution Decisions', 'subtopics' => ['Meaning and role of distribution', 'Marketing channels and channel levels', 'Direct and indirect channels', 'One-level, two-level and three-level channels', 'Intensive distribution', 'Selective distribution', 'Exclusive distribution', 'Channel objectives and management']],
                            ['name' => 'Promotion and Marketing Communication', 'subtopics' => ['Meaning and role of promotion', 'Advertising', 'Personal selling', 'Sales promotion', 'Public relations', 'Direct marketing', 'Integrated marketing communication']],
                            ['name' => 'Integrating the Marketing Mix', 'subtopics' => ['Product, price, place and promotion relationship', 'Consistency of marketing mix decisions', 'Adapting the marketing mix to target customers']],
                        ],
                    ],
                ],
            ],
        ];
    }
}
