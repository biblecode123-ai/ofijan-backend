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
            ->where('topic_name', 'Information Technology')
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

        // 6. Questions definition
        $questions = [
            [
                'part' => 'Multimedia Systems & Audio/Video',
                'text' => 'Which one of the following cannot be static media?',
                'options' => ['Alphanumeric data', 'Animation', 'Graphics', 'Still images'],
                'answer' => 1, // B
                'explanation' => 'Animation is dynamic (time-dependent) continuous media, whereas text, graphics, and still images are static media.',
            ],
            [
                'part' => 'Multimedia Systems & Audio/Video',
                'text' => 'The presentation of a (usually interactive) computer application, incorporating media elements such as text, graphics, video, animation and sound on a computer is:',
                'options' => ['Multimedia', 'Human machine interaction', 'Human computer interaction', 'Geographic information systems'],
                'answer' => 0, // A
                'explanation' => 'Multimedia refers to the integration of text, graphics, video, animation, and audio into computer-driven applications.',
            ],
            [
                'part' => 'Information Security & Cryptography',
                'text' => 'Any event that results in a violation of any of the confidentiality, integrity, or availability (CIA) security tenets is a:',
                'options' => ['Risk management', 'Authentication', 'Security breach', 'Access control'],
                'answer' => 2, // C
                'explanation' => 'A security breach is an incident that leads to unauthorized access, compromise, or violation of CIA triad security principles.',
            ],
            [
                'part' => 'Information Systems & E-Business',
                'text' => 'The primary information technology infrastructure that supports the e-business applications inside of many companies is:',
                'options' => ['Internet', 'Intranet', 'Extranet', 'Public switched network'],
                'answer' => 1, // B
                'explanation' => 'An intranet is a private internal enterprise network infrastructure supporting internal operations, communication, and e-business applications.',
            ],
            [
                'part' => 'Database Systems & SQL',
                'text' => 'If we say the Employee table is created under a database called XY-company; how can we create this database using an SQL statement?',
                'options' => ['Create table XY-company;', 'Add database XY-company;', 'Create XY-company database;', 'Create database XY-company;'],
                'answer' => 3, // D
                'explanation' => 'The SQL statement to create a new database is `CREATE DATABASE database_name;`.',
            ],
            [
                'part' => 'Machine Learning & Data Mining',
                'text' => 'If you randomly partition the dataset into two non-overlapping parts like 80% : 20%, these two parts are used for:',
                'options' => ['Testing only', 'Testing and training respectively', 'Validation only', 'Training and testing respectively'],
                'answer' => 3, // D
                'explanation' => 'In standard machine learning holdout evaluation, the larger fraction (80%) is used for model training and the remaining 20% is used for testing/evaluation.',
            ],
            [
                'part' => 'Artificial Intelligence & Knowledge Representation',
                'text' => 'The inference mechanism that is used in knowledge represented using a semantic network is:',
                'options' => ['Syllogism', 'Association', 'Inheritance', 'Equivalence'],
                'answer' => 2, // C
                'explanation' => 'Semantic networks use property and relation inheritance along `is-a` and `has-a` taxonomic hierarchies as their primary inference mechanism.',
            ],
            [
                'part' => 'IT Project Management & Strategic Alliances',
                'text' => 'An inter-organizational relationship that affords one or more companies in the relationship a strategic advantage is called a:',
                'options' => ['Strategic alliance', 'Outsourcing alliance', 'In-house alliance', 'Vendor lock-in'],
                'answer' => 0, // A
                'explanation' => 'A strategic alliance is a formal cooperative relationship between organizations to achieve mutual strategic competitive advantages.',
            ],
            [
                'part' => 'IT Project Management & Operations',
                'text' => 'The ratio of input facilities and resources to the outputs of new products and services in a project/enterprise is:',
                'options' => ['Efficiency', 'Productivity', 'Fertility', 'Quality'],
                'answer' => 1, // B
                'explanation' => 'Productivity is defined as the measure of output goods/services generated per unit of resource input.',
            ],
            [
                'part' => 'Information Retrieval & Text Processing',
                'text' => 'Among the following, all are true about the vector space model of an information retrieval system EXCEPT:',
                'options' => [
                    'Similarity measurement (e.g. Cosine similarity) is used to rank documents by closeness of vectors to the query',
                    'It strictly uses binary 0 or 1 for absence or presence of documents',
                    'Queries and documents are represented as term weighted vectors (e.g. TF-IDF)',
                    'It maps documents and queries into a high-dimensional term-document vector space'
                ],
                'answer' => 1, // B
                'explanation' => 'The vector space model uses continuous real-valued weights (such as TF-IDF) rather than strict binary 0/1 values (which characterizes the Boolean model).',
            ],
            [
                'part' => 'Object-Oriented Programming & Design',
                'text' => 'A level of design visibility which can only be invoked by methods within the class in which it is defined, and is NOT accessible by subclasses, is:',
                'options' => ['Public', 'Extended', 'Private', 'Protected'],
                'answer' => 2, // C
                'explanation' => '`private` access modifier restricts visibility strictly to the declaring class, hiding it from subclasses and outside classes.',
            ],
            [
                'part' => 'IT Project Management & Team Dynamics',
                'text' => 'In which Tuckman team development phase do heated discussions, conflict over roles, and struggles for team leadership occur?',
                'options' => ['Norming', 'Performing', 'Storming', 'Forming'],
                'answer' => 2, // C
                'explanation' => 'In Tuckman\'s stages of group development, the Storming phase is marked by interpersonal conflict, differing opinions, and competition for leadership.',
            ],
            [
                'part' => 'Software Engineering & Design Reviews',
                'text' => 'Why are software design work products required to be reviewed at each stage of design?',
                'options' => ['Clarity', 'Correctness', 'Completeness', 'All of the above'],
                'answer' => 3, // D
                'explanation' => 'Design reviews verify clarity, correctness, architectural consistency, and completeness before coding begins.',
            ],
            [
                'part' => 'Web Development & Client-Side Scripting',
                'text' => 'Which JavaScript DOM method is used to access an HTML element by its unique identifier attribute?',
                'options' => ['document.getElementById()', 'document.getElementByID()', 'document.ElementById()', 'document.getElementById'],
                'answer' => 0, // A
                'explanation' => '`document.getElementById(\'id\')` is the exact, case-sensitive JavaScript DOM method.',
            ],
            [
                'part' => 'Software Quality & Project Management',
                'text' => 'Evaluating overall project performance on a regular basis to provide confidence that the project will satisfy the relevant quality standards is:',
                'options' => ['Quality planning', 'Quality analysis', 'Quality assurance', 'Quality control'],
                'answer' => 2, // C
                'explanation' => 'Quality Assurance (QA) is the systematic process of evaluating project processes and performance to ensure quality standards are met.',
            ],
            [
                'part' => 'Information Retrieval & Text Processing',
                'text' => 'In an Information Retrieval system, representing a document as an unordered collection of index terms and word frequencies is known as:',
                'options' => ['Structures', 'Corpus', 'Vectors', 'Bag of words'],
                'answer' => 3, // D
                'explanation' => 'The Bag of Words (BoW) model represents text by word occurrences, disregarding grammar and word order.',
            ],
            [
                'part' => 'Information Theory & Data Compression',
                'text' => 'A branch of information theory and computer science that reduces the volume of data required to represent and transmit information is:',
                'options' => ['Data compression', 'Data backup', 'Data recovery', 'Data restoration'],
                'answer' => 0, // A
                'explanation' => 'Data compression encodes data using fewer bits than original representation to minimize storage and transmission bandwidth.',
            ],
            [
                'part' => 'Programming Fundamentals & Data Types',
                'text' => 'If you want to store and manipulate truth-value logical expressions in a program, which data type is used?',
                'options' => ['double', 'boolean', 'int', 'String'],
                'answer' => 1, // B
                'explanation' => 'The `boolean` (or `bool`) data type represents the two truth values: `true` and `false`.',
            ],
            [
                'part' => 'Systems Analysis & Design',
                'text' => 'Among the following, which statement is FALSE regarding systems analysis?',
                'options' => [
                    'It focuses on understanding the problem space rather than specifying the technical solution',
                    'It is the process of dissecting a system into its constituent components',
                    'It is about problem discovery and requirement gathering',
                    'It is all about how to technically construct the system rather than what business problem to solve'
                ],
                'answer' => 3, // D
                'explanation' => 'Systems analysis focuses on "what" needs to be done (requirements), whereas systems design focuses on "how" to implement the technical solution.',
            ],
            [
                'part' => 'Artificial Intelligence & Logic',
                'text' => 'Suppose A → B where A and B are propositions. Given that A is true, inferring that B is true uses which rule of inference?',
                'options' => ['Modus Ponens', 'Resolution', 'Syllogism', 'Modus Tollens'],
                'answer' => 0, // A
                'explanation' => 'Modus Ponens states: If statement A implies B (A → B) and premise A is true, then conclusion B necessarily holds.',
            ],
            [
                'part' => 'Information Systems & Enterprise Architecture',
                'text' => 'A type of information system that processes operational business transactions, updates transactional databases, and produces routine operational documents is:',
                'options' => ['Management Information System (MIS)', 'Process Control System (PCS)', 'Transaction Processing System (TPS)', 'Decision Support System (DSS)'],
                'answer' => 2, // C
                'explanation' => 'Transaction Processing Systems (TPS) handle routine daily operational business transactions (e.g. sales, payroll, reservations).',
            ],
            [
                'part' => 'Artificial Intelligence & Machine Learning',
                'text' => 'A category of AI designed to handle specific, narrow domain problems without general human reasoning capability is termed as:',
                'options' => ['Weak AI (Narrow AI)', 'Strong AI', 'General AI (AGI)', 'Deep Superintelligence'],
                'answer' => 0, // A
                'explanation' => 'Weak AI (or Narrow AI) is focused on performing dedicated specific tasks (e.g., chess engine, spam filter, image classifier).',
            ],
            [
                'part' => 'Multimedia Systems & Graphic Formats',
                'text' => 'Most continuous-tone multimedia image and streaming media formats (like JPEG, MP3, MPEG) primarily use:',
                'options' => ['Lossy compression', 'Lossless compression', 'Uncompressed raw format', 'Run-length only compression'],
                'answer' => 0, // A
                'explanation' => 'Lossy compression achieves high compression ratios by discarding perceptual redundancies that are imperceptible to human vision/hearing.',
            ],
            [
                'part' => 'Knowledge Management Systems',
                'text' => 'According to the SECI knowledge creation model (Nonaka & Takeuchi), how does knowledge management facilitate employee learning?',
                'options' => ['Through externalization', 'By socialization and internalization', 'Via workforce reduction', 'Through externalization, socialization, combination, and internalization (A and B)'],
                'answer' => 3, // D
                'explanation' => 'The SECI model consists of Socialization, Externalization, Combination, and Internalization to facilitate enterprise learning.',
            ],
            [
                'part' => 'Information Security & Remote Access',
                'text' => 'Which of the following are common security threats and vulnerabilities in the remote access domain of an IT infrastructure?',
                'options' => [
                    'Brute-force password and dictionary attacks on authentication endpoints',
                    'Strict multi-factor authentication policies',
                    'Data leakage from unencrypted sessions or lost client mobile devices',
                    'Both A and C are major remote access threats'
                ],
                'answer' => 3, // D
                'explanation' => 'Remote access domains are vulnerable to brute-force credential attacks, eavesdropping, and data loss/leakage on remote end devices.',
            ],
            [
                'part' => 'Artificial Intelligence & Expert Systems',
                'text' => 'A classical Knowledge-Based System (KBS) architecture contains all of the following core components EXCEPT:',
                'options' => ['User interface', 'Knowledge base', 'Inference engine', 'Unstructured arbitrary raw data table'],
                'answer' => 3, // D
                'explanation' => 'A Knowledge-Based System fundamentally consists of a Knowledge Base, Inference Engine, and User Interface/Explanation Facility.',
            ],
            [
                'part' => 'Programming Fundamentals & Control Structures',
                'text' => 'What is the primary operational difference between a `while` loop and a `do...while` loop?',
                'options' => [
                    'A `while` loop tests its condition at the entry point (top), whereas a `do...while` loop tests at the exit point (bottom)',
                    'A `do...while` loop guarantees execution of its body at least once, whereas a `while` loop may execute zero times',
                    'A `while` loop cannot use boolean conditions',
                    'Both A and B are true'
                ],
                'answer' => 3, // D
                'explanation' => '`while` is a pre-test loop (may execute 0 times); `do-while` is a post-test loop (always executes at least once).',
            ],
            [
                'part' => 'Information Security & Identity Management',
                'text' => 'The process of a user presenting identifying information (such as a username, account ID, or badge number) to a system is known as:',
                'options' => ['Authentication', 'Identification', 'Authorization', 'Accounting'],
                'answer' => 1, // B
                'explanation' => 'Identification is the assertion of identity (who you claim to be); Authentication is the verification of that claim (proof via password, certificate, biometric).',
            ],
            [
                'part' => 'Human Resource Management & Job Design',
                'text' => 'A job design strategy that combines multiple different tasks at the same organizational level (horizontal expansion) to an employee\'s duties is:',
                'options' => ['Job enrichment', 'Job enlargement', 'Job rotation', 'Job specification'],
                'answer' => 1, // B
                'explanation' => 'Job enlargement expands the number of tasks horizontally at the same level, whereas job enrichment adds depth and autonomy vertically.',
            ],
            [
                'part' => 'Information Security & Cryptography',
                'text' => 'Using the identical secret key to encrypt plaintext and decrypt ciphertext is referred to as:',
                'options' => ['Symmetric key cryptography', 'Asymmetric key cryptography', 'Private/Secret key encryption', 'Both A and C are correct'],
                'answer' => 3, // D
                'explanation' => 'Symmetric-key cryptography (also called secret-key or private-key cryptography) uses the same key for both encryption and decryption.',
            ],
            [
                'part' => 'Computer Networks & Digital Media',
                'text' => 'A type of digital convergence involving the shared utilization of physical network infrastructure (such as broadband cables, fiber optics, routers) for voice, video, and data is:',
                'options' => ['Service convergence', 'Market convergence', 'Network convergence', 'Industry convergence'],
                'answer' => 2, // C
                'explanation' => 'Network convergence is the coexistence and consolidation of telephone, video, and data communication over a single shared IP network infrastructure.',
            ],
            [
                'part' => 'Web Development & Client-Side Scripting',
                'text' => 'What is the output rendered by the following JavaScript snippet: `var IP = 10; IP *= 5; document.getElementById("Exitexam").innerHTML = IP;`?',
                'options' => ['15', '50', '105', 'Undefined'],
                'answer' => 1, // B
                'explanation' => 'The compound multiplication assignment `IP *= 5` calculates `10 * 5 = 50`.',
            ],
            [
                'part' => 'Computer Networks & IP Addressing',
                'text' => 'What is the dotted decimal subnet mask for the IPv4 prefix length 172.16.5.10/28?',
                'options' => ['255.255.255.224', '255.255.255.240', '255.255.255.192', '255.255.255.248'],
                'answer' => 1, // B
                'explanation' => '/28 has 28 contiguous 1-bits: 24 bits = 255.255.255.0, plus 4 bits in 4th octet (128+64+32+16 = 240) -> 255.255.255.240.',
            ],
            [
                'part' => 'Web Development & Client-Side Scripting',
                'text' => 'Which statement is correct about embedding JavaScript into an HTML document?',
                'options' => [
                    'The `<script>` tag can be placed inside either the `<head>` or `<body>` element',
                    'JavaScript can only be written inside external CSS files',
                    'JavaScript must strictly reside in the `<title>` tag',
                    'The `<onclick>` tag replaces the `<html>` root'
                ],
                'answer' => 0, // A
                'explanation' => '`<script>` tags can be positioned within the `<head>` or at the bottom of the `<body>` of an HTML document.',
            ],
            [
                'part' => 'Database Systems & Relational Model',
                'text' => 'In relational database integrity rules, the constraint that prohibits Primary Key columns from containing NULL values is known as:',
                'options' => ['Entity integrity', 'Referential integrity', 'Domain integrity', 'User-defined integrity'],
                'answer' => 0, // A
                'explanation' => 'Entity Integrity states that every base relation must have a primary key and no primary key attribute can be NULL.',
            ],
            [
                'part' => 'Information Security & Risk Management',
                'text' => 'Why is it practically impossible to eliminate all security vulnerabilities permanently in modern information systems?',
                'options' => [
                    'Continuous innovation introduces new technologies with unforeseen vulnerabilities',
                    'Threat actors continuously develop more sophisticated tools and exploits',
                    'Security is often retrofitted rather than designed into systems from the start',
                    'All of the above factors contribute'
                ],
                'answer' => 3, // D
                'explanation' => 'Emerging technologies, evolving attacker capabilities, human factors, and complexity make total permanent security unattainable.',
            ],
            [
                'part' => 'Computer Networks & IP Addressing',
                'text' => 'The network engineering practice of dividing a large IP address block into smaller, distinct sub-networks for internal routing efficiency is called:',
                'options' => ['Supernetting', 'Network Address Translation', 'Subnetting', 'Encapsulation'],
                'answer' => 2, // C
                'explanation' => 'Subnetting partitions a single large network address space into multiple logical subnetworks.',
            ],
            [
                'part' => 'Computer Networks & IP Addressing',
                'text' => 'Given the CIDR notation 192.16.5.110/27, how many bits are used for the Network ID and Host ID respectively?',
                'options' => [
                    '27 bits identify the network; 5 bits identify the host',
                    '24 bits identify the network; 8 bits identify the host',
                    '29 bits identify the network; 3 bits identify the host',
                    '5 bits identify the network; 27 bits identify the host'
                ],
                'answer' => 0, // A
                'explanation' => 'IPv4 addresses have 32 total bits. /27 designates 27 network prefix bits and 32 - 27 = 5 host bits.',
            ],
            [
                'part' => 'C++ Programming & Data Structures',
                'text' => 'Which of the following is the valid syntax for defining a `struct` in C++?',
                'options' => [
                    'struct Student { int id; char name[15]; };',
                    'structure Student { int id; char name[15]; }',
                    'struct Student ( int id, char name[15] );',
                    'define struct Student { int id; char name[15]; }'
                ],
                'answer' => 0, // A
                'explanation' => 'In C++, structures are defined using `struct StructName { member declarations; };` ending with a semicolon.',
            ],
            [
                'part' => 'Database Systems & SQL',
                'text' => 'Which SQL DDL statement is valid for creating an Employee table?',
                'options' => [
                    'Create Employee table (ID int, First_Name varchar(25), Last_Name varchar(25), Sex char(1));',
                    'Add table Employee (ID int, First_Name varchar(25), Last_Name varchar(25), Sex char(1));',
                    'CREATE TABLE Employee (ID int, First_Name varchar(25), Last_Name varchar(25), Sex char(1));',
                    'Make Table Employee (ID int, First_Name varchar(25));'
                ],
                'answer' => 2, // C
                'explanation' => 'The standard SQL syntax is `CREATE TABLE TableName (column1 datatype, column2 datatype, ...);`.',
            ],
            [
                'part' => 'Object-Oriented Programming & Inheritance',
                'text' => 'Which of the following statements is TRUE regarding object-oriented inheritance in Java/C++?',
                'options' => [
                    'Superclass constructors are NOT inherited as class members by subclasses',
                    'A "has-a" relationship is modeled using inheritance',
                    'Subclasses can directly access private fields of their parent without getter/setter methods',
                    'Constructors are inherited automatically in public inheritance'
                ],
                'answer' => 0, // A
                'explanation' => 'Constructors belong uniquely to the class that declares them and are invoked (via `super()`), not inherited as class members.',
            ],
            [
                'part' => 'Programming Fundamentals & String Manipulation',
                'text' => 'In standard string libraries (Java, Python, JS), which method returns a new string where matching character patterns or substrings are substituted?',
                'options' => ['toUpperCase()', 'trim()', 'replace()', 'substring()'],
                'answer' => 2, // C
                'explanation' => 'The `replace()` (or `replaceAll()`) method substitutes occurrences of target characters/substrings with a replacement string.',
            ],
            [
                'part' => 'Computer Networks & IP Addressing',
                'text' => 'What is the maximum number of assignable host IP addresses on a subnet using the 255.255.255.192 (/26) subnet mask?',
                'options' => ['62', '64', '30', '126'],
                'answer' => 0, // A
                'explanation' => 'A /26 subnet leaves 6 host bits ($2^6 = 64$ total addresses). Subtracting 2 for Network ID and Broadcast yields 62 usable host addresses.',
            ],
            [
                'part' => 'Software Engineering & OOAD',
                'text' => 'Which of the following represent typical input analysis artifacts used when constructing an Object-Oriented Design (OOD)?',
                'options' => ['Domain / Conceptual model', 'Use case descriptions and scenarios', 'User interface prototypes', 'All of the above'],
                'answer' => 3, // D
                'explanation' => 'OOD uses domain models, use cases, UI requirements, and interaction specifications as core inputs.',
            ],
            [
                'part' => 'Machine Learning & Ensemble Methods',
                'text' => 'What is ensemble modeling in machine learning?',
                'options' => [
                    'Combining multiple learning algorithms or models to obtain better predictive performance than any individual constituent model',
                    'Aggregating statistical models to produce a robust consensus prediction',
                    'A technique to intentionally decrease model accuracy',
                    'Both A and B accurately describe ensemble modeling'
                ],
                'answer' => 3, // D
                'explanation' => 'Ensemble methods (like Bagging, Boosting, Random Forests) combine diverse models to improve generalization and predictive accuracy.',
            ],
            [
                'part' => 'Artificial Intelligence & Intelligent Agents',
                'text' => 'In Artificial Intelligence, an entity that perceives its environment through sensors and acts upon that environment via actuators is an:',
                'options' => ['Actor', 'Agent', 'Automaton', 'Algorithm'],
                'answer' => 1, // B
                'explanation' => 'Russell & Norvig define an Intelligent Agent as anything that perceives its environment through sensors and acts upon it through actuators.',
            ],
            [
                'part' => 'Knowledge Management Systems',
                'text' => 'Which of the following is a major business justification for implementing organizational knowledge sharing systems?',
                'options' => [
                    'To reduce corporate profitability',
                    'To increase customer satisfaction, employee productivity, and organizational retention of expertise',
                    'To lengthen product time-to-market',
                    'To restrict communication between departments'
                ],
                'answer' => 1, // B
                'explanation' => 'Knowledge management systems retain intellectual capital, prevent knowledge loss, and accelerate innovation and customer satisfaction.',
            ],
            [
                'part' => 'Information Theory & Data Compression',
                'text' => 'A lossless data compression algorithm that replaces consecutive sequences of identical data bytes with a single data value and count is:',
                'options' => ['Run-Length Encoding (RLE)', 'Lempel-Ziv-Welch (LZW)', 'Huffman Coding', 'Arithmetic Coding'],
                'answer' => 0, // A
                'explanation' => 'Run-Length Encoding (RLE) compresses consecutive repeating identical data values (runs) into value-count pairs.',
            ],
            [
                'part' => 'Artificial Intelligence & Search Algorithms',
                'text' => 'Search strategies in AI that utilize domain-specific heuristic knowledge beyond the problem definition to guide pathfinding are known as:',
                'options' => ['Uninformed (Blind) Search', 'Informed (Heuristic) Search', 'Depth-First Search', 'Breadth-First Search'],
                'answer' => 1, // B
                'explanation' => 'Informed (heuristic) search algorithms (like A* and Greedy Best-First) evaluate candidate states using heuristic evaluation functions.',
            ],
            [
                'part' => 'Human Resource Management & Job Design',
                'text' => 'The organizational process of restructuring tasks, workflows, and responsibilities to better adapt to evolving business environments is:',
                'options' => ['Job rotation', 'Job redesign', 'Job enlargement', 'Job stagnation'],
                'answer' => 1, // B
                'explanation' => 'Job redesign alters jobs to enhance productivity, job satisfaction, and alignment with new organizational requirements.',
            ],
            [
                'part' => 'Artificial Intelligence Fundamentals',
                'text' => 'Artificial Intelligence is broadly defined and categorized in computer science as:',
                'options' => [
                    'Systems that think like humans',
                    'Systems that act like humans (Turing test approach)',
                    'Systems that think and act rationally (Rational Agent approach)',
                    'All of the above dimensions of AI definitions'
                ],
                'answer' => 3, // D
                'explanation' => 'Classic AI definitions encompass cognitive modeling (thinking humanly), behavioral simulation (acting humanly), and rational agent theory.',
            ],
            [
                'part' => 'IT Project Management & Risk Management',
                'text' => 'Project risks that arise from novel technology, complex system integrations, or insufficient technical competence in the development team are:',
                'options' => ['Business risks', 'Organizational risks', 'Financial risks', 'Technical risks'],
                'answer' => 3, // D
                'explanation' => 'Technical risks stem from software complexity, unproven technologies, technical debt, and skills deficiencies.',
            ],
            [
                'part' => 'Programming Fundamentals & Loops',
                'text' => 'Which `for` loop correctly computes the sum of all odd integers between 1 and 99 inclusive?',
                'options' => [
                    'sum = 0; for (count = 1; count <= 99; count += 2) sum += count;',
                    'sum = 2; for (count = 1; count <= 99; count += 2) sum += count;',
                    'sum = 0; for (count = 0; count <= 99; count += 2) sum += count;',
                    'sum = 0; for (count = 1; count < 99; count++) sum += count;'
                ],
                'answer' => 0, // A
                'explanation' => 'Initializing `sum = 0` and iterating `count` starting at 1 with step `+ 2` up to 99 sums $1 + 3 + 5 + ... + 99$.',
            ],
            [
                'part' => 'Database Systems & SQL',
                'text' => 'Which SQL statement deletes all rows from the Employee table quickly and resets high-water marks without deleting the table structure itself?',
                'options' => ['DROP TABLE Employee;', 'TRUNCATE TABLE Employee;', 'DELETE DATABASE Employee;', 'REMOVE ALL FROM Employee;'],
                'answer' => 1, // B
                'explanation' => '`TRUNCATE TABLE Employee` removes all rows from the table while retaining the table schema and column definitions.',
            ],
            [
                'part' => 'Information Retrieval & Evaluation Metrics',
                'text' => 'In Information Retrieval evaluation, a relevance judgment that depends directly on the user\'s immediate operational task, context, and current information need is:',
                'options' => ['Situational relevance', 'Algorithmic relevance', 'Topical relevance', 'Systemic relevance'],
                'answer' => 0, // A
                'explanation' => 'Situational (or contextual) relevance assesses whether retrieved documents actually satisfy the user\'s situational task requirements.',
            ],
            [
                'part' => 'Data Mining & Machine Learning',
                'text' => 'Which resampling techniques are widely used to improve classification accuracy when dealing with heavily imbalanced class distributions in datasets?',
                'options' => ['Over-sampling the minority class', 'Under-sampling the majority class', 'Feature elimination', 'Both Over-sampling and Under-sampling (e.g. SMOTE)'],
                'answer' => 3, // D
                'explanation' => 'Over-sampling (synthesizing/duplicating minority samples) and under-sampling (reducing majority samples) balance training class distributions.',
            ],
            [
                'part' => 'Database Systems & SQL',
                'text' => 'Which SQL DML query retrieves every row and every column from the Employee table?',
                'options' => ['SELECT * FROM Employee;', 'RETRIEVE ALL Employee;', 'SEARCH * IN Employee;', 'GET ALL FROM Employee;'],
                'answer' => 0, // A
                'explanation' => '`SELECT * FROM Employee;` uses the asterisk wildcard to select all columns for all records.',
            ],
            [
                'part' => 'Digital Media & Technology Convergence',
                'text' => 'Which of the following are primary driving forces behind digital technology convergence?',
                'options' => [
                    'Widespread deployment of high-speed broadband and IP network infrastructure',
                    'Digitization of media content and common digital compression formats',
                    'Proliferation of multifunctional connected mobile smart devices',
                    'All of the above driving forces'
                ],
                'answer' => 3, // D
                'explanation' => 'Broadband ubiquity, digital standards, and connected smart hardware drive digital media convergence.',
            ],
            [
                'part' => 'Knowledge Management & Expert Systems',
                'text' => 'The discipline and process of acquiring, eliciting, formalizing, and structuring knowledge from human domain experts or technical documentation into a knowledge base is:',
                'options' => ['Knowledge sharing', 'Knowledge engineering', 'Knowledge application', 'Knowledge storage'],
                'answer' => 1, // B
                'explanation' => 'Knowledge Engineering involves knowledge elicitation from human experts and formalizing it into automated rules or ontological models.',
            ],
            [
                'part' => 'Object-Oriented Programming & Access Modifiers',
                'text' => 'A design access visibility level where class members are accessible within the declaring class and all its derived subclasses, but hidden from unrelated external classes, is:',
                'options' => ['private', 'protected', 'public', 'package-private'],
                'answer' => 1, // B
                'explanation' => '`protected` access permits accessibility within the class package and by all subclasses in the inheritance hierarchy.',
            ],
            [
                'part' => 'Software Engineering & Architecture Principles',
                'text' => 'The degree of interdependence and mutual reliance between software modules, classes, or subsystems is known as:',
                'options' => ['Cohesion', 'Coupling', 'Polymorphism', 'Encapsulation'],
                'answer' => 1, // B
                'explanation' => 'Coupling measures the degree of dependency between modules (low/loose coupling is desired for modular design).',
            ],
            [
                'part' => 'Multimedia Systems & User Interaction',
                'text' => 'A multimedia application that allows the user active control over the navigation sequence, presentation pace, and interactive elements is called:',
                'options' => ['Linear multimedia', 'Interactive (non-linear) multimedia', 'Static media', 'Broadcast media'],
                'answer' => 1, // B
                'explanation' => 'Interactive multimedia enables two-way user engagement and user-directed navigation.',
            ],
            [
                'part' => 'C++ Programming & File I/O',
                'text' => 'In C++ standard file stream processing (`<fstream>`), which mode flag is used to open a file for output/writing operations?',
                'options' => ['ios::in', 'ios::ate', 'ios::out', 'ios::binary'],
                'answer' => 2, // C
                'explanation' => '`ios::out` opens a file for output (writing) in C++ stream libraries.',
            ],
            [
                'part' => 'Data Mining & Statistical Analysis',
                'text' => 'The data mining process of detecting anomalous data records whose attributes deviate markedly from the general distribution or baseline pattern is:',
                'options' => ['Data Normalization', 'Binning', 'Outlier Detection (Anomaly Detection)', 'Discretization'],
                'answer' => 2, // C
                'explanation' => 'Outlier detection identifies anomalous observations that deviate significantly from expected normal data patterns.',
            ],
            [
                'part' => 'Programming Fundamentals & Standard Math Library',
                'text' => 'How is the mathematical exponentiation $2.5^3$ calculated using standard Java/JavaScript/C# Math libraries?',
                'options' => ['Math.pow(2.5, 3)', 'Math.exp(2.5, 3)', 'Math.power(2.5, 3)', '2.5 ^ 3'],
                'answer' => 0, // A
                'explanation' => '`Math.pow(base, exponent)` computes $base^{exponent}$, so `Math.pow(2.5, 3)` returns 15.625.',
            ],
            [
                'part' => 'Web Development & Client-Side Scripting',
                'text' => 'What is the output of the JavaScript code: `let student = ["ISY", "Law", "SWE", "CS", "MGT"]; window.alert(student.length);`?',
                'options' => ['4', '5', '6', 'Undefined'],
                'answer' => 1, // B
                'explanation' => 'The `student` array contains 5 string elements, so `student.length` returns 5.',
            ],
            [
                'part' => 'Organizational Behavior & Management',
                'text' => 'An employee\'s psychological and emotional attachment, identification, and involvement with their organization is defined as:',
                'options' => ['Strategic alignment', 'Organizational commitment', 'Task autonomy', 'Job rotation'],
                'answer' => 1, // B
                'explanation' => 'Organizational commitment represents an employee\'s psychological attachment and loyalty to the firm.',
            ],
            [
                'part' => 'Programming Fundamentals & Type Systems',
                'text' => 'The programming mechanism that explicitly converts a value of one data type to another data type (e.g., float to int) is known as:',
                'options' => ['Typecasting (Type Conversion)', 'Dynamic binding', 'Polymorphism', 'Parsing'],
                'answer' => 0, // A
                'explanation' => 'Typecasting converts an expression from one explicit data type to another.',
            ],
            [
                'part' => 'Database Systems & ACID Properties',
                'text' => 'In database transaction processing, which ACID property guarantees that all operations within a transaction are executed completely and committed, or completely aborted with no partial updates?',
                'options' => ['Consistency', 'Atomicity', 'Isolation', 'Durability'],
                'answer' => 1, // B
                'explanation' => 'Atomicity ensures the "all-or-nothing" execution guarantee for transactional state transitions.',
            ],
            [
                'part' => 'C++ Programming & Pointers',
                'text' => 'In C++ programming, which syntax correctly declares a pointer variable pointing to a given data type?',
                'options' => ['DataType *varName;', 'DataType &varName;', 'DataType $varName;', 'pointer<DataType> varName;'],
                'answer' => 0, // A
                'explanation' => 'In C/C++, pointer variables are declared with the asterisk dereference operator: `DataType *ptr;`.',
            ],
            [
                'part' => 'Data Mining & Data Warehousing',
                'text' => 'Data mining is an interdisciplinary field that integrates methodologies and foundations from all of the following domains EXCEPT:',
                'options' => ['Statistics', 'Machine learning and Pattern Recognition', 'Database and Data Warehouse systems', 'Astrology'],
                'answer' => 3, // D
                'explanation' => 'Data mining integrates statistics, artificial intelligence, machine learning, databases, visualization, and high-performance computing.',
            ],
            [
                'part' => 'Computer Networks & IPv4 Addressing',
                'text' => 'What is the valid first-octet classful IPv4 address range reserved for Class C unicast networks?',
                'options' => ['1.0.0.0 to 126.255.255.255', '128.0.0.0 to 191.255.255.255', '192.0.0.0 to 223.255.255.255', '224.0.0.0 to 239.255.255.255'],
                'answer' => 2, // C
                'explanation' => 'Class A: 1–126, Class B: 128–191, Class C: 192–223, Class D (Multicast): 224–239, Class E: 240–255.',
            ],
            [
                'part' => 'Knowledge Management Systems',
                'text' => 'What is the standard sequential workflow for managing lessons-learned knowledge assets in an organization?',
                'options' => [
                    'Collect → Verify → Store → Disseminate',
                    'Verify → Collect → Store → Disseminate',
                    'Store → Collect → Disseminate → Verify',
                    'Disseminate → Collect → Verify → Store'
                ],
                'answer' => 0, // A
                'explanation' => 'The lessons-learned cycle follows: Collect experiences -> Verify/validate credibility -> Store in repository -> Disseminate to teams.',
            ],
            [
                'part' => 'E-Commerce & Digital Business Models',
                'text' => 'An e-commerce business model where an enterprise creates digital storefronts, product catalogs, and online checkout systems to sell goods directly to end consumers is:',
                'options' => ['B2B (Business-to-Business)', 'B2C (Business-to-Consumer)', 'C2C (Consumer-to-Consumer)', 'G2C (Government-to-Citizen)'],
                'answer' => 1, // B
                'explanation' => 'B2C (Business-to-Consumer) represents commercial online retail transactions between enterprises and individual consumers.',
            ],
            [
                'part' => 'Organizational Behavior & Leadership',
                'text' => 'Which managerial practices actively foster organizational commitment, psychological safety, and high team morale?',
                'options' => [
                    'Collaborative teamwork and shared decision-making',
                    'Respecting employee needs and professional development',
                    'Promoting a positive work culture and healthy social interactions',
                    'All of the above practices'
                ],
                'answer' => 3, // D
                'explanation' => 'Empowerment, respect, competitive rewards, and collaborative team culture build employee commitment.',
            ],
            [
                'part' => 'Software Quality & Metrics',
                'text' => 'According to ISO quality standards, the totality of features and characteristics of a product or service that bear on its ability to satisfy stated or implied customer needs is:',
                'options' => ['Quality', 'Efficiency', 'Throughput', 'Velocity'],
                'answer' => 0, // A
                'explanation' => 'ISO 8402 defines quality as the totality of characteristics of an entity that bear on its ability to satisfy stated and implied needs.',
            ],
            [
                'part' => 'IT Project Management & Cost Management',
                'text' => 'The project cost management process of aggregating estimated costs of individual work packages to establish an authorized Cost Baseline is:',
                'options' => ['Cost Estimating', 'Determine Budget (Cost Budgeting)', 'Cost Control', 'Cost Benchmarking'],
                'answer' => 1, // B
                'explanation' => 'Cost Budgeting aggregates activity and work package cost estimates into a time-phased project cost baseline.',
            ],
            [
                'part' => 'Data Mining & Machine Learning',
                'text' => 'Which of the following is a major technical and organizational barrier to successfully applying data mining in enterprises?',
                'options' => [
                    'Lack of clean, standardized, and relevant historical datasets',
                    'Having too many fast computing clusters',
                    'Availability of high-quality data integration pipelines',
                    'Standardized data schemas across all departments'
                ],
                'answer' => 0, // A
                'explanation' => 'Data quality deficiencies, missing values, silos, and lack of representative training datasets are primary barriers to data mining.',
            ],
            [
                'part' => 'Computer Networks & IP Addressing',
                'text' => 'How many total assignable host IPv4 addresses are supported in a network configured with the subnet mask 255.128.0.0 (/9)?',
                'options' => ['2^23 - 2 (8,388,606 hosts)', '2^24 - 2', '2^25 - 2', '2^16 - 2'],
                'answer' => 0, // A
                'explanation' => '255.128.0.0 corresponds to /9 prefix. Total host bits = 32 - 9 = 23 bits. Usable hosts = $2^{23} - 2 = 8,388,606$.',
            ],
            [
                'part' => 'Object-Oriented Programming & Java',
                'text' => 'Methods in a class that define a contract and method signature but omit the method body implementation must be declared using which keyword?',
                'options' => ['static', 'final', 'abstract', 'virtual'],
                'answer' => 2, // C
                'explanation' => '`abstract` methods declare a method signature without providing an implementation body in an abstract class.',
            ],
            [
                'part' => 'Programming Fundamentals & Arrays',
                'text' => 'In zero-based indexing programming languages (C, C++, Java, C#), which statement assigns the value `3.333` to the 6th element of the `fractions` array?',
                'options' => ['fractions[5] = 3.333;', 'fractions[6] = 3.333;', 'fractions[1] = 3.333;', 'fractions(6) = 3.333;'],
                'answer' => 0, // A
                'explanation' => 'In 0-indexed arrays, the 1st element is at index 0, so the 6th element resides at index $6 - 1 = 5$.',
            ],
            [
                'part' => 'Programming Fundamentals & Identifiers',
                'text' => 'Which of the following is an INVALID identifier in Java / C++?',
                'options' => ['m_inputField1', '_value', 'Welcome1', '7button7'],
                'answer' => 3, // D
                'explanation' => 'In Java and C++, variable/class identifiers cannot begin with a numeric digit (`0-9`).',
            ],
            [
                'part' => 'Database Systems & SQL',
                'text' => 'Which SQL DDL statement correctly drops the column `Sex` from the existing `Employee` table?',
                'options' => [
                    'DROP COLUMN Sex FROM Employee;',
                    'ALTER TABLE Employee DROP COLUMN Sex;',
                    'DELETE COLUMN Sex FROM TABLE Employee;',
                    'ALTER Employee REMOVE Sex;'
                ],
                'answer' => 1, // B
                'explanation' => 'Standard SQL syntax to delete a column is `ALTER TABLE TableName DROP COLUMN ColumnName;`.',
            ],
            [
                'part' => 'IT Project Management & Schedule Management',
                'text' => 'The project schedule management process of identifying and documenting logical precedence relationships and dependencies among activities is:',
                'options' => ['Activity Definition', 'Sequence Activities (Activity Sequencing)', 'Schedule Development', 'Resource Leveling'],
                'answer' => 1, // B
                'explanation' => 'Activity Sequencing establishes logical dependency links (e.g., Finish-to-Start) between schedule activities.',
            ],
            [
                'part' => 'Programming Fundamentals & Expressions',
                'text' => 'In C++ and Java, what is the exact semantic equivalent of the compound assignment expression `N *= 25`?',
                'options' => ['N = N * 25', 'N = 25', 'N = N + 25', 'N = N % 25'],
                'answer' => 0, // A
                'explanation' => '`N *= 25` is shorthand notation for `N = N * 25`.',
            ],
            [
                'part' => 'Knowledge Management Systems',
                'text' => 'Which of the following inherent properties of intellectual capital present key challenges when designing knowledge management systems?',
                'options' => [
                    'Tacit knowledge transfer and externalization difficulties',
                    'Economic and valuation differences between raw information and contextual knowledge',
                    'Intellectual property protection and security of proprietary knowledge',
                    'All of the above challenges'
                ],
                'answer' => 3, // D
                'explanation' => 'Tacit-to-explicit conversion, knowledge obsolescence, valuation, and security represent core KMS challenges.',
            ],
            [
                'part' => 'Multimedia Systems & Digital Media',
                'text' => 'The most fundamental and ubiquitous element of multimedia that conveys discrete conceptual information using typographic characters and words is:',
                'options' => ['Animation', 'Audio', 'Text', 'Video'],
                'answer' => 2, // C
                'explanation' => 'Text is the foundational alphanumeric media element in multimedia systems.',
            ],
            [
                'part' => 'Information Retrieval & Evaluation Metrics',
                'text' => 'Why is rigorous quantitative evaluation essential for Information Retrieval and search engine systems?',
                'options' => [
                    'To benchmark retrieval effectiveness and identify algorithms that maximize recall and precision',
                    'To verify whether system indexing meets users\' real information needs',
                    'To detect ranking latency and scalability bottlenecks',
                    'All of the above reasons'
                ],
                'answer' => 3, // D
                'explanation' => 'Evaluation ensures IR systems deliver relevant, complete, and timely search results to satisfy user queries.',
            ],
            [
                'part' => 'Web Development & Client-Side Scripting',
                'text' => 'If an author omits the opening and closing angle brackets `< >` around an HTML tag name, how will a web browser render the text?',
                'options' => ['As a special CSS style', 'As an active DOM element', 'As plain, unformatted visible text', 'As a fatal browser parsing error'],
                'answer' => 2, // C
                'explanation' => 'Without `< >`, the HTML parser interprets the tag name as literal textual content and renders it on screen.',
            ],
            [
                'part' => 'Information Security & Social Engineering',
                'text' => 'Which countermeasure is most effective in defending an organization against social engineering and phishing attacks?',
                'options' => [
                    'Continuous employee security awareness training and strict identity verification procedures',
                    'Using single-character passwords for convenience',
                    'Allowing remote anonymous guest access',
                    'Disabling antivirus and firewall warnings'
                ],
                'answer' => 0, // A
                'explanation' => 'User security awareness, multi-factor authentication, and verification protocols are primary defenses against social engineering.',
            ],
            [
                'part' => 'Artificial Intelligence & Neural Networks',
                'text' => 'Which statement is INCORRECT regarding Artificial Neural Networks (ANNs)?',
                'options' => [
                    'They are computational models inspired by biological neuronal networks in the brain',
                    'They consist of interconnected artificial nodes (neurons) organized into input, hidden, and output layers',
                    'Deep neural networks always require negligible (instantaneous) training time on large datasets',
                    'They can learn complex non-linear mappings via backpropagation'
                ],
                'answer' => 2, // C
                'explanation' => 'Training deep neural networks on large datasets is computationally intensive and often requires extensive training time on GPUs/TPUs.',
            ],
            [
                'part' => 'Programming Fundamentals & Operators',
                'text' => 'Which of the following is a relational/equality comparison operator rather than a boolean logical operator?',
                'options' => ['&& (AND)', '|| (OR)', '== (Equal to)', '! (NOT)'],
                'answer' => 2, // C
                'explanation' => '`==` is a comparison (relational) operator testing equality; `&&`, `||`, and `!` are boolean logical operators.',
            ],
            [
                'part' => 'Web Development & Client-Side Scripting',
                'text' => 'For which purposes is client-side JavaScript commonly embedded within HTML web applications?',
                'options' => [
                    'Performing client-side form input validation before server transmission',
                    'Dynamic DOM manipulation and responsive user interface interactivity',
                    'Handling browser events and asynchronous AJAX / fetch requests',
                    'All of the above purposes'
                ],
                'answer' => 3, // D
                'explanation' => 'JavaScript provides interactivity, dynamic styling, client validation, event handling, and asynchronous communications.',
            ],
            [
                'part' => 'Human Resource Management & Training',
                'text' => 'Employee training programs focused on interpersonal communication, negotiation, active listening, and conflict resolution are classified as:',
                'options' => ['Technical skills training', 'Soft skills training', 'Safety training', 'Regulatory compliance training'],
                'answer' => 1, // B
                'explanation' => 'Soft skills training covers interpersonal communication, emotional intelligence, negotiation, and teamwork.',
            ],
            [
                'part' => 'Data Management & Governance',
                'text' => 'The overarching collection of practices, policies, standards, and metrics established by an enterprise to ensure data quality, security, and compliance is:',
                'options' => ['Data Governance', 'Process Engineering', 'Data Warehousing', 'Transaction Processing'],
                'answer' => 0, // A
                'explanation' => 'Data governance defines accountability, policies, stewardship, quality, and data security standards across an enterprise.',
            ],
            [
                'part' => 'IT Project Management & Outsourcing',
                'text' => 'Which of the following IT operational services can be strategically outsourced to third-party specialized service providers?',
                'options' => [
                    'Software development and mobile app development',
                    'Data entry, transcription, and bulk data migration',
                    'Cloud infrastructure hosting, web design, and cybersecurity monitoring',
                    'All of the above services'
                ],
                'answer' => 3, // D
                'explanation' => 'Software development, customer support, hosting, security ops, and data processing are frequently outsourced.',
            ],
            [
                'part' => 'Information Security & Risk Assessment',
                'text' => 'In risk management terminology, which of the following represents an inherent internal system vulnerability rather than an external threat?',
                'options' => [
                    'A malicious external hacker group',
                    'An unpatched software security flaw or hardware design defect',
                    'A natural earthquake or flood',
                    'A state-sponsored cyber espionage team'
                ],
                'answer' => 1, // B
                'explanation' => 'A vulnerability is an internal system weakness or flaw; a threat is an external agent or event that can exploit a vulnerability.',
            ],
            [
                'part' => 'Information Retrieval & Evaluation Metrics',
                'text' => "Consider an Information Retrieval evaluation where top 10 ranked documents have relevance judgments:\n1:R, 2:NR, 3:R, 4:NR, 5:NR, 6:NR, 7:R, 8:R, 9:NR, 10:R.\nWhat is the Precision at cutoff rank 3 (Doc. 45)?",
                'options' => ['0.33', '0.50', '0.67', '1.00'],
                'answer' => 2, // C
                'explanation' => 'Precision at rank $k$ = (Relevant retrieved up to rank $k$) / $k$. At rank 3, there are 2 relevant docs (Doc 50, Doc 45) out of 3 retrieved -> $2 / 3 \\approx 0.67$.',
            ],
            [
                'part' => 'Information Retrieval & Evaluation Metrics',
                'text' => "Given the ranked list where the total number of relevant documents in the collection is 9 (and top 8 docs contain: 1:R, 2:NR, 3:R, 4:NR, 5:NR, 6:NR, 7:R, 8:R):\nWhat is the Recall at cutoff rank 8 (Doc. 119 / Doc. 8)?",
                'options' => ['0.20', '0.44', '0.50', '0.80'],
                'answer' => 1, // B
                'explanation' => 'Recall at rank $k$ = (Relevant retrieved up to rank $k$) / (Total relevant in corpus). At rank 8, 4 relevant documents have been retrieved out of 9 total -> $4 / 9 \\approx 0.44$.',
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

