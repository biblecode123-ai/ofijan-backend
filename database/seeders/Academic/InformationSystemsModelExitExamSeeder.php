<?php

namespace Database\Seeders\Academic;

use App\Models\Exam;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class InformationSystemsModelExitExamSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Information Systems Model Exit Exam...');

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

        // 2. Resolve or create Information Systems Department
        $departmentId = DB::table('departments')
            ->where('topic_name', 'Information Systems')
            ->whereNull('deleted_at')
            ->value('id');

        if (!$departmentId) {
            $departmentId = DB::table('departments')->insertGetId([
                'name' => 'Information Systems',
                'abbreviation' => 'IS',
                'college_id' => 1,
                'exam_category_id' => $categoryId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $userId = DB::table('users')->value('id') ?? 1;

        // 3. Create or update the Exam record
        $exam = Exam::updateOrCreate(
            ['exam_title' => 'Information Systems Model Exit Exam'],
            [
                'description' => 'Comprehensive Information Systems Model Exit Examination with 93 detailed questions covering AI, Machine Learning, Data Mining, Networks, Databases, Security, Software Engineering, Knowledge Management, and Project Management.',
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

        // 6. Questions definition (93 Questions)
        $questions = [
            [
                'part' => 'Artificial Intelligence & Neural Networks',
                'text' => 'Which of the following statements is NOT correct about Artificial Neural Networks (ANN)?',
                'options' => [
                    'It is a model of computation inspired by the structure of biological neural networks in the brain.',
                    'It consists of a large number of basic computing devices (neurons) connected to each other in a complex communication network.',
                    'Neural networks involve short training times and are therefore less suitable for applications where this is feasible.',
                    'None of the above'
                ],
                'answer' => 2, // C
                'explanation' => 'Neural networks typically require extensive computational training time, especially on deep multi-layered architectures.',
            ],
            [
                'part' => 'Artificial Intelligence & Intelligent Agents',
                'text' => 'Anything that perceives its environment through sensors and acts upon that environment through actuators is called an:',
                'options' => ['Actor', 'Agent', 'Stakeholder', 'All'],
                'answer' => 1, // B
                'explanation' => 'An intelligent agent perceives environmental inputs through sensors and acts upon the environment via actuators.',
            ],
            [
                'part' => 'Programming Fundamentals & Control Structures',
                'text' => 'What is the primary operational difference between a `do...while` loop and a `while` loop?',
                'options' => [
                    'While loops begin testing the loop condition at the top of the loop, but do...while loops check the condition at the bottom of the loop',
                    'Do while loops will always execute at least once, whereas a while loop may never execute at all if its condition is false at the outset',
                    'Do while loops start testing the loop condition at the top of the loop, but while loops check at the bottom',
                    'A and B are both correct'
                ],
                'answer' => 3, // D
                'explanation' => '`while` tests condition before entering loop body (0 or more executions); `do-while` tests condition after loop body (1 or more executions).',
            ],
            [
                'part' => 'Object-Oriented Programming & Access Modifiers',
                'text' => 'A level of design visibility when the method provides behavior needed internally within the class hierarchy, but not externally to unrelated classes, is:',
                'options' => ['Protected', 'Extended', 'Public', 'Private'],
                'answer' => 0, // A
                'explanation' => '`protected` access permits accessibility to derived subclasses in the inheritance hierarchy while remaining hidden from outside classes.',
            ],
            [
                'part' => 'Machine Learning & Model Evaluation',
                'text' => 'If you randomly partition a dataset into two non-overlapping subsets with an 80% : 20% ratio, these two parts are standardly used for:',
                'options' => ['None of the above', 'Testing only', 'Testing and training respectively', 'Training and testing respectively'],
                'answer' => 3, // D
                'explanation' => 'The larger partition (80%) is used for training model parameters, and the remaining 20% is held out for independent testing/evaluation.',
            ],
            [
                'part' => 'Artificial Intelligence Classifications',
                'text' => 'A type of AI engineered to automate tasks within a specific, dedicated domain or task of interest is termed as:',
                'options' => ['Strong AI', 'General AI (AGI)', 'Deep AI', 'Weak AI (Narrow AI)'],
                'answer' => 3, // D
                'explanation' => 'Weak AI (or Narrow AI) specializes in solving specific bounded tasks (e.g. face recognition, speech-to-text, recommendation).',
            ],
            [
                'part' => 'Database Systems & SQL DDL',
                'text' => 'To create a new database called `XY-company` in a relational database management system, which SQL statement is used?',
                'options' => ['Create database XY-company;', 'Add database XY-company;', 'Create XY-company database;', 'Create table XY-company;'],
                'answer' => 0, // A
                'explanation' => 'The standard SQL DDL syntax to initialize a new database is `CREATE DATABASE database_name;`.',
            ],
            [
                'part' => 'Knowledge Management Systems',
                'text' => 'Which one of the following illustrates the correct sequential lifecycle of a Lessons Learned knowledge system?',
                'options' => [
                    'Verify → Collect → Store → Disseminate the lesson',
                    'Collect → Verify → Store → Disseminate the lesson',
                    'Collect → Disseminate → Verify → Store the lesson',
                    'Collect → Verify → Disseminate → Store the lesson'
                ],
                'answer' => 1, // B
                'explanation' => 'Lessons learned follow a structured pipeline: Collect experience -> Verify credibility -> Store in knowledge repository -> Disseminate to teams.',
            ],
            [
                'part' => 'Organizational Behavior & Human Resources',
                'text' => 'Employee organizational commitment and workplace engagement can be actively encouraged by:',
                'options' => ['Fostering collaborative teamwork', 'Respecting individual employee needs and personal growth', 'Creating an enjoyable, positive work environment', 'All of the above'],
                'answer' => 3, // D
                'explanation' => 'Collaboration, respect, recognition, and positive work culture strengthen employee commitment and retention.',
            ],
            [
                'part' => 'Computer Networks & IP Subnetting',
                'text' => 'What is the dotted decimal subnet mask for the CIDR prefix address 172.16.5.10/28?',
                'options' => ['255.255.255.248', '255.255.255.190', '255.255.255.224', '255.255.255.240'],
                'answer' => 3, // D
                'explanation' => '/28 has 28 network prefix bits: $255.255.255.(128+64+32+16) = 255.255.255.240$.',
            ],
            [
                'part' => 'Information Retrieval & Relevance Assessment',
                'text' => 'A relevance judgment between a user query and a retrieved document that depends on the user\'s immediate operational task, context, and current need is:',
                'options' => ['Subjective', 'Cognitive', 'Situational', 'Dynamic'],
                'answer' => 2, // C
                'explanation' => 'Situational relevance reflects the usefulness of retrieved information within the specific operational context of the user.',
            ],
            [
                'part' => 'E-Commerce & Digital Business Models',
                'text' => 'A form of e-commerce application in which commercial businesses develop electronic storefronts and marketplaces to sell goods directly to end consumers is:',
                'options' => ['Consumer-to-Consumer (C2C)', 'Business-to-Consumer (B2C)', 'Business-to-Business (B2B)', 'Government-to-Citizen (G2C)'],
                'answer' => 1, // B
                'explanation' => 'B2C (Business-to-Consumer) represents commercial retail transactions conducted electronically between businesses and individual consumers.',
            ],
            [
                'part' => 'Software Engineering & Design Reviews',
                'text' => 'Why must software design work products be formally reviewed at each stage of the system design lifecycle?',
                'options' => ['To ensure architectural clarity', 'To verify technical correctness', 'To ensure requirement completeness', 'All of the above reasons'],
                'answer' => 3, // D
                'explanation' => 'Design reviews ensure design products are clear, correct, verifiable, and complete before implementation begins.',
            ],
            [
                'part' => 'Knowledge Management & Organizational Value',
                'text' => 'Which of the following is a key strategic justification for deploying organizational knowledge sharing systems?',
                'options' => [
                    'To minimize corporate profit and turnover',
                    'To increase customer gratification, service quality, and retention of expertise',
                    'To slow down time-to-market for new products',
                    'A and C are correct'
                ],
                'answer' => 1, // B
                'explanation' => 'Knowledge sharing prevents reinventing the wheel, speeds up problem resolution, and elevates customer satisfaction.',
            ],
            [
                'part' => 'Programming Fundamentals & Type Systems',
                'text' => 'The programmatic process that converts a value of one data type into another compatible data type is referred to as:',
                'options' => ['Moving', 'Typecasting', 'Casting conversion', 'Both B and C are valid terms'],
                'answer' => 3, // D
                'explanation' => 'Typecasting (type conversion or casting) converts data from one data type representation to another.',
            ],
            [
                'part' => 'Knowledge Management & Knowledge Engineering',
                'text' => 'The specialized discipline of building a knowledge base by eliciting, acquiring, and formalizing knowledge from domain experts and literature is:',
                'options' => ['Knowledge storage', 'Knowledge sharing', 'Knowledge engineering', 'Knowledge application'],
                'answer' => 2, // C
                'explanation' => 'Knowledge engineering focuses on extracting expert domain knowledge and modeling it into machine-executable representations.',
            ],
            [
                'part' => 'Knowledge Management & SECI Model',
                'text' => 'According to the SECI knowledge creation model, knowledge management accomplishes employee learning and organizational learning through:',
                'options' => ['Externalization of tacit knowledge', 'Socialization and Internalization of experiences', 'Downsizing human resources', 'A and B are both fundamental learning mechanisms'],
                'answer' => 3, // D
                'explanation' => 'Nonaka\'s SECI model relies on Socialization, Externalization, Combination, and Internalization.',
            ],
            [
                'part' => 'Information Retrieval & Text Modeling',
                'text' => 'In Information Retrieval, representing a document as an unordered collection of index terms and token occurrences is known as the:',
                'options' => ['Corpus model', 'Bag of Words (BoW) model', 'Vector matrix model', 'Grammar structure model'],
                'answer' => 1, // B
                'explanation' => 'The Bag of Words model represents text as an unstructured multiset of individual word tokens disregarding syntactic order.',
            ],
            [
                'part' => 'Data Mining & Data Warehousing',
                'text' => 'Among the following options, identify the concept that is native to database management and data architecture rather than incorporated into data mining from an external discipline:',
                'options' => ['Statistics', 'Information Visualization', 'Data Warehouse', 'Machine Learning'],
                'answer' => 2, // C
                'explanation' => 'Data warehousing is a native database management architecture, whereas statistics, visualization, and ML were external fields integrated into data mining.',
            ],
            [
                'part' => 'Multimedia Systems & Definition',
                'text' => 'The presentation of an interactive computer application that incorporates multiple media elements such as text, graphics, video, animation, and sound is:',
                'options' => ['Human machine interaction', 'Human computer interaction', 'Multimedia', 'Geographic information systems'],
                'answer' => 2, // C
                'explanation' => 'Multimedia refers to the integrated computer-driven combination of text, audio, images, animation, and video.',
            ],
            [
                'part' => 'Computer Networks & Host Capacity',
                'text' => 'What is the maximum number of usable host IP addresses available on a local subnet using the 255.255.255.192 (/26) subnet mask?',
                'options' => ['32', '55', '60', '62'],
                'answer' => 3, // D
                'explanation' => 'A /26 subnet has 6 host bits. Usable hosts = $2^6 - 2 = 64 - 2 = 62$.',
            ],
            [
                'part' => 'Information Security & Vulnerabilities',
                'text' => 'Which of the following is an example of an internal security vulnerability in a company\'s IT infrastructure?',
                'options' => ['An unpatched flaw in a software package or hardware firmware', 'A direct financial loss', 'A malicious cyber terrorist group', 'An external hacker'],
                'answer' => 0, // A
                'explanation' => 'A vulnerability is an internal system weakness or flaw that can be exploited by an external threat agent.',
            ],
            [
                'part' => 'Machine Learning & Ensemble Methods',
                'text' => 'What is ensemble modeling in machine learning?',
                'options' => [
                    'Combining multiple machine learning models to create more accurate and robust predictive models',
                    'Combining statistical techniques to produce a unified consensus prediction',
                    'Using multiple models to deliberately decrease model accuracy',
                    'Both A and B accurately describe ensemble modeling'
                ],
                'answer' => 3, // D
                'explanation' => 'Ensemble techniques (e.g. bagging, boosting, stacking) aggregate multiple models to optimize predictive generalization.',
            ],
            [
                'part' => 'Organizational Behavior & Employee Engagement',
                'text' => 'An employee\'s emotional attachment, psychological identification, and loyalty towards their employer organization is called:',
                'options' => ['Strategic alignment', 'Organizational change', 'Organizational commitment', 'Job specification'],
                'answer' => 2, // C
                'explanation' => 'Organizational commitment represents the psychological bond that links an employee to their organization.',
            ],
            [
                'part' => 'Multimedia Systems & Media Classification',
                'text' => 'Which of the following media types is dynamic (time-dependent/continuous) rather than static?',
                'options' => ['Vector Graphics', 'Still Photographic Images', 'Alphanumeric Text', 'Animation'],
                'answer' => 3, // D
                'explanation' => 'Animation consists of time-sequenced visual frames displayed at continuous frame rates, making it dynamic media.',
            ],
            [
                'part' => 'Database Systems & SQL DDL/DML',
                'text' => 'Which SQL statement quickly deletes all rows and records from the `Employee` table without dropping the table schema definition itself?',
                'options' => ['DELETE Employee table;', 'DELETE Employee;', 'TRUNCATE Employee table', 'TRUNCATE TABLE Employee;'],
                'answer' => 3, // D
                'explanation' => '`TRUNCATE TABLE Employee;` rapidly empties table rows while preserving the table schema and column structure.',
            ],
            [
                'part' => 'Programming Fundamentals & Identifiers',
                'text' => 'Which of the following is an INVALID variable or class identifier in Java and C++?',
                'options' => ['7button7', 'm_inputField1', '_value', 'Welcome1'],
                'answer' => 0, // A
                'explanation' => 'In Java and C++, identifiers cannot begin with a numeric digit (`0-9`).',
            ],
            [
                'part' => 'Programming Fundamentals & String Methods',
                'text' => 'Which standard string method returns a new string where matching occurrences of a substring are replaced with a specified new substring?',
                'options' => ['trim()', 'replace()', 'toUpperCase()', 'replaceFirst()'],
                'answer' => 1, // B
                'explanation' => '`replace()` substitutes target character sequences with new string values.',
            ],
            [
                'part' => 'Information Systems & Enterprise Networks',
                'text' => 'The internal enterprise network infrastructure that securely supports internal e-business operations and employee information access is an:',
                'options' => ['Internet', 'Intranet', 'Extranet', 'All'],
                'answer' => 1, // B
                'explanation' => 'An intranet is a private, restricted enterprise network built on internet protocol technologies for internal corporate use.',
            ],
            [
                'part' => 'Artificial Intelligence & Search Strategies',
                'text' => 'In AI pathfinding, search strategies that utilize problem-specific heuristic evaluation functions beyond basic state descriptions are called:',
                'options' => ['Informed (Heuristic) Search', 'Both informed and uninformed search', 'Depth First Search', 'Uninformed (Blind) Search'],
                'answer' => 0, // A
                'explanation' => 'Informed search algorithms use heuristic knowledge to estimate the cost to goal and guide state expansion.',
            ],
            [
                'part' => 'Web Development & Client-Side JavaScript',
                'text' => 'Which statement is correct regarding the placement of the `<script>` tag in an HTML document?',
                'options' => [
                    'The `const` keyword can either be placed inside `<head>` or `<body>`',
                    'The `<script>` tag can be placed inside either the `<head>` or the `<body>` element',
                    'The `<onclick>` event must replace `<head>`',
                    'The `<style>` tag is used for JavaScript'
                ],
                'answer' => 1, // B
                'explanation' => 'JavaScript can be embedded within `<script>` tags located in either the `<head>` or `<body>` sections of an HTML file.',
            ],
            [
                'part' => 'Software Engineering & OOAD',
                'text' => 'Which of the following represent typical input analysis artifacts used when constructing an Object-Oriented Design (OOD)?',
                'options' => ['Conceptual Domain Model', 'Use Case scenarios and specifications', 'User Interface wireframes', 'All of the above artifacts'],
                'answer' => 3, // D
                'explanation' => 'OOD uses domain models, use cases, UI prototypes, and interaction requirements as fundamental design inputs.',
            ],
            [
                'part' => 'IT Project Management & Team Dynamics',
                'text' => 'In which stage of Tuckman\'s group development model do interpersonal conflicts, competing ideas, and struggles over leadership occur?',
                'options' => ['Storming', 'Performing', 'Forming', 'Norming'],
                'answer' => 0, // A
                'explanation' => 'The Storming phase is characterized by intragroup conflict, differing technical opinions, and leadership competition.',
            ],
            [
                'part' => 'Systems Analysis & Design',
                'text' => 'Among the following statements, which one is FALSE regarding systems analysis?',
                'options' => [
                    'It is about problem discovery and requirement gathering',
                    'It focuses on understanding the problem space rather than jumping to technical solutions',
                    'It is all about how to technically code the system rather than what business problem to solve',
                    'It is the process of breaking a system down into its constituent parts'
                ],
                'answer' => 2, // C
                'explanation' => 'Systems analysis determines "what" the system must accomplish; systems design specifies "how" it will be technically built.',
            ],
            [
                'part' => 'Multimedia Systems & Compression',
                'text' => 'Most continuous-tone multimedia streaming and image formats (such as JPEG, MP3, MP4) primarily use:',
                'options' => ['Lossy compression', 'Lossless compression', 'Uncompressed raw format', 'None'],
                'answer' => 0, // A
                'explanation' => 'Lossy compression achieves high compression ratios by discarding imperceptible sensory redundancies.',
            ],
            [
                'part' => 'Information Security & Remote Access',
                'text' => 'Which of the following represent common security vulnerabilities and threat vectors in the remote access domain of enterprise networks?',
                'options' => [
                    'Brute-force password attacks against remote access VPN portals',
                    'Enforcing strict multi-factor authentication',
                    'Data leakage from compromised remote laptops or lost mobile storage devices',
                    'Both A and C are major remote access threats'
                ],
                'answer' => 3, // D
                'explanation' => 'Remote access endpoints are vulnerable to credential stuffing, brute force attacks, and device data leakage.',
            ],
            [
                'part' => 'Computer Networks & Digital Convergence',
                'text' => 'A type of digital convergence involving the shared utilization of physical infrastructure (fiber, routers, broadband) to carry data, voice, and video is:',
                'options' => ['Network convergence', 'Service convergence', 'Industry convergence', 'Market convergence'],
                'answer' => 0, // A
                'explanation' => 'Network convergence consolidates multiple communication services (voice, video, data) over a unified IP packet-switched infrastructure.',
            ],
            [
                'part' => 'IT Project Management & Cost Management',
                'text' => 'The project cost management process of aggregating estimated costs of individual schedule activities to establish an authorized Cost Baseline is:',
                'options' => ['Cost Budgeting (Determine Budget)', 'Cost planning', 'Cost Control', 'Cost Estimating'],
                'answer' => 0, // A
                'explanation' => 'Cost Budgeting aggregates activity and work package cost estimates into an approved time-phased cost baseline.',
            ],
            [
                'part' => 'Data Mining & Class Imbalance',
                'text' => 'Which technique resolves severe class imbalance by synthesizing or duplicating instances in the minority (positive) class?',
                'options' => ['Under-sampling', 'Over-sampling (e.g. SMOTE)', 'Threshold moving', 'Ensemble pruning'],
                'answer' => 1, // B
                'explanation' => 'Over-sampling augments the minority positive class samples to balance class frequencies for classifier training.',
            ],
            [
                'part' => 'Information Security & System Complexity',
                'text' => 'Why is it practically impossible to eliminate all security vulnerabilities permanently in modern enterprise information systems?',
                'options' => [
                    'Continuous technological innovation generates new platforms with unforeseen vulnerabilities',
                    'Security is frequently retrofitted as an afterthought during system development',
                    'Threat actors continuously develop sophisticated new attack tools and exploitation techniques',
                    'All of the above factors contribute'
                ],
                'answer' => 3, // D
                'explanation' => 'Rapid technology turnover, human factors, legacy integrations, and evolving exploits prevent permanent absolute security.',
            ],
            [
                'part' => 'Computer Networks & Host Capacity',
                'text' => 'What is the number of assignable host IPv4 addresses supported by a network configured with the subnet mask 255.128.0.0 (/9)?',
                'options' => ['2^23 - 2 (8,388,606 hosts)', '2^24 - 2', '2^25', '2^22'],
                'answer' => 0, // A
                'explanation' => 'A /9 prefix leaves $32 - 9 = 23$ host bits. Usable hosts = $2^{23} - 2 = 8,388,606$.',
            ],
            [
                'part' => 'Information Retrieval & Evaluation Metrics',
                'text' => "In an Information Retrieval evaluation where the top 10 ranked documents have relevance:\n1:R, 2:NR, 3:R, 4:NR, 5:NR, 6:NR, 7:R, 8:R, 9:NR, 10:R.\nWhat is the Precision at cutoff rank 3 (Doc. 45)?",
                'options' => ['0.67', '0.20', '0.50', '0.10'],
                'answer' => 0, // A
                'explanation' => 'Precision at rank 3 = (2 relevant documents retrieved) / 3 total retrieved $= 2/3 \\approx 0.67$.',
            ],
            [
                'part' => 'C++ Programming & Pointers',
                'text' => 'In C++ programming, which general syntax correctly declares a pointer variable?',
                'options' => ['Data-type *var-name;', 'Data-type $var-name;', 'Data-type !var-name;', 'None of the above'],
                'answer' => 0, // A
                'explanation' => 'In C and C++, pointer variables are declared by prefixing the variable identifier with an asterisk: `type *ptr;`.',
            ],
            [
                'part' => 'Object-Oriented Programming & Java',
                'text' => 'Methods that define a method signature contract without providing an implementation body in a class must be declared using the keyword:',
                'options' => ['Object', 'abstract', 'Class', 'Float'],
                'answer' => 1, // B
                'explanation' => '`abstract` methods in Java declare a method signature without a body in abstract classes or interfaces.',
            ],
            [
                'part' => 'Information Security & Identity Management',
                'text' => 'The security process of a user presenting identifying information (such as a username, employee ID, or smart card) to a system is:',
                'options' => ['Authentication', 'Mitigation', 'Authorization', 'Identification'],
                'answer' => 3, // D
                'explanation' => 'Identification is the act of claiming an identity; Authentication is the verification of that claimed identity.',
            ],
            [
                'part' => 'Knowledge Management Systems',
                'text' => 'Which inherent properties of corporate knowledge pose significant architectural challenges when designing Knowledge Management Systems?',
                'options' => [
                    'Tacit knowledge transfer and externalization friction',
                    'Valuation and economic differences between raw data and contextual knowledge',
                    'Protection of confidential trade secrets and intellectual property',
                    'All of the above challenges'
                ],
                'answer' => 3, // D
                'explanation' => 'Tacit-to-explicit transformation, intellectual property protection, and contextual relevance are core KMS challenges.',
            ],
            [
                'part' => 'Information Security & Cryptography',
                'text' => 'Using the exact same cryptographic key to both encrypt plaintext into ciphertext and decrypt ciphertext back into plaintext is called:',
                'options' => ['Symmetric key ciphers', 'Asymmetric key cipher', 'Private/Secret key encryption', 'Both A and C are correct'],
                'answer' => 3, // D
                'explanation' => 'Symmetric-key (or private/secret key) cryptography uses a single shared secret key for encryption and decryption.',
            ],
            [
                'part' => 'Database Systems & SQL DDL',
                'text' => 'Which SQL statement correctly deletes the attribute column `Sex` from the `Employee` table?',
                'options' => [
                    'Employee DROP column Sex ALTER table;',
                    'DROP column Sex ALTER table Employee;',
                    'ALTER table Employee DROP column Sex;',
                    'Sex ALTER table Employee DROP column;'
                ],
                'answer' => 2, // C
                'explanation' => 'Standard SQL syntax to remove a column is `ALTER TABLE TableName DROP COLUMN ColumnName;`.',
            ],
            [
                'part' => 'Object-Oriented Programming & Access Modifiers',
                'text' => 'A design access visibility modifier that permits method invocation ONLY from within the declaring class and hides it from subclasses is:',
                'options' => ['Private', 'Protected', 'Public', 'Extended'],
                'answer' => 0, // A
                'explanation' => '`private` access restricts visibility strictly to the declaring class, hiding it from all other classes and subclasses.',
            ],
            [
                'part' => 'Data Mining & Organizational Barriers',
                'text' => 'Which of the following represents a primary technical barrier to the successful deployment of data mining in an organization?',
                'options' => [
                    'Lack of integrated, high-quality, and representative datasets',
                    'Having too much computing power to perform algorithmic calculations',
                    'Availability of abundant clean datasets',
                    'None of the above'
                ],
                'answer' => 0, // A
                'explanation' => 'Data silos, missing data, schema inconsistencies, and lack of clean training datasets are primary barriers to data mining.',
            ],
            [
                'part' => 'Artificial Intelligence & Logic Inference',
                'text' => 'Given the logical implication $A \\rightarrow B$ and premise fact $A$, deriving the conclusion $B$ uses which classical rule of inference?',
                'options' => ['Syllogism', 'Modus Tollens', 'Resolution', 'Modus Ponens'],
                'answer' => 3, // D
                'explanation' => 'Modus Ponens states: If $A \\rightarrow B$ is true and $A$ is true, then $B$ is necessarily true.',
            ],
            [
                'part' => 'Human Resource Management & Training',
                'text' => 'Employee training programs focused on improving interpersonal communication, negotiation, customer service, and emotional intelligence are classified as:',
                'options' => ['Safety training', 'Soft skills training', 'Technology training', 'Quality training'],
                'answer' => 1, // B
                'explanation' => 'Soft skills training focuses on interpersonal relationships, negotiation, active listening, and communication.',
            ],
            [
                'part' => 'Programming Fundamentals & Arrays',
                'text' => 'In zero-indexed programming languages, which statement assigns the floating-point value `3.333` to the 6th element of the `fractions` array?',
                'options' => ['fractions[5] = 3.333;', 'fractions[1] = 3.333;', 'fractions[6] = 3.333;', 'None of the above'],
                'answer' => 0, // A
                'explanation' => 'In zero-indexed arrays, the 6th element resides at index position $6 - 1 = 5$.',
            ],
            [
                'part' => 'Human Resource Management & Job Design',
                'text' => 'A job design technique that adds multiple varied tasks at the same organizational level (horizontal expansion) to an employee\'s duties is:',
                'options' => ['Job enrichment', 'Job enlargement', 'Job redesign', 'Job rotation'],
                'answer' => 1, // B
                'explanation' => 'Job enlargement combines additional tasks of similar complexity horizontally to increase variety.',
            ],
            [
                'part' => 'Information Retrieval & Evaluation Metrics',
                'text' => "In an evaluation with 9 total relevant documents in the collection (where top 8 retrieved documents contain 4 relevant documents):\nWhat is the Recall at rank 8 (Doc. 8)?",
                'options' => ['0.50', '0.44', '0.40', '0.20'],
                'answer' => 1, // B
                'explanation' => 'Recall at rank 8 = (4 relevant documents retrieved) / (9 total relevant in corpus) $= 4/9 \\approx 0.44$.',
            ],
            [
                'part' => 'Information Security & Security Breach',
                'text' => 'Any security incident or event that results in an unauthorized violation of Confidentiality, Integrity, or Availability (CIA) is a:',
                'options' => ['Authentication failure', 'Risk management plan', 'Security breach', 'Access control matrix'],
                'answer' => 2, // C
                'explanation' => 'A security breach is an incident that violates CIA triad security safeguards.',
            ],
            [
                'part' => 'Computer Networks & IP Addressing',
                'text' => 'The practice of dividing a contiguous block of IP addresses into smaller distinct logical networks for internal administrative routing is called:',
                'options' => ['Internet Protocol', 'Subnetting', 'Subnet Mask', 'Classless Inter-Domain Routing'],
                'answer' => 1, // B
                'explanation' => 'Subnetting breaks a network address space into smaller logical subnetworks.',
            ],
            [
                'part' => 'Information Retrieval & Vector Space Model',
                'text' => 'All of the following statements are true about the Vector Space Model in Information Retrieval EXCEPT:',
                'options' => [
                    'It maps documents and queries into a continuous term-document vector space',
                    'Cosine similarity measurement is used to rank documents by angle closeness to queries',
                    'It strictly restricts document and query weights to binary 0 or 1 values',
                    'Queries and documents are represented as term-frequency weighted vectors (e.g. TF-IDF)'
                ],
                'answer' => 2, // C
                'explanation' => 'The Vector Space Model uses continuous real-valued weights (such as TF-IDF), unlike the Boolean model which uses binary 0/1 weights.',
            ],
            [
                'part' => 'Data Management & Data Governance',
                'text' => 'The formal organizational framework of policies, procedures, and standards used to manage, maintain data quality, and secure enterprise data is:',
                'options' => ['Quality governance', 'Process governance', 'Policy governance', 'Data governance'],
                'answer' => 3, // D
                'explanation' => 'Data governance defines organizational rules, data quality standards, privacy controls, and data management accountability.',
            ],
            [
                'part' => 'IT Project Management & Schedule Management',
                'text' => 'The project schedule management process responsible for identifying and documenting logical dependencies and relationships between activities is:',
                'options' => ['Activity Resource Estimating', 'Activity Sequencing (Sequence Activities)', 'Schedule Development', 'Activity Definition'],
                'answer' => 1, // B
                'explanation' => 'Activity Sequencing establishes logical relationships (e.g. Finish-to-Start) among project schedule activities.',
            ],
            [
                'part' => 'IT Project Management & Risk Management',
                'text' => 'Project risks that arise from inadequate technical knowledge, complex system dependencies, or unproven technologies in the development team are:',
                'options' => ['Project management risks', 'Organizational risks', 'Business risks', 'Technical risks'],
                'answer' => 3, // D
                'explanation' => 'Technical risks stem from complex architecture, novel technology, and technical skill gaps.',
            ],
            [
                'part' => 'Information Theory & Data Compression',
                'text' => 'A subfield of computer science and information theory that reduces the number of bits required to store and transmit data is:',
                'options' => ['Data backup', 'Data recovery', 'Data compression', 'Data restoration'],
                'answer' => 2, // C
                'explanation' => 'Data compression encodes information using fewer bits to conserve storage space and network bandwidth.',
            ],
            [
                'part' => 'Programming Fundamentals & Data Types',
                'text' => 'In C++ and Java, which primitive data type is used to store and evaluate boolean truth values (`true` and `false`)?',
                'options' => ['logical', 'bool (or boolean in Java)', 'float', 'double'],
                'answer' => 1, // B
                'explanation' => '`bool` in C++ and `boolean` in Java store true/false logical states.',
            ],
            [
                'part' => 'Software Quality & Quality Assurance',
                'text' => 'Evaluating overall project performance and deliverables systematically to provide confidence that quality standards will be met is:',
                'options' => ['Quality analysis', 'Quality control', 'Quality planning', 'Quality assurance'],
                'answer' => 3, // D
                'explanation' => 'Quality Assurance (QA) evaluates processes to ensure project deliverables satisfy required quality standards.',
            ],
            [
                'part' => 'Computer Networks & IPv4 Addressing',
                'text' => 'Given the IP address prefix notation 192.16.5.110/27, how many bits represent the Network ID and Host ID respectively?',
                'options' => ['30 bits network, 5 bits host', '29 bits network, 5 bits host', '27 bits identify the network, 5 bits identify the host', '5 bits network, 27 bits host'],
                'answer' => 2, // C
                'explanation' => 'In a 32-bit IPv4 address, /27 designates 27 network prefix bits and $32 - 27 = 5$ host bits.',
            ],
            [
                'part' => 'Web Development & Client-Side Scripting',
                'text' => 'What is output by the JavaScript alert code: `let student = ["ISY", "Law", "SWE", "CS", "MGT"]; window.alert(student.length);`?',
                'options' => ['2', '6', '5', '4'],
                'answer' => 2, // C
                'explanation' => 'The array `student` contains 5 string elements, so `student.length` returns 5.',
            ],
            [
                'part' => 'Multimedia Systems & Text Element',
                'text' => 'The most fundamental and widespread multimedia element that uses typographic characters and words to convey concepts is:',
                'options' => ['Text', 'Audio', 'Video', 'Animation'],
                'answer' => 0, // A
                'explanation' => 'Text is the foundational alphanumeric element in multimedia systems.',
            ],
            [
                'part' => 'Web Development & DOM Manipulation',
                'text' => 'Which standard JavaScript DOM method is used to access an HTML element by its unique element ID?',
                'options' => ['document.getElementById()', 'document.getElementByld()', 'document.ElementById()', 'document.getId()'],
                'answer' => 0, // A
                'explanation' => '`document.getElementById(\'idName\')` is the exact, case-sensitive JavaScript DOM method.',
            ],
            [
                'part' => 'Web Development & Client-Side Scripting',
                'text' => 'What is the resulting value rendered in the HTML paragraph by: `var IP = 10; IP *= 5; document.getElementById("Exitexam").innerHTML = IP;`?',
                'options' => ['50', '15', '5', '25'],
                'answer' => 0, // A
                'explanation' => '`IP *= 5` multiplies 10 by 5, resulting in 50.',
            ],
            [
                'part' => 'Software Engineering & Coupling',
                'text' => 'In software architecture, the measure of the degree of interdependence and coupling between modules, classes, or methods is:',
                'options' => ['Coupling', 'Cohesion', 'Driving', 'Linking'],
                'answer' => 0, // A
                'explanation' => 'Coupling measures how closely connected two software modules are; loose coupling is a best practice.',
            ],
            [
                'part' => 'Artificial Intelligence & Expert Systems',
                'text' => 'A Knowledge-Based System (KBS) architecture contains all of the following core components EXCEPT:',
                'options' => ['Arbitrary unindexed data table', 'Knowledge Base', 'Inference Engine', 'User Interface'],
                'answer' => 0, // A
                'explanation' => 'A Knowledge-Based System consists of a Knowledge Base, an Inference Engine, and a User Interface.',
            ],
            [
                'part' => 'Programming Fundamentals & Standard Math Library',
                'text' => 'Which programming statement correctly computes $2.5^3$ using standard Java/C# Math libraries?',
                'options' => ['double output = Math.pow(3, 2.5);', 'double result = Math.pow(2.5, 3);', 'double result = pow(2.5, 3);', 'None of the above'],
                'answer' => 1, // B
                'explanation' => '`Math.pow(base, exponent)` evaluates $base^{exponent}$, so `Math.pow(2.5, 3)` returns 15.625.',
            ],
            [
                'part' => 'Artificial Intelligence Fundamentals',
                'text' => 'Artificial Intelligence is defined in computer science literature as encompassing systems that:',
                'options' => [
                    'Act like humans (Turing test approach)',
                    'Think like humans (Cognitive science approach)',
                    'Think and act rationally (Rational Agent approach)',
                    'All of the above dimensions'
                ],
                'answer' => 3, // D
                'explanation' => 'Russell & Norvig categorize AI definitions along four dimensions: thinking humanly, acting humanly, thinking rationally, and acting rationally.',
            ],
            [
                'part' => 'Information Security & Social Engineering',
                'text' => 'Which organizational measures are most effective in mitigating the risk of social engineering attacks?',
                'options' => [
                    'Allowing weak password validation for remote callers',
                    'Enforcing strict verification policies for internal and external IT support procedures',
                    'Conducting regular security awareness training for all employees',
                    'Both B and C are effective mitigation techniques'
                ],
                'answer' => 3, // D
                'explanation' => 'Verification procedures and continuous employee security awareness training defend against social engineering.',
            ],
            [
                'part' => 'IT Project Management & Operations',
                'text' => 'In operations and project management, the ratio of total outputs produced to input facilities/resources utilized is:',
                'options' => ['Efficiency', 'Fertility', 'Productivity', 'Quality'],
                'answer' => 2, // C
                'explanation' => 'Productivity is calculated as the ratio of generated outputs to consumed inputs.',
            ],
            [
                'part' => 'Database Systems & SQL DML',
                'text' => 'Which SQL DML query retrieves all columns and all records from the `Employee` table?',
                'options' => ['SEARCH * from Employee;', 'RETRIEVE * from Employee;', 'SELECT * FROM Employee;', 'SEARCH all from Employee;'],
                'answer' => 2, // C
                'explanation' => '`SELECT * FROM Employee;` retrieves all records and attributes from the table.',
            ],
            [
                'part' => 'Digital Technology & Convergence',
                'text' => 'Which of the following is NOT a recognized technological driving force behind digital media convergence?',
                'options' => [
                    'Widespread diffusion of high-speed broadband internet access',
                    'Expansion of traditional non-digital agricultural industries',
                    'Pervasive digitization of multimedia content',
                    'Industry-wide transition towards IP-based packet-switched networks'
                ],
                'answer' => 1, // B
                'explanation' => 'Agricultural industries are unrelated to technological drivers of digital network convergence.',
            ],
            [
                'part' => 'IT Management & Strategic Outsourcing',
                'text' => 'Which of the following business and IT functions can be strategically outsourced to third-party vendor providers?',
                'options' => [
                    'Custom software and mobile application development',
                    'Data entry, bulk digitization, and conversion services',
                    'Website design, cloud hosting, and data center operations',
                    'All of the above functions'
                ],
                'answer' => 3, // D
                'explanation' => 'Software engineering, data processing, infrastructure hosting, and technical support are commonly outsourced.',
            ],
            [
                'part' => 'Database Systems & ACID Properties',
                'text' => 'In database transaction management, the principle that all sub-operations in a transaction must complete successfully and commit, or all be aborted, is:',
                'options' => ['Isolation', 'Durability', 'Atomicity', 'Consistency'],
                'answer' => 2, // C
                'explanation' => 'Atomicity enforces the "all-or-nothing" rule of transaction state updates.',
            ],
            [
                'part' => 'Software Quality & Standards',
                'text' => 'According to ISO quality definitions, the totality of characteristics of an entity that bear on its ability to satisfy stated or implied needs is:',
                'options' => ['Productivity', 'Quality', 'Fertility', 'Efficiency'],
                'answer' => 1, // B
                'explanation' => 'Quality is defined as the totality of characteristics of an entity that satisfy stated and implied requirements.',
            ],
            [
                'part' => 'C++ Programming & File I/O',
                'text' => 'In C++ standard file stream processing (`<fstream>`), which stream classes are utilized for reading from and writing to files respectively?',
                'options' => ['`ofstream` for output writing', '`ifstream` for input reading', '`ios::app` for append mode', 'Both A and B are stream data types'],
                'answer' => 3, // D
                'explanation' => '`ifstream` reads from files (input) and `ofstream` writes to files (output).',
            ],
            [
                'part' => 'Information Systems & Enterprise Types',
                'text' => 'Information systems that process routine daily business transaction data, update operational databases, and produce transactional receipts are:',
                'options' => ['Management Support Systems (MSS)', 'Management Information Systems (MIS)', 'Transaction Processing Systems (TPS)', 'Process Control Systems (PCS)'],
                'answer' => 2, // C
                'explanation' => 'Transaction Processing Systems (TPS) record and process day-to-day routine business transactions.',
            ],
            [
                'part' => 'Information Theory & Data Compression',
                'text' => 'A lossless data compression technique that replaces repeating sequences of consecutive identical bytes with the byte value and its frequency count is:',
                'options' => ['Run-Length Encoding (RLE)', 'Lempel-Ziv-Welch (LZW)', 'Huffman Coding', 'Discrete Cosine Transform (DCT)'],
                'answer' => 0, // A
                'explanation' => 'Run-Length Encoding (RLE) replaces runs of consecutive identical data elements with a count and value.',
            ],
            [
                'part' => 'Data Mining & Anomaly Detection',
                'text' => 'The data mining discovery process of identifying data points whose characteristics deviate significantly from the expected normal distribution is:',
                'options' => ['Normalization', 'Visualization', 'Outlier Detection (Anomaly Detection)', 'Binning'],
                'answer' => 2, // C
                'explanation' => 'Outlier detection identifies unusual or suspicious observations that deviate from normal patterns.',
            ],
            [
                'part' => 'Human Resource Management & Job Design',
                'text' => 'The management process of restructuring job tasks, duties, and responsibilities to better align roles with changing business conditions is:',
                'options' => ['Job rotation', 'Job redesign', 'Job enlargement', 'Job stagnation'],
                'answer' => 1, // B
                'explanation' => 'Job redesign restructures work roles to increase productivity and adapt to organizational changes.',
            ],
            [
                'part' => 'Web Development & HTML Parsing',
                'text' => 'If a web author forgets to enclose an HTML tag name in angle brackets (`< >`), how will the browser parser interpret the text?',
                'options' => ['As a CSS stylesheet rule', 'As plain, unformatted visible text', 'As a DOM element node', 'As a fatal parsing exception'],
                'answer' => 1, // B
                'explanation' => 'Without angle brackets, the browser treats tag names as literal visible text in the rendered document.',
            ],
            [
                'part' => 'C++ Programming & File Mode Flags',
                'text' => 'In C++ `<fstream>`, which file open mode flag explicitly opens a file for output/writing operations?',
                'options' => ['ios::out', 'ios::ate', 'ios::in', 'ios::app'],
                'answer' => 0, // A
                'explanation' => '`ios::out` opens a file for write operations.',
            ],
            [
                'part' => 'Computer Networks & IPv4 Classes',
                'text' => 'What is the standard first-octet decimal address range reserved for Class C IPv4 unicast networks?',
                'options' => ['224.0.0.0 to 239.255.255.255', '1.0.0.0 to 127.255.255.255', '192.0.0.0 to 223.255.255.255', '128.0.0.0 to 191.255.255.255'],
                'answer' => 2, // C
                'explanation' => 'Class C addresses have high-order bits `110`, spanning 192.0.0.0 to 223.255.255.255.',
            ],
            [
                'part' => 'Database Systems & SQL DDL',
                'text' => 'Which SQL statement has the correct syntax for creating an `Employee` table with columns `ID`, `First_Name`, `Last_Name`, and `Sex`?',
                'options' => [
                    'Create tables Employee (ID int, First_Name varchar(25), Last_Name varchar(25), Sex char(5));',
                    'CREATE TABLE Employee (ID int, First_Name varchar(25), Last_Name varchar(25), Sex char(5));',
                    'Create table Employee (ID int, First-Name varchar(25));',
                    'Add table Employee (ID int, First_Name varchar(25), Last_Name varchar(25), Sex char(5));'
                ],
                'answer' => 1, // B
                'explanation' => 'The standard SQL syntax is `CREATE TABLE TableName (column1 datatype, column2 datatype, ...);`.',
            ],
            [
                'part' => 'Multimedia Systems & Interactive Media',
                'text' => 'A multimedia application that provides users with navigation controls and the ability to dictate the pace and sequence of media elements is:',
                'options' => ['Interactive multimedia', 'Lower media', 'Hyper media', 'Traditional linear multimedia'],
                'answer' => 0, // A
                'explanation' => 'Interactive multimedia allows users to control what elements are delivered and when.',
            ],
            [
                'part' => 'Database Systems & Integrity Constraints',
                'text' => 'The relational database integrity constraint requiring that Primary Key columns must uniquely identify records and cannot accept NULL values is:',
                'options' => ['Entity integrity', 'Required data constraint', 'Referential integrity', 'Domain integrity'],
                'answer' => 0, // A
                'explanation' => 'Entity Integrity guarantees that primary keys are non-null and unique across all tuples in a relation.',
            ],
            [
                'part' => 'Web Development & Client-Side Scripting',
                'text' => 'For which functional objectives is client-side JavaScript commonly embedded in HTML web documents?',
                'options' => [
                    'Validating form inputs on the client before network transmission',
                    'Performing mathematical calculations and dynamic DOM manipulation',
                    'Submitting HTML forms asynchronously (AJAX/Fetch)',
                    'All of the above objectives'
                ],
                'answer' => 3, // D
                'explanation' => 'JavaScript validates input, updates UI dynamically, performs client-side calculations, and handles asynchronous events.',
            ],
            [
                'part' => 'IT Project Management & Strategic Management',
                'text' => 'An inter-organizational formal cooperative relationship that affords participating companies mutual strategic competitive advantages is a:',
                'options' => ['Strategic alliance', 'Outsourcing alliance', 'In-house alliance', 'Vendor lock-in'],
                'answer' => 0, // A
                'explanation' => 'A strategic alliance is an agreement between two or more enterprises to pursue agreed-upon strategic business objectives.',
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
            $this->command->info('Successfully seeded ' . count($questions) . ' questions for Information Systems Model Exit Exam (Exam ID: ' . $exam->id . ').');
        } catch (\Throwable $e) {
            DB::rollBack();
            $this->command->error('Error seeding questions: ' . $e->getMessage());
            throw $e;
        }
    }
}

