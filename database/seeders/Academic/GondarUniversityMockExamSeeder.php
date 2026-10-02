<?php

namespace Database\Seeders\Academic;

use App\Models\Exam;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GondarUniversityMockExamSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Gondar University Mock Examination...');

        // 1. Resolve or create Exit Exam Category
        $categoryId = DB::table('exam_categories')->where('slug', 'exit-exam')->value('id');
        if (!$categoryId) {
            $categoryId = DB::table('exam_categories')->insertGetId([
                'name' => 'Exit Exam',
                'slug' => 'exit-exam',
                'description' => 'University exit examinations',
                'status' => 'active',
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // 2. Resolve or create Computer Science / IT Department
        $departmentId = DB::table('departments')
            ->where('topic_name', 'Computer Science')
            ->whereNull('deleted_at')
            ->value('id');

        if (!$departmentId) {
            $departmentId = DB::table('departments')->insertGetId([
                'name' => 'Computer Science',
                'abbreviation' => 'CS',
                'college_id' => 1,
                'exam_category_id' => $categoryId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $userId = DB::table('users')->value('id') ?? 1;

        // 3. Create or update the Exam record
        $exam = Exam::updateOrCreate(
            ['exam_title' => 'Gondar University Mock Exam'],
            [
                'description' => 'Gondar University Comprehensive Exit Mock Examination featuring 120 questions covering Java OOP & Inheritance, Database Normalization & ACID Transactions, Project Management & Quality, Information Retrieval, Multimedia, Security, Networks, and Data Mining.',
                'academic_year' => '2015 E.C.',
                'category_id' => $categoryId,
                'department_id' => $departmentId,
                'total_time' => 180,
                'is_active' => 1,
                'created_by' => $userId,
            ]
        );

        // 4. Topics helper cache
        $topicCache = [];
        $getTopicId = function (string $topicName) use (&$topicCache, $departmentId, $userId): int {
            if (isset($topicCache[$topicName])) {
                return $topicCache[$topicName];
            }

            $topic = DB::table('topics')
                ->where('topic_name', $topicName)
                ->where('department_id', $departmentId)
                ->first();

            if ($topic) {
                $topicCache[$topicName] = $topic->id;
                return $topic->id;
            }

            $id = DB::table('topics')->insertGetId([
                'department_id' => $departmentId,
                'topic_name' => $topicName,
                'description' => $topicName . ' questions for exit examination.',
                'created_by' => $userId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $topicCache[$topicName] = $id;
            return $id;
        };

        // 5. Clean up existing questions for idempotency
        $existingQIds = DB::table('exam_questions')
            ->where('exam_id', $exam->id)
            ->pluck('question_id')
            ->toArray();

        if (!empty($existingQIds)) {
            DB::table('exam_questions')->where('exam_id', $exam->id)->delete();
            DB::table('question_options')->whereIn('question_id', $existingQIds)->delete();
            DB::table('questions')->whereIn('id', $existingQIds)->delete();
        }

        // 6. Questions definition (120 Questions)
        $questions = [
            [
                'part' => 'Java OOP & Type Hierarchies',
                'text' => "Given the class hierarchy:\n`class BasicShapes {}`\n`class Polygon extends BasicShapes {}`\n`class Rectangle extends Polygon {}`\n`class Square extends Rectangle {}`\n`class Circle extends BasicShapes {}`\n`class Cylinder extends Circle {}`\nWhich expression evaluates to `true` when instantiated as `Square S1 = new Square();`?",
                'options' => [
                    'System.out.println((new Cylinder()) instanceof Polygon);',
                    'System.out.println(S1 instanceof BasicShapes);',
                    'System.out.println(BS1 instanceof Ellipse);',
                    'System.out.println(S1 instanceof Cylinder);'
                ],
                'answer' => 1, // B
                'explanation' => '`Square` extends `Rectangle` which extends `Polygon` which extends `BasicShapes`. Therefore, `S1 instanceof BasicShapes` evaluates to `true`.',
            ],
            [
                'part' => 'Database Systems & Relational Theory',
                'text' => 'Which of the following statements is INCORRECT regarding relational database tables (relations)?',
                'options' => [
                    'Every row (tuple) in a relation must be distinct and unique',
                    'Every attribute value in a cell must be atomic (1NF)',
                    'Attributes in a relation must have unique column names',
                    'The physical ordering of columns and rows is strictly significant and meaningful'
                ],
                'answer' => 3, // D
                'explanation' => 'In relational theory, relations are sets of tuples; neither the row order nor the column order has semantic significance.',
            ],
            [
                'part' => 'IT Project Management & Scope Management',
                'text' => 'The project document that progressively elaborates and details the characteristics, features, and functionality of the product or service is:',
                'options' => ['Product scope description', 'Project exclusion list', 'Acceptance criteria', 'Project constraints log'],
                'answer' => 0, // A
                'explanation' => 'The product scope description progressively details the characteristics of the deliverables being built.',
            ],
            [
                'part' => 'IT Project Management & Frameworks',
                'text' => 'A comprehensive Project Management Framework is engineered to provide an organization with:',
                'options' => [
                    'Clarity: Requirements, Scope, Definition of Done, Roles & Responsibilities',
                    'Alignment: Strategic Continuity Between Phases and Realized Business Value',
                    'Traceability: Acceptance Criteria, Governance, and Quality Reporting',
                    'All of the above governance dimensions'
                ],
                'answer' => 3, // D
                'explanation' => 'A project management framework establishes clarity, strategic alignment, and traceability across project lifecycles.',
            ],
            [
                'part' => 'Java Programming & Constructors',
                'text' => "Given the class definition:\n`class JavaFinalExam { String stud; double mark; JavaFinalExam(){ stud = null; mark = 0; } JavaFinalExam(String s, double m){ stud = s; mark = m; } }`\nWhich expression is a valid constructor invocation syntax in Java?",
                'options' => [
                    'JavaFinalExam = new JavaFinalExam()',
                    'JavaFinalExam("Feven", "50");',
                    'new JavaFinalExam()',
                    'JavaFinalExam = new JavaFinalExam("Feven", "50");'
                ],
                'answer' => 2, // C
                'explanation' => '`new JavaFinalExam()` uses the `new` keyword followed by the constructor call to instantiate an object.',
            ],
            [
                'part' => 'Web Development & HTTP Protocols',
                'text' => 'When a web client requests a resource `energy.html` from an HTTP server and the file does not exist on the server, what HTTP status code category is returned?',
                'options' => ['Server Error 5xx', 'Client Error 4xx (404 Not Found)', 'Informational 1xx', 'Successful 2xx'],
                'answer' => 1, // B
                'explanation' => 'HTTP 404 Not Found belongs to the 4xx Client Error status code class.',
            ],
            [
                'part' => 'Web Development & PHP Scripting',
                'text' => "Suppose today's date is Monday April 4, 2008. What is output by the PHP code:\n`\$date = getdate(); echo \"Today's date: \" . \$date['wday'] . \$date['mon'] . \$date['mday'] . \$date['year'];`?",
                'options' => [
                    "Today's date: MondayApril42008",
                    "Today's date: Monday-4-4-2008",
                    "Today's date: 2-4-4-2008",
                    "Today's date: Friday-1-13-2012"
                ],
                'answer' => 0, // A
                'explanation' => 'PHP `getdate()` returns associative keys with weekday name and month name or numeric representations, concatenating directly into the date string.',
            ],
            [
                'part' => 'Distributed Database Systems & Query Processing',
                'text' => 'In distributed database query processing, the stage that transforms a high-level relational query into a relational algebra tree, validating syntax and semantics, is:',
                'options' => ['Query Optimization', 'Physical Query Execution', 'Query Decomposition', 'Horizontal Fragmentation'],
                'answer' => 2, // C
                'explanation' => 'Query decomposition transforms SQL queries into relational algebra expressions and checks syntax and semantic correctness.',
            ],
            [
                'part' => 'Multimedia Systems & Digital Video',
                'text' => 'All of the following statements are inherent benefits of digital video EXCEPT:',
                'options' => [
                    'Nonlinear video editing is easily achievable through direct random frame access',
                    'Ease of digital encryption, error detection, and channel noise immunity',
                    'High fidelity preservation without generational signal loss during copying',
                    'Repeated recording degrades image quality'
                ],
                'answer' => 1, // B
                'explanation' => 'In digital video, copying does not introduce analog generation loss; signal quality remains exact across copies.',
            ],
            [
                'part' => 'IT Project Management & Planning',
                'text' => 'In the PMBOK project lifecycle, the primary purpose of the Project Management Plan is to:',
                'options' => [
                    'Guide and direct the actual execution, monitoring, and closing of the project',
                    'Perform preliminary cost benefit analysis before authorization',
                    'Replace the project charter entirely',
                    'Guarantee zero change requests during development'
                ],
                'answer' => 0, // A
                'explanation' => 'The Project Management Plan defines how the project is executed, monitored, controlled, and closed.',
            ],
            [
                'part' => 'Knowledge Management & Organizational Innovation',
                'text' => 'The major strategic objective of Knowledge Management in modern enterprises is to:',
                'options' => [
                    'Convert all tacit employee knowledge into rigid explicit manuals',
                    'Promote organizational learning, knowledge reuse, collaboration, and continuous innovation',
                    'Eliminate human workers by automating all business processes',
                    'Restrict proprietary intellectual knowledge within executive committees'
                ],
                'answer' => 1, // B
                'explanation' => 'KM fosters knowledge sharing, eliminates redundant effort, and sparks innovation across organizations.',
            ],
            [
                'part' => 'Java Memory Management & Garbage Collection',
                'text' => 'In the Java Virtual Machine (JVM), an allocated heap object becomes eligible for automatic garbage collection when:',
                'options' => [
                    'The object is no longer reachable by any live reference chain from active GC roots',
                    'The class defining the object finishes executing a method',
                    'The object has not been used for more than 5 minutes',
                    'The thread priority of the running program decreases'
                ],
                'answer' => 0, // A
                'explanation' => 'An object is eligible for garbage collection when it becomes unreachable from any live thread reference or GC root.',
            ],
            [
                'part' => 'Enterprise Resource Planning & Supply Chain',
                'text' => 'The systematic business process of acquiring goods, materials, and specialized services from external vendor enterprises is called:',
                'options' => ['Logistics', 'Procurement', 'Inventory Warehousing', 'Integration'],
                'answer' => 1, // B
                'explanation' => 'Procurement involves sourcing, negotiating, purchasing, and acquiring goods and services from external suppliers.',
            ],
            [
                'part' => 'Information Retrieval & Text Processing',
                'text' => 'The preprocessing step in Information Retrieval that filters out extremely high-frequency grammatical words (such as "a", "an", "the", "in") prior to indexing is:',
                'options' => ['Lemmatization', 'Stop Word Removal', 'Inverted Index Construction', 'Zipf Transformation'],
                'answer' => 1, // B
                'explanation' => 'Stop word removal discards common functional words that carry negligible discriminative search value.',
            ],
            [
                'part' => 'Knowledge Management Systems',
                'text' => 'The comprehensive set of organizational processes developed to create, capture, organize, store, transfer, and apply knowledge assets is:',
                'options' => ['Organizational learning', 'Knowledge Management', 'Organizational memory', 'Knowledge Assets'],
                'answer' => 1, // B
                'explanation' => 'Knowledge Management encompasses the full lifecycle of creating, capturing, curating, and leveraging institutional knowledge.',
            ],
            [
                'part' => 'Computer Networks & Media Access Control',
                'text' => 'The set of Data Link Layer rules that defines how a network device places data onto the physical transmission medium and retrieves data from it is the:',
                'options' => ['Media Access Method (e.g. CSMA/CD, CSMA/CA, Token Passing)', 'Collision Detection', 'Demand Priority', 'Frame Check Sequence'],
                'answer' => 0, // A
                'explanation' => 'Media access control methods govern how stations coordinate shared access to physical network channels.',
            ],
            [
                'part' => 'Enterprise Information Systems & ERP',
                'text' => 'The enterprise computing acronym ERP stands for:',
                'options' => ['Enterprise Resource Program', 'Enterprise Requirement Plan', 'Enterprise Resource Planning', 'Electronic Routing Protocol'],
                'answer' => 2, // C
                'explanation' => 'ERP stands for Enterprise Resource Planning.',
            ],
            [
                'part' => 'Web Development & CSS Styling',
                'text' => 'A Cascading Style Sheet rule declared directly inside an individual HTML element using the `style="..."` attribute is classified as:',
                'options' => ['External CSS', 'Embedded (Internal) CSS', 'Inline CSS', 'Tagged CSS'],
                'answer' => 2, // C
                'explanation' => 'Inline styles are applied directly to specific HTML elements via the `style` attribute.',
            ],
            [
                'part' => 'Information Retrieval & Text Modeling',
                'text' => 'In linguistic text analysis and Information Retrieval, the sublinear empirical relationship predicting vocabulary size growth as a function of total text length is:',
                'options' => ['Zipf\'s Law', 'Mandelbrot\'s Law', 'Heaps\' Law ($V = k \\cdot N^\\beta$)', 'Shannon\'s Entropy Rule'],
                'answer' => 2, // C
                'explanation' => 'Heaps\' Law models vocabulary size $V$ as a power-law function of corpus size $N$.',
            ],
            [
                'part' => 'Database Systems & Concurrency Control',
                'text' => 'Which two ACID properties are most directly managed and guaranteed through concurrency control locking and isolation mechanisms?',
                'options' => ['Atomicity and Durability', 'Consistency and Isolation', 'Durability and Performance', 'Replication and Recovery'],
                'answer' => 1, // B
                'explanation' => 'Concurrency control maintains transaction Isolation (preventing conflicting interleaved operations) and database Consistency.',
            ],
            [
                'part' => 'Computer Networks & IP Routing',
                'text' => 'An IP addressing scheme that eliminates rigid class boundaries and uses variable-length prefix masks (e.g. /24, /27) to specify network IDs is:',
                'options' => ['ARP', 'Classless Inter-Domain Routing (CIDR)', 'RARP', 'Static MAC Mapping'],
                'answer' => 1, // B
                'explanation' => 'CIDR uses variable-length subnet masking (VLSM) to allocate IP addresses flexibly and conserve address space.',
            ],
            [
                'part' => 'Information Retrieval & Search Engines',
                'text' => 'Which of the following represent core real-world applications of Information Retrieval (IR) theory?',
                'options' => ['Web search engines and web crawlers', 'Inverted index construction and document ranking', 'Question answering and enterprise search portals', 'All of the above applications'],
                'answer' => 3, // D
                'explanation' => 'IR spans web search, document indexing, desktop search, question-answering systems, and recommender engines.',
            ],
            [
                'part' => 'Information Retrieval Architecture',
                'text' => 'A standard modern Information Retrieval system architecture includes all of the following core functional subsystems EXCEPT:',
                'options' => ['Document indexing and vocabulary subsystem', 'Query parsing and searching subsystem', 'Document-query matching and ranking subsystem', 'None (All are integral subsystems of IR)'],
                'answer' => 3, // D
                'explanation' => 'Indexing, vocabulary control, query parsing, and ranking matching are all foundational components of IR systems.',
            ],
            [
                'part' => 'Object-Oriented Programming & Polymorphism',
                'text' => 'In object-oriented programming, method overloading is defined as:',
                'options' => [
                    'Methods in different classes having the same name and identical parameters',
                    'Methods in the same class having the same name and identical parameter lists',
                    'Methods in the same class having different names but identical signatures',
                    'Multiple methods within the same class sharing the same name but having different parameter lists (signatures)'
                ],
                'answer' => 3, // D
                'explanation' => 'Method overloading allows multiple methods in the same class to share the same name with differing parameter counts or types.',
            ],
            [
                'part' => 'Multimedia Systems & Digital Video',
                'text' => 'What is the primary advantage of digital representation of video compared to traditional analog magnetic tape video?',
                'options' => [
                    'Direct non-linear frame-level random access editing without tape rewind',
                    'Progressive signal degradation during playback',
                    'High analog distortion sensitivity',
                    'Requirement for physical continuous reel storage'
                ],
                'answer' => 0, // A
                'explanation' => 'Digital video enables instant non-linear random access and lossless digital editing.',
            ],
            [
                'part' => 'Multimedia Systems & Digital Images',
                'text' => 'What is the uncompressed data size of a $640 \\times 480$ pixel 1-bit monochrome binary image expressed in kilobits (kb)?',
                'options' => ['307.2 kb (approx 300 kilobits)', '2.4 Megabits', '37.5 Kilobytes', '19.2 Kilobits'],
                'answer' => 0, // A
                'explanation' => '$640 \\times 480 \\times 1\\text{ bit} = 307,200\\text{ bits} = 307.2\\text{ kb}$.',
            ],
            [
                'part' => 'Database Systems & Concurrency Control',
                'text' => 'What is a major performance disadvantage associated with pessimistic locking mechanisms in database transactions?',
                'options' => [
                    'It completely fails to prevent dirty reads',
                    'It violates ACID atomicity',
                    'It can severely restrict transaction concurrency and cause lock contention/deadlocks',
                    'It consumes zero CPU overhead'
                ],
                'answer' => 2, // C
                'explanation' => 'Heavy locking reduces throughput by forcing concurrent transactions to wait, potentially causing deadlocks and low concurrency.',
            ],
            [
                'part' => 'Web Development & Distributed Systems',
                'text' => 'What is the architectural purpose of a Content Delivery Network (CDN) in internet application delivery?',
                'options' => [
                    'To accelerate website performance by caching static web assets on globally distributed edge proxy servers closer to users',
                    'To execute server-side database migrations',
                    'To eliminate the client web browser',
                    'To generate SQL relational queries dynamically'
                ],
                'answer' => 0, // A
                'explanation' => 'CDNs cache and deliver static assets (images, CSS, JS, video) from geographical edge servers closest to requesting users.',
            ],
            [
                'part' => 'Organizational Behavior & Change Management',
                'text' => 'Which organizational drivers commonly provoke enterprise business process changes and structural reorganization?',
                'options' => [
                    'Expanding into new competitive markets and serving new customer segments',
                    'Improving productivity, service quality, and regulatory compliance',
                    'Technological obsolescence and operational cost reduction',
                    'All of the above drivers (A and B)'
                ],
                'answer' => 3, // D
                'explanation' => 'Market competition, customer needs, efficiency targets, and digital transformation provoke organizational change.',
            ],
            [
                'part' => 'Database Systems & Transaction States',
                'text' => 'When a database transaction executes its final operational statement, into which state does the transaction state machine transition?',
                'options' => ['Active state', 'Committed state', 'Partially Committed state', 'Failed state'],
                'answer' => 2, // C
                'explanation' => 'After the final statement executes, a transaction enters the Partially Committed state before disk writes ensure durability.',
            ],
            [
                'part' => 'Database Systems & Normalization',
                'text' => 'In relational database normalization theory, Fourth Normal Form (4NF) is achieved by eliminating which type of dependency?',
                'options' => ['Partial functional dependencies', 'Multivalued dependencies (MVDs)', 'Transitive functional dependencies', 'Join dependencies'],
                'answer' => 1, // B
                'explanation' => '4NF removes non-trivial multivalued dependencies (MVDs) where independent multivalued attributes coexist in a table.',
            ],
            [
                'part' => 'Data Management & Data Quality',
                'text' => 'Which data quality metric is defined as the degree to which all required data values and attributes are present without missing entries?',
                'options' => ['Consistency', 'Completeness', 'Accuracy', 'Timeliness'],
                'answer' => 1, // B
                'explanation' => 'Completeness measures whether all required data fields and records are populated without nulls or omissions.',
            ],
            [
                'part' => 'Software Testing & Quality Assurance',
                'text' => 'Which software testing methodology evaluates the software against end-user needs, ergonomics, and workflow expectations?',
                'options' => ['Reliability testing', 'Usability testing', 'Unit testing', 'Stress testing'],
                'answer' => 1, // B
                'explanation' => 'Usability testing evaluates how easily and intuitively real users can interact with the software to accomplish their goals.',
            ],
            [
                'part' => 'Systems Analysis & Object-Oriented Design',
                'text' => 'Which of the following principles is valid regarding Object-Oriented System Analysis and Design?',
                'options' => [
                    'A requirement is a necessary capability or condition that the system must satisfy to be accepted',
                    'Essential use cases capture high-level intentions of actors and core system responses',
                    'Verification and validation ensure the system is built right and satisfies user requirements',
                    'All of the above principles are correct'
                ],
                'answer' => 3, // D
                'explanation' => 'All stated principles are cornerstones of OOAD and software engineering practice.',
            ],
            [
                'part' => 'Software Engineering & Process Models',
                'text' => 'Which characteristic is the most defining and critical feature of Boehm\'s Spiral Software Development Model?',
                'options' => ['Strict linear progression', 'Comprehensive Risk Analysis and Risk Management in every cycle', 'Exclusion of prototyping', 'Fixed non-iterative scope'],
                'answer' => 1, // B
                'explanation' => 'The Spiral Model is risk-driven, incorporating explicit risk assessment and prototyping within each quadrant of every spiral cycle.',
            ],
            [
                'part' => 'IT Project Management & Project Selection',
                'text' => 'Which criteria and techniques are standardly used for prioritizing and selecting organizational IT projects?',
                'options' => [
                    'Aligning with broad enterprise strategic objectives',
                    'Financial analyses: Net Present Value (NPV), Return on Investment (ROI), and Payback Period',
                    'Multi-criteria decision models and Balanced Scorecards',
                    'All of the above evaluation methods'
                ],
                'answer' => 3, // D
                'explanation' => 'Project selection utilizes strategic alignment, financial valuation (NPV/ROI), and multi-criteria scoring models.',
            ],
            [
                'part' => 'Information Security & Cryptography',
                'text' => 'Which core network security service provides mathematical certainty that a transmitted message has not been altered, modified, or tampered with in transit?',
                'options' => ['Confidentiality', 'Integrity', 'Authentication', 'Non-repudiation'],
                'answer' => 1, // B
                'explanation' => 'Integrity (achieved via cryptographic hash functions and MACs) ensures messages arrive unaltered.',
            ],
            [
                'part' => 'Data Mining & Machine Learning',
                'text' => 'Which of the following constitute foundational stages of data preprocessing in the CRISP-DM / KDD data mining process?',
                'options' => ['Data Cleansing (handling missing values and noise)', 'Data Integration from heterogeneous sources', 'Data Transformation and Normalization', 'All of the above data preprocessing tasks'],
                'answer' => 3, // D
                'explanation' => 'Data cleaning, integration, transformation, and reduction make up comprehensive data preprocessing.',
            ],
            [
                'part' => 'Information Security & Vulnerability Assessment',
                'text' => 'Which of the following factors contribute to the ongoing technical vulnerabilities of enterprise IT systems?',
                'options' => ['Pervasive connectivity of networks', 'Natural disasters and physical infrastructure disruption', 'Lost, stolen, or compromised mobile smart devices', 'All of the above factors'],
                'answer' => 3, // D
                'explanation' => 'Ubiquitous connectivity, device mobility, physical threats, and software flaws expose systems to vulnerabilities.',
            ],
            [
                'part' => 'Distributed Database Systems',
                'text' => 'A Heterogeneous Distributed Database Management System is characterized by:',
                'options' => [
                    'Using identical DBMS software instances across all server nodes',
                    'Having all data located at a single central database server without networking',
                    'Utilizing different, disparate DBMS engines (e.g. Oracle, PostgreSQL, MySQL) across different distributed sites',
                    'Allowing only read-only local storage'
                ],
                'answer' => 2, // C
                'explanation' => 'Heterogeneous distributed databases integrate distinct DBMS products with different data models or query languages across sites.',
            ],
            [
                'part' => 'Information Security & Physical Security',
                'text' => 'Which of the following security mechanisms operate at the Physical Security layer of enterprise defense?',
                'options' => ['Biometric access control and personnel badge identification', 'Closed-Circuit Television (CCTV) video surveillance', 'Facility perimeter fences and intrusion detection sensors', 'All of the above physical controls'],
                'answer' => 3, // D
                'explanation' => 'Physical security includes guards, biometric doors, badging, CCTV, alarms, and environmental controls.',
            ],
            [
                'part' => 'Web Development & Server-Side Frameworks',
                'text' => 'Which of the following is a prominent asynchronous, event-driven server-side JavaScript runtime environment?',
                'options' => ['Angular', 'React', 'Node.js', 'Vue.js'],
                'answer' => 2, // C
                'explanation' => 'Node.js is an open-source, cross-platform JavaScript runtime built on Chrome\'s V8 engine for server-side execution.',
            ],
            [
                'part' => 'Artificial Intelligence & Intelligent Agents',
                'text' => 'A software program that utilizes a built-in knowledge base and heuristics to autonomously execute repetitive tasks on behalf of a user or system is an:',
                'options' => ['Expert System Shell', 'Intelligent Agent (Software Bot)', 'Genetic Algorithm', 'Relational Database Engine'],
                'answer' => 1, // B
                'explanation' => 'Intelligent agents operate autonomously to perceive environmental inputs and carry out goal-oriented tasks.',
            ],
            [
                'part' => 'Database Systems & Transaction Isolation',
                'text' => 'Which of the following is a standard SQL transaction isolation level defined by ANSI/ISO SQL standards?',
                'options' => ['Serializable', 'Repeatable Read', 'Read Committed', 'All of the mentioned SQL isolation levels'],
                'answer' => 3, // D
                'explanation' => 'ANSI/ISO SQL defines 4 isolation levels: Read Uncommitted, Read Committed, Repeatable Read, and Serializable.',
            ],
            [
                'part' => 'Information Security & Threat Modeling',
                'text' => 'Security attacks on information systems are fundamentally classified into which primary threat categories?',
                'options' => [
                    'Interruption (attack on Availability)',
                    'Interception (attack on Confidentiality)',
                    'Modification and Fabrication (attacks on Integrity/Authenticity)',
                    'All of the above represent standard attack categories'
                ],
                'answer' => 3, // D
                'explanation' => 'Network attacks fall into: Interruption (availability), Interception (confidentiality), Modification, and Fabrication (integrity).',
            ],
            [
                'part' => 'Information Retrieval & Text Stemming',
                'text' => 'Which statement is TRUE regarding Stemming algorithms (such as Porter\'s Stemmer) in Information Retrieval?',
                'options' => [
                    'Stemming reduces morphological variants of words to a common base root stem',
                    'It improves recall in search engines by matching different grammatical inflections',
                    'It typically employs algorithmic heuristic rules to strip affixes',
                    'All of the above statements are true'
                ],
                'answer' => 3, // D
                'explanation' => 'Stemming algorithms strip inflectional suffixes to collapse word variants into a common stem, increasing recall.',
            ],
            [
                'part' => 'Machine Learning & Model Evaluation',
                'text' => 'Which of the following techniques is a feature engineering / data transformation method rather than a statistical model evaluation technique?',
                'options' => ['K-Fold Cross-Validation', 'Holdout Train-Test Split', 'Dimensionality Reduction (e.g. PCA)', 'Leave-One-Out Cross-Validation'],
                'answer' => 2, // C
                'explanation' => 'Dimensionality reduction (e.g., PCA, t-SNE) is a feature transformation method, whereas Cross-Validation and Holdout evaluate predictive models.',
            ],
            [
                'part' => 'Information Security & Cryptography',
                'text' => 'A complete cryptographic system (cryptosystem) comprises which of the following essential components?',
                'options' => [
                    'Plaintext and Ciphertext spaces',
                    'Mathematical encryption and decryption algorithms',
                    'Secret cryptographic keys and key management protocols',
                    'All of the above components'
                ],
                'answer' => 3, // D
                'explanation' => 'A cryptosystem consists of algorithms, key spaces, plaintext, ciphertext, and key distribution protocols.',
            ],
            [
                'part' => 'Enterprise Systems & ERP Architecture',
                'text' => 'Which of the following is a primary defining characteristic of an enterprise-wide ERP system?',
                'options' => [
                    'Integrated software modules sharing a central common organizational database',
                    'Support for cross-functional business processes across finance, HR, manufacturing, and sales',
                    'Real-time data synchronization across organizational units',
                    'All of the above characteristics'
                ],
                'answer' => 3, // D
                'explanation' => 'ERP integrates disparate business functions around a shared database and standardized enterprise workflows.',
            ],
            [
                'part' => 'Knowledge Management & Types of Knowledge',
                'text' => 'Knowledge that can be readily articulated, codified, written down, structured in databases, and transferred in documents is termed:',
                'options' => ['Explicit Knowledge', 'Tacit Knowledge', 'Implicit Intuition', 'Somatic Knowledge'],
                'answer' => 0, // A
                'explanation' => 'Explicit knowledge is formalized, recorded, and easily communicated, in contrast to personal, experiential tacit knowledge.',
            ],
            [
                'part' => 'Database Systems & Data Modeling',
                'text' => 'In database architectural abstractions (ANSI/SPARC), which data model level describes internal storage structures, indexes, block allocations, and file organizations?',
                'options' => ['External Schema', 'Conceptual Schema', 'Physical / Internal Data Model', 'Enterprise Schema'],
                'answer' => 2, // C
                'explanation' => 'The physical/internal schema details how data records, file clusters, access paths, and indexes are physically stored on storage disks.',
            ],
            [
                'part' => 'Information Retrieval & Evaluation Metrics',
                'text' => 'In Information Retrieval evaluation, which statement accurately distinguishes Precision from Recall?',
                'options' => [
                    'Precision is the fraction of retrieved documents that are relevant; Recall is the fraction of relevant documents that are retrieved',
                    'Precision measures total corpus size; Recall measures search engine query latency',
                    'Recall is the fraction of retrieved documents that are relevant; Precision is the fraction of relevant documents retrieved',
                    'Precision and Recall are always identical numbers'
                ],
                'answer' => 0, // A
                'explanation' => '$\\text{Precision} = \\frac{|\\text{Relevant} \\cap \\text{Retrieved}|}{|\\text{Retrieved}|}$ and $\\text{Recall} = \\frac{|\\text{Relevant} \\cap \\text{Retrieved}|}{|\\text{Relevant in Collection}|}$.',
            ],
            [
                'part' => 'Information Retrieval & Vector Space Model',
                'text' => 'Which of the following is a recognized limitation of the basic Vector Space Model in Information Retrieval?',
                'options' => [
                    'It assumes terms are statistically independent (orthogonal dimensions), ignoring semantic synonymy and word order',
                    'Long documents may receive disproportionate term weights if length normalization is omitted',
                    'It does not capture syntactic dependencies between words',
                    'All of the above represent characteristics/limitations'
                ],
                'answer' => 3, // D
                'explanation' => 'The vector space model treats words as orthogonal independent dimensions and ignores word sequence and context.',
            ],
            [
                'part' => 'Information Retrieval Systems',
                'text' => 'The fundamental objective of an Information Retrieval (IR) system is to:',
                'options' => [
                    'Retrieve relevant documents or information from a large unstructured corpus that satisfy a user\'s information need',
                    'Execute relational arithmetic joins on normalized relational tables',
                    'Compile source code into native machine instructions',
                    'Format local hard drives into FAT32 file systems'
                ],
                'answer' => 0, // A
                'explanation' => 'IR focuses on finding unstructured textual or multimedia materials that satisfy a user\'s information requirement.',
            ],
            [
                'part' => 'IT Project Management & Project Initiation',
                'text' => 'Which key documents and organizational assets serve as primary inputs to the development of a Project Charter?',
                'options' => ['Project Business Case', 'Enterprise Environmental Factors (EEFs)', 'Agreements / Contracts and Organizational Process Assets (OPAs)', 'All of the above inputs'],
                'answer' => 3, // D
                'explanation' => 'The project charter relies on business cases, agreements, environmental factors, and organizational assets.',
            ],
            [
                'part' => 'IT Project Management & Communication',
                'text' => 'Which of the following is a critical SUCCESS factor for software projects rather than a root cause of project failure?',
                'options' => ['Lack of executive sponsorship', 'Frequent scope creep without change control', 'Effective stakeholder communication and transparent reporting', 'Unrealistic schedule baselines'],
                'answer' => 2, // C
                'explanation' => 'Clear, frequent, and structured communication among stakeholders is a primary success driver.',
            ],
            [
                'part' => 'Information Retrieval & Search Architecture',
                'text' => 'The end-to-end information retrieval lifecycle includes which of the following operational phases?',
                'options' => ['Document acquisition, parsing, and text normalization', 'Inverted index construction and vocabulary mapping', 'Query processing, scoring, and ranked result presentation', 'All of the above phases'],
                'answer' => 3, // D
                'explanation' => 'The IR lifecycle spans crawling/acquisition, indexing, query parsing, matching, ranking, and presentation.',
            ],
            [
                'part' => 'IT Project Management & Change Control',
                'text' => 'What is the primary role of the Perform Integrated Change Control process in project management?',
                'options' => [
                    'Reviewing, approving, and managing all changes to project deliverables, baselines, and project management plans',
                    'Preventing all proposed innovations or project modifications',
                    'Executing code refactoring without documentation',
                    'Terminating vendors upon the first change request'
                ],
                'answer' => 0, // A
                'explanation' => 'Integrated Change Control reviews change requests, evaluates their project-wide impact, and formally approves or rejects them.',
            ],
            [
                'part' => 'IT Project Management Fundamentals',
                'text' => 'According to the Project Management Institute (PMI), a Project is formally defined as:',
                'options' => [
                    'A temporary endeavor undertaken to create a unique product, service, or result',
                    'An ongoing, repetitive operational business activity with no defined end date',
                    'A routine maintenance workflow for operating systems',
                    'An informal meeting between software developers'
                ],
                'answer' => 0, // A
                'explanation' => 'PMBOK defines a project as a temporary endeavor with a defined beginning and end undertaken to produce a unique outcome.',
            ],
            [
                'part' => 'Web Development & HTTP Form Handling',
                'text' => 'What is a major operational difference between HTTP `GET` and `POST` request methods when submitting form data?',
                'options' => [
                    'HTTP `POST` sends form data inside the HTTP message request body without URL length restrictions, whereas `GET` appends parameters to the query string',
                    '`GET` can transmit gigabytes of binary file uploads',
                    '`POST` parameters are always displayed in plain sight in browser address bars',
                    '`GET` requests are never cached by web proxies'
                ],
                'answer' => 0, // A
                'explanation' => '`POST` submits data in the HTTP request payload (enabling large/secure payloads), whereas `GET` encodes data into the visible URL.',
            ],
            [
                'part' => 'Web Development & State Management',
                'text' => 'Which statement is TRUE regarding HTTP Sessions and Cookies in web programming?',
                'options' => [
                    'Cookies are stored on the client browser, whereas session state data is maintained on the web server',
                    'Cookies can be disabled or deleted by the user on the client machine',
                    'Session IDs are typically transmitted between client and server via a session cookie',
                    'All of the above statements are true'
                ],
                'answer' => 3, // D
                'explanation' => 'Sessions store server-side state linked via a client session cookie; cookies persist in the browser until expiration.',
            ],
            [
                'part' => 'Java I/O Streams & Class Hierarchy',
                'text' => 'In the standard `java.io` byte stream hierarchy, which inheritance chain correctly shows decorator wrapping of output streams?',
                'options' => [
                    'OutputStream -> FilterOutputStream -> DataOutputStream',
                    'InputStream -> BufferedInputStream -> FileInputStream',
                    'Reader -> OutputStream -> DataOutputStream',
                    'File -> OutputStream -> FilterOutputStream'
                ],
                'answer' => 0, // A
                'explanation' => '`DataOutputStream` extends `FilterOutputStream` which extends the abstract base class `OutputStream`.',
            ],
            [
                'part' => 'Java OOP & Abstract Classes',
                'text' => 'Which Java statement represents the correct syntax for declaring an abstract class named `Shape`?',
                'options' => [
                    'public class abstract Shape { }',
                    'public abstract class Shape { }',
                    'class Shape abstract public { }',
                    'abstract public Shape class { }'
                ],
                'answer' => 1, // B
                'explanation' => 'The valid Java syntax is `public abstract class Shape { ... }`.',
            ],
            [
                'part' => 'Multimedia Systems & Databases',
                'text' => 'Which of the following represents a primary technical challenge when designing Multimedia Database Management Systems (MMDBMS)?',
                'options' => [
                    'Managing massive data volume, continuous streaming synchronization, and high-dimensional feature indexing',
                    'Displaying simple ASCII text',
                    'Writing basic HTML tables',
                    'Connecting a keyboard to a computer'
                ],
                'answer' => 0, // A
                'explanation' => 'MMDBMS must address high data volumes, temporal/spatial synchronization, non-textual querying, and high-dimensional indexing.',
            ],
            [
                'part' => 'Data Mining & Predictive Modeling',
                'text' => 'Which of the following data mining modeling tasks are classified under predictive modeling rather than descriptive modeling?',
                'options' => ['Classification and Regression', 'Time Series Forecasting', 'Sequence and Trend Prediction', 'All of the above predictive tasks'],
                'answer' => 3, // D
                'explanation' => 'Predictive modeling uses historical data to predict unknown or future outcome values (classification, regression, time series).',
            ],
            [
                'part' => 'Database Systems & NoSQL Databases',
                'text' => 'Which of the following database engines is an industry-standard Non-Relational (NoSQL) document-oriented database?',
                'options' => ['MongoDB', 'PostgreSQL', 'MySQL', 'Oracle Database Server'],
                'answer' => 0, // A
                'explanation' => 'MongoDB is a leading NoSQL document store that stores records in flexible, JSON-like BSON documents.',
            ],
            [
                'part' => 'Java OOP & Interfaces',
                'text' => 'In standard Java (prior to Java 8 default methods), which statement is TRUE regarding interfaces?',
                'options' => [
                    'All method declarations in an interface are implicitly `public` and `abstract`',
                    'A class can inherit from multiple concrete classes directly',
                    'Interfaces can be instantiated directly with `new InterfaceName()`',
                    'Interface variables are always dynamic and mutable'
                ],
                'answer' => 0, // A
                'explanation' => 'Interface methods are implicitly abstract contracts implemented by concrete classes.',
            ],
            [
                'part' => 'Knowledge Management & Collaboration Tools',
                'text' => 'In knowledge sharing collaboration matrix, which communication technology is most suitable for "Different Place, Same Time" (synchronous remote) interaction?',
                'options' => ['Face-to-face boardroom meeting', 'Physical bulletin board', 'Video conferencing (e.g. Zoom, Teams)', 'Asynchronous email exchange'],
                'answer' => 2, // C
                'explanation' => 'Video conferencing enables synchronous real-time collaboration across geographically distributed locations.',
            ],
            [
                'part' => 'Java OOP & Final Keyword',
                'text' => 'Which of the following is INCORRECT regarding `final` classes in Java?',
                'options' => [
                    'A `final` class cannot be subclassed or extended by any other class',
                    'All methods declared inside a `final` class are implicitly final',
                    'A `final` class can be instantiated to create object instances',
                    'Methods in a `final` class must be overridden by child classes'
                ],
                'answer' => 3, // D
                'explanation' => 'Because a `final` class cannot have subclasses, its methods can never be overridden.',
            ],
            [
                'part' => 'Multimedia Systems & Audio Processing',
                'text' => 'Which statement is FALSE regarding the physics of sound waves in digital audio processing?',
                'options' => [
                    'Increasing acoustic wave frequency results in higher perceived pitch',
                    'As sound wave amplitude increases, the perceived loudness of the audio decreases',
                    'Frequency is measured in Hertz (cycles per second)',
                    'Amplitude corresponds to the peak physical displacement and power of the sound wave'
                ],
                'answer' => 1, // B
                'explanation' => 'Higher wave amplitude corresponds to greater acoustic power and louder perceived volume.',
            ],
            [
                'part' => 'Java OOP & Inheritance',
                'text' => 'Which statement is FALSE regarding member inheritance in Java?',
                'options' => [
                    'Subclasses inherit accessible `public` and `protected` members from their parent class',
                    'Java supports single class inheritance of implementation',
                    'Inheritance promotes code reuse across related class hierarchies',
                    'Private methods, static methods, and constructor methods are polymorphic and inherited as virtual instance methods'
                ],
                'answer' => 3, // D
                'explanation' => 'Private methods and constructors are not inherited; static methods are class-bound and hidden, not polymorphically overridden.',
            ],
            [
                'part' => 'Multimedia Systems & Databases',
                'text' => 'Which statement is FALSE regarding Multimedia Database Management Systems?',
                'options' => [
                    'They manage large binary data objects (BLOBs) such as video and audio streams',
                    'They support content-based retrieval (CBIR) using feature extraction vectors',
                    'They perform optimally without any specialized multidimensional data structures or indexing methods',
                    'They require specialized quality of service (QoS) disk scheduling'
                ],
                'answer' => 2, // C
                'explanation' => 'MMDBMS strictly require specialized multidimensional spatial and feature indexing trees (such as R-trees, k-d trees) for efficient retrieval.',
            ],
            [
                'part' => 'Software Engineering & System Testing',
                'text' => 'System Testing is an extensive validation phase that encompasses testing of which aspects?',
                'options' => ['Functional requirements and business logic', 'Non-functional requirements (Performance, Security, Reliability)', 'Installation and deployment verification', 'All of the above testing dimensions'],
                'answer' => 3, // D
                'explanation' => 'System testing evaluates the completely integrated system against all functional, security, performance, and operational requirements.',
            ],
            [
                'part' => 'Database Systems & ER Modeling',
                'text' => 'In Chen\'s Entity-Relationship (ER) diagram notation, an identifying relationship that links a Weak Entity to its Owner Entity is depicted using a:',
                'options' => ['Single-line rectangle', 'Double-line diamond', 'Double-line rectangle', 'Dashed oval'],
                'answer' => 1, // B
                'explanation' => 'A double-line diamond represents an identifying relationship for a weak entity (which is drawn in a double-line rectangle).',
            ],
            [
                'part' => 'Systems Analysis & Design',
                'text' => 'Systems Analysis is primarily concerned with:',
                'options' => [
                    'Understanding and decomposing the business problem and specifying "what" requirements must be satisfied',
                    'Selecting specific database indexes and memory cache sizes',
                    'Writing low-level assembly language device drivers',
                    'Installing physical Ethernet cables in server racks'
                ],
                'answer' => 0, // A
                'explanation' => 'Systems analysis investigates the problem domain, user needs, and functional requirements (the "what").',
            ],
            [
                'part' => 'Object-Oriented Design & Principles',
                'text' => 'Which of the following definitions is ACCURATELY stated in Object-Oriented software engineering?',
                'options' => [
                    'Abstraction is the process of identifying essential characteristics of an entity while suppressing irrelevant implementation details',
                    'Encapsulation bundles data attributes and the methods operating on them together, restricting direct outside access',
                    'High cohesion means class elements are strongly focused on a single unified responsibility',
                    'All of the above definitions are accurate'
                ],
                'answer' => 3, // D
                'explanation' => 'Abstraction, encapsulation, high cohesion, and loose coupling are fundamental OO design principles.',
            ],
            [
                'part' => 'Java OOP & Keywords',
                'text' => 'In Java, the `super` keyword is used within a subclass to:',
                'options' => [
                    'Invoke a constructor of the parent superclass (`super()`) or call an overridden parent method (`super.methodName()`)',
                    'Declare global static variables',
                    'Terminate a thread execution loop',
                    'Prevent classes from being garbage collected'
                ],
                'answer' => 0, // A
                'explanation' => '`super` references the immediate superclass object, enabling superclass constructor invocation and calling overridden methods.',
            ],
            [
                'part' => 'Java Programming & Static Members',
                'text' => 'Which of the following statements is TRUE regarding `static` variables and methods in Java?',
                'options' => [
                    'Static variables belong to the class as a whole and are shared across all instantiated objects of that class',
                    'Static methods can be invoked directly on the class without creating an object instance',
                    'Instance methods can freely access static variables and methods of the class',
                    'All of the above statements are true'
                ],
                'answer' => 3, // D
                'explanation' => 'Static members are class-level members shared among all instances and accessible without instance creation.',
            ],
            [
                'part' => 'Multimedia Systems & Digital Images',
                'text' => 'In digital image representation, spatial resolution is fundamentally quantified as:',
                'options' => [
                    'The density and number of pixels per physical unit of distance (e.g. Pixels Per Inch - PPI / DPI)',
                    'The size of the hard drive containing the image file',
                    'The volume of the speaker playing audio',
                    'The length of the monitor\'s power cord'
                ],
                'answer' => 0, // A
                'explanation' => 'Image resolution measures pixel density per unit distance, commonly expressed in Pixels Per Inch (PPI).',
            ],
            [
                'part' => 'Java File I/O & java.io.File',
                'text' => "Given the Java object `File f = new File(\"C:/test/MockExam.java\");`, which method call returns a `boolean` primitive value?",
                'options' => ['f.getParent()', 'f.lastModified()', 'f.getPath()', 'f.renameTo(destFile)'],
                'answer' => 3, // D
                'explanation' => '`f.renameTo(dest)` returns `boolean` (`true` on success, `false` on failure). `getParent()` and `getPath()` return String; `lastModified()` returns `long`.',
            ],
            [
                'part' => 'Multimedia Systems & Media Classification',
                'text' => 'Which of the following multimedia data types is continuous and strictly time-dependent (temporal)?',
                'options' => ['Digital Audio and Video', 'Plain Text', 'Uncompressed Bitmap Graphic', 'Vector Polygon'],
                'answer' => 0, // A
                'explanation' => 'Audio and video are continuous, time-dependent media streams whose frames/samples must be rendered at precise temporal rates.',
            ],
            [
                'part' => 'Information Retrieval Applications',
                'text' => 'Which of the following represents an active real-world domain application of Information Retrieval technology?',
                'options' => ['Enterprise document search and cross-lingual web search', 'Automated Question-Answering systems', 'Medical diagnosis literature search and legal case retrieval', 'All of the above applications'],
                'answer' => 3, // D
                'explanation' => 'IR powers search engines, biomedical databases, legal discovery, and conversational QA engines.',
            ],
            [
                'part' => 'Multimedia Systems & Color Spaces',
                'text' => 'In the standard 24-bit TrueColor RGB color model (values $0-255$), which color triplet is closest to pure black $(0, 0, 0)$?',
                'options' => ['(32, 32, 32)', '(64, 64, 64)', '(220, 220, 220)', '(216, 216, 216)'],
                'answer' => 0, // A
                'explanation' => 'Pure black is $(0, 0, 0)$. The vector Euclidean distance to $(0,0,0)$ is smallest for $(32, 32, 32)$ (a very dark gray).',
            ],
            [
                'part' => 'Information Security & Cryptography',
                'text' => 'The science and practice of transforming plaintext messages into unintelligible ciphertext to ensure confidentiality is:',
                'options' => ['Cryptography', 'Firewalls', 'Proxy Routing', 'Packet Sniffing'],
                'answer' => 0, // A
                'explanation' => 'Cryptography transforms readable information into secure ciphertext using mathematical encryption algorithms.',
            ],
            [
                'part' => 'Java I/O & Character vs Byte Streams',
                'text' => 'What is the primary difference between Byte Streams (`InputStream`/`OutputStream`) and Character Streams (`Reader`/`Writer`) in Java?',
                'options' => [
                    'Byte streams process raw 8-bit binary data, whereas Character streams automatically handle 16-bit Unicode character encoding translation',
                    'Byte streams cannot read disk files',
                    'Character streams are only used for playing sound files',
                    'Byte streams are obsolete in modern Java'
                ],
                'answer' => 0, // A
                'explanation' => 'Byte streams process raw 8-bit bytes; Character streams handle character encoding/decoding (Unicode UTF-16/UTF-8).',
            ],
            [
                'part' => 'Java I/O & File Streams',
                'text' => 'Which standard Java I/O stream classes establish a direct, unbuffered communication channel with physical files on a local file system?',
                'options' => ['BufferedInputStream and BufferedOutputStream', 'FileInputStream and FileOutputStream', 'DataInputStream and DataOutputStream', 'ByteArrayInputStream and ByteArrayOutputStream'],
                'answer' => 1, // B
                'explanation' => '`FileInputStream` and `FileOutputStream` connect directly to physical file descriptors on disk.',
            ],
            [
                'part' => 'Software Engineering & UML Diagrams',
                'text' => 'Which UML behavioral interaction diagram illustrates chronological message exchanges between interacting objects over a vertical timeline lifeline?',
                'options' => ['Activity Diagram', 'Sequence Diagram', 'Package Diagram', 'Deployment Diagram'],
                'answer' => 1, // B
                'explanation' => 'UML Sequence Diagrams model dynamic interactions by depicting objects, lifelines, and sequential message exchanges over time.',
            ],
            [
                'part' => 'Database Systems & Concurrency Conflicts',
                'text' => 'When two concurrent transactions access the exact same database item, which combination of interleaved operations will NEVER cause a read/write conflict?',
                'options' => ['Read item and Write item', 'Read item and Read item (Read-Read)', 'Write item and Read item', 'Write item and Write item'],
                'answer' => 1, // B
                'explanation' => 'Concurrent Read-Read operations are non-interfering and cannot produce inconsistencies or race conditions.',
            ],
            [
                'part' => 'Information Retrieval Fundamentals',
                'text' => 'Which of the following are foundational requirements for executing the Information Retrieval process over a document collection?',
                'options' => [
                    'Information is authored and recorded in document objects',
                    'Documents are ingested, stored in accessible repositories, and assigned unique identifiers',
                    'Index terms or document surrogate profiles are extracted and recorded in an index',
                    'All of the above requirements'
                ],
                'answer' => 3, // D
                'explanation' => 'IR requires persistent document repositories, identifiers, indexing structures, and query matching.',
            ],
            [
                'part' => 'Database Systems & Relational Theory',
                'text' => 'In relational database theory, attribute $Y$ is said to be functionally dependent on attribute $X$ ($X \\rightarrow Y$) if and only if:',
                'options' => [
                    'For every valid value of $X$, there is exactly one corresponding value of $Y$ associated with it',
                    '$Y$ has multiple random unrelated values for each $X$',
                    '$X$ must always be a foreign key',
                    '$Y$ is always equal to 0'
                ],
                'answer' => 0, // A
                'explanation' => 'Functional dependency $X \\rightarrow Y$ means that the value of attribute set $X$ uniquely determines the single value of attribute $Y$.',
            ],
            [
                'part' => 'Database Systems & Relational Model',
                'text' => 'In the formal relational model, a Relation is defined as:',
                'options' => ['A named collection of tuples (rows), each having attribute values conforming to a fixed relation schema', 'An unindexed text document', 'A hardware cable connecting two database servers', 'An operating system process scheduler'],
                'answer' => 0, // A
                'explanation' => 'A relation is a mathematical set of tuples sharing a common heading/schema of attribute names and data domains.',
            ],
            [
                'part' => 'Database Systems & Relational Constraints',
                'text' => 'An attribute (or combination of attributes) in a relation that references the Primary Key of another relation (or the same relation) is a:',
                'options' => ['Primary Key', 'Foreign Key', 'Candidate Key', 'Surrogate Key'],
                'answer' => 1, // B
                'explanation' => 'A Foreign Key enforces referential integrity by referencing primary key values in target relations.',
            ],
            [
                'part' => 'Database Systems & SQL Languages',
                'text' => 'The subset of SQL commands (such as `CREATE`, `ALTER`, `DROP`, `TRUNCATE`) used to define and modify the schema structure of database objects is:',
                'options' => ['Data Manipulation Language (DML)', 'Data Control Language (DCL)', 'Data Definition Language (DDL)', 'Transaction Control Language (TCL)'],
                'answer' => 2, // C
                'explanation' => 'DDL (Data Definition Language) commands create, alter, and delete database schemas, tables, and views.',
            ],
            [
                'part' => 'Database Systems & Normalization',
                'text' => 'The systematic process of organizing relational database tables and decomposing complex unnormalized tables into smaller, well-structured relations to eliminate anomalies is:',
                'options' => ['Normalization', 'Fragmentation', 'Segmentation', 'Replication'],
                'answer' => 0, // A
                'explanation' => 'Normalization minimizes data redundancy and avoids insert, update, and delete anomalies.',
            ],
            [
                'part' => 'Web Development & PHP Scripting',
                'text' => 'Which built-in PHP function explicitly modifies the data type of an existing variable to an integer?',
                'options' => ['settype($variable, "integer")', 'strvar($variable)', 'setint($variable)', 'intvar($variable)'],
                'answer' => 0, // A
                'explanation' => '`settype($var, "integer")` sets the type of the variable `$var` to integer.',
            ],
            [
                'part' => 'IT Project Management & Scope Management',
                'text' => 'The uncontrolled, continuous expansion of project scope without adjustments to time, cost, and resources is known as:',
                'options' => ['Scope grope', 'Scope creep', 'Scope leap', 'Scope baseline'],
                'answer' => 1, // B
                'explanation' => 'Scope creep refers to unmanaged, gradual additions to project requirements without formal change control approval.',
            ],
            [
                'part' => 'Data Mining & Data Exploration',
                'text' => 'In the data understanding phase of data mining, summarizing high-level dataset characteristics such as row count, attribute types, and value distributions is called:',
                'options' => ['Describing Data', 'Data Cleansing', 'Discretization', 'Outlier Binning'],
                'answer' => 0, // A
                'explanation' => 'Describing data produces summary statistics of dataset volume, schemas, and attribute types.',
            ],
            [
                'part' => 'Machine Learning & Data Preprocessing',
                'text' => 'Which phase in data science projects requires close human domain collaboration to ensure real business context and nuances are properly interpreted before modeling?',
                'options' => ['Data Understanding / Domain Elicitation', 'Model Overfitting', 'Random Sampling', 'Hyperparameter Tuning'],
                'answer' => 0, // A
                'explanation' => 'Data understanding connects human domain expertise with statistical observations to frame problems accurately.',
            ],
            [
                'part' => 'IT Project Management & Cost Estimating',
                'text' => 'A highly detailed, bottom-up project cost estimate with an accuracy range of $-5\\%$ to $+10\\%$, used for making firm purchasing commitments and final budget authorizations, is a:',
                'options' => ['Rough Order of Magnitude (ROM) estimate', 'Definitive estimate', 'Budgetary estimate', 'Analogous guess'],
                'answer' => 1, // B
                'explanation' => 'Definitive estimates are bottom-up, rigorous cost models developed later in the planning phase for contract negotiations.',
            ],
            [
                'part' => 'Machine Learning & Classification',
                'text' => 'In supervised machine learning, the process of training a classification algorithm on historical labeled training data to learn mapping patterns to target classes is:',
                'options' => ['Model Construction / Training', 'Model Inference / Usage', 'Data Clustering', 'Unsupervised Association'],
                'answer' => 0, // A
                'explanation' => 'Model construction trains learning models using labeled feature vectors to establish predictive boundaries.',
            ],
            [
                'part' => 'Data Mining & Data Preprocessing',
                'text' => 'The data preprocessing phase that standardizes scales, imputes missing values, removes noise, and formats raw data for machine learning algorithms is:',
                'options' => ['Data Cleaning and Pre-processing', 'Data Visualization', 'Model Validation', 'Result Interpretation'],
                'answer' => 0, // A
                'explanation' => 'Data preprocessing transforms messy raw inputs into clean, normalized feature matrices.',
            ],
            [
                'part' => 'Information Security & Network Security',
                'text' => 'A hardware or software network security appliance configured to monitor and filter incoming and outgoing traffic based on predetermined security rules is a:',
                'options' => ['Firewall', 'Cryptosystem', 'Vulnerability Scanner', 'Modem'],
                'answer' => 0, // A
                'explanation' => 'Firewalls act as network boundaries controlling packet ingress and egress based on security policy rules.',
            ],
            [
                'part' => 'Software Quality & Metrics',
                'text' => 'The degree to which a software application satisfies its specified functional requirements and performs its required capabilities under stated conditions is:',
                'options' => ['Functionality', 'Throughput', 'Portability', 'Maintainability'],
                'answer' => 0, // A
                'explanation' => 'Functionality measures whether the system implements required features and functional capabilities.',
            ],
            [
                'part' => 'Enterprise Architecture & Information Silos',
                'text' => 'Isolated, compartmentalized operational software systems or departmental business units that do not communicate or share data with the rest of the enterprise are known as:',
                'options' => ['Integrated Systems', 'Cloud Native Platforms', 'Information Silos (Islands of Information)', 'Enterprise Services'],
                'answer' => 2, // C
                'explanation' => 'Information silos are isolated organizational data stores that impede cross-functional collaboration.',
            ],
            [
                'part' => 'IT Project Management & Organizational Assets',
                'text' => 'Plans, policies, standard operating procedures, guidelines, document templates, financial databases, and historical project archives belonging to a performing organization are:',
                'options' => ['Enterprise Environmental Factors (EEFs)', 'Organizational Process Assets (OPAs)', 'Project Deliverables', 'Scope Baselines'],
                'answer' => 1, // B
                'explanation' => 'OPAs are internal historical knowledge assets, templates, policies, and lessons learned belonging to an organization.',
            ],
            [
                'part' => 'IT Project Management & Economics',
                'text' => 'A financial expenditure that has already been spent in the past and cannot be recovered, which should NOT influence current decision-making on project continuation, is a:',
                'options' => ['Sunk Cost', 'Opportunity Cost', 'Direct Cost', 'Variable Cost'],
                'answer' => 0, // A
                'explanation' => 'Sunk costs represent past, irreversible expenses that must not bias rational forward-looking project decisions.',
            ],
            [
                'part' => 'Information Security & Classical Ciphers',
                'text' => 'A classical encryption cipher technique that encrypts plaintext by rearranging (permuting) the positions of the characters without altering the letters themselves is a:',
                'options' => ['Transposition Cipher', 'Substitution Cipher (e.g. Caesar cipher)', 'Stream Cipher', 'Block Cipher'],
                'answer' => 0, // A
                'explanation' => 'Transposition ciphers rearrange the order of letters (permutation), whereas substitution ciphers replace letters with other symbols.',
            ],
            [
                'part' => 'Information Security & Malware',
                'text' => 'A type of malicious software program that attaches itself to other executable programs or files and replicates when the host program is executed is a:',
                'options' => ['Computer Virus', 'Worm', 'Trojan Horse', 'Rootkit'],
                'answer' => 0, // A
                'explanation' => 'A computer virus requires a host executable file and human user action to run and propagate.',
            ],
            [
                'part' => 'IT Project Management & Project Initiation',
                'text' => 'New mandatory requirements, policies, or regulatory constraints imposed upon an enterprise by government legislation, audit mandates, or executive leadership are:',
                'options' => ['Directives', 'User Stories', 'Optional Enhancements', 'Opportunities'],
                'answer' => 0, // A
                'explanation' => 'Directives are mandatory regulatory, legal, or executive requirements that compel organizational compliance.',
            ],
            [
                'part' => 'Information Security & Attack Classification',
                'text' => 'An unauthorized party gaining illicit access to confidential data or intercepting network transmissions represents an attack on:',
                'options' => ['Availability (Interruption)', 'Confidentiality (Interception)', 'Integrity (Modification)', 'Authenticity (Fabrication)'],
                'answer' => 1, // B
                'explanation' => 'Interception (e.g., eavesdropping, wiretapping) directly violates confidentiality.',
            ],
            [
                'part' => 'Database Systems & SQL Joins',
                'text' => 'Which type of SQL JOIN returns all matching rows from joined tables AND retains unmatched rows from one or both tables (padding missing fields with NULL)?',
                'options' => ['INNER JOIN', 'OUTER JOIN (LEFT, RIGHT, FULL OUTER JOIN)', 'CROSS JOIN', 'NATURAL JOIN'],
                'answer' => 1, // B
                'explanation' => 'OUTER JOINs (Left, Right, Full) preserve unmatched rows from participating tables.',
            ],
            [
                'part' => 'Java File I/O & Streams',
                'text' => 'Files created and processed using raw 8-bit byte-based streams are ______ files, whereas files processed using 16-bit character-based streams are ______ files.',
                'options' => ['Binary; Text', 'Text; Binary', 'Audio; Video', 'Encrypted; Plaintext'],
                'answer' => 0, // A
                'explanation' => 'Byte streams process binary files (images, executables, compiled bytecode); Character streams process human-readable text files.',
            ],
            [
                'part' => 'Java OOP & Variables',
                'text' => 'A variable declared inside a class using the `static` modifier that belongs to the class itself and shares a single memory copy across all object instances is a:',
                'options' => ['Instance variable', 'Local variable', 'Static (Class) variable', 'Parameter variable'],
                'answer' => 2, // C
                'explanation' => 'Static class variables reside in the Method Area / Metaspace and are shared across all instances of the class.',
            ],
            [
                'part' => 'Java I/O & Character Streams',
                'text' => 'Which pair of Java character stream classes are specifically designed for buffered, high-performance "Line-Oriented" reading and printing of text files?',
                'options' => [
                    'BufferedInputStream and BufferedOutputStream',
                    'FileReader and FileWriter',
                    'DataInputStream and DataOutputStream',
                    'BufferedReader (using `readLine()`) and PrintWriter (using `println()`)'
                ],
                'answer' => 3, // D
                'explanation' => '`BufferedReader` provides `readLine()` and `PrintWriter` provides convenient line-oriented `println()` methods.',
            ],
            [
                'part' => 'Java I/O & Stream Concept',
                'text' => 'In computer programming, a Stream is abstractly defined as:',
                'options' => [
                    'A continuous sequence of data flowing from a source (producer) to a destination (consumer)',
                    'A fixed relational table on a database server',
                    'A physical Ethernet network cable',
                    'A hardware graphics acceleration card'
                ],
                'answer' => 0, // A
                'explanation' => 'A stream represents an abstraction of an ordered, sequential flow of bytes or characters between endpoints.',
            ],
            [
                'part' => 'Java OOP & Class Modifiers',
                'text' => 'A class declared with the `final` keyword in Java:',
                'options' => [
                    'Cannot be extended/inherited by any subclass, but can be instantiated to create objects',
                    'Cannot be instantiated with `new`',
                    'Contains only abstract methods',
                    'Can only have private constructors'
                ],
                'answer' => 0, // A
                'explanation' => '`final` classes terminate the inheritance hierarchy (cannot be subclassed) but can be instantiated normally.',
            ],
            [
                'part' => 'Java OOP & Class Modifiers',
                'text' => 'Classes that contain data fields and method definitions, but are declared with the `abstract` keyword and CANNOT be directly instantiated using the `new` operator, are:',
                'options' => ['Abstract classes', 'Final classes', 'Concrete classes', 'Anonymous classes'],
                'answer' => 0, // A
                'explanation' => 'Abstract classes serve as base templates and cannot be instantiated directly with `new`.',
            ],
            [
                'part' => 'Java OOP & Core Pillars',
                'text' => 'The object-oriented programming principle that enables a single interface or reference variable to represent and execute behaviors of different underlying object forms at runtime is:',
                'options' => ['Inheritance', 'Encapsulation', 'Data Abstraction', 'Polymorphism'],
                'answer' => 3, // D
                'explanation' => 'Polymorphism (Greek for "many forms") allows dynamic method dispatch on superclass references pointing to subclass objects.',
            ],
            [
                'part' => 'Java OOP & Method Modifiers',
                'text' => 'A method that is declared without an implementation body in a superclass, forcing concrete derived subclasses to provide the specific implementation, is an:',
                'options' => ['Instance method', 'Abstract method', 'Static method', 'Final method'],
                'answer' => 1, // B
                'explanation' => 'Abstract methods declare a method contract that concrete subclasses must override and implement.',
            ],
            [
                'part' => 'Java OOP & Casting',
                'text' => 'The type casting mechanism of casting an object reference down the inheritance hierarchy from a general Superclass type to a specific Subclass type is known as:',
                'options' => ['Up-casting', 'Down-casting', 'Method Overriding', 'Method Overloading'],
                'answer' => 1, // B
                'explanation' => 'Down-casting explicitly converts a superclass reference variable to a more specific subclass reference.',
            ],
        ];

        $labels = ['a', 'b', 'c', 'd', 'e'];
        $order = 1;

        DB::beginTransaction();
        try {
            foreach ($questions as $q) {
                $topicId = $getTopicId($q['part']);
                $correctIdx = $q['answer'];
                $correctText = $q['options'][$correctIdx] ?? ($q['options'][0] ?? '');

                $qId = DB::table('questions')->insertGetId([
                    'topic_id' => $topicId,
                    'question_text' => $q['text'],
                    'question_type' => 'multiple_choice',
                    'answer' => $correctText,
                    'explanation' => $q['explanation'],
                    'points' => 1,
                    'approved' => 1,
                    'created_by' => $userId,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                foreach ($q['options'] as $i => $optText) {
                    DB::table('question_options')->insert([
                        'question_id' => $qId,
                        'option_label' => $labels[$i] ?? null,
                        'option_text' => $optText,
                        'is_correct' => ($i === $correctIdx) ? 1 : 0,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                DB::table('exam_questions')->insert([
                    'exam_id' => $exam->id,
                    'question_id' => $qId,
                    'order_number' => $order++,
                    'points' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            DB::commit();
            $this->command->info('Successfully seeded ' . count($questions) . ' questions for Gondar University Mock Exam (Exam ID: ' . $exam->id . ').');
        } catch (\Throwable $e) {
            DB::rollBack();
            $this->command->error('Error seeding questions: ' . $e->getMessage());
            throw $e;
        }
    }
}

