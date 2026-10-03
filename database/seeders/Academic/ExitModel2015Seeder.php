<?php

namespace Database\Seeders\Academic;

use App\Models\Exam;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ExitModel2015Seeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Exit Model 2015 Examination...');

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

        // 2. Resolve or create Information Technology / Computer Science Department
        $departmentId = DB::table('departments')
            ->where('name', 'Information Technology')
            ->whereNull('deleted_at')
            ->value('id');

        if (!$departmentId) {
            $departmentId = DB::table('departments')->insertGetId([
                'name' => 'Information Technology',
                'abbreviation' => 'IT',
                'college_id' => 1,
                'exam_category_id' => $categoryId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $userId = DB::table('users')->value('id') ?? 1;

        // 3. Create or update the Exam record
        $exam = Exam::updateOrCreate(
            ['exam_title' => 'Exit Model 2015'],
            [
                'description' => 'Comprehensive Model Exit Examination 2015 covering Multimedia Systems, Information Security, Database Systems, Machine Learning & Data Mining, Knowledge Management, Software Engineering, Web Development, Computer Networks, and Information Retrieval.',
                'academic_year' => '2015 E.C.',
                'category_id' => $categoryId,
                'department_id' => $departmentId,
                'total_time' => 150,
                'is_active' => 1,
                'created_by' => $userId,
            ]
        );

        // 4. Topics helper cache
        $topicCache = [];
        $getTopicId = function (string $topicName) use (&$topicCache): int {
            if (isset($topicCache[$topicName])) {
                return $topicCache[$topicName];
            }

            // `topics` only has topic_name (no name / department_id / created_by columns).
            $tId = DB::table('topics')->where('topic_name', $topicName)->value('id');
            if (! $tId) {
                $tId = DB::table('topics')->insertGetId([
                    'topic_name' => $topicName,
                    'description' => $topicName . ' questions for exit examination.',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            $topicCache[$topicName] = $tId;
            return $tId;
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

        // 6. Questions definition
        $questions = [
            [
                'part' => 'Multimedia Systems & Audio/Video',
                'text' => "Which cannot be static media?",
                'options' => ['Alphanumeric data', 'Animation', 'Graphics', 'Still images'],
                'answer' => 1, // B
                'explanation' => "Animation is dynamic (time-dependent) media.",
            ],
            [
                'part' => 'Multimedia Systems & Audio/Video',
                'text' => "The presentation of a computer application incorporating media elements is:",
                'options' => ['Multimedia', 'Human machine interaction', 'Human computer interaction', 'Geographic information systems'],
                'answer' => 0, // A
                'explanation' => "Multimedia integrates text, graphics, video, animation, sound.",
            ],
            [
                'part' => 'Information Security & Cryptography',
                'text' => "Any event that results in a violation of CIA tenets is a:",
                'options' => ['Risk management', 'Authentication', 'Security breach', 'Access control'],
                'answer' => 2, // C
                'explanation' => "Security breach violates CIA.",
            ],
            [
                'part' => 'Information Systems & E-Business',
                'text' => "The primary IT infrastructure that supports e-business applications is:",
                'options' => ['Internet', 'Intranet'],
                'answer' => 1, // B
                'explanation' => "Intranet supports internal e-business.",
            ],
            [
                'part' => 'Database Systems & SQL',
                'text' => "How can we create database XY-company using SQL?",
                'options' => ['Create table XY-company;', 'Add database XY-company;', 'Create XY-company database;', 'Create database XY-company;'],
                'answer' => 3, // D
                'explanation' => "Create database XY-company;",
            ],
            [
                'part' => 'Machine Learning & Data Mining',
                'text' => "80%:20% partitioning is used for",
                'options' => ['Testing only', 'Testing and training respectively', 'None', 'Training and testing respectively'],
                'answer' => 3, // D
                'explanation' => "80% training, 20% testing.",
            ],
            [
                'part' => 'Artificial Intelligence & Knowledge Representation',
                'text' => "The inference mechanism used in semantic network is:",
                'options' => ['Syllogism', 'Association', 'Inheritance', 'Equivalence'],
                'answer' => 2, // C
                'explanation' => "Inheritance is used in semantic networks.",
            ],
            [
                'part' => 'IT Project Management & Strategic Alliances',
                'text' => "An inter-organizational relationship that affords strategic advantage",
                'options' => ['Strategic alliance', 'Outsourcing alliance', 'In-house alliance', 'None'],
                'answer' => 0, // A
                'explanation' => "Strategic alliance.",
            ],
            [
                'part' => 'IT Project Management & Operations',
                'text' => "The ratio of input facilities and outputs of new products is:",
                'options' => ['Efficiency', 'Productivity', 'Fertility', 'Quality'],
                'answer' => 1, // B
                'explanation' => "Productivity = outputs/inputs.",
            ],
            [
                'part' => 'Information Retrieval & Text Processing',
                'text' => "One is true about vector space model except",
                'options' => ['Similarity measurement', 'Uses 0 or 1 for absence/presence', 'Queries and documents as weighted vectors', 'Maps into term-document vector space'],
                'answer' => 1, // B
                'explanation' => "VSM uses weighted vectors, not binary 0/1.",
            ],
            [
                'part' => 'Object-Oriented Programming & Design',
                'text' => "A level of design visibility which can only be invoked by other methods in the class?",
                'options' => ['Public', 'Extended', 'Private', 'Protected'],
                'answer' => 2, // C
                'explanation' => "Private members accessible only within same class.",
            ],
            [
                'part' => 'IT Project Management & Team Dynamics',
                'text' => "In which phase of project team do heated discussions and struggle for leadership occur?",
                'options' => ['Norming', 'Performing', 'Storming', 'Forming'],
                'answer' => 2, // C
                'explanation' => "Storming phase = conflicts and leadership struggles.",
            ],
            [
                'part' => 'Software Engineering & Design Reviews',
                'text' => "Why software design work products need to be reviewed?",
                'options' => ['Clarity', 'Correctness', 'Completeness', 'All'],
                'answer' => 3, // D
                'explanation' => "All are reasons for review.",
            ],
            [
                'part' => 'Web Development & Client-Side Scripting',
                'text' => "Which JavaScript method accesses HTML element by id?",
                'options' => ['document.getElementById()', 'document.getElementByID()', 'document.ElementById()', 'document.getElementById'],
                'answer' => 0, // A
                'explanation' => "document.getElementById().",
            ],
            [
                'part' => 'Software Quality & Project Management',
                'text' => "Evaluating overall project performance to ensure quality standards is:",
                'options' => ['Quality planning', 'Quality analysis', 'Quality assurance', 'Quality control'],
                'answer' => 2, // C
                'explanation' => "Quality assurance.",
            ],
            [
                'part' => 'Information Retrieval & Text Processing',
                'text' => "Index terms which represent a document as searchable is:",
                'options' => ['Structures', 'Corpus', 'Vectors', 'Bag of words'],
                'answer' => 3, // D
                'explanation' => "Bag of words = collection of index terms.",
            ],
            [
                'part' => 'Information Theory & Data Compression',
                'text' => "A branch of information theory which minimizes information to be transmitted is:",
                'options' => ['Data compression', 'Data backup', 'Data recovery', 'Data restoration'],
                'answer' => 0, // A
                'explanation' => "Data compression reduces transmitted information.",
            ],
            [
                'part' => 'Programming Fundamentals & Data Types',
                'text' => "Which data type helps store Boolean expressions?",
                'options' => ['double', 'boolean', 'int', 'String'],
                'answer' => 1, // B
                'explanation' => "boolean stores true/false.",
            ],
            [
                'part' => 'Systems Analysis & Design',
                'text' => "Among the following one is false regarding system analysis.",
                'options' => ['Problem rather than solution', 'Separating system into components', 'Discovery of solution rather than invention', 'How to solve rather than what to solve'],
                'answer' => 3, // D
                'explanation' => "System analysis focuses on \"what\" not \"how\".",
            ],
            [
                'part' => 'Artificial Intelligence & Logic',
                'text' => "If A→B, Given A, output B. What inference method?",
                'options' => ['Modus Ponens', 'Resolution', 'Syllogism', 'Modus tollens'],
                'answer' => 0, // A
                'explanation' => "Modus Ponens.",
            ],
            [
                'part' => 'Information Systems & Enterprise Architecture',
                'text' => "Type of IS which processes business transactions and produces business documents:",
                'options' => ['Management information systems', 'Process control systems', 'Transaction processing systems', 'Management Support System'],
                'answer' => 2, // C
                'explanation' => "Transaction processing systems.",
            ],
            [
                'part' => 'Artificial Intelligence & Machine Learning',
                'text' => "A type of AI that tries to automate problems based on specific area is:",
                'options' => ['Weak AI', 'Strong AI', 'General AI', 'Deep AI'],
                'answer' => 0, // A
                'explanation' => "Weak AI (narrow AI) targets specific tasks.",
            ],
            [
                'part' => 'Multimedia Systems & Graphic Formats',
                'text' => "Most multimedia graphic formats use:",
                'options' => ['Lossy compression', 'Lossless compression', 'Uncompressed', 'None'],
                'answer' => 0, // A
                'explanation' => "Most use lossy (JPEG, MP3, MP4).",
            ],
            [
                'part' => 'Knowledge Management Systems',
                'text' => "How knowledge management facilitates employee learning?",
                'options' => ['Through externalization', 'By socialization and internalization', 'Via reduce employees', 'A and B'],
                'answer' => 3, // D
                'explanation' => "Externalization + socialization/internalization.",
            ],
            [
                'part' => 'Information Security & Remote Access',
                'text' => "Common threats in remote access domain?",
                'options' => ['Brute-force password attacks', 'Authorized remote access', 'Data leakage', 'A and C'],
                'answer' => 3, // D
                'explanation' => "Brute-force + data leakage.",
            ],
            [
                'part' => 'Artificial Intelligence & Expert Systems',
                'text' => "A knowledge based system contains one of the following except:",
                'options' => ['User interface', 'Knowledge', 'Inference engine', 'Data'],
                'answer' => 3, // D
                'explanation' => "KBS has UI, knowledge base, inference engine (not just \"data\").",
            ],
            [
                'part' => 'Programming Fundamentals & Control Structures',
                'text' => "Difference between do while loop and while loop?",
                'options' => ['While tests at top, do-while at bottom', 'Do-while executes at least once', 'Do-while tests at top', 'A and B'],
                'answer' => 3, // D
                'explanation' => "Both A and B are correct.",
            ],
            [
                'part' => 'Information Security & Identity Management',
                'text' => "Providing identifying information such as username is known as:",
                'options' => ['Authentication', 'Identification'],
                'answer' => 1, // B
                'explanation' => "Identification = providing identity.",
            ],
            [
                'part' => 'Human Resource Management & Job Design',
                'text' => "______ is job design technique which integrates tasks at same level horizontally.",
                'options' => ['Job enrichment', 'Job enlargement', 'Job redesign', 'None'],
                'answer' => 1, // B
                'explanation' => "Job enlargement = horizontal task integration.",
            ],
            [
                'part' => 'Information Security & Cryptography',
                'text' => "Using same key to encrypt and decrypt is:",
                'options' => ['Symmetric key ciphers', 'Asymmetric key cipher', 'Private key encryption', 'A and C'],
                'answer' => 3, // D
                'explanation' => "Symmetric = private key encryption.",
            ],
            [
                'part' => 'Computer Networks & Digital Media',
                'text' => "A type of digital convergence using physical network infrastructures is:",
                'options' => ['Service convergence', 'Market convergence', 'Network convergence', 'Industry convergence'],
                'answer' => 2, // C
                'explanation' => "Network convergence.",
            ],
            [
                'part' => 'Web Development & Client-Side Scripting',
                'text' => "Output of JavaScript code? (var IP = 10; IP *= 5;)",
                'options' => ['15', '50', '105', 'Undefined'],
                'answer' => 1, // B
                'explanation' => "The compound assignment IP *= 5 computes 10 * 5 = 50.",
            ],
            [
                'part' => 'Computer Networks & IP Addressing',
                'text' => "Full subnet mask for 172.16.5.10/28?",
                'options' => ['255.255.255.224', '255.255.255.240', '255.255.255.190', '255.255.255.248'],
                'answer' => 1, // B
                'explanation' => "/28 = 255.255.255.240.",
            ],
            [
                'part' => 'Web Development & Client-Side Scripting',
                'text' => "Which statement is correct about adding JavaScript to HTML?",
                'options' => ['onclick inside head or body', 'style tag', 'script tag can be in head or body', 'const keyword'],
                'answer' => 2, // C
                'explanation' => "<script> can be in head or body.",
            ],
            [
                'part' => 'Database Systems & Relational Model',
                'text' => "In database integrity if column does not accept null value, which integrity?",
                'options' => ['Entity integrity', 'Required data', 'Domain integrity', 'Referential integrity'],
                'answer' => 0, // A
                'explanation' => "Entity integrity = no NULL in primary key.",
            ],
            [
                'part' => 'Information Security & Risk Management',
                'text' => "Correct reason about problems of avoiding all security problems once for all?",
                'options' => ['Rapid innovation generates new vulnerabilities', 'Information security second thought', 'More effective attack techniques', 'All'],
                'answer' => 3, // D
                'explanation' => "All contribute to impossible \"solve once\" goal.",
            ],
            [
                'part' => 'Computer Networks & IP Addressing',
                'text' => "Allowing block of addresses to be split into several parts while acting like single network is called:",
                'options' => ['Internet Protocol', 'Classless Inter-Domain Routing', 'Subnetting', 'subnet mask'],
                'answer' => 2, // C
                'explanation' => "Subnetting.",
            ],
            [
                'part' => 'Computer Networks & IP Addressing',
                'text' => "Address: 192.16.5.1110/27. How many bits identify network and host?",
                'options' => ['27 network; 5 host', '29 network; 5 host', '30 network; 5 host', '5 network; 27 host'],
                'answer' => 0, // A
                'explanation' => "/27 = 27 network, 5 host bits.",
            ],
            [
                'part' => 'C++ Programming & Data Structures',
                'text' => "Correct syntax for defining structure in C++?",
                'options' => ['struct struct-name { int id; char name[15]; };', 'struct struct-name id: name[15];', 'structure struct-name char id: name[15];'],
                'answer' => 0, // A
                'explanation' => "Correct C++ struct syntax.",
            ],
            [
                'part' => 'Database Systems & SQL',
                'text' => "Which SQL statement is correct to create this table?",
                'options' => ['Create Employee table (...)', 'Add table Employee (...)', 'Create tables Employee (...)', 'Create table Employee (...)'],
                'answer' => 3, // D
                'explanation' => "CREATE TABLE Employee (...).",
            ],
            [
                'part' => 'Object-Oriented Programming & Inheritance',
                'text' => "Which is true about inheritance?",
                'options' => ['Superclass constructors are not inherited', 'has-a relationship via inheritance', 'Subclass redefines → overload', 'None'],
                'answer' => 0, // A
                'explanation' => "Constructors are NOT inherited.",
            ],
            [
                'part' => 'Programming Fundamentals & String Manipulation',
                'text' => "Which string method returns a new string that replaces first matching substring?",
                'options' => ['toUpperCase()', 'trim()', 'replace()'],
                'answer' => 2, // C
                'explanation' => "replace() substitutes substring.",
            ],
            [
                'part' => 'Computer Networks & IP Addressing',
                'text' => "Maximum number of IP addresses on subnet using 255.255.255.192?",
                'options' => ['62', '32', '55', '60'],
                'answer' => 0, // A
                'explanation' => "/26 = 2^6 - 2 = 62 usable hosts.",
            ],
            [
                'part' => 'Software Engineering & OOAD',
                'text' => "Typical input artifacts for object-oriented design?",
                'options' => ['Conceptual model', 'Use case', 'User interface', 'All'],
                'answer' => 3, // D
                'explanation' => "All are OOD input artifacts.",
            ],
            [
                'part' => 'Machine Learning & Ensemble Methods',
                'text' => "What is ensemble modeling in machine learning?",
                'options' => ['Combining multiple ML models', 'Combining statistical techniques', 'Use combination to decrease accuracy', 'A and B'],
                'answer' => 3, // D
                'explanation' => "A and B (combine models for better predictions).",
            ],
            [
                'part' => 'Artificial Intelligence & Intelligent Agents',
                'text' => "Anything that perceives environment through sensors and acts through actuators is:",
                'options' => ['Actor', 'Agent'],
                'answer' => 1, // B
                'explanation' => "Agent.",
            ],
            [
                'part' => 'Knowledge Management Systems',
                'text' => "Good reason for applying knowledge sharing systems?",
                'options' => ['Minimize profit', 'Increase customer gratification', 'Unhurried time to market', 'A and C'],
                'answer' => 1, // B
                'explanation' => "Increase customer satisfaction/retention.",
            ],
            [
                'part' => 'Information Theory & Data Compression',
                'text' => "Entropy coding algorithm which replaces sequence of same consecutive bytes with number of occurrences:",
                'options' => ['Run-length Encoding', 'Lempel-Ziv-Welch', 'Huffman', 'None'],
                'answer' => 0, // A
                'explanation' => "Run-length Encoding.",
            ],
            [
                'part' => 'Artificial Intelligence & Search Algorithms',
                'text' => "In (an) ______ searching strategies, agent uses information available during problem definition.",
                'options' => ['Depth First Search', 'Informed search', 'Uninformed search'],
                'answer' => 1, // B
                'explanation' => "Informed search uses domain knowledge.",
            ],
            [
                'part' => 'Human Resource Management & Job Design',
                'text' => "The process of rearranging tasks and responsibilities to better align roles with changing environment is:",
                'options' => ['Job rotation', 'Job redesign', 'Job enlargement', 'None'],
                'answer' => 1, // B
                'explanation' => "Job redesign.",
            ],
            [
                'part' => 'Artificial Intelligence Fundamentals',
                'text' => "What is Artificial Intelligence?",
                'options' => ['Systems that act like humans', 'Systems that think like humans', 'Systems that think rationally', 'All'],
                'answer' => 3, // D
                'explanation' => "All are AI definitions.",
            ],
            [
                'part' => 'IT Project Management & Risk Management',
                'text' => "Type of risks due to insufficient knowledge of development teams is:",
                'options' => ['Project risks', 'Business risks', 'Organizational risk', 'Technical risks'],
                'answer' => 3, // D
                'explanation' => "Technical risks.",
            ],
            [
                'part' => 'Programming Fundamentals & Loops',
                'text' => "Which code correct to sum odd integers between 1 and 99 using for statement?",
                'options' => ['sum=0; for(count=1; count<=99; count+=2) sum+=count;', 'sum=2; ...', 'sum=5; ...', 'None'],
                'answer' => 0, // A
                'explanation' => "sum=0; loop odds with count+=2.",
            ],
            [
                'part' => 'Database Systems & SQL',
                'text' => "Which SQL statement deletes all instances without deleting table?",
                'options' => ['TRUNCATE Employee table', 'DELETE Employee table:', 'DELETE Employee;', 'TRUNCATE table Employee'],
                'answer' => 3, // D
                'explanation' => "TRUNCATE table Employee.",
            ],
            [
                'part' => 'Information Retrieval & Evaluation Metrics',
                'text' => "A relevance judgment of query and document which relates to user's current needs is:",
                'options' => ['Situational', 'Subjective', 'Dynamic', 'Cognitive'],
                'answer' => 0, // A
                'explanation' => "Situational relevance.",
            ],
            [
                'part' => 'Data Mining & Machine Learning',
                'text' => "Which approaches of improving classification accuracy of class-imbalanced data works by resampling?",
                'options' => ['Ensemble techniques', 'Over sampling', 'Threshold moving', 'Under sampling'],
                'answer' => 1, // B
                'explanation' => "Over sampling and Under sampling.",
            ],
            [
                'part' => 'Database Systems & SQL',
                'text' => "Which SQL statement retrieves all records from table?",
                'options' => ['SELECT * from Employee;', 'SEARCH * from Employee;', 'SEARCH all from Employee;', 'RETRIEVE from Employee;'],
                'answer' => 0, // A
                'explanation' => "SELECT * from Employee;",
            ],
            [
                'part' => 'Knowledge Management & Expert Systems',
                'text' => "The process of building a knowledge base through extracting knowledge from domain expert is called:",
                'options' => ['Knowledge sharing', 'Knowledge engineering', 'Knowledge application', 'Knowledge storage'],
                'answer' => 1, // B
                'explanation' => "Knowledge engineering.",
            ],
            [
                'part' => 'Object-Oriented Programming & Access Modifiers',
                'text' => "A level of design visibility when method provides behavior needed internally within class hierarchy:",
                'options' => ['Private', 'Protected', 'Public', 'Extended'],
                'answer' => 1, // B
                'explanation' => "Protected.",
            ],
            [
                'part' => 'Software Engineering & Architecture Principles',
                'text' => "A measure of how much two items are interrelated is:",
                'options' => ['Cohesion', 'Driving', 'Linking', 'Coupling'],
                'answer' => 3, // D
                'explanation' => "Coupling.",
            ],
            [
                'part' => 'Multimedia Systems & User Interaction',
                'text' => "A type of multimedia in which user is given option of controlling elements is:",
                'options' => ['Hyper media', 'Lower media', 'Interactive multimedia', 'Traditional multimedia'],
                'answer' => 2, // C
                'explanation' => "Interactive multimedia.",
            ],
            [
                'part' => 'C++ Programming & File I/O',
                'text' => "Which file mode flags used for open a file for writing?",
                'options' => ['ios::app', 'ios::ate', 'ios::out', 'ios::in.'],
                'answer' => 2, // C
                'explanation' => "ios::out opens for writing.",
            ],
            [
                'part' => 'Data Mining & Statistical Analysis',
                'text' => "The process of finding data objects with behaviors significantly different from expectation is known as:",
                'options' => ['Binning', 'Visualization', 'Normalization', 'Outlier detection'],
                'answer' => 3, // D
                'explanation' => "Outlier detection.",
            ],
            [
                'part' => 'Programming Fundamentals & Standard Math Library',
                'text' => "How to calculate 2.5 raised to power of 3 using pow method?",
                'options' => ['Math.pow(2.5, 3)', 'Math.exp(2.5, 3)', 'Math.power(2.5, 3)', '2.5 ^ 3'],
                'answer' => 0, // A
                'explanation' => "Math.pow(2.5, 3) = 15.625.",
            ],
            [
                'part' => 'Web Development & Client-Side Scripting',
                'text' => "Output of script? (student.length for 5-element array)",
                'options' => ['2', '4', '6', '5'],
                'answer' => 3, // D
                'explanation' => "5.",
            ],
            [
                'part' => 'Organizational Behavior & Management',
                'text' => "Which refers an emotional response which employee has towards organization?",
                'options' => ['Strategic alignment', 'Organizational change', 'Organizational commitment', 'None'],
                'answer' => 2, // C
                'explanation' => "Organizational commitment.",
            ],
            [
                'part' => 'Programming Fundamentals & Type Systems',
                'text' => "The process that converts value of one data type to another is referred as:",
                'options' => ['Moving', 'Typecasting'],
                'answer' => 1, // B
                'explanation' => "Typecasting.",
            ],
            [
                'part' => 'Database Systems & ACID Properties',
                'text' => "In properties of database transaction, if all parts completed and committed. This refers to:",
                'options' => ['Durability', 'Atomicity', 'Isolation', 'Consistent'],
                'answer' => 1, // B
                'explanation' => "Atomicity = all-or-nothing.",
            ],
            [
                'part' => 'C++ Programming & Pointers',
                'text' => "In C++ programming, general syntax to declare pointer variable?",
                'options' => ['Data-type *var-name;', 'Data-type $var-name;', 'Data-type !var-name;', 'None'],
                'answer' => 0, // A
                'explanation' => "Data-type *var-name;",
            ],
            [
                'part' => 'Data Mining & Data Warehousing',
                'text' => "Among the following identify the one which is not incorporated from other domain in data mining?",
                'options' => ['Statistics', 'Visualization', 'Data warehouse', 'None'],
                'answer' => 2, // C
                'explanation' => "Data warehouse (data mining concept).",
            ],
            [
                'part' => 'Computer Networks & IPv4 Addressing',
                'text' => "Correct range of host addresses for Class C?",
                'options' => ['224.0.0.0 to 239.255.255.255', '128.0.0.0 to 191.255.255.255', '192.0.0.0 to 223.255.255.255', '1.0.0.0 to 127.255.255.255'],
                'answer' => 2, // C
                'explanation' => "192.0.0.0 to 223.255.255.255.",
            ],
            [
                'part' => 'Knowledge Management Systems',
                'text' => "Correct process of lessons learned system?",
                'options' => ['Verify → Collect → Disseminate → Store', 'Collect → Verify → Store → Disseminate', 'Collect → Verify → Disseminate → Store', 'Collect → Disseminate → Verify → Store'],
                'answer' => 1, // B
                'explanation' => "Collect → Verify → Store → Disseminate.",
            ],
            [
                'part' => 'E-Commerce & Digital Business Models',
                'text' => "Form of e-commerce where businesses develop electronic marketplaces to sell to consumers:",
                'options' => ['Consumer-to-Consumer', 'Business-to-Consumer', 'Business-to-Business', 'All'],
                'answer' => 1, // B
                'explanation' => "Business-to-Consumer (B2C).",
            ],
            [
                'part' => 'Organizational Behavior & Leadership',
                'text' => "How employee commitment can be encouraged?",
                'options' => ['By working together', 'By respecting employee need', 'By having fun', 'All'],
                'answer' => 3, // D
                'explanation' => "All encourage commitment.",
            ],
            [
                'part' => 'Software Quality & Metrics',
                'text' => "The totality of characteristics of an entity that bear on its ability to satisfy needs is:",
                'options' => ['Quality', 'Efficiency', 'Fertility', 'Productivity'],
                'answer' => 0, // A
                'explanation' => "Quality.",
            ],
            [
                'part' => 'IT Project Management & Cost Management',
                'text' => "Aggregating estimated costs of individual activities to establish a cost baseline is:",
                'options' => ['Cost planning', 'Cost Budgeting', 'Cost Control', 'Cost Estimating'],
                'answer' => 1, // B
                'explanation' => "Cost Budgeting.",
            ],
            [
                'part' => 'Data Mining & Machine Learning',
                'text' => "Correct about barriers to use of data mining techniques?",
                'options' => ['Lack of dataset', 'Unlimited computing power', 'Availability of dataset', 'None'],
                'answer' => 0, // A
                'explanation' => "Lack of dataset is a barrier.",
            ],
            [
                'part' => 'Computer Networks & IP Addressing',
                'text' => "Number of hosts per subnet for subnet masks 255.128.0.0?",
                'options' => ['2^25', '2^24 - 2'],
                'answer' => 1, // B
                'explanation' => "2^23 - 2 (based on /9 mask).",
            ],
            [
                'part' => 'Object-Oriented Programming & Java',
                'text' => "Methods that are not interface methods and do not provide implementations must be declared using keyword:",
                'options' => ['Class', 'Float', 'abstract', 'Object'],
                'answer' => 2, // C
                'explanation' => "abstract.",
            ],
            [
                'part' => 'Programming Fundamentals & Arrays',
                'text' => "If you want to assign value 3.333 to array element 6 which is correct?",
                'options' => ['Fractions[5] = 3.333', 'fractions[1] = 3.333', 'fractions[6] = 3.333', 'None'],
                'answer' => 0, // A
                'explanation' => "0-based index 5 = element 6.",
            ],
            [
                'part' => 'Programming Fundamentals & Identifiers',
                'text' => "Which is invalid identifier in Java?",
                'options' => ['m_inputField1', '_value', 'Welcome1', '7button7'],
                'answer' => 3, // D
                'explanation' => "Cannot start with digit.",
            ],
            [
                'part' => 'Database Systems & SQL',
                'text' => "Which SQL statement deletes attribute Sex?",
                'options' => ['DROP column Sex ALTER table Employee;', 'Employee DROP column Sex ALTER table;', 'ALTER table Employee DROP column Sex;', 'Sex ALTER table Employee DROP column;'],
                'answer' => 2, // C
                'explanation' => "ALTER TABLE Employee DROP COLUMN Sex;.",
            ],
            [
                'part' => 'IT Project Management & Schedule Management',
                'text' => "Process necessary for identifying and documenting dependencies among schedule activities is:",
                'options' => ['Schedule Development', 'Activity Definition', 'Activity Sequencing', 'Activity Resource Estimating'],
                'answer' => 2, // C
                'explanation' => "Activity Sequencing.",
            ],
            [
                'part' => 'Programming Fundamentals & Expressions',
                'text' => "Equivalent code for N *= 25?",
                'options' => ['N = N * 25', 'N = N % 25 * 25', 'N = N % 25', 'N = N % 25 N'],
                'answer' => 0, // A
                'explanation' => "N = N * 25.",
            ],
            [
                'part' => 'Knowledge Management Systems',
                'text' => "From characteristics of knowledge which has consequences for design of KM system?",
                'options' => ['Transfer of knowledge', 'Economic differences to information', 'Protection of knowledge', 'All'],
                'answer' => 3, // D
                'explanation' => "All.",
            ],
            [
                'part' => 'Multimedia Systems & Digital Media',
                'text' => "Most basic element of multimedia which is broad term for something containing words:",
                'options' => ['Animation', 'Audio', 'Text', 'Video'],
                'answer' => 2, // C
                'explanation' => "Text.",
            ],
            [
                'part' => 'Information Retrieval & Evaluation Metrics',
                'text' => "Why evaluating information retrieval system is required?",
                'options' => ['Identify techniques that work', 'Check if system is right', 'Check if it is right system', 'All'],
                'answer' => 3, // D
                'explanation' => "All.",
            ],
            [
                'part' => 'Web Development & Client-Side Scripting',
                'text' => "If you don't specify angle brackets (< >) for a tag, browser treats HTML tag name as:",
                'options' => ['Stylesheet', 'HTML element', 'HTML tag', 'Simple Text'],
                'answer' => 3, // D
                'explanation' => "Simple Text.",
            ],
            [
                'part' => 'Information Security & Social Engineering',
                'text' => "Which is true about techniques to reduce impact of social engineering?",
                'options' => ['Be careful with remote access; use weak validation', 'Enforce strict policy', 'Ensure employees educated', 'B and C'],
                'answer' => 3, // D
                'explanation' => "B and C.",
            ],
            [
                'part' => 'Artificial Intelligence & Neural Networks',
                'text' => "Which is not correct about artificial neural network (ANN)?",
                'options' => ['Inspired by brain', 'Large number of neurons', 'Short training times', 'None'],
                'answer' => 2, // C
                'explanation' => "NNs require long training times.",
            ],
            [
                'part' => 'Programming Fundamentals & Operators',
                'text' => "Which is not logical operator?",
                'options' => ['and', 'or', '==', 'None'],
                'answer' => 2, // C
                'explanation' => "== is comparison, not logical.",
            ],
            [
                'part' => 'Web Development & Client-Side Scripting',
                'text' => "Which statements are true about purpose of adding JavaScript to HTML?",
                'options' => ['Submit HTML form', 'Perform complex math', 'Validate user input', 'All'],
                'answer' => 3, // D
                'explanation' => "All.",
            ],
            [
                'part' => 'Human Resource Management & Training',
                'text' => "Type of training that trains someone on how to better communicate and negotiate is:",
                'options' => ['Safety training', 'Soft skills training', 'Quality training', 'Technology training'],
                'answer' => 1, // B
                'explanation' => "Soft skills training.",
            ],
            [
                'part' => 'Data Management & Governance',
                'text' => "Process and procedure organizations use to manage, utilize, and protect data is:",
                'options' => ['Process governance', 'Quality governance', 'Data governance', 'Policy governance'],
                'answer' => 2, // C
                'explanation' => "Data governance.",
            ],
            [
                'part' => 'IT Project Management & Outsourcing',
                'text' => "Among the following, one can be outsourced.",
                'options' => ['System development', 'Data entry and data conversion', 'Web site design and web hosting', 'All'],
                'answer' => 3, // D
                'explanation' => "All can be outsourced.",
            ],
            [
                'part' => 'Information Security & Risk Assessment',
                'text' => "Which is example of vulnerabilities in company?",
                'options' => ['Terrorist', 'Flaw in software package or hardware', 'Hacker', 'Financial loss'],
                'answer' => 1, // B
                'explanation' => "Flaw = vulnerability.",
            ],
            [
                'part' => 'Information Retrieval & Evaluation Metrics',
                'text' => "Depend on table what is precision of Doc.45?",
                'options' => ['0.20', '0.50', '0.67', '0.10'],
                'answer' => 2, // C
                'explanation' => "2/3 = 0.67.",
            ],
            [
                'part' => 'Information Retrieval & Evaluation Metrics',
                'text' => "Depend on table what is recall of Doc.8?",
                'options' => ['0.20', '0.44', '0.50', '0.40'],
                'answer' => 1, // B
                'explanation' => "4/9 = 0.44.",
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
            $this->command->info('Successfully seeded ' . count($questions) . ' questions for Exit Model 2015 (Exam ID: ' . $exam->id . ').');
        } catch (\Throwable $e) {
            DB::rollBack();
            $this->command->error('Error seeding questions: ' . $e->getMessage());
            throw $e;
        }
    }
}

